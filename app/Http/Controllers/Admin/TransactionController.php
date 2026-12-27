<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        // Stats
        $totalIncome = Transaction::completed()->thisMonth()->sum('amount');
        $pendingPayouts = Payout::pending()->sum('amount');
        $totalSales = Transaction::completed()->count();
        $refunds = Transaction::where('status', 'refunded')->thisMonth()->sum('amount');

        // Transactions paginated
        $transactions = Transaction::with(['user', 'seller', 'item'])
            ->latest()
            ->paginate(15);

        return view('admin.finance.transactions', compact(
            'transactions',
            'totalIncome',
            'pendingPayouts',
            'totalSales',
            'refunds'
        ));
    }

    public function show($id)
    {
        $transaction = Transaction::with(['user', 'seller', 'item'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'transaction' => $transaction,
        ]);
    }

    public function refund(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->status !== 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Solo se pueden reembolsar transacciones completadas.',
            ], 400);
        }

        $transaction->update(['status' => 'refunded']);

        // TODO: Reverse seller earnings if applicable
        // TODO: Process actual payment gateway refund

        return response()->json([
            'success' => true,
            'message' => 'Reembolso procesado correctamente.',
        ]);
    }
}
