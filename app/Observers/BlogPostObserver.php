<?php

namespace App\Observers;

use App\Models\BlogPost;
use App\Services\AchievementService;

class BlogPostObserver
{
    protected AchievementService $achievementService;

    public function __construct(AchievementService $achievementService)
    {
        $this->achievementService = $achievementService;
    }

    /**
     * Handle the BlogPost "updated" event.
     * Checks for count-based blog achievements when a post is published.
     */
    public function updated(BlogPost $blogPost): void
    {
        if ($blogPost->isDirty('status') && $blogPost->status === 'published') {
            $user = $blogPost->user;
            if ($user) {
                $this->achievementService->checkAndAwardAchievements($user, 'count', 'blogs');
            }
        }
    }

    /**
     * Handle the BlogPost "created" event.
     * Checks for achievements if created directly as published.
     */
    public function created(BlogPost $blogPost): void
    {
        if ($blogPost->status === 'published') {
            $user = $blogPost->user;
            if ($user) {
                $this->achievementService->checkAndAwardAchievements($user, 'count', 'blogs');
            }
        }
    }
}
