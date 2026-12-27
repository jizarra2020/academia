<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Services\AchievementService;

class TransactionObserver
{
    protected AchievementService $achievementService;

    public function __construct(AchievementService $achievementService)
    {
        $this->achievementService = $achievementService;
    }

    /**
     * Handle the Transaction "updated" event.
     * Checks for sales count and amount achievements when a transaction is completed.
     */
    public function updated(Transaction $transaction): void
    {
        if ($transaction->isDirty('status') && $transaction->status === 'completed') {
            $this->checkSellerAchievements($transaction);
        }
    }

    /**
     * Handle the Transaction "created" event.
     * Checks for achievements if created directly as completed.
     */
    public function created(Transaction $transaction): void
    {
        if ($transaction->status === 'completed') {
            $this->checkSellerAchievements($transaction);
        }
    }

    /**
     * Check all relevant achievements for the seller
     */
    protected function checkSellerAchievements(Transaction $transaction): void
    {
        $seller = $transaction->seller;
        if (! $seller) {
            return;
        }
        $this->achievementService->checkAndAwardAchievements($seller, 'count', 'sales_count');
        $this->achievementService->checkAmountBasedAchievements($seller);
    }
}
