<?php

namespace App\Livewire\Notifications;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class NotificationTray extends Component
{
    public $notifications = [];

    public $unreadCount = 0;

    public $isOpen = false;

    public function mount()
    {
        $this->loadNotifications();
    }

    #[On('notification-received')]
    public function loadNotifications()
    {
        if (! Auth::check()) {
            $this->notifications = [];
            $this->unreadCount = 0;

            return;
        }

        $user = Auth::user();

        // Get latest 10 notifications
        $this->notifications = $user->notifications()
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'type' => $notification->type,
                    'data' => $notification->data,
                    'read_at' => $notification->read_at,
                    'created_at' => $notification->created_at,
                    'time_ago' => $notification->created_at->diffForHumans(),
                    'is_read' => ! is_null($notification->read_at),
                ];
            })
            ->toArray();

        $this->unreadCount = $user->unreadNotifications()->count();
    }

    public function markAsRead($id)
    {
        if (! Auth::check()) {
            return;
        }

        $notification = Auth::user()->notifications()->find($id);
        if ($notification) {
            $notification->markAsRead();
        }

        $this->loadNotifications();
    }

    public function markAllAsRead()
    {
        if (! Auth::check()) {
            return;
        }

        Auth::user()->unreadNotifications->markAsRead();
        $this->loadNotifications();
    }

    public function toggleTray()
    {
        $this->isOpen = ! $this->isOpen;
    }

    protected function getNotificationIcon($type)
    {
        return match (true) {
            str_contains($type, 'Payment') => 'card',
            str_contains($type, 'Purchase') => 'bag-check',
            str_contains($type, 'Welcome') => 'hand-right',
            str_contains($type, 'Resource') => 'document-text',
            default => 'notifications',
        };
    }

    protected function getNotificationColor($type)
    {
        return match (true) {
            str_contains($type, 'Payment') => 'text-green-400',
            str_contains($type, 'Purchase') => 'text-gold-400',
            str_contains($type, 'Welcome') => 'text-blue-400',
            str_contains($type, 'Resource') => 'text-purple-400',
            default => 'text-gray-400',
        };
    }

    public function render()
    {
        return view('livewire.notifications.notification-tray');
    }
}
