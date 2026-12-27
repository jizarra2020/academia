<?php

declare(strict_types=1);

use App\Livewire\Services\Show;
use App\Models\Comment;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServicePackage;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Livewire\Livewire;

function createCommentableService(User $partner): Service
{
    $category = ServiceCategory::create([
        'name' => 'Servicios Test',
        'slug' => 'servicios-test',
    ]);

    return Service::create([
        'user_id' => $partner->id,
        'category_id' => $category->id,
        'title' => 'Servicio Comentable',
        'slug' => 'servicio-comentable',
        'description' => 'Servicio listo para reseñas',
        'status' => 'public',
        'price' => 99,
    ]);
}

function createServicePackage(Service $service): ServicePackage
{
    return ServicePackage::create([
        'service_id' => $service->id,
        'name' => 'Plan Base',
        'description' => 'Plan inicial',
        'price' => 99,
        'delivery_days' => 3,
        'sort_order' => 0,
    ]);
}

function createCompletedServiceTransaction(User $buyer, ServicePackage $package): Transaction
{
    return Transaction::create([
        'user_id' => $buyer->id,
        'seller_id' => $package->service->user_id,
        'type' => 'service_package_purchase',
        'item_id' => $package->id,
        'item_type' => ServicePackage::class,
        'amount' => $package->price,
        'platform_fee' => 10,
        'seller_earnings' => 89,
        'currency' => 'USD',
        'status' => 'completed',
        'payment_method' => 'paypal',
        'payment_reference' => 'TEST-'.$buyer->id.'-'.$package->id,
    ]);
}

it('solo permite reseñas a compradores verificados de servicios', function () {
    $this->seed(RoleSeeder::class);

    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $service = createCommentableService($partner);
    createServicePackage($service);

    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(Show::class, ['slug' => $service->slug])
        ->set('reviewRating', 5)
        ->set('reviewContent', 'Una reseña suficientemente larga para ser válida.')
        ->call('saveReview')
        ->assertSessionHas('review_message', 'Solo los compradores verificados pueden dejar una reseña en este servicio.');

    expect(Comment::count())->toBe(0);
});

it('aprueba automaticamente reseñas limpias de compradores verificados', function () {
    $this->seed(RoleSeeder::class);

    Setting::set('comments_blocked_words', 'estafa');

    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $service = createCommentableService($partner);
    $package = createServicePackage($service);

    $buyer = User::factory()->create();
    createCompletedServiceTransaction($buyer, $package);

    Livewire::actingAs($buyer)
        ->test(Show::class, ['slug' => $service->slug])
        ->set('reviewRating', 5)
        ->set('reviewContent', 'Excelente servicio, entrega clara y muy profesional.')
        ->call('saveReview')
        ->assertHasNoErrors()
        ->assertSessionHas('review_message', 'Tu reseña fue publicada correctamente.');

    $comment = Comment::query()->first();

    expect($comment)->not->toBeNull()
        ->and($comment->status)->toBe(Comment::STATUS_APPROVED)
        ->and($comment->rating)->toBe(5)
        ->and($comment->commentable_type)->toBe(Service::class)
        ->and($comment->commentable_id)->toBe($service->id);
});

it('envia a revision reseñas con palabras bloqueadas', function () {
    $this->seed(RoleSeeder::class);

    Setting::set('comments_blocked_words', 'estafa');

    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $service = createCommentableService($partner);
    $package = createServicePackage($service);

    $buyer = User::factory()->create();
    createCompletedServiceTransaction($buyer, $package);

    Livewire::actingAs($buyer)
        ->test(Show::class, ['slug' => $service->slug])
        ->set('reviewRating', 2)
        ->set('reviewContent', 'Esto parece una estafa porque no cumplio lo prometido.')
        ->call('saveReview')
        ->assertHasNoErrors()
        ->assertSessionHas('review_message', 'Tu reseña quedó en revisión por moderación.');

    expect(Comment::query()->first()?->status)->toBe(Comment::STATUS_PENDING);
});

it('muestra reseñas aprobadas y estadisticas reales en la vista publica del servicio', function () {
    $this->seed(RoleSeeder::class);

    $partner = User::factory()->create();
    $partner->assignRole('partner');

    $service = createCommentableService($partner);

    $buyer = User::factory()->create(['name' => 'Cliente Feliz']);

    Comment::create([
        'user_id' => $buyer->id,
        'commentable_type' => Service::class,
        'commentable_id' => $service->id,
        'content' => 'Cliente feliz con el resultado final.',
        'rating' => 4,
        'status' => Comment::STATUS_APPROVED,
    ]);

    $this->get(route('services.show', $service->slug))
        ->assertOk()
        ->assertSee('Reseñas (1)', false)
        ->assertSee('Cliente feliz con el resultado final.', false)
        ->assertSee('1 reseña', false)
        ->assertSee('4.0', false);
});
