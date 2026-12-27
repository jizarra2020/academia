<?php

namespace App\Observers;

use App\Models\User;
use App\Services\AchievementService;

class UserObserver
{
    protected AchievementService $achievementService;

    public function __construct(AchievementService $achievementService)
    {
        $this->achievementService = $achievementService;
    }

    /**
     * Handle the User "updated" event.
     * Checks for role-based achievements when user status or plan changes.
     */
    public function updated(User $user): void
    {
        // Check if affiliate_status changed to approved
        if ($user->isDirty('affiliate_status') && $user->affiliate_status === 'approved') {
            $this->achievementService->checkRoleBasedAchievements($user, 'affiliate_approved');
        }

        // Check if plan changed to VIP
        if ($user->isDirty('plan_id') && $user->plan_id) {
            $plan = $user->currentPlan;
            if ($plan && $plan->type === 'vip') {
                $this->achievementService->checkRoleBasedAchievements($user, 'vip_purchased');
            }
        }
    }

    /**
     * Handle the User "created" event.
     * Could be used for first-time registration achievements in the future.
     */
    public function created(User $user): void
    {
        // Placeholder for registration-based achievements
        // For example: "Welcome" achievement on first registration
    }
}
