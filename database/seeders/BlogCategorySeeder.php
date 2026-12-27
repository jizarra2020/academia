<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Definir todas las categorías con sus subcategorías
        $categories = [
            // 1. Tecnología y Gadgets
            'Tecnología y Gadgets' => [
                'Hardware y Reseñas' => [
                    'Smartphones y Tablets',
                    'Laptops y Ordenadores',
                    'Accesorios y Periféricos',
                    'Componentes de PC',
                ],
                'Software y Aplicaciones' => [
                    'Apps de Productividad',
                    'Herramientas de Diseño',
                    'Sistemas Operativos',
                    'Seguridad y Privacidad',
                ],
                'Innovación y Futuro' => [
                    'Inteligencia Artificial',
                    'Criptomonedas y Blockchain',
                    'Realidad Virtual y Aumentada',
                ],
                'Gaming' => [
                    'Noticias de Videojuegos',
                    'Consolas',
                    'PC Gaming',
                    'Guías y Trucos',
                ],
            ],

            // 2. Viajes y Turismo
            'Viajes y Turismo' => [
                'Destinos' => [
                    'Europa',
                    'América Latina',
                    'Asia',
                    'Escapadas Locales',
                ],
                'Tipos de Viaje' => [
                    'Viajes de Lujo',
                    'Mochileros y Bajo Presupuesto',
                    'Viajes en Solitario',
                    'Turismo Sostenible',
                ],
                'Planificación' => [
                    'Consejos de Ahorro',
                    'Visados y Documentación',
                    'Seguros de Viaje',
                    'Equipaje y Maletas',
                ],
                'Nómada Digital' => [
                    'Trabajar Remoto',
                    'Mejores Cafés con WiFi',
                    'Espacios de Coworking',
                ],
            ],

            // 3. Salud y Fitness
            'Salud y Fitness' => [
                'Entrenamiento y Ejercicio' => [
                    'Rutinas de Gimnasio',
                    'Yoga y Pilates',
                    'Cardio y Running',
                    'Calistenia',
                ],
                'Nutrición' => [
                    'Recetas Saludables',
                    'Suplementación',
                    'Dietas',
                    'Hidratación',
                ],
                'Salud Mental' => [
                    'Meditación y Mindfulness',
                    'Manejo del Estrés',
                    'Sueño y Descanso',
                ],
                'Estilo de Vida Saludable' => [
                    'Hábitos Matutinos',
                    'Prevención de Lesiones',
                ],
            ],

            // 4. Finanzas Personales y Negocios
            'Finanzas Personales y Negocios' => [
                'Ahorro y Presupuesto' => [
                    'Control de Gastos',
                    'Métodos de Ahorro',
                    'Salir de Deudas',
                ],
                'Inversiones' => [
                    'Bolsa de Valores',
                    'Bienes Raíces',
                    'Criptoactivos',
                    'Fondos Indexados',
                ],
                'Emprendimiento' => [
                    'Ideas de Negocio',
                    'Marketing Digital',
                    'Startups',
                    'Productividad Empresarial',
                ],
                'Generar Ingresos' => [
                    'Ingresos Pasivos',
                    'Freelance',
                    'Side Hustles',
                ],
            ],

            // 5. Cocina y Gastronomía
            'Cocina y Gastronomía' => [
                'Recetas por Tipo' => [
                    'Desayunos y Brunch',
                    'Almuerzos Rápidos',
                    'Cenas Elegantes',
                    'Postres y Repostería',
                ],
                'Dietas Especiales' => [
                    'Vegano y Vegetariano',
                    'Sin Gluten',
                    'Bajo en Calorías',
                ],
                'Técnicas y Consejos' => [
                    'Trucos de Cocina',
                    'Conservación de Alimentos',
                    'Uso de Utensilios',
                ],
                'Bebidas' => [
                    'Cócteles y Vinos',
                    'Café y Té',
                    'Batidos y Smoothies',
                ],
            ],

            // 6. Moda y Belleza
            'Moda y Belleza' => [
                'Moda' => [
                    'Tendencias de Temporada',
                    'Armario Cápsula',
                    'Accesorios y Joyería',
                    'Street Style',
                ],
                'Cuidado de la Piel' => [
                    'Rutinas Faciales',
                    'Reseñas de Productos',
                    'Protección Solar',
                    'Dermatología Básica',
                ],
                'Maquillaje' => [
                    'Tutoriales de Maquillaje',
                    'Favoritos del Mes',
                    'Maquillaje para Eventos',
                ],
                'Cabello' => [
                    'Cortes y Peinados',
                    'Tratamientos Capilares',
                    'Tintes y Coloración',
                ],
            ],

            // 7. Desarrollo Personal y Productividad
            'Desarrollo Personal y Productividad' => [
                'Organización' => [
                    'Gestión del Tiempo',
                    'Bullet Journaling',
                    'Minimalismo',
                    'Espacios de Trabajo',
                ],
                'Crecimiento Personal' => [
                    'Inteligencia Emocional',
                    'Liderazgo',
                    'Oratoria y Comunicación',
                    'Motivación',
                ],
                'Libros y Recursos' => [
                    'Reseñas de Libros',
                    'Cursos Recomendados',
                    'Podcasts',
                ],
            ],
        ];

        // Iterar sobre cada categoría principal (nicho)
        foreach ($categories as $mainCategoryName => $subCategories) {
            // Crear la categoría principal (nicho)
            $mainCategory = BlogCategory::create([
                'name' => $mainCategoryName,
                'slug' => Str::slug($mainCategoryName),
                'parent_id' => null,
                'image_path' => null,
            ]);

            // Iterar sobre las subcategorías de primer nivel
            foreach ($subCategories as $subCategoryName => $childCategories) {
                // Crear subcategoría de primer nivel
                $subCategory = BlogCategory::create([
                    'name' => $subCategoryName,
                    'slug' => Str::slug($mainCategoryName.'-'.$subCategoryName),
                    'parent_id' => $mainCategory->id,
                    'image_path' => null,
                ]);

                // Iterar sobre las subcategorías de segundo nivel
                foreach ($childCategories as $childCategoryName) {
                    BlogCategory::create([
                        'name' => $childCategoryName,
                        'slug' => Str::slug($subCategoryName.'-'.$childCategoryName),
                        'parent_id' => $subCategory->id,
                        'image_path' => null,
                    ]);
                }
            }
        }
    }
}
