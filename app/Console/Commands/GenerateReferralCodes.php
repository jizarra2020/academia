<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class GenerateReferralCodes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:generate-referral-codes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Genera códigos de referido únicos para usuarios que no tengan uno';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::whereNull('referral_code')->get();

        if ($users->isEmpty()) {
            $this->info('Todos los usuarios ya tienen código de referido.');

            return 0;
        }

        $this->info("Generando códigos para {$users->count()} usuarios...");

        $bar = $this->output->createProgressBar($users->count());
        $bar->start();

        foreach ($users as $user) {
            $user->update([
                'referral_code' => User::generateUniqueReferralCode(),
            ]);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('¡Códigos de referido generados exitosamente!');

        return 0;
    }
}
