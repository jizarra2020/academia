<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateLevel;
use App\Models\User;
use Illuminate\Http\Request;

class AffiliateController extends Controller
{
    public function index()
    {

        $activePartners = User::where('affiliate_status', 'approved')
            ->with(['affiliateLevel', 'referrals'])
            ->withCount('referrals')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($partner) {

                $partner->total_sales = 0;
                $partner->commission_earned = 0;

                return $partner;
            });

        $pendingRequests = User::where('affiliate_status', 'pending')
            ->with('sponsor')
            ->orderBy('created_at', 'desc')
            ->get();

        $levels = AffiliateLevel::orderBy('sales_requirement', 'asc')->get();

        $stats = [
            'total_partners' => User::where('affiliate_status', 'approved')->count(),
            'total_requests' => $pendingRequests->count(),
            'total_referrals' => User::whereNotNull('sponsor_id')->count(),
            'paid_this_month' => 0,
        ];

        return view('admin.affiliates.index', compact('activePartners', 'pendingRequests', 'levels', 'stats'));
    }

    public function updateLevel(Request $request, $id)
    {
        $level = AffiliateLevel::findOrFail($id);

        $validated = $request->validate([
            'commission_percentage' => 'required|numeric|min:0|max:100',
            'sales_requirement' => 'required|numeric|min:0',
        ]);

        $level->update($validated);

        return response()->json(['success' => true, 'message' => 'Nivel actualizado correctamente']);
    }

    public function approveRequest(Request $request, $userId)
    {
        $user = User::findOrFail($userId);
        $user->affiliate_status = 'approved';

        $initialLevel = AffiliateLevel::orderBy('sales_requirement', 'asc')->first();
        if ($initialLevel) {
            $user->affiliate_level_id = $initialLevel->id;
        }

        $user->save();

        // Assign partner role so user can access partner panel
        if (method_exists($user, 'assignRole') && ! $user->hasRole('partner')) {
            $user->assignRole('partner');
        }

        return response()->json(['success' => true, 'message' => 'Solicitud aprobada. El usuario ahora es afiliado y socio.']);
    }

    public function rejectRequest(Request $request, $userId)
    {
        $user = User::findOrFail($userId);
        $user->affiliate_status = 'rejected';
        $user->save();

        return response()->json(['success' => true, 'message' => 'Solicitud rechazada.']);
    }
}
