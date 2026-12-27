<?php

namespace App\Observers;

use App\Models\Service;
use App\Services\AchievementService;

class ServiceObserver
{
    protected AchievementService $achievementService;

    public function __construct(AchievementService $achievementService)
    {
        $this->achievementService = $achievementService;
    }

    /**
     * Handle the Service "updated" event.
     * Checks for count-based service achievements when a service becomes public.
     */
    public function updated(Service $service): void
    {
        if ($service->isDirty('status') && $service->status === 'public') {
            $user = $service->user;
            if ($user) {
                $this->achievementService->checkAndAwardAchievements($user, 'count', 'services');
            }
        }
    }

    /**
     * Handle the Service "created" event.
     * Checks for achievements if created directly as public.
     */
    public function created(Service $service): void
    {
        if ($service->status === 'public') {
            $user = $service->user;
            if ($user) {
                $this->achievementService->checkAndAwardAchievements($user, 'count', 'services');
            }
        }
    }
}
