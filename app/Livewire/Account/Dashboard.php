<?php

namespace App\Livewire\Account;

use App\Models\Course;
use App\Models\Transaction;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();

        // Stats
        $activeCoursesCount = $user->enrolledCourses()
            ->wherePivot('progress', '<', 100)
            ->count();

        $completedCoursesCount = $user->enrolledCourses()
            ->wherePivot('progress', 100)
            ->count();

        // Assuming purchased prompts count as "used" or similar for now
        $promptsUsedCount = $user->transactionsAsSeller()->where('item_type', 'prompt')->count()
            + Transaction::where('user_id', $user->id)->where('item_type', 'prompt')->count();

        $certificatesCount = $user->achievements()->count(); // Adjust if there's a specific type

        // Continue Watching - Get course with most recent access
        $continueWatchingCourse = $user->enrolledCourses()
            ->orderByPivot('last_accessed_at', 'desc')
            ->orderByPivot('enrolled_at', 'desc')
            ->first();

        // Recent Activity - Mix of transactions and enrollments
        $recentTransactions = Transaction::where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        // Last Purchase
        $lastPurchase = Transaction::where('user_id', $user->id)
            ->where('type', 'purchase')
            ->latest()
            ->first();

        // Recommended Item (Simple logic: Latest featured course not enrolled)
        $recommendedItem = Course::where('is_featured', true)
            ->where('status', 'published')
            ->whereNotIn('id', $user->enrolledCourses()->pluck('courses.id'))
            ->latest()
            ->first();

        return view('livewire.account.dashboard', compact(
            'activeCoursesCount',
            'completedCoursesCount',
            'promptsUsedCount',
            'certificatesCount',
            'continueWatchingCourse',
            'recentTransactions',
            'lastPurchase',
            'recommendedItem'
        ))->layout('layouts.account');
    }
}
