<?php

declare(strict_types=1);

use App\Models\Comment;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RoleSeeder;

function adminCommentsCreateService(User $partner): Service
{
    $category = ServiceCategory::create([
        'name' => 'Servicios Admin',
        'slug' => 'servicios-admin',
    ]);

    return Service::create([
        'user_id' => $partner->id,
        'category_id' => $category->id,
        'title' => 'Servicio Moderable',
        'slug' => 'servicio-moderable',
        'description' => 'Servicio listo para comentarios y reseñas.',
        'status' => 'public',
        'price' => 120,
    ]);
}

function adminCommentsCreateRootComment(Service $service, User $author, string $content, ?int $rating = null, string $status = Comment::STATUS_PENDING): Comment
{
    return Comment::create([
        'user_id' => $author->id,
        'commentable_type' => Service::class,
        'commentable_id' => $service->id,
        'content' => $content,
        'rating' => $rating,
        'status' => $status,
    ]);
}

beforeEach(function () {
    $this->seed(RoleSeeder::class);

    $this->admin = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $this->admin->assignRole('super-admin');

    $this->partner = User::factory()->create();
    $this->service = adminCommentsCreateService($this->partner);
});

it('renders admin comments page and filters review mode for services', function () {
    $reviewAuthor = User::factory()->create();
    $commentAuthor = User::factory()->create();

    adminCommentsCreateRootComment(
        $this->service,
        $reviewAuthor,
        'Reseña visible del servicio para el panel admin.',
        5,
        Comment::STATUS_APPROVED
    );

    adminCommentsCreateRootComment(
        $this->service,
        $commentAuthor,
        'Comentario simple que no debe verse en modo reseñas.',
        null,
        Comment::STATUS_PENDING
    );

    $this->actingAs($this->admin)
        ->get(route('admin.comments.index', [
            'mode' => 'reviews',
            'type' => 'service',
        ]))
        ->assertOk()
        ->assertSee('Gestión de Comentarios y Reseñas')
        ->assertSee('Reseña visible del servicio para el panel admin.')
        ->assertDontSee('Comentario simple que no debe verse en modo reseñas.');
});

it('updates comment status from the admin panel', function () {
    $author = User::factory()->create();

    $comment = adminCommentsCreateRootComment(
        $this->service,
        $author,
        'Comentario pendiente para cambiar de estado.'
    );

    $this->actingAs($this->admin)
        ->from(route('admin.comments.index'))
        ->patch(route('admin.comments.status.update', $comment), [
            'status' => Comment::STATUS_APPROVED,
        ])
        ->assertRedirect(route('admin.comments.index'))
        ->assertSessionHas('success', 'Estado actualizado correctamente.');

    expect($comment->fresh()->status)->toBe(Comment::STATUS_APPROVED);
});

it('stores admin replies and approves pending parents automatically', function () {
    $author = User::factory()->create();

    $comment = adminCommentsCreateRootComment(
        $this->service,
        $author,
        'Reseña pendiente esperando respuesta del administrador.',
        4,
        Comment::STATUS_PENDING
    );

    $this->actingAs($this->admin)
        ->from(route('admin.comments.index'))
        ->post(route('admin.comments.reply', $comment), [
            'content' => 'Gracias por tu comentario. Ya revisamos tu caso.',
        ])
        ->assertRedirect(route('admin.comments.index'))
        ->assertSessionHas('success', 'Respuesta enviada correctamente.');

    $reply = Comment::query()->where('parent_id', $comment->id)->first();

    expect($reply)->not->toBeNull()
        ->and($reply->status)->toBe(Comment::STATUS_APPROVED)
        ->and($reply->commentable_type)->toBe(Service::class)
        ->and($reply->commentable_id)->toBe($this->service->id)
        ->and($comment->fresh()->status)->toBe(Comment::STATUS_APPROVED);
});

it('updates blocked words settings from admin comments page', function () {
    $this->actingAs($this->admin)
        ->from(route('admin.comments.index'))
        ->put(route('admin.comments.settings.update'), [
            'comments_blocked_words' => "estafa\nfraude;spam",
        ])
        ->assertRedirect(route('admin.comments.index'))
        ->assertSessionHas('success', 'Palabras bloqueadas actualizadas correctamente.');

    expect(Setting::get('comments_blocked_words'))->toBe("estafa\nfraude;spam");
});

it('deletes comments and cascades their replies from admin', function () {
    $author = User::factory()->create();
    $comment = adminCommentsCreateRootComment(
        $this->service,
        $author,
        'Comentario que será eliminado junto con sus respuestas.'
    );

    Comment::create([
        'user_id' => $this->admin->id,
        'commentable_type' => Service::class,
        'commentable_id' => $this->service->id,
        'content' => 'Respuesta del admin que también debe desaparecer.',
        'parent_id' => $comment->id,
        'status' => Comment::STATUS_APPROVED,
    ]);

    $this->actingAs($this->admin)
        ->from(route('admin.comments.index'))
        ->delete(route('admin.comments.destroy', $comment))
        ->assertRedirect(route('admin.comments.index'))
        ->assertSessionHas('success', 'Comentario eliminado correctamente.');

    expect(Comment::count())->toBe(0);
});
