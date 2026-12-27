<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\BlogPost;
use App\Models\Resource;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class AchievementService
{
    /**
     * Check and award achievements for a user based on a trigger type
     */
    public function checkAndAwardAchievements(User $user, string $triggerType, ?string $triggerEvent = null): array
    {
        $awarded = [];
        $query = Achievement::where('trigger_type', $triggerType);
        if ($triggerEvent) {
            $query->where('trigger_event', $triggerEvent);
        }
        $achievements = $query->get();
        foreach ($achievements as $achievement) {
            if ($this->userQualifiesForAchievement($user, $achievement)) {
                if ($this->awardAchievement($user, $achievement)) {
                    $awarded[] = $achievement;
                }
            }
        }

        return $awarded;
    }

    /**
     * Award a specific achievement to a user (if not already awarded)
     */
    public function awardAchievement(User $user, Achievement $achievement): bool
    {
        if ($user->achievements()->where('achievement_id', $achievement->id)->exists()) {
            return false;
        }
        $user->achievements()->attach($achievement->id, [
            'awarded_at' => now(),
        ]);
        Log::info('Achievement awarded', [
            'user_id' => $user->id,
            'achievement_id' => $achievement->id,
            'achievement_name' => $achievement->name,
        ]);

        return true;
    }

    /**
     * Check if user qualifies for a specific achievement
     */
    public function userQualifiesForAchievement(User $user, Achievement $achievement): bool
    {
        return match ($achievement->trigger_type) {
            'manual' => false,
            'role' => $this->checkRoleQualification($user, $achievement),
            'count' => $this->checkCountQualification($user, $achievement),
            'amount' => $this->checkAmountQualification($user, $achievement),
            'time' => $this->checkTimeQualification($user, $achievement),
            default => false,
        };
    }

    /**
     * Check role-based achievement qualification
     */
    protected function checkRoleQualification(User $user, Achievement $achievement): bool
    {
        $event = $achievement->trigger_event;

        return match ($event) {
            'affiliate_approved' => $user->affiliate_status === 'approved',
            'instructor_approved' => $user->hasRole('instructor') || $user->hasRole('partner'),
            'vip_purchased' => $user->currentPlan && $user->currentPlan->type === 'vip',
            default => false,
        };
    }

    /**
     * Check count-based achievement qualification
     */
    protected function checkCountQualification(User $user, Achievement $achievement): bool
    {
        $event = $achievement->trigger_event;
        $requiredValue = (int) $achievement->trigger_value;
        $count = match ($event) {
            'blogs' => BlogPost::where('user_id', $user->id)
                ->where('status', 'published')
                ->count(),
            'resources' => Resource::where('user_id', $user->id)
                ->where('status', 'active')
                ->count(),
            'services' => Service::where('user_id', $user->id)
                ->where('status', 'public')
                ->count(),
            'sales_count' => Transaction::where('seller_id', $user->id)
                ->where('status', 'completed')
                ->count(),
            default => 0,
        };

        return $count >= $requiredValue;
    }

    /**
     * Check amount-based achievement qualification (total sales amount)
     */
    protected function checkAmountQualification(User $user, Achievement $achievement): bool
    {
        $requiredAmount = (float) $achievement->trigger_value;
        $totalSales = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->sum('seller_earnings');

        return $totalSales >= $requiredAmount;
    }

    /**
     * Check time-based achievement qualification (account age)
     */
    protected function checkTimeQualification(User $user, Achievement $achievement): bool
    {
        $requiredValue = (int) $achievement->trigger_value;
        $timeUnit = $achievement->trigger_event;
        $registeredAt = $user->created_at;
        $now = now();
        $elapsed = match ($timeUnit) {
            'days' => $registeredAt->diffInDays($now),
            'months' => $registeredAt->diffInMonths($now),
            'years' => $registeredAt->diffInYears($now),
            default => 0,
        };

        return $elapsed >= $requiredValue;
    }

    /**
     * Check all count-based achievements for a user
     */
    public function checkCountBasedAchievements(User $user): array
    {
        return $this->checkAndAwardAchievements($user, 'count');
    }

    /**
     * Check all amount-based achievements for a user
     */
    public function checkAmountBasedAchievements(User $user): array
    {
        return $this->checkAndAwardAchievements($user, 'amount');
    }

    /**
     * Check all time-based achievements for a user
     */
    public function checkTimeBasedAchievements(User $user): array
    {
        return $this->checkAndAwardAchievements($user, 'time');
    }

    /**
     * Check role-based achievements for a specific event
     */
    public function checkRoleBasedAchievements(User $user, string $event): array
    {
        return $this->checkAndAwardAchievements($user, 'role', $event);
    }

    /**
     * Manually award an achievement to a user (admin function)
     */
    public function manuallyAward(User $user, Achievement $achievement): bool
    {
        return $this->awardAchievement($user, $achievement);
    }

    /**
     * Check all time-based achievements for all users (scheduled task)
     */
    public function checkAllUsersTimeAchievements(): array
    {
        $results = [];
        $timeAchievements = Achievement::where('trigger_type', 'time')->get();
        if ($timeAchievements->isEmpty()) {
            return $results;
        }
        User::chunk(100, function ($users) use ($timeAchievements, &$results) {
            foreach ($users as $user) {
                foreach ($timeAchievements as $achievement) {
                    if ($this->userQualifiesForAchievement($user, $achievement)) {
                        if ($this->awardAchievement($user, $achievement)) {
                            $results[] = [
                                'user_id' => $user->id,
                                'user_name' => $user->name,
                                'achievement' => $achievement->name,
                            ];
                        }
                    }
                }
            }
        });

        return $results;
    }
}
