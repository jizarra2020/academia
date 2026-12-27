<?php

declare(strict_types=1);

use App\Livewire\Admin\Appearance\Index as AppearanceIndex;
use App\Models\Theme;
use App\Models\User;
use App\Services\ThemeService;
use Database\Seeders\ThemeSeeder;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
    $this->seed(ThemeSeeder::class);
});

test('existen las 4 plantillas iniciales y academia clasica es la activa por defecto', function () {
    expect(Theme::count())->toBe(4);

    $classic = Theme::where('slug', 'academy-classic')->first();
    $modern = Theme::where('slug', 'academy-modern')->first();
    $dark = Theme::where('slug', 'academy-dark')->first();
    $elegant = Theme::where('slug', 'academy-elegant')->first();

    expect($classic)->not->toBeNull()
        ->and($classic->is_active)->toBeTrue()
        ->and($modern)->not->toBeNull()
        ->and($modern->is_active)->toBeFalse()
        ->and($dark)->not->toBeNull()
        ->and($dark->is_active)->toBeFalse()
        ->and($elegant)->not->toBeNull()
        ->and($elegant->is_active)->toBeFalse();
});

test('academia clasica conserva los colores institucionales originales en su preset', function () {
    $classic = Theme::where('slug', 'academy-classic')->first();

    expect($classic->default_settings['sidebar_grad_start'])->toBe('#D1A51A')
        ->and($classic->default_settings['sidebar_grad_mid'])->toBe('#FFE71D')
        ->and($classic->default_settings['sidebar_grad_end'])->toBe('#DFB619')
        ->and($classic->default_settings['bg_main'])->toBe('#060600')
        ->and($classic->default_settings['btn_primary_bg'])->toBe('#ffc800');
});

test('los usuarios no autorizados no pueden acceder al modulo de apariencia', function () {
    $response = $this->get(route('admin.extras.appearance'));
    $response->assertRedirect(route('login'));

    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('admin.extras.appearance'));
    $response->assertRedirect(route('home'));
});

test('un administrador puede acceder a extras -> apariencia', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    $response = $this->get(route('admin.extras.appearance'));
    $response->assertStatus(200);
    $response->assertSee('Apariencia del Portal');
    $response->assertSee('Academia Clásica');
    $response->assertSee('Academia Moderna');
    $response->assertSee('Academia Oscura');
    $response->assertSee('Academia Elegante');
});

test('se puede seleccionar una plantilla diferente para edicion en el componente livewire', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    Livewire::test(AppearanceIndex::class)
        ->assertSet('selectedSlug', 'academy-classic')
        ->call('selectTheme', 'academy-modern')
        ->assertSet('selectedSlug', 'academy-modern')
        ->assertSet('colors.btn_primary_bg', '#3b82f6');
});

test('valida codigos HEX invalidos al guardar cambios', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    Livewire::test(AppearanceIndex::class)
        ->set('colors.bg_main', 'rojo-invalido')
        ->call('save')
        ->assertHasErrors(['colors.bg_main'])
        ->assertSet('feedbackType', 'error');
});

test('guarda la personalizacion de una plantilla sin afectar a las demas', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    Livewire::test(AppearanceIndex::class)
        ->call('selectTheme', 'academy-modern')
        ->set('colors.btn_primary_bg', '#2563eb')
        ->set('colors.card_bg', '#131b2e')
        ->call('save')
        ->assertHasNoErrors()
        ->assertSet('feedbackType', 'success');

    $modern = Theme::where('slug', 'academy-modern')->first();
    $classic = Theme::where('slug', 'academy-classic')->first();

    expect($modern->settings['btn_primary_bg'])->toBe('#2563eb')
        ->and($modern->settings['card_bg'])->toBe('#131b2e')
        ->and($classic->settings['btn_primary_bg'])->toBe('#ffc800'); // Classic permanece intacto
});

test('permite activar una plantilla asegurando que solo exista una activa', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    Livewire::test(AppearanceIndex::class)
        ->call('selectTheme', 'academy-dark')
        ->call('activateTheme')
        ->assertSet('feedbackType', 'success');

    expect(Theme::where('is_active', true)->count())->toBe(1)
        ->and(Theme::where('is_active', true)->first()->slug)->toBe('academy-dark')
        ->and(Theme::where('slug', 'academy-classic')->first()->is_active)->toBeFalse();
});

test('restablece los valores predeterminados de la plantilla seleccionada recuperando su preset original', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    // Modificar academia clásica temporalmente
    $classic = Theme::where('slug', 'academy-classic')->first();
    $modifiedSettings = $classic->settings;
    $modifiedSettings['btn_primary_bg'] = '#123456';
    $modifiedSettings['sidebar_grad_start'] = '#654321';
    $classic->update(['settings' => $modifiedSettings]);

    expect(Theme::where('slug', 'academy-classic')->first()->settings['btn_primary_bg'])->toBe('#123456');

    // Restablecer mediante Livewire
    Livewire::test(AppearanceIndex::class)
        ->call('selectTheme', 'academy-classic')
        ->call('confirmReset')
        ->assertSet('showResetModal', true)
        ->call('resetToDefaults')
        ->assertSet('showResetModal', false)
        ->assertSet('colors.btn_primary_bg', '#ffc800')
        ->assertSet('colors.sidebar_grad_start', '#D1A51A');

    $classicFresh = Theme::where('slug', 'academy-classic')->first();
    expect($classicFresh->settings['btn_primary_bg'])->toBe('#ffc800')
        ->and($classicFresh->settings['sidebar_grad_start'])->toBe('#D1A51A')
        ->and($classicFresh->settings['sidebar_grad_mid'])->toBe('#FFE71D')
        ->and($classicFresh->settings['sidebar_grad_end'])->toBe('#DFB619');
});

test('themeservice genera las variables css con los valores de la plantilla activa', function () {
    $css = ThemeService::renderCssVariables();

    expect($css)->toContain('<style id="theme-appearance-variables">')
        ->and($css)->toContain('--theme-sidebar-grad-start: #D1A51A;')
        ->and($css)->toContain('--theme-sidebar-grad-mid: #FFE71D;')
        ->and($css)->toContain('--theme-sidebar-grad-end: #DFB619;')
        ->and($css)->toContain('--theme-bg-main: #060600;')
        ->and($css)->toContain('--theme-primary-bg: #ffc800;');
});
