<?php

declare(strict_types=1);

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createCourseForPartner(User $user): Course
{
    $category = CourseCategory::create([
        'name' => 'Cursos de Prueba',
        'slug' => 'cursos-de-prueba',
    ]);

    return Course::create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'title' => 'Curso Demo',
        'slug' => 'curso-demo',
        'description' => 'Curso inicial',
        'status' => 'draft',
        'price' => 0,
    ]);
}

it('permite personalizar la url del curso antes de publicar', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $course = createCourseForPartner($user);

    $response = $this->actingAs($user)->putJson(route('partner.courses.update', $course->slug), [
        'title' => 'Curso Demo',
        'slug' => 'Mi Curso IA 2026',
        'category_id' => $course->category_id,
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('success', true)
        ->assertJsonPath('course.slug', 'mi-curso-ia-2026')
        ->assertJsonPath('edit_url', route('partner.courses.edit', 'mi-curso-ia-2026'));

    expect($course->fresh()->slug)->toBe('mi-curso-ia-2026')
        ->and($course->fresh()->slug_locked_at)->toBeNull();
});

it('valida en vivo si la url personalizada del curso esta disponible', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $course = createCourseForPartner($user);

    Course::create([
        'user_id' => $user->id,
        'category_id' => $course->category_id,
        'title' => 'Otro Curso',
        'slug' => 'url-ocupada-curso',
        'description' => 'Otro curso',
        'status' => 'draft',
        'price' => 0,
    ]);

    $occupiedResponse = $this->actingAs($user)->getJson(route('partner.courses.check-slug', $course->slug).'?slug=URL ocupada curso');

    $occupiedResponse->assertSuccessful()
        ->assertJsonPath('available', false)
        ->assertJsonPath('slug', 'url-ocupada-curso')
        ->assertJsonPath('message', 'URL ya en uso');

    $availableResponse = $this->actingAs($user)->getJson(route('partner.courses.check-slug', $course->slug).'?slug=mi-curso-libre');

    $availableResponse->assertSuccessful()
        ->assertJsonPath('available', true)
        ->assertJsonPath('slug', 'mi-curso-libre')
        ->assertJsonPath('message', 'URL disponible');
});

it('mantiene bloqueada la url del curso despues de la primera publicacion', function () {
    $user = User::factory()->create([
        'auto_publish' => true,
    ]);
    $user->assignRole('partner');

    $course = createCourseForPartner($user);

    $publishResponse = $this->actingAs($user)->putJson(route('partner.courses.update', $course->slug), [
        'title' => 'Curso Demo',
        'slug' => 'curso-seo-definitivo',
        'category_id' => $course->category_id,
        'publish_now' => '1',
    ]);

    $publishResponse->assertSuccessful()
        ->assertJsonPath('course.slug', 'curso-seo-definitivo');

    $course->refresh();

    expect($course->slug)->toBe('curso-seo-definitivo')
        ->and($course->status)->toBe('published')
        ->and($course->slug_locked_at)->not->toBeNull();

    $updateResponse = $this->actingAs($user)->putJson(route('partner.courses.update', $course->slug), [
        'title' => 'Curso Renombrado',
        'slug' => 'nuevo-slug-ignorado',
        'category_id' => $course->category_id,
        'status' => 'draft',
    ]);

    $updateResponse->assertSuccessful()
        ->assertJsonPath('course.slug', 'curso-seo-definitivo');

    $course->refresh();

    expect($course->slug)->toBe('curso-seo-definitivo')
        ->and($course->status)->toBe('draft')
        ->and($course->slug_locked_at)->not->toBeNull();

    $slugCheckResponse = $this->actingAs($user)->getJson(route('partner.courses.check-slug', $course->slug).'?slug=intento-cambiar-url');

    $slugCheckResponse->assertSuccessful()
        ->assertJsonPath('slug', 'curso-seo-definitivo')
        ->assertJsonPath('available', false)
        ->assertJsonPath('message', 'Si deseas forzar el cambio, comunicate con el administrador.');
});

it('usa el slug actual del curso en las rutas ajax del editor de curriculum', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $course = createCourseForPartner($user);

    $response = $this->actingAs($user)->get(route('partner.courses.edit', $course->slug));

    $response->assertSuccessful()
        ->assertSee('function buildCourseModulesBaseUrl()', false)
        ->assertSee('function buildCourseLessonUrl(moduleId, lessonId)', false)
        ->assertSee("xhr.open('POST', buildCourseUploadResourceUrl(), true);", false)
        ->assertDontSee(route('partner.modules.store', $course->slug), false);
});
