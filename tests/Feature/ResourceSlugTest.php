<?php

declare(strict_types=1);

use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\ResourceType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createResourceForPartner(User $user): Resource
{
    $type = ResourceType::create([
        'name' => 'Plantilla',
        'slug' => 'plantilla',
    ]);

    $category = ResourceCategory::create([
        'name' => 'Recursos de Prueba',
        'slug' => 'recursos-de-prueba',
    ]);

    return Resource::create([
        'user_id' => $user->id,
        'title' => 'Recurso Demo',
        'slug' => 'recurso-demo',
        'resource_type_id' => $type->id,
        'resource_category_id' => $category->id,
        'status' => Resource::STATUS_DRAFT,
        'price' => 0,
    ]);
}

it('permite personalizar la url del recurso antes de publicar', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $resource = createResourceForPartner($user);

    $response = $this->actingAs($user)->putJson(route('partner.resources.update', $resource->id), [
        'title' => 'Recurso Demo',
        'slug' => 'Mi Recurso IA 2026',
        'resource_type_id' => $resource->resource_type_id,
        'resource_category_id' => $resource->resource_category_id,
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('success', true)
        ->assertJsonPath('resource.slug', 'mi-recurso-ia-2026')
        ->assertJsonPath('preview_url', route('resources.show', 'mi-recurso-ia-2026'));

    expect($resource->fresh()->slug)->toBe('mi-recurso-ia-2026')
        ->and($resource->fresh()->slug_locked_at)->toBeNull();
});

it('valida en vivo si la url personalizada del recurso esta disponible', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $resource = createResourceForPartner($user);

    Resource::create([
        'user_id' => $user->id,
        'title' => 'Otro Recurso',
        'slug' => 'url-ocupada-recurso',
        'resource_type_id' => $resource->resource_type_id,
        'resource_category_id' => $resource->resource_category_id,
        'status' => Resource::STATUS_DRAFT,
        'price' => 0,
    ]);

    $occupiedResponse = $this->actingAs($user)->getJson(route('partner.resources.check-slug', $resource->id).'?slug=URL ocupada recurso');

    $occupiedResponse->assertSuccessful()
        ->assertJsonPath('available', false)
        ->assertJsonPath('slug', 'url-ocupada-recurso')
        ->assertJsonPath('message', 'URL ya en uso');

    $availableResponse = $this->actingAs($user)->getJson(route('partner.resources.check-slug', $resource->id).'?slug=mi-recurso-libre');

    $availableResponse->assertSuccessful()
        ->assertJsonPath('available', true)
        ->assertJsonPath('slug', 'mi-recurso-libre')
        ->assertJsonPath('message', 'URL disponible');
});

it('mantiene bloqueada la url del recurso despues de la primera publicacion', function () {
    $user = User::factory()->create([
        'auto_publish' => true,
    ]);
    $user->assignRole('partner');

    $resource = createResourceForPartner($user);

    $updateResponse = $this->actingAs($user)->putJson(route('partner.resources.update', $resource->id), [
        'title' => 'Recurso Demo',
        'slug' => 'recurso-seo-definitivo',
        'resource_type_id' => $resource->resource_type_id,
        'resource_category_id' => $resource->resource_category_id,
    ]);

    $updateResponse->assertSuccessful()
        ->assertJsonPath('resource.slug', 'recurso-seo-definitivo');

    $publishResponse = $this->actingAs($user)->postJson(route('partner.resources.submit', $resource->id), [
        'partner_notes' => 'Publicar ahora',
    ]);

    $publishResponse->assertSuccessful()
        ->assertJsonPath('success', true);

    $resource->refresh();

    expect($resource->slug)->toBe('recurso-seo-definitivo')
        ->and($resource->status)->toBe(Resource::STATUS_ACTIVE)
        ->and($resource->slug_locked_at)->not->toBeNull();

    $lockedUpdateResponse = $this->actingAs($user)->putJson(route('partner.resources.update', $resource->id), [
        'title' => 'Recurso Renombrado',
        'slug' => 'nuevo-slug-ignorado',
        'resource_type_id' => $resource->resource_type_id,
        'resource_category_id' => $resource->resource_category_id,
    ]);

    $lockedUpdateResponse->assertSuccessful()
        ->assertJsonPath('resource.slug', 'recurso-seo-definitivo');

    $resource->refresh();

    expect($resource->slug)->toBe('recurso-seo-definitivo')
        ->and($resource->slug_locked_at)->not->toBeNull();

    $slugCheckResponse = $this->actingAs($user)->getJson(route('partner.resources.check-slug', $resource->id).'?slug=intento-cambiar-url');

    $slugCheckResponse->assertSuccessful()
        ->assertJsonPath('slug', 'recurso-seo-definitivo')
        ->assertJsonPath('available', false)
        ->assertJsonPath('message', 'Si deseas forzar el cambio, comunicate con el administrador.');
});
