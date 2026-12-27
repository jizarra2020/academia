<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::all();

        $stats = [
            'total' => Achievement::count(),
            'awarded_count' => DB::table('user_achievements')->count(),
            'top_rare' => Achievement::withCount('users')->orderBy('users_count', 'asc')->first(),
        ];

        return view('admin.achievements.index', compact('achievements', 'stats'));
    }

    public function show($id)
    {
        $achievement = Achievement::findOrFail($id);

        return response()->json($achievement);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'required|string',
            'color' => 'required|string',
            'trigger_type' => 'required|string',
            'trigger_event' => 'nullable|string',
            'trigger_value' => 'nullable',
            'xp' => 'nullable|integer',
        ]);

        if (empty($validated['xp'])) {
            $validated['xp'] = 0;
        }

        Achievement::create($validated);

        return response()->json(['success' => true, 'message' => 'Logro creado correctamente']);
    }

    public function update(Request $request, $id)
    {
        $achievement = Achievement::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'required|string',
            'color' => 'required|string',
            'trigger_type' => 'required|string',
            'trigger_event' => 'nullable|string',
            'trigger_value' => 'nullable',
            'xp' => 'nullable|integer',
        ]);

        $achievement->update($validated);

        return response()->json(['success' => true, 'message' => 'Logro actualizado correctamente']);
    }

    public function destroy($id)
    {
        $achievement = Achievement::findOrFail($id);
        $achievement->delete();

        return response()->json(['success' => true, 'message' => 'Logro eliminado']);
    }

    /**
     * Manually assign an achievement to a user
     */
    public function assignToUser(Request $request)
    {
        $validated = $request->validate([
            'achievement_id' => 'required|exists:achievements,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $achievement = Achievement::findOrFail($validated['achievement_id']);
        $user = User::findOrFail($validated['user_id']);

        // Check if already awarded
        if ($user->achievements()->where('achievement_id', $achievement->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Este usuario ya tiene este logro',
            ]);
        }

        // Award the achievement
        $user->achievements()->attach($achievement->id, [
            'awarded_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Logro '{$achievement->name}' asignado a {$user->name}",
        ]);
    }

    /**
     * Get users for manual assignment (search/autocomplete)
     */
    public function searchUsers(Request $request)
    {
        $query = $request->get('q', '');

        $users = User::where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->limit(10)
            ->get(['id', 'name', 'email']);

        return response()->json($users);
    }
}
