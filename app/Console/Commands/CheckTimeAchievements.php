<?php

namespace App\Console\Commands;

use App\Services\AchievementService;
use Illuminate\Console\Command;

class CheckTimeAchievements extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'achievements:check-time';

    /**
     * The console command description.
     */
    protected $description = 'Check and award time-based achievements (registration anniversaries) to all users';

    /**
     * Execute the console command.
     */
    public function handle(AchievementService $achievementService): int
    {
        $this->info('Checking time-based achievements for all users...');
        $results = $achievementService->checkAllUsersTimeAchievements();
        if (empty($results)) {
            $this->info('No new achievements awarded.');
        } else {
            $this->info(count($results).' achievements awarded:');
            foreach ($results as $result) {
                $this->line("  - {$result['user_name']} (ID: {$result['user_id']}): {$result['achievement']}");
            }
        }

        return Command::SUCCESS;
    }
}
