<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Definir todas las categorías con sus subcategorías
        // Estructura: 'Categoría Principal' => ['Subcategoría' => 'slug-subcategoria', ...]
        $categories = [
            // 1. Streaming y Entretenimiento
            'Streaming y Entretenimiento' => [
                'slug' => 'streaming-entretenimiento',
                'subcategories' => [
                    'Video (Cine y Series)' => 'video-cine-series',
                    'Música y Podcast' => 'musica-podcast',
                    'Gaming' => 'gaming',
                    'Anime' => 'anime',
                    'Deportes' => 'deportes',
                ],
            ],

            // 2. Licencias y Software
            'Licencias y Software' => [
                'slug' => 'licencias-software',
                'subcategories' => [
                    'Diseño y Creatividad' => 'diseno-creatividad',
                    'Inteligencia Artificial (IA)' => 'inteligencia-artificial',
                    'Ofimática y Productividad' => 'ofimatica-productividad',
                    'Seguridad y Utilidades' => 'seguridad-utilidades',
                    'Educación e Idiomas' => 'educacion-idiomas',
                ],
            ],

            // 3. Servicios Profesionales (Agencia)
            'Servicios Profesionales' => [
                'slug' => 'servicios-profesionales',
                'subcategories' => [
                    'Desarrollo Web' => 'desarrollo-web',
                    'Diseño Gráfico' => 'diseno-grafico',
                    'Marketing Digital' => 'marketing-digital',
                ],
            ],

            // 4. Ofertas y Combos
            'Ofertas y Combos' => [
                'slug' => 'ofertas-combos',
                'subcategories' => [
                    'Packs de Streaming' => 'packs-streaming',
                    'Kits para Emprendedores' => 'kits-emprendedores',
                    'Flash Sale / Ofertas del Mes' => 'flash-sale',
                ],
            ],
        ];

        // Iterar sobre cada categoría principal
        foreach ($categories as $mainCategoryName => $categoryData) {
            // Crear la categoría principal
            $mainCategory = ServiceCategory::create([
                'name' => $mainCategoryName,
                'slug' => $categoryData['slug'],
                'parent_id' => null,
                'image_path' => null,
            ]);

            // Iterar sobre las subcategorías
            foreach ($categoryData['subcategories'] as $subCategoryName => $subCategorySlug) {
                ServiceCategory::create([
                    'name' => $subCategoryName,
                    'slug' => $subCategorySlug,
                    'parent_id' => $mainCategory->id,
                    'image_path' => null,
                ]);
            }
        }
    }
}
