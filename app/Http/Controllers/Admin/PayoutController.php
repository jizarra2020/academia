<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function index()
    {
        // Stats
        $pendingAmount = Payout::pending()->sum('amount');
        $paidThisMonth = Payout::completed()->thisMonth()->sum('amount');
        $partnersPaid = Payout::completed()->thisMonth()->distinct('user_id')->count();

        // Payouts paginated
        $payouts = Payout::with('user')
            ->latest('requested_at')
            ->paginate(15);

        return view('admin.finance.payouts', compact(
            'payouts',
            'pendingAmount',
            'paidThisMonth',
            'partnersPaid'
        ));
    }

    public function process(Request $request, $id)
    {
        $validated = $request->validate([
            'transaction_reference' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $payout = Payout::findOrFail($id);

        if ($payout->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Este pago ya fue procesado.',
            ], 400);
        }

        $payout->update([
            'status' => 'completed',
            'transaction_reference' => $validated['transaction_reference'],
            'notes' => $validated['notes'] ?? null,
            'processed_at' => now(),
        ]);

        // TODO: Send notification to partner

        return response()->json([
            'success' => true,
            'message' => 'Pago procesado correctamente.',
        ]);
    }

    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $payout = Payout::findOrFail($id);

        if ($payout->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Solo se pueden rechazar solicitudes pendientes.',
            ], 400);
        }

        $payout->update([
            'status' => 'rejected',
            'notes' => $validated['reason'],
            'processed_at' => now(),
        ]);

        // TODO: Send notification to partner

        return response()->json([
            'success' => true,
            'message' => 'Solicitud rechazada correctamente.',
        ]);
    }
}
