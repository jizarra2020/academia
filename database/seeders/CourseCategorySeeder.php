<?php

namespace Database\Seeders;

use App\Models\CourseCategory;
use Illuminate\Database\Seeder;

class CourseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Definir todas las categorías con sus subcategorías
        // Estructura: 'Categoría Principal' => ['slug' => '...', 'subcategories' => [...]]
        $categories = [
            // 1. Desarrollo y Programación
            'Desarrollo y Programación' => [
                'slug' => 'desarrollo-programacion',
                'subcategories' => [
                    'Desarrollo Web' => 'desarrollo-web',
                    'Ciencia de Datos e IA' => 'ciencia-de-datos-ia',
                    'Desarrollo Móvil' => 'desarrollo-movil',
                    'Lenguajes de Programación' => 'lenguajes-de-programacion',
                    'Desarrollo de Videojuegos' => 'desarrollo-de-videojuegos',
                    'DevOps y Cloud Computing' => 'devops-cloud-computing',
                    'Testing y QA' => 'testing-qa',
                ],
            ],

            // 2. Negocios y Emprendimiento
            'Negocios y Emprendimiento' => [
                'slug' => 'negocios-emprendimiento',
                'subcategories' => [
                    'Emprendimiento' => 'emprendimiento',
                    'Gestión de Proyectos' => 'gestion-de-proyectos',
                    'Ventas' => 'ventas',
                    'Finanzas y Contabilidad' => 'finanzas-y-contabilidad',
                    'Recursos Humanos' => 'recursos-humanos',
                    'Gestión y Liderazgo' => 'gestion-y-liderazgo',
                    'E-commerce' => 'e-commerce',
                ],
            ],

            // 3. Marketing Digital
            'Marketing Digital' => [
                'slug' => 'marketing-digital',
                'subcategories' => [
                    'Marketing en Redes Sociales' => 'marketing-redes-sociales',
                    'SEO y SEM' => 'seo-sem',
                    'Marketing de Contenidos' => 'marketing-de-contenidos',
                    'Email Marketing' => 'email-marketing',
                    'Branding y Marca Personal' => 'branding-marca-personal',
                    'Analítica Web' => 'analitica-web',
                ],
            ],

            // 4. Diseño y Creatividad
            'Diseño y Creatividad' => [
                'slug' => 'diseno-creatividad',
                'subcategories' => [
                    'Diseño Gráfico' => 'diseno-grafico',
                    'Diseño Web y UX/UI' => 'diseno-web-ux-ui',
                    'Diseño 3D y Animación' => 'diseno-3d-animacion',
                    'Diseño de Interiores y Arquitectura' => 'diseno-interiores-arquitectura',
                    'Moda y Costura' => 'moda-costura',
                ],
            ],

            // 5. Fotografía y Video
            'Fotografía y Video' => [
                'slug' => 'fotografia-video',
                'subcategories' => [
                    'Fotografía Digital' => 'fotografia-digital',
                    'Edición de Fotos' => 'edicion-de-fotos',
                    'Producción de Video' => 'produccion-de-video',
                    'Edición de Video' => 'edicion-de-video',
                ],
            ],

            // 6. Informática y Software (IT)
            'Informática y Software' => [
                'slug' => 'informatica-software',
                'subcategories' => [
                    'Ciberseguridad' => 'ciberseguridad',
                    'Redes y Sistemas' => 'redes-y-sistemas',
                    'Hardware' => 'hardware',
                    'Herramientas de Oficina' => 'herramientas-de-oficina',
                ],
            ],

            // 7. Desarrollo Personal
            'Desarrollo Personal' => [
                'slug' => 'desarrollo-personal',
                'subcategories' => [
                    'Productividad y Gestión del Tiempo' => 'productividad-gestion-tiempo',
                    'Liderazgo Personal e Inteligencia Emocional' => 'liderazgo-inteligencia-emocional',
                    'Oratoria y Comunicación' => 'oratoria-comunicacion',
                    'Transformación Personal' => 'transformacion-personal',
                    'Espiritualidad y Mindfulness' => 'espiritualidad-mindfulness',
                ],
            ],

            // 8. Idiomas
            'Idiomas' => [
                'slug' => 'idiomas',
                'subcategories' => [
                    'Inglés' => 'ingles',
                    'Español' => 'espanol',
                    'Francés' => 'frances',
                    'Alemán' => 'aleman',
                    'Otros Idiomas' => 'otros-idiomas',
                ],
            ],

            // 9. Salud y Fitness
            'Salud y Fitness' => [
                'slug' => 'salud-fitness',
                'subcategories' => [
                    'Fitness y Gimnasio' => 'fitness-gimnasio',
                    'Yoga y Pilates' => 'yoga-pilates',
                    'Nutrición y Dietética' => 'nutricion-dietetica',
                    'Salud Mental' => 'salud-mental',
                    'Deportes' => 'deportes',
                ],
            ],

            // 10. Música y Artes
            'Música y Artes' => [
                'slug' => 'musica-artes',
                'subcategories' => [
                    'Instrumentos' => 'instrumentos',
                    'Producción Musical' => 'produccion-musical',
                    'Teoría Musical' => 'teoria-musical',
                    'Canto y Técnica Vocal' => 'canto-tecnica-vocal',
                    'Dibujo y Pintura' => 'dibujo-pintura',
                ],
            ],

            // 11. Estilo de Vida y Hobbies
            'Estilo de Vida y Hobbies' => [
                'slug' => 'estilos-de-vida',
                'subcategories' => [
                    'Cocina y Gastronomía' => 'cocina-gastronomia',
                    'Manualidades y DIY' => 'manualidades-diy',
                    'Belleza y Maquillaje' => 'belleza-maquillaje',
                    'Cuidado de Mascotas' => 'cuidado-mascotas',
                    'Juegos y Gaming' => 'juegos-gaming',
                ],
            ],

            // 12. Académico y Enseñanza
            'Académico y Enseñanza' => [
                'slug' => 'academico-ensenanza',
                'subcategories' => [
                    'Matemáticas' => 'matematicas',
                    'Ciencias' => 'ciencias',
                    'Humanidades' => 'humanidades',
                    'Preparación para Exámenes' => 'preparacion-examenes',
                    'Formación para Profesores' => 'formacion-profesores',
                ],
            ],
        ];

        // Iterar sobre cada categoría principal
        foreach ($categories as $mainCategoryName => $categoryData) {
            // Crear la categoría principal
            $mainCategory = CourseCategory::create([
                'name' => $mainCategoryName,
                'slug' => $categoryData['slug'],
                'parent_id' => null,
                'image_path' => null,
            ]);

            // Iterar sobre las subcategorías
            foreach ($categoryData['subcategories'] as $subCategoryName => $subCategorySlug) {
                CourseCategory::create([
                    'name' => $subCategoryName,
                    'slug' => $subCategorySlug,
                    'parent_id' => $mainCategory->id,
                    'image_path' => null,
                ]);
            }
        }
    }
}
