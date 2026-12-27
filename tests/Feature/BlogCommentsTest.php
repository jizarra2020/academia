<?php

declare(strict_types=1);

use App\Livewire\Blog\Show;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Comment;
use App\Models\Setting;
use App\Models\User;
use Livewire\Livewire;

function createPublishedBlogPost(User $author, string $slug = 'post-comentable'): BlogPost
{
    $category = BlogCategory::firstOrCreate(
        ['slug' => 'categoria-blog-test'],
        ['name' => 'Categoria Blog Test']
    );

    return BlogPost::create([
        'user_id' => $author->id,
        'category_id' => $category->id,
        'title' => 'Post Test '.strtoupper($slug),
        'slug' => $slug,
        'excerpt' => 'Resumen de prueba.',
        'content' => 'Contenido del post de prueba.',
        'status' => 'published',
        'published_at' => now(),
    ]);
}

it('publica comentarios limpios en blog para usuarios autenticados', function () {
    $author = User::factory()->create();
    $reader = User::factory()->create();
    $post = createPublishedBlogPost($author);

    Livewire::actingAs($reader)
        ->test(Show::class, ['slug' => $post->slug])
        ->set('newComment', 'Gran artículo, me ayudó a entender mucho mejor el tema.')
        ->call('saveComment')
        ->assertHasNoErrors()
        ->assertSessionHas('message', 'Comentario publicado con éxito.');

    $comment = Comment::query()->first();

    expect($comment)->not->toBeNull()
        ->and($comment->commentable_type)->toBe(BlogPost::class)
        ->and($comment->commentable_id)->toBe($post->id)
        ->and($comment->status)->toBe(Comment::STATUS_APPROVED)
        ->and($comment->rating)->toBeNull();
});

it('envia a revision comentarios de blog con palabras bloqueadas', function () {
    Setting::set('comments_blocked_words', 'toxico');

    $author = User::factory()->create();
    $reader = User::factory()->create();
    $post = createPublishedBlogPost($author, 'post-moderado');

    Livewire::actingAs($reader)
        ->test(Show::class, ['slug' => $post->slug])
        ->set('newComment', 'Este artículo se siente tóxico por el enfoque que propone.')
        ->call('saveComment')
        ->assertHasNoErrors()
        ->assertSessionHas('message', 'Tu comentario quedó en revisión por moderación.');

    expect(Comment::query()->first()?->status)->toBe(Comment::STATUS_PENDING);
});

it('muestra solo comentarios aprobados y respuestas admin en la vista publica del blog', function () {
    $author = User::factory()->create(['name' => 'Autor Blog']);
    $reader = User::factory()->create(['name' => 'Lector Blog']);
    $admin = User::factory()->create(['name' => 'Equipo Elit']);
    $post = createPublishedBlogPost($author, 'post-publico');

    $approvedComment = Comment::create([
        'user_id' => $reader->id,
        'commentable_type' => BlogPost::class,
        'commentable_id' => $post->id,
        'content' => 'Excelente artículo, muy claro y bien explicado.',
        'status' => Comment::STATUS_APPROVED,
    ]);

    Comment::create([
        'user_id' => $admin->id,
        'commentable_type' => BlogPost::class,
        'commentable_id' => $post->id,
        'content' => 'Gracias por leer y comentar.',
        'status' => Comment::STATUS_APPROVED,
        'parent_id' => $approvedComment->id,
    ]);

    Comment::create([
        'user_id' => $reader->id,
        'commentable_type' => BlogPost::class,
        'commentable_id' => $post->id,
        'content' => 'Este comentario sigue pendiente y no debe verse.',
        'status' => Comment::STATUS_PENDING,
    ]);

    $this->get(route('blog.show', $post->slug))
        ->assertOk()
        ->assertSee('Comentarios (1)', false)
        ->assertSee('Excelente artículo, muy claro y bien explicado.', false)
        ->assertSee('Gracias por leer y comentar.', false)
        ->assertDontSee('Este comentario sigue pendiente y no debe verse.', false);
});
