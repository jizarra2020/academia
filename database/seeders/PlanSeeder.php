<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Plan Gratuito (Default)
        Plan::firstOrCreate(
            ['slug' => 'free-plan'],
            [
                'name' => 'Plan Gratuito (Default)',
                'description' => 'Plan inicial para todos los usuarios.',
                'type' => 'subscription',
                'price' => 0.00,
                'billing_cycle' => 'lifetime',
                'features' => [
                    'Acceso Limitado',
                    'Sin soporte prioritario',
                ],
                // Estructura esperada para usuarios
                'metadata' => [
                    'download_limit' => 5,
                    'prompt_view_limit' => 5,
                    'access_vip' => false,
                ],
                'is_active' => true,
            ]
        );

        // 2. Plan Pro (Suscripción Ejemplo)
        Plan::firstOrCreate(
            ['slug' => 'pro-monthly'],
            [
                'name' => 'Plan Pro',
                'description' => 'Acceso total a recursos.',
                'type' => 'subscription',
                'price' => 29.99,
                'billing_cycle' => 'monthly',
                'features' => [
                    'Acceso Ilimitado',
                    'Soporte Prioritario',
                    'Cursos VIP',
                ],
                'metadata' => [
                    'download_limit' => 100, // Alto o -1 para ilimitado
                    'prompt_view_limit' => 100,
                    'access_vip' => true,
                ],
                'is_active' => true,
            ]
        );

        // 3. Instructor Master (Ejemplo)
        Plan::firstOrCreate(
            ['slug' => 'instructor-master'],
            [
                'name' => 'Instructor Master',
                'description' => 'Para instructores avanzados.',
                'type' => 'instructor',
                'price' => 49.99,
                'billing_cycle' => 'monthly',
                'features' => ['Insignia Verificado', 'Soporte VIP'],
                'metadata' => [
                    'commission_percent' => 80,
                    'max_courses' => -1, // Ilimitado
                ],
                'is_active' => true,
            ]
        );
    }
}
