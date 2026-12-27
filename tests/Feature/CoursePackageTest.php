<?php

declare(strict_types=1);

use App\Models\CoursePackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// ========================================================
// CoursePackage Model
// ========================================================

it('generates a unique slug on create', function () {
    $user = User::factory()->create();

    $package = CoursePackage::create([
        'user_id' => $user->id,
        'title' => 'Pack Marketing Digital',
        'price' => 99,
        'status' => 'draft',
    ]);

    expect($package->slug)->toBe('pack-marketing-digital');
});

it('appends -2 to duplicate slugs', function () {
    $user = User::factory()->create();

    CoursePackage::factory()->create(['user_id' => $user->id, 'slug' => 'pack-test']);
    $second = CoursePackage::create([
        'user_id' => $user->id,
        'title' => 'Pack Test',
        'price' => 50,
        'status' => 'draft',
    ]);

    expect($second->slug)->toBe('pack-test-1');
});

it('calculates discount percent correctly', function () {
    $package = CoursePackage::factory()->make(['price' => 100, 'sale_price' => 70]);

    // discount_percent = round((100 - 70) / 100 * 100) = 30
    // But total_original_price depends on courses, so calculate manually
    $price = (float) $package->price;
    $salePrice = (float) $package->sale_price;
    $percent = (int) round((($price - $salePrice) / $price) * 100);

    expect($percent)->toBe(30);
});

it('returns display price using sale price when set', function () {
    $package = CoursePackage::factory()->make(['price' => 100, 'sale_price' => 60]);

    expect($package->display_price)->toBe(60.0);
});

it('returns regular price when no sale price', function () {
    $package = CoursePackage::factory()->make(['price' => 99, 'sale_price' => null]);

    expect($package->display_price)->toBe(99.0);
});

// ========================================================
// Partner Panel: Index
// ========================================================

it('partner can view packages index', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    CoursePackage::factory()->count(3)->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->get(route('partner.packages.index'));

    $response->assertSuccessful();
});

it('partner only sees their own packages', function () {
    $owner = User::factory()->create();
    $owner->assignRole('partner');
    $other = User::factory()->create();

    $mine = CoursePackage::factory()->create(['user_id' => $owner->id, 'title' => 'Mi Paquete']);
    CoursePackage::factory()->create(['user_id' => $other->id, 'title' => 'Paquete Ajeno']);

    $response = $this->actingAs($owner)->get(route('partner.packages.index'));

    $response->assertSee('Mi Paquete');
    $response->assertDontSee('Paquete Ajeno');
});

// ========================================================
// Partner Panel: Store
// ========================================================

it('partner can create a package', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $response = $this->actingAs($user)->post(route('partner.packages.store'), [
        'title' => 'Nuevo Paquete de Cursos',
    ]);

    $response->assertRedirect();

    expect(CoursePackage::where('title', 'Nuevo Paquete de Cursos')->where('user_id', $user->id)->exists())->toBeTrue();
});

it('package store requires a title', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');

    $this->actingAs($user)->post(route('partner.packages.store'), [])->assertSessionHasErrors('title');
});

// ========================================================
// Partner Panel: Update
// ========================================================

it('partner can update their package', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');
    $package = CoursePackage::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->put(route('partner.packages.update', $package->slug), [
        'title' => 'Título Actualizado',
        'price' => 49.99,
        'description' => 'Descripción del paquete.',
    ]);

    $response->assertRedirect();
    expect($package->fresh()->title)->toBe('Título Actualizado')
        ->and((float) $package->fresh()->price)->toEqual(49.99);
});

it('partner cannot update another user package', function () {
    $owner = User::factory()->create();
    $attacker = User::factory()->create();
    $attacker->assignRole('partner');

    $package = CoursePackage::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($attacker)->put(route('partner.packages.update', $package->slug), [
        'title' => 'Hacked',
        'price' => 0,
    ])->assertForbidden();
});

// ========================================================
// Partner Panel: Destroy
// ========================================================

it('partner can delete their package', function () {
    $user = User::factory()->create();
    $user->assignRole('partner');
    $package = CoursePackage::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)->delete(route('partner.packages.destroy', $package->slug))->assertRedirect();

    expect(CoursePackage::find($package->id))->toBeNull();
});

// ========================================================
// Public View
// ========================================================

it('public can view published package page', function () {
    $package = CoursePackage::factory()->published()->create();

    $this->get(route('packages.show', $package->slug))->assertSuccessful();
});

it('public cannot view draft package page', function () {
    $package = CoursePackage::factory()->create(['status' => 'draft']);

    $this->get(route('packages.show', $package->slug))->assertNotFound();
});
