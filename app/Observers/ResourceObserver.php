<?php

namespace App\Observers;

use App\Models\Resource;
use App\Services\AchievementService;

class ResourceObserver
{
    protected AchievementService $achievementService;

    public function __construct(AchievementService $achievementService)
    {
        $this->achievementService = $achievementService;
    }

    /**
     * Handle the Resource "updated" event.
     * Checks for count-based resource achievements when a resource becomes active.
     */
    public function updated(Resource $resource): void
    {
        if ($resource->isDirty('status') && $resource->status === 'active') {
            $user = $resource->user;
            if ($user) {
                $this->achievementService->checkAndAwardAchievements($user, 'count', 'resources');
            }
        }
    }

    /**
     * Handle the Resource "created" event.
     * Checks for achievements if created directly as active.
     */
    public function created(Resource $resource): void
    {
        if ($resource->status === 'active') {
            $user = $resource->user;
            if ($user) {
                $this->achievementService->checkAndAwardAchievements($user, 'count', 'resources');
            }
        }
    }
}
