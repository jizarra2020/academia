<?php

namespace App\Livewire\Pages;

use App\Models\Plan;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Vip extends Component
{
    public $billingCycle = 'monthly';

    public function mount()
    {
        $this->billingCycle = 'monthly';
    }

    public function setBillingCycle($cycle)
    {
        $this->billingCycle = $cycle;
    }

    /**
     * Get user's current VIP plan ID (if logged in and has a VIP plan)
     */
    public function getUserVipPlanIdProperty()
    {
        if (! Auth::check()) {
            return null;
        }
        $user = Auth::user();
        if ($user->plan_id) {
            $plan = Plan::find($user->plan_id);
            if ($plan && $plan->type === 'vip') {
                return $plan->id;
            }
        }

        return null;
    }

    /**
     * Check if user has a specific plan
     */
    public function userHasPlan($planId): bool
    {
        return $this->userVipPlanId === $planId;
    }

    /**
     * Get the monthly price for a plan (used for savings calculation)
     * Returns the FULL price without discount for comparison purposes
     */
    public function getMonthlyPrice($plan)
    {
        $pricing = $plan->metadata['pricing'] ?? [];
        foreach ($pricing as $priceVariant) {
            if (($priceVariant['cycle'] ?? '') === 'monthly') {
                return (float) ($priceVariant['price'] ?? 0);
            }
        }
        if ($plan->billing_cycle === 'monthly') {
            return (float) $plan->price;
        }

        return 0;
    }

    /**
     * Get the price for a plan based on the current billing cycle
     * Uses discount_price if available, otherwise regular price
     */
    public function getDisplayPrice($plan)
    {
        $pricing = $plan->metadata['pricing'] ?? [];
        foreach ($pricing as $priceVariant) {
            if (($priceVariant['cycle'] ?? '') === $this->billingCycle) {
                $discountPrice = $priceVariant['discount_price'] ?? null;
                if (! empty($discountPrice) && $discountPrice > 0) {
                    return (float) $discountPrice;
                }

                return (float) ($priceVariant['price'] ?? 0);
            }
        }
        if ($plan->discount_price && $plan->discount_price > 0 && $plan->billing_cycle === $this->billingCycle) {
            return (float) $plan->discount_price;
        }
        $price = (float) $plan->price;
        if ($this->billingCycle === 'yearly' && $plan->billing_cycle === 'monthly') {
            return round($price * 0.8, 2);
        }

        return $price;
    }

    /**
     * Get the ORIGINAL price for a plan (without discount) for strikethrough display
     * Returns null if there is no discount
     */
    public function getOriginalPrice($plan)
    {
        $pricing = $plan->metadata['pricing'] ?? [];
        foreach ($pricing as $priceVariant) {
            if (($priceVariant['cycle'] ?? '') === $this->billingCycle) {
                $discountPrice = $priceVariant['discount_price'] ?? null;
                $regularPrice = $priceVariant['price'] ?? 0;
                if (! empty($discountPrice) && $discountPrice > 0 && $discountPrice < $regularPrice) {
                    return (float) $regularPrice;
                }

                return null;
            }
        }
        if ($plan->discount_price && $plan->discount_price > 0 && $plan->billing_cycle === $this->billingCycle) {
            return (float) $plan->price;
        }

        return null;
    }

    /**
     * Check if current billing cycle has a discount active
     */
    public function hasDiscount($plan)
    {
        return $this->getOriginalPrice($plan) !== null;
    }

    /**
     * Calculate savings info for a plan based on current billing cycle
     * Returns array with 'amount' and 'percent' keys
     */
    public function getSavingsInfo($plan)
    {
        $monthlyPrice = $this->getMonthlyPrice($plan);
        if ($monthlyPrice <= 0) {
            return ['amount' => 0, 'percent' => 0];
        }
        $currentPrice = $this->getDisplayPrice($plan);
        if ($this->billingCycle === 'yearly') {
            $yearlyIfMonthly = $monthlyPrice * 12;
            $savingsAmount = $yearlyIfMonthly - $currentPrice;
            $savingsPercent = ($savingsAmount / $yearlyIfMonthly) * 100;

            return [
                'amount' => round($savingsAmount, 0),
                'percent' => round($savingsPercent, 0),
            ];
        } elseif ($this->billingCycle === 'lifetime') {
            $twoYearsMonthly = $monthlyPrice * 24;
            $savingsAmount = $twoYearsMonthly - $currentPrice;
            if ($savingsAmount > 0) {
                $savingsPercent = ($savingsAmount / $twoYearsMonthly) * 100;

                return [
                    'amount' => round($savingsAmount, 0),
                    'percent' => round($savingsPercent, 0),
                ];
            }
        }

        return ['amount' => 0, 'percent' => 0];
    }

    /**
     * Check if a plan has a price for the current billing cycle
     */
    public function hasPriceForCycle($plan)
    {
        $pricing = $plan->metadata['pricing'] ?? [];
        foreach ($pricing as $priceVariant) {
            if (($priceVariant['cycle'] ?? '') === $this->billingCycle) {
                return true;
            }
        }

        return $plan->billing_cycle === $this->billingCycle;
    }

    /**
     * Calculate the yearly billing amount
     */
    public function getYearlyTotal($plan)
    {
        $monthlyPrice = $this->getDisplayPrice($plan);

        return round($monthlyPrice * 12, 0);
    }

    /**
     * Get all available billing cycles from VIP plans
     */
    public function getAvailableCycles($plans)
    {
        $cycles = [];
        foreach ($plans as $plan) {
            $pricing = $plan->metadata['pricing'] ?? [];
            foreach ($pricing as $variant) {
                $cycle = $variant['cycle'] ?? '';
                if ($cycle && ! in_array($cycle, $cycles)) {
                    $cycles[] = $cycle;
                }
            }
            if ($plan->billing_cycle && ! in_array($plan->billing_cycle, $cycles)) {
                $cycles[] = $plan->billing_cycle;
            }
        }
        $order = ['monthly' => 1, 'yearly' => 2, 'lifetime' => 3];
        usort($cycles, fn ($a, $b) => ($order[$a] ?? 99) <=> ($order[$b] ?? 99));

        return $cycles;
    }

    public function render()
    {
        $allPlans = Plan::where('type', 'vip')
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->get();
        $uniquePlans = $allPlans->unique('slug')->values();
        $availableCycles = $this->getAvailableCycles($uniquePlans);
        $cycleLabels = [
            'monthly' => 'Mensual',
            'yearly' => 'Anual',
            'lifetime' => 'De por vida',
        ];

        return view('livewire.pages.vip', [
            'plans' => $uniquePlans,
            'userVipPlanId' => $this->userVipPlanId,
            'availableCycles' => $availableCycles,
            'cycleLabels' => $cycleLabels,
        ])->extends('layouts.app', ['title' => 'Conviértete en Socio VIP'])->section('content');
    }
}
