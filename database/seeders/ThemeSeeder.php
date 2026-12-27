<?php

namespace Database\Seeders;

use App\Models\Theme;
use App\Services\ThemeService;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $themes = [
            [
                'slug' => 'academy-classic',
                'name' => 'Academia Clásica',
                'description' => 'Apariencia original de la academia con acentos dorados distintivos y fondo ultra oscuro.',
                'settings' => ThemeService::CLASSIC_PRESET,
                'default_settings' => ThemeService::CLASSIC_PRESET,
                'is_active' => true,
            ],
            [
                'slug' => 'academy-modern',
                'name' => 'Academia Moderna',
                'description' => 'Diseño digital moderno con paleta azul tecnológica e índigo de alto impacto.',
                'settings' => ThemeService::MODERN_PRESET,
                'default_settings' => ThemeService::MODERN_PRESET,
                'is_active' => false,
            ],
            [
                'slug' => 'academy-dark',
                'name' => 'Academia Oscura',
                'description' => 'Modo oscuro profundo estilo Obsidian con acentos carmesí y máxima legibilidad.',
                'settings' => ThemeService::DARK_PRESET,
                'default_settings' => ThemeService::DARK_PRESET,
                'is_active' => false,
            ],
            [
                'slug' => 'academy-elegant',
                'name' => 'Academia Elegante',
                'description' => 'Estilo premium y refinado con tonalidades esmeralda y toques champagne.',
                'settings' => ThemeService::ELEGANT_PRESET,
                'default_settings' => ThemeService::ELEGANT_PRESET,
                'is_active' => false,
            ],
        ];

        foreach ($themes as $themeData) {
            Theme::updateOrCreate(
                ['slug' => $themeData['slug']],
                $themeData
            );
        }

        ThemeService::clearCache();
    }
}
