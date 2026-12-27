<?php

declare(strict_types=1);

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CoursePackage;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createClosableCourse(User $instructor): Course
{
    $category = CourseCategory::create([
        'name' => 'Cursos Cerrables',
        'slug' => 'cursos-cerrables',
    ]);

    return Course::create([
        'user_id' => $instructor->id,
        'category_id' => $category->id,
        'title' => 'Curso Cerrable',
        'slug' => 'curso-cerrable',
        'description' => 'Curso usado para verificar el cierre.',
        'status' => 'published',
        'price' => 99,
    ]);
}

beforeEach(function () {
    $this->seed(RoleSeeder::class);
});

it('permite al instructor cerrar un curso publicado', function () {
    $instructor = User::factory()->create();
    $instructor->assignRole('partner');
    $course = createClosableCourse($instructor);

    $response = $this->actingAs($instructor)->putJson(route('partner.courses.update', $course->slug), [
        'title' => $course->title,
        'category_id' => $course->category_id,
        'status' => 'closed',
    ]);

    $response->assertSuccessful()->assertJsonPath('success', true);

    expect($course->fresh()->status)->toBe('closed');
});

it('oculta un curso cerrado a visitantes y usuarios no inscritos', function () {
    $instructor = User::factory()->create();
    $course = createClosableCourse($instructor);
    $course->update(['status' => 'closed']);

    $this->get(route('courses.show', $course->slug))->assertNotFound();

    $unrelatedUser = User::factory()->create();

    $this->actingAs($unrelatedUser)
        ->get(route('courses.show', $course->slug))
        ->assertNotFound();

    $this->actingAs($unrelatedUser)
        ->get(route('courses.learn', $course->slug))
        ->assertNotFound();
});

it('mantiene el acceso al curso cerrado para inscritos, instructor y administradores', function () {
    $instructor = User::factory()->create();
    $course = createClosableCourse($instructor);
    $course->update(['status' => 'closed']);

    $student = User::factory()->create();
    $course->enrolledStudents()->attach($student->id, ['enrolled_at' => now()]);

    $admin = User::factory()->create();
    $admin->assignRole('super-admin');

    foreach ([$student, $instructor, $admin] as $authorizedUser) {
        $this->actingAs($authorizedUser)
            ->get(route('courses.show', $course->slug))
            ->assertSuccessful();

        $this->actingAs($authorizedUser)
            ->get(route('courses.learn', $course->slug))
            ->assertSuccessful();
    }
});

it('muestra la accion para cerrar el curso en el editor', function () {
    $instructor = User::factory()->create();
    $instructor->assignRole('partner');
    $course = createClosableCourse($instructor);

    $this->actingAs($instructor)
        ->get(route('partner.courses.edit', $course->slug))
        ->assertSuccessful()
        ->assertSee('Cerrar el Curso')
        ->assertSee("changeStatus('closed')", false);
});

it('no muestra cursos cerrados dentro de paquetes publicos', function () {
    $instructor = User::factory()->create();
    $publishedCourse = createClosableCourse($instructor);
    $closedCourse = Course::create([
        'user_id' => $instructor->id,
        'category_id' => $publishedCourse->category_id,
        'title' => 'Curso Cerrado del Paquete',
        'slug' => 'curso-cerrado-del-paquete',
        'status' => 'closed',
        'price' => 49,
    ]);

    $package = CoursePackage::factory()->published()->create([
        'user_id' => $instructor->id,
        'title' => 'Paquete Público',
        'slug' => 'paquete-publico',
    ]);
    $package->courses()->attach([$publishedCourse->id, $closedCourse->id]);

    $this->get(route('packages.show', $package->slug))
        ->assertSuccessful()
        ->assertSee($publishedCourse->title)
        ->assertDontSee($closedCourse->title);
});
