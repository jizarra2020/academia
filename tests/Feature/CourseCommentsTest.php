<?php

declare(strict_types=1);

use App\Livewire\CourseDetails;
use App\Models\Comment;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Livewire\Livewire;

function createPublishedCourse(User $partner, string $slug = 'curso-comentable'): Course
{
    $category = CourseCategory::firstOrCreate(
        ['slug' => 'cursos-comentables'],
        ['name' => 'Cursos Comentables']
    );

    return Course::create([
        'user_id' => $partner->id,
        'category_id' => $category->id,
        'title' => 'Curso Comentable '.strtoupper($slug),
        'slug' => $slug,
        'description' => 'Curso listo para reseñas.',
        'status' => 'published',
        'price' => 99,
        'rating' => 0,
        'students_count' => 0,
    ]);
}

function enrollStudentInCourse(Course $course, User $student, ?int $purchasedPlanIndex = null): void
{
    $course->enrollments()->attach($student->id, [
        'enrolled_at' => now(),
        'purchased_plan_index' => $purchasedPlanIndex,
    ]);
}

it('solo permite reseñas a estudiantes inscritos en cursos', function () {
    $this->seed(RoleSeeder::class);

    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $course = createPublishedCourse($partner);
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(CourseDetails::class, ['slug' => $course->slug])
        ->set('reviewRating', 5)
        ->set('reviewContent', 'Una reseña suficientemente larga para ser válida.')
        ->call('saveReview')
        ->assertSessionHas('review_message', 'Solo los estudiantes inscritos pueden dejar una reseña en este curso.');

    expect(Comment::count())->toBe(0);
});

it('aprueba automaticamente reseñas limpias de estudiantes inscritos', function () {
    $this->seed(RoleSeeder::class);

    Setting::set('comments_blocked_words', 'estafa');

    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $course = createPublishedCourse($partner, 'curso-limpio');
    $student = User::factory()->create();
    enrollStudentInCourse($course, $student);

    Livewire::actingAs($student)
        ->test(CourseDetails::class, ['slug' => $course->slug])
        ->set('activeTab', 'reviews')
        ->set('reviewRating', 5)
        ->set('reviewContent', 'Excelente curso, contenido claro y muy bien explicado.')
        ->call('saveReview')
        ->assertHasNoErrors()
        ->assertSet('activeTab', 'reviews')
        ->assertSessionHas('review_message', 'Tu reseña fue publicada correctamente.');

    $comment = Comment::query()->first();

    expect($comment)->not->toBeNull()
        ->and($comment->status)->toBe(Comment::STATUS_APPROVED)
        ->and($comment->rating)->toBe(5)
        ->and($comment->commentable_type)->toBe(Course::class)
        ->and($comment->commentable_id)->toBe($course->id);
});

it('envia a revision reseñas de cursos con palabras bloqueadas', function () {
    $this->seed(RoleSeeder::class);

    Setting::set('comments_blocked_words', 'fraude');

    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $course = createPublishedCourse($partner, 'curso-moderado');
    $student = User::factory()->create();
    enrollStudentInCourse($course, $student);

    Livewire::actingAs($student)
        ->test(CourseDetails::class, ['slug' => $course->slug])
        ->set('reviewRating', 2)
        ->set('reviewContent', 'Este curso parece un fraude por lo que promete.')
        ->call('saveReview')
        ->assertHasNoErrors()
        ->assertSessionHas('review_message', 'Tu reseña quedó en revisión por moderación.');

    expect(Comment::query()->first()?->status)->toBe(Comment::STATUS_PENDING);
});

it('evita reseñas duplicadas del mismo estudiante', function () {
    $this->seed(RoleSeeder::class);

    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $course = createPublishedCourse($partner, 'curso-unico');
    $student = User::factory()->create();
    enrollStudentInCourse($course, $student);

    Comment::create([
        'user_id' => $student->id,
        'commentable_type' => Course::class,
        'commentable_id' => $course->id,
        'content' => 'Ya dejé mi reseña inicial para este curso.',
        'rating' => 4,
        'status' => Comment::STATUS_APPROVED,
    ]);

    Livewire::actingAs($student)
        ->test(CourseDetails::class, ['slug' => $course->slug])
        ->set('reviewRating', 5)
        ->set('reviewContent', 'Intento publicar una segunda reseña para el mismo curso.')
        ->call('saveReview')
        ->assertSessionHas('review_message', 'Ya enviaste una reseña para este curso.');

    expect(Comment::count())->toBe(1);
});

it('muestra reseñas aprobadas, estadisticas y respuestas admin en la vista publica del curso', function () {
    $this->seed(RoleSeeder::class);

    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $course = createPublishedCourse($partner, 'curso-publico');
    $student = User::factory()->create(['name' => 'Estudiante Feliz']);
    $admin = User::factory()->create(['name' => 'Equipo Elit']);

    $review = Comment::create([
        'user_id' => $student->id,
        'commentable_type' => Course::class,
        'commentable_id' => $course->id,
        'content' => 'Curso muy claro, práctico y fácil de seguir.',
        'rating' => 4,
        'status' => Comment::STATUS_APPROVED,
    ]);

    Comment::create([
        'user_id' => $admin->id,
        'commentable_type' => Course::class,
        'commentable_id' => $course->id,
        'content' => 'Gracias por compartir tu experiencia.',
        'status' => Comment::STATUS_APPROVED,
        'parent_id' => $review->id,
    ]);

    $this->get(route('courses.show', $course->slug))
        ->assertOk()
        ->assertSee('Reseñas de estudiantes', false)
        ->assertSee('Curso muy claro, práctico y fácil de seguir.', false)
        ->assertSee('Gracias por compartir tu experiencia.', false)
        ->assertSee('1 reseña', false)
        ->assertSee('4.0', false);
});
