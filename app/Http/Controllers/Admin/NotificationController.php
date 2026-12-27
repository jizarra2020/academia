<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display all notifications with filters
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $type = $request->get('type');

        $query = $user->notifications();

        // Filter by type if specified
        if ($type && $type !== 'all') {
            $query->where('type', 'like', '%'.$type.'%');
        }

        $notifications = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get counts by type for badges
        $counts = [
            'all' => $user->notifications()->count(),
            'unread' => $user->unreadNotifications()->count(),
            'system' => $user->notifications()->where('type', 'like', '%System%')->count(),
            'user' => $user->notifications()->where('type', 'like', '%User%')->count(),
            'sale' => $user->notifications()->where('type', 'like', '%Sale%')->orWhere('type', 'like', '%Transaction%')->count(),
            'verification' => $user->notifications()->where('type', 'like', '%Verification%')->count(),
            'content' => $user->notifications()->where('type', 'like', '%Content%')->orWhere('type', 'like', '%Prompt%')->orWhere('type', 'like', '%Course%')->count(),
        ];

        return view('admin.notifications.index', compact('notifications', 'counts', 'type'));
    }

    /**
     * Get latest notifications for header dropdown (AJAX)
     */
    public function getLatest()
    {
        $user = Auth::user();

        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->take(7)
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'type' => class_basename($notification->type),
                    'data' => $notification->data,
                    'read_at' => $notification->read_at,
                    'created_at' => $notification->created_at->diffForHumans(),
                    'icon' => $this->getIconForType($notification->type),
                    'color' => $this->getColorForType($notification->type),
                ];
            });

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $user->unreadNotifications()->count(),
        ]);
    }

    /**
     * Get unread count for badge
     */
    public function unreadCount()
    {
        return response()->json([
            'count' => Auth::user()->unreadNotifications()->count(),
        ]);
    }

    /**
     * Mark a single notification as read
     */
    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Todas las notificaciones marcadas como leídas.');
    }

    /**
     * Get icon based on notification type
     */
    private function getIconForType(string $type): string
    {
        return match (true) {
            str_contains($type, 'User') => 'person-outline',
            str_contains($type, 'Verification') => 'shield-checkmark-outline',
            str_contains($type, 'Sale'), str_contains($type, 'Transaction') => 'cart-outline',
            str_contains($type, 'Content'), str_contains($type, 'Prompt'), str_contains($type, 'Course') => 'document-outline',
            default => 'notifications-outline',
        };
    }

    /**
     * Get color based on notification type
     */
    private function getColorForType(string $type): string
    {
        return match (true) {
            str_contains($type, 'User') => 'blue',
            str_contains($type, 'Verification') => 'orange',
            str_contains($type, 'Sale'), str_contains($type, 'Transaction') => 'green',
            str_contains($type, 'Content'), str_contains($type, 'Prompt'), str_contains($type, 'Course') => 'purple',
            default => 'gray',
        };
    }
}
