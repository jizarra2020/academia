<?php

namespace App\Livewire\Partner\Affiliates;

use App\Models\Payout;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public $status = 'Todos los Estados';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = Auth::user();

        $totalReferrals = $user->referrals()->count();
        $activePartners = $user->referrals()->whereNotNull('email_verified_at')->count();

        $totalCommissions = Transaction::where('seller_id', $user->id)
            ->where('item_type', 'affiliate_commission')
            ->where('status', 'completed')
            ->sum('seller_earnings');

        $totalEarnings = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->sum('seller_earnings');

        $completedPayouts = Payout::where('user_id', $user->id)
            ->where('status', 'completed')
            ->sum('amount');

        $pendingPayouts = Payout::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'processing'])
            ->sum('amount');

        $pendingPayment = max(0, $totalEarnings - $completedPayouts - $pendingPayouts);

        $query = $user->referrals()->with('affiliateLevel');

        if ($this->search != '') {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($this->status != 'Todos los Estados') {
            if ($this->status == 'Activo') {
                $query->whereNotNull('email_verified_at');
            } elseif ($this->status == 'Inactivo') {
                $query->whereNull('email_verified_at');
            }
        }

        $referrals = $query->paginate(10);

        $referrals->getCollection()->transform(function ($referral) use ($user) {
            $generatedCommission = Transaction::where('seller_id', $user->id)
                ->where('user_id', $referral->id)
                ->where('item_type', 'affiliate_commission')
                ->where('status', 'completed')
                ->sum('seller_earnings');

            $referral->generated_commission = $generatedCommission;
            $referral->referrals_count = $referral->referrals()->count();

            return $referral;
        });

        return view('livewire.partner.affiliates.index', [
            'user' => $user,
            'totalReferrals' => $totalReferrals,
            'activePartners' => $activePartners,
            'totalCommissions' => $totalCommissions,
            'pendingPayment' => $pendingPayment,
            'referrals' => $referrals,
        ])->extends('layouts.partner')->section('content');
    }
}
