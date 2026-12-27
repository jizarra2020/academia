<?php

declare(strict_types=1);

use App\Livewire\Prompts\Show;
use App\Models\AiModel;
use App\Models\Comment;
use App\Models\Prompt;
use App\Models\PromptCategory;
use App\Models\Setting;
use App\Models\User;
use Livewire\Livewire;

function createActivePrompt(User $author, string $slug = 'prompt-comentable'): Prompt
{
    $model = AiModel::create([
        'name' => 'GPT Test',
        'type' => 'llm',
        'developer' => 'OpenAI',
    ]);

    $category = PromptCategory::firstOrCreate(
        ['slug' => 'categoria-prompts-test'],
        ['name' => 'Categoria Prompts Test']
    );

    return Prompt::create([
        'user_id' => $author->id,
        'ai_model_id' => $model->id,
        'category_id' => $category->id,
        'title' => 'Prompt Test '.strtoupper($slug),
        'slug' => $slug,
        'description' => 'Prompt listo para comentarios.',
        'prompt_text' => 'Haz algo útil con este prompt.',
        'instructions' => 'Sigue las instrucciones.',
        'price' => 0,
        'status' => 'active',
    ]);
}

it('publica comentarios limpios en prompts para usuarios autenticados', function () {
    $author = User::factory()->create();
    $user = User::factory()->create();
    $prompt = createActivePrompt($author);

    Livewire::actingAs($user)
        ->test(Show::class, ['slug' => $prompt->slug])
        ->set('newComment', 'Excelente prompt, me ayudó a obtener un mejor resultado.')
        ->call('saveComment')
        ->assertHasNoErrors()
        ->assertSessionHas('comment_message', 'Comentario publicado con éxito.');

    $comment = Comment::query()->first();

    expect($comment)->not->toBeNull()
        ->and($comment->commentable_type)->toBe(Prompt::class)
        ->and($comment->commentable_id)->toBe($prompt->id)
        ->and($comment->status)->toBe(Comment::STATUS_APPROVED)
        ->and($comment->rating)->toBeNull();
});

it('envia a revision comentarios de prompts con palabras bloqueadas', function () {
    Setting::set('comments_blocked_words', 'spam');

    $author = User::factory()->create();
    $user = User::factory()->create();
    $prompt = createActivePrompt($author, 'prompt-moderado');

    Livewire::actingAs($user)
        ->test(Show::class, ['slug' => $prompt->slug])
        ->set('newComment', 'Esto parece spam y contenido irrelevante.')
        ->call('saveComment')
        ->assertHasNoErrors()
        ->assertSessionHas('comment_message', 'Tu comentario quedó en revisión por moderación.');

    expect(Comment::query()->first()?->status)->toBe(Comment::STATUS_PENDING);
});

it('muestra solo comentarios aprobados y respuestas admin en la vista publica del prompt', function () {
    $author = User::factory()->create(['name' => 'Autor Prompt']);
    $reader = User::factory()->create(['name' => 'Usuario Lector']);
    $admin = User::factory()->create(['name' => 'Equipo Elit']);
    $prompt = createActivePrompt($author, 'prompt-publico');

    $approvedComment = Comment::create([
        'user_id' => $reader->id,
        'commentable_type' => Prompt::class,
        'commentable_id' => $prompt->id,
        'content' => 'Muy útil, me sirvió para estructurar mejor mis ideas.',
        'status' => Comment::STATUS_APPROVED,
    ]);

    Comment::create([
        'user_id' => $admin->id,
        'commentable_type' => Prompt::class,
        'commentable_id' => $prompt->id,
        'content' => 'Gracias por compartir tu experiencia.',
        'status' => Comment::STATUS_APPROVED,
        'parent_id' => $approvedComment->id,
    ]);

    Comment::create([
        'user_id' => $reader->id,
        'commentable_type' => Prompt::class,
        'commentable_id' => $prompt->id,
        'content' => 'Este comentario sigue pendiente y no debe verse.',
        'status' => Comment::STATUS_PENDING,
    ]);

    $this->get(route('prompts.show', $prompt->slug))
        ->assertOk()
        ->assertSee('Comentarios (1)', false)
        ->assertSee('Muy útil, me sirvió para estructurar mejor mis ideas.', false)
        ->assertSee('Gracias por compartir tu experiencia.', false)
        ->assertDontSee('Este comentario sigue pendiente y no debe verse.', false);
});
