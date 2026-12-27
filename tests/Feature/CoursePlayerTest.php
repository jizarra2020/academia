<?php

declare(strict_types=1);

use App\Livewire\CoursePlayer;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\CourseLesson;
use App\Models\CourseModule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function createPlayableCourse(User $instructor, string $slug = 'curso-player-demo'): array
{
    $category = CourseCategory::firstOrCreate(
        ['slug' => 'cursos-player-test'],
        ['name' => 'Cursos Player Test']
    );

    $course = Course::create([
        'user_id' => $instructor->id,
        'category_id' => $category->id,
        'title' => 'Curso Player Demo',
        'slug' => $slug,
        'description' => 'Curso de prueba para el reproductor.',
        'status' => 'published',
        'price' => 0,
    ]);

    $module = CourseModule::create([
        'course_id' => $course->id,
        'title' => 'Modulo 1',
        'position' => 1,
    ]);

    $firstLesson = CourseLesson::create([
        'module_id' => $module->id,
        'title' => 'Leccion 1',
        'type' => 'video',
        'video_url' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
        'access_level' => 'free',
        'position' => 1,
        'is_published' => true,
    ]);

    $secondLesson = CourseLesson::create([
        'module_id' => $module->id,
        'title' => 'Leccion 2',
        'type' => 'video',
        'video_url' => 'https://vimeo.com/76979871',
        'access_level' => 'free',
        'position' => 2,
        'is_published' => true,
    ]);

    return [$course, $firstLesson, $secondLesson];
}

it('guarda el progreso y avanza a la siguiente leccion al completar la actual', function () {
    $instructor = User::factory()->create();
    $student = User::factory()->create();

    [$course, $firstLesson, $secondLesson] = createPlayableCourse($instructor, 'curso-player-avance');

    $course->enrolledStudents()->attach($student->id, [
        'enrolled_at' => now(),
        'access_origin' => 'manual',
        'granted_by' => $instructor->id,
        'manual_granted_at' => now(),
    ]);

    Livewire::actingAs($student)
        ->test(CoursePlayer::class, ['slug' => $course->slug])
        ->assertSet('currentLesson.id', $firstLesson->id)
        ->call('markAsComplete', $firstLesson->id)
        ->assertSet('currentLesson.id', $secondLesson->id)
        ->assertSet('progress', 50);

    $this->assertDatabaseHas('lesson_user', [
        'user_id' => $student->id,
        'lesson_id' => $firstLesson->id,
        'course_id' => $course->id,
    ]);

    $this->assertDatabaseHas('course_user', [
        'course_id' => $course->id,
        'user_id' => $student->id,
        'progress' => 50,
        'last_lesson_id' => $secondLesson->id,
    ]);
});

it('renderiza el boton de completado fuera del overlay inferior del video', function () {
    $instructor = User::factory()->create();
    $student = User::factory()->create();

    [$course] = createPlayableCourse($instructor, 'curso-player-ui');

    $course->enrolledStudents()->attach($student->id, [
        'enrolled_at' => now(),
        'access_origin' => 'manual',
        'granted_by' => $instructor->id,
        'manual_granted_at' => now(),
    ]);

    $response = $this->actingAs($student)->get(route('courses.learn', $course->slug));

    $response->assertSuccessful()
        ->assertSee('id="course-player-video-shell"', false)
        ->assertSee('id="course-player-video-iframe"', false)
        ->assertSee('title="Marcar lección como completada"', false)
        ->assertDontSee('absolute bottom-4 right-4', false);
});

it('genera embeds de video compatibles con auto-completado para youtube y vimeo', function () {
    $youtubeLesson = new CourseLesson([
        'type' => 'video',
        'video_url' => 'https://www.youtube.com/watch?v=M7lc1UVf-VE',
    ]);

    $vimeoLesson = new CourseLesson([
        'type' => 'video',
        'video_url' => 'https://vimeo.com/76979871',
    ]);

    expect($youtubeLesson->video_embed_url)
        ->toContain('https://www.youtube.com/embed/M7lc1UVf-VE')
        ->toContain('enablejsapi=1')
        ->toContain('playsinline=1')
        ->toContain('rel=0');

    expect($vimeoLesson->video_embed_url)
        ->toContain('https://player.vimeo.com/video/76979871')
        ->toContain('api=1')
        ->toContain('player_id=course-player-video-iframe');
});
