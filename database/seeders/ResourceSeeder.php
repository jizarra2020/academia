<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ResourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resource Types
        $types = [
            ['name' => 'Aplicación o programa', 'slug' => 'app'],
            ['name' => 'Códigos o plantillas', 'slug' => 'code'],
            ['name' => 'Libros', 'slug' => 'book'],
            ['name' => 'Cursos', 'slug' => 'course'],
        ];

        foreach ($types as $type) {
            DB::table('resource_types')->updateOrInsert(
                ['slug' => $type['slug']],
                ['name' => $type['name'], 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Resource Categories
        $categories = [
            'Plugins WordPress',
            'Temas WordPress',
            'Scripts PHP',
            'HTML / CSS',
            'Diseño Gráfico',
            'Marketing',
            'Negocios',
        ];

        foreach ($categories as $category) {
            DB::table('resource_categories')->updateOrInsert(
                ['slug' => Str::slug($category)],
                ['name' => $category, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Resource Usages
        $usages = [
            'Multimedia',
            'Negocios',
            'Educación',
            'Blogs',
            'E-commerce',
            'Desarrollo Web',
        ];

        foreach ($usages as $usage) {
            DB::table('resource_usages')->updateOrInsert(
                ['name' => $usage],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        // Resource Licenses
        $licenses = [
            'GPL v2/v3',
            'MIT',
            'Apache License',
            'Creative Commons',
            'Propietaria',
        ];

        foreach ($licenses as $license) {
            DB::table('resource_licenses')->updateOrInsert(
                ['name' => $license],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
