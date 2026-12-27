<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AchievementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $achievements = [
            // ========================================
            // LOGROS DE TIEMPO (ANTIGÜEDAD)
            // ========================================
            [
                'name' => 'Miembro Registrado',
                'description' => 'Se convirtió en miembro registrado',
                'icon' => '🫡',
                'color' => 'gold',
                'trigger_type' => 'time',
                'trigger_event' => 'days',
                'trigger_value' => '1',
                'xp' => 10,
            ],
            [
                'name' => 'Miembro de la Semana',
                'description' => 'Ha sido miembro durante una semana',
                'icon' => '📅',
                'color' => 'blue',
                'trigger_type' => 'time',
                'trigger_event' => 'days',
                'trigger_value' => '7',
                'xp' => 25,
            ],
            [
                'name' => 'Miembro del Mes',
                'description' => 'Ha sido miembro durante un mes',
                'icon' => '🗓️',
                'color' => 'silver',
                'trigger_type' => 'time',
                'trigger_event' => 'days',
                'trigger_value' => '30',
                'xp' => 50,
            ],
            [
                'name' => 'Veterano',
                'description' => 'Ha sido miembro durante 6 meses',
                'icon' => '🎖️',
                'color' => 'bronze',
                'trigger_type' => 'time',
                'trigger_event' => 'days',
                'trigger_value' => '180',
                'xp' => 150,
            ],
            [
                'name' => 'Elite Member',
                'description' => 'Ha sido miembro durante un año',
                'icon' => '👑',
                'color' => 'gold',
                'trigger_type' => 'time',
                'trigger_event' => 'days',
                'trigger_value' => '365',
                'xp' => 500,
            ],

            // ========================================
            // LOGROS DE CURSOS
            // ========================================
            [
                'name' => 'Primer Curso',
                'description' => 'Completó su primer curso',
                'icon' => '🎓',
                'color' => 'green',
                'trigger_type' => 'count',
                'trigger_event' => 'courses_completed',
                'trigger_value' => '1',
                'xp' => 100,
            ],
            [
                'name' => 'Estudiante Dedicado',
                'description' => 'Completó 5 cursos',
                'icon' => '📚',
                'color' => 'blue',
                'trigger_type' => 'count',
                'trigger_event' => 'courses_completed',
                'trigger_value' => '5',
                'xp' => 250,
            ],
            [
                'name' => 'Maestro del Conocimiento',
                'description' => 'Completó 10 cursos',
                'icon' => '🏆',
                'color' => 'gold',
                'trigger_type' => 'count',
                'trigger_event' => 'courses_completed',
                'trigger_value' => '10',
                'xp' => 500,
            ],
            [
                'name' => 'Leyenda Académica',
                'description' => 'Completó 25 cursos',
                'icon' => '🌟',
                'color' => 'platinum',
                'trigger_type' => 'count',
                'trigger_event' => 'courses_completed',
                'trigger_value' => '25',
                'xp' => 1000,
            ],

            // ========================================
            // LOGROS DE COMPRAS
            // ========================================
            [
                'name' => 'Primera Compra',
                'description' => 'Realizó su primera compra en la plataforma',
                'icon' => '🛒',
                'color' => 'green',
                'trigger_type' => 'count',
                'trigger_event' => 'purchases',
                'trigger_value' => '1',
                'xp' => 50,
            ],
            [
                'name' => 'Comprador Frecuente',
                'description' => 'Realizó 10 compras',
                'icon' => '💳',
                'color' => 'blue',
                'trigger_type' => 'count',
                'trigger_event' => 'purchases',
                'trigger_value' => '10',
                'xp' => 200,
            ],
            [
                'name' => 'VIP Shopper',
                'description' => 'Realizó 25 compras',
                'icon' => '💎',
                'color' => 'purple',
                'trigger_type' => 'count',
                'trigger_event' => 'purchases',
                'trigger_value' => '25',
                'xp' => 500,
            ],

            // ========================================
            // LOGROS SOCIALES
            // ========================================
            [
                'name' => 'Primera Reseña',
                'description' => 'Escribió su primera reseña',
                'icon' => '✍️',
                'color' => 'orange',
                'trigger_type' => 'count',
                'trigger_event' => 'reviews',
                'trigger_value' => '1',
                'xp' => 25,
            ],
            [
                'name' => 'Crítico Experto',
                'description' => 'Escribió 10 reseñas',
                'icon' => '📝',
                'color' => 'teal',
                'trigger_type' => 'count',
                'trigger_event' => 'reviews',
                'trigger_value' => '10',
                'xp' => 150,
            ],
            [
                'name' => 'Influencer',
                'description' => 'Refirió a 5 usuarios a la plataforma',
                'icon' => '🔗',
                'color' => 'pink',
                'trigger_type' => 'count',
                'trigger_event' => 'referrals',
                'trigger_value' => '5',
                'xp' => 300,
            ],

            // ========================================
            // LOGROS DE CREADOR (INSTRUCTORES/PARTNERS)
            // ========================================
            [
                'name' => 'Primer Curso Publicado',
                'description' => 'Publicó su primer curso como instructor',
                'icon' => '🎯',
                'color' => 'red',
                'trigger_type' => 'count',
                'trigger_event' => 'courses_published',
                'trigger_value' => '1',
                'xp' => 200,
            ],
            [
                'name' => 'Instructor Popular',
                'description' => 'Sus cursos tienen 100 estudiantes inscritos',
                'icon' => '🔥',
                'color' => 'orange',
                'trigger_type' => 'count',
                'trigger_event' => 'total_students',
                'trigger_value' => '100',
                'xp' => 500,
            ],
            [
                'name' => 'Superstar',
                'description' => 'Sus cursos tienen 1000 estudiantes inscritos',
                'icon' => '⭐',
                'color' => 'gold',
                'trigger_type' => 'count',
                'trigger_event' => 'total_students',
                'trigger_value' => '1000',
                'xp' => 2000,
            ],

            // ========================================
            // LOGROS ESPECIALES / MANUALES
            // ========================================
            [
                'name' => 'Early Adopter',
                'description' => 'Se unió durante el lanzamiento de la plataforma',
                'icon' => '🚀',
                'color' => 'cyan',
                'trigger_type' => 'manual',
                'trigger_event' => null,
                'trigger_value' => null,
                'xp' => 100,
            ],
            [
                'name' => 'Beta Tester',
                'description' => 'Participó en las pruebas beta',
                'icon' => '🧪',
                'color' => 'lime',
                'trigger_type' => 'manual',
                'trigger_event' => null,
                'trigger_value' => null,
                'xp' => 150,
            ],
            [
                'name' => 'Contribuidor',
                'description' => 'Contribuyó al desarrollo de la comunidad',
                'icon' => '🤝',
                'color' => 'indigo',
                'trigger_type' => 'manual',
                'trigger_event' => null,
                'trigger_value' => null,
                'xp' => 250,
            ],
        ];

        // Insertar todos los logros
        foreach ($achievements as $achievement) {
            DB::table('achievements')->insert(array_merge($achievement, [
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }
}
