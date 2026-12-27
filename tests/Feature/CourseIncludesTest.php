<?php

declare(strict_types=1);

use App\Livewire\CourseDetails;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\User;
use Livewire\Livewire;

function createPublishedCourseWithManualIncludes(User $partner, string $slug = 'curso-includes-manuales'): Course
{
    $category = CourseCategory::firstOrCreate(
        ['slug' => 'cursos-includes-test'],
        ['name' => 'Cursos Includes Test']
    );

    return Course::create([
        'user_id' => $partner->id,
        'category_id' => $category->id,
        'title' => 'Curso Includes '.strtoupper($slug),
        'slug' => $slug,
        'description' => 'Curso de prueba para verificar includes manuales.',
        'status' => 'published',
        'price' => 99,
        'includes' => [
            'Acceso a plantillas premium',
            'Grupo privado de soporte',
        ],
    ]);
}

it('muestra los includes manuales agregados desde el editor en la ficha publica', function () {
    $partner = User::factory()->create();
    $course = createPublishedCourseWithManualIncludes($partner);

    Livewire::test(CourseDetails::class, ['slug' => $course->slug])
        ->assertSee('Acceso a plantillas premium')
        ->assertSee('Grupo privado de soporte');
});
