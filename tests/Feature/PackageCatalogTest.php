<?php

use App\Models\CourseCategory;
use App\Models\CoursePackage;

test('muestra el catalogo de paquetes', function () {
    $category = CourseCategory::query()->create([
        'name' => 'Marketing',
        'slug' => 'marketing',
        'parent_id' => null,
        'image_path' => null,
    ]);

    $package = CoursePackage::factory()
        ->published()
        ->create([
            'title' => 'Pack Marketing',
            'slug' => CoursePackage::generateSlug('Pack Marketing'),
            'category_id' => $category->id,
        ]);

    $response = $this->get(route('packages.index'));

    $response->assertStatus(200);
    $response->assertSee($package->title);
    $response->assertSee('Paquetes');
    $response->assertSee(route('packages.index'));
});
