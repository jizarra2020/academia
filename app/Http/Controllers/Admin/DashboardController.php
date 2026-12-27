<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Prompt; // Assuming this model exists based on file list
use App\Models\Transaction;
use App\Models\User; // Assuming this model exists
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total Revenue (Transactions where status is completed/paid)
        // Adjust status column and value based on actual DB structure. Assuming 'status' = 'completed'
        $totalRevenue = 0;
        if (class_exists(Transaction::class)) {
            $totalRevenue = Transaction::where('status', 'completed')->sum('amount');
        }

        // 2. Users Stats
        $totalUsers = User::count();
        $newUsersThisMonth = User::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        $activeUsersToday = User::whereDate('updated_at', Carbon::today())->count(); // Proxy for active

        // Calculate growth percentage (simple approximation)
        $usersLastMonth = User::whereMonth('created_at', Carbon::now()->subMonth()->month)->count();
        $userGrowth = $usersLastMonth > 0 ? (($newUsersThisMonth - $usersLastMonth) / $usersLastMonth) * 100 : 100;

        // 3. Pending Requests
        // This is a rough aggregate. You might need specific tables for Approvals.
        $pendingCourses = class_exists(Course::class) ? Course::where('status', 'pending')->count() : 0;
        $pendingPrompts = class_exists(Prompt::class) ? Prompt::where('status', 'pending')->count() : 0;
        // Assuming there is a verify/affiliate request mechanism, using users role or a specific table?
        // For now, let's assume we count users who requested something if we had a field, else 0.
        $pendingAffiliates = 0;

        $totalPending = $pendingCourses + $pendingPrompts + $pendingAffiliates;

        // 4. Sales Chart Data (Last 7 Days)
        $salesChartData = [];
        $salesChartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $salesChartLabels[] = $date->format('D'); // Mon, Tue...

            $dayRevenue = 0;
            if (class_exists(Transaction::class)) {
                $dayRevenue = Transaction::whereDate('created_at', $date->toDateString())
                    ->where('status', 'completed')
                    ->sum('amount');
            }
            $salesChartData[] = $dayRevenue;
        }

        // 5. Recent Transactions
        $recentTransactions = [];
        if (class_exists(Transaction::class)) {
            $recentTransactions = Transaction::with('user')
                ->latest()
                ->take(5)
                ->get();
        }

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalUsers',
            'newUsersThisMonth',
            'activeUsersToday',
            'userGrowth',
            'totalPending',
            'pendingCourses',
            'pendingPrompts',
            'pendingAffiliates',
            'salesChartLabels',
            'salesChartData',
            'recentTransactions'
        ));
    }
}
