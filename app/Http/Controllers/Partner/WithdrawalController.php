<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    /**
     * Display partner's withdrawal history
     */
    public function index(Request $request)
    {
        $userId = auth()->id();

        // Base query for the authenticated partner
        $query = Payout::where('user_id', $userId);

        // Filter by status if provided
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by date range if provided
        if ($request->filled('date_from')) {
            $query->whereDate('requested_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('requested_at', '<=', $request->date_to);
        }

        // Get paginated withdrawals
        $withdrawals = $query->latest('requested_at')->paginate(15);

        // Calculate statistics
        $totalWithdrawn = Payout::where('user_id', $userId)
            ->where('status', 'completed')
            ->sum('amount');

        $completedWithdrawals = Payout::where('user_id', $userId)
            ->where('status', 'completed')
            ->count();

        $pendingWithdrawals = Payout::where('user_id', $userId)
            ->where('status', 'pending')
            ->count();

        $avgWithdrawal = $completedWithdrawals > 0
            ? $totalWithdrawn / $completedWithdrawals
            : 0;

        return view('partner.finance.payouts', compact(
            'withdrawals',
            'totalWithdrawn',
            'completedWithdrawals',
            'pendingWithdrawals',
            'avgWithdrawal'
        ));
    }
}
