<?php

declare(strict_types=1);

use App\Livewire\Admin\Settings as AdminSettings;
use App\Models\Setting;
use App\Services\FrankfurterService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('guarda la configuracion de multimoneda desde ajustes', function () {
    Livewire::test(AdminSettings::class)
        ->call('switchTab', 'multicurrency')
        ->assertSet('activeTab', 'multicurrency')
        ->set('multicurrency_enabled', true)
        ->set('default_currency', 'PEN')
        ->set('currencies', [
            ['code' => 'USD', 'name' => 'Dólar estadounidense', 'symbol' => '$', 'rate' => 1, 'icon_path' => ''],
            ['code' => 'PEN', 'name' => 'Sol peruano', 'symbol' => 'S/', 'rate' => 3.78, 'icon_path' => ''],
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => 'EUR ', 'rate' => 0.94, 'icon_path' => ''],
            ['code' => 'BOB', 'name' => 'Boliviano', 'symbol' => 'Bs ', 'rate' => 6.97, 'icon_path' => ''],
            ['code' => 'MXN', 'name' => 'Peso mexicano', 'symbol' => 'MXN ', 'rate' => 18.24, 'icon_path' => ''],
        ])
        ->set('currency_symbol_position', 'prefix')
        ->set('currency_decimal_places', 2)
        ->set('currency_thousands_separator', '.')
        ->set('currency_decimal_separator', ',')
        ->set('currency_auto_detect', true)
        ->set('exchange_rate_provider', 'manual')
        ->set('paypal_supported_currencies', 'USD,EUR')
        ->set('izipay_supported_currencies', 'PEN,USD')
        ->set('crypto_supported_currencies', 'USD,PEN,EUR,BOB')
        ->call('save')
        ->assertHasNoErrors();

    expect(Setting::where('key', 'multicurrency_enabled')->value('value'))->toBe('1')
        ->and(Setting::where('key', 'default_currency')->value('value'))->toBe('PEN')
        ->and(Setting::where('key', 'supported_currencies')->value('value'))->toBe('USD,PEN,EUR,BOB,MXN')
        ->and(Setting::where('key', 'currency_symbol_position')->value('value'))->toBe('prefix')
        ->and(Setting::where('key', 'currency_decimal_places')->value('value'))->toBe('2')
        ->and(Setting::where('key', 'currency_thousands_separator')->value('value'))->toBe('.')
        ->and(Setting::where('key', 'currency_decimal_separator')->value('value'))->toBe(',')
        ->and(Setting::where('key', 'currency_auto_detect')->value('value'))->toBe('1')
        ->and(Setting::where('key', 'exchange_rate_provider')->value('value'))->toBe('manual')
        ->and(json_decode((string) Setting::where('key', 'currencies')->value('value'), true))->toMatchArray([
            ['code' => 'USD', 'name' => 'Dólar estadounidense', 'symbol' => '$', 'rate' => 1.0, 'icon_path' => ''],
            ['code' => 'PEN', 'name' => 'Sol peruano', 'symbol' => 'S/', 'rate' => 3.78, 'icon_path' => ''],
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => 'EUR ', 'rate' => 0.94, 'icon_path' => ''],
            ['code' => 'BOB', 'name' => 'Boliviano', 'symbol' => 'Bs ', 'rate' => 6.97, 'icon_path' => ''],
            ['code' => 'MXN', 'name' => 'Peso mexicano', 'symbol' => 'MXN ', 'rate' => 18.24, 'icon_path' => ''],
        ])
        ->and(Setting::where('key', 'paypal_supported_currencies')->value('value'))->toBe('USD,EUR')
        ->and(Setting::where('key', 'izipay_supported_currencies')->value('value'))->toBe('PEN,USD')
        ->and(Setting::where('key', 'crypto_supported_currencies')->value('value'))->toBe('USD,PEN,EUR,BOB');
});

it('guarda el icono configurado para una moneda', function () {
    Storage::fake('public');

    Livewire::test(AdminSettings::class)
        ->call('switchTab', 'multicurrency')
        ->set('currencies', [
            ['code' => 'USD', 'name' => 'Dólar estadounidense', 'symbol' => '$', 'rate' => 1, 'icon_path' => ''],
            ['code' => 'PEN', 'name' => 'Sol peruano', 'symbol' => 'S/', 'rate' => 3.78, 'icon_path' => ''],
        ])
        ->set('currencyIcons.0', UploadedFile::fake()->image('usd.png'))
        ->call('save')
        ->assertHasNoErrors();

    $currencies = json_decode((string) Setting::where('key', 'currencies')->value('value'), true);
    $iconPath = $currencies[0]['icon_path'] ?? null;

    expect($iconPath)->toBeString()->not->toBe('');

    Storage::disk('public')->assertExists($iconPath);
});

it('sincroniza tasas desde frankfurter cuando el proveedor api esta activo', function () {
    app()->instance(FrankfurterService::class, new class extends FrankfurterService
    {
        public function currencies(): array
        {
            return [
                'USD' => 'US Dollar',
                'PEN' => 'Peruvian Sol',
                'EUR' => 'Euro',
            ];
        }

        public function latestRates(string $base = 'USD', array $symbols = []): array
        {
            return [
                'PEN' => 3.81,
                'EUR' => 0.93,
            ];
        }
    });

    Livewire::test(AdminSettings::class)
        ->call('switchTab', 'multicurrency')
        ->set('exchange_rate_provider', 'api')
        ->set('currencies', [
            ['code' => 'USD', 'name' => 'Dólar estadounidense', 'symbol' => '$', 'rate' => 1, 'icon_path' => ''],
            ['code' => 'PEN', 'name' => 'Sol peruano', 'symbol' => 'S/', 'rate' => 3.75, 'icon_path' => ''],
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => 'EUR ', 'rate' => 0.92, 'icon_path' => ''],
        ])
        ->call('save')
        ->assertHasNoErrors();

    $currencies = json_decode((string) Setting::where('key', 'currencies')->value('value'), true);

    expect(Setting::where('key', 'exchange_rate_provider')->value('value'))->toBe('api')
        ->and($currencies)->toMatchArray([
            ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$', 'rate' => 1.0, 'icon_path' => ''],
            ['code' => 'PEN', 'name' => 'Peruvian Sol', 'symbol' => 'S/', 'rate' => 3.81, 'icon_path' => ''],
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => 'EUR ', 'rate' => 0.93, 'icon_path' => ''],
        ]);
});

it('persiste las tasas sincronizadas al pulsar sincronizar ahora', function () {
    Setting::set('currencies', json_encode([
        ['code' => 'USD', 'name' => 'Dólar estadounidense', 'symbol' => '$', 'rate' => 1, 'icon_path' => ''],
        ['code' => 'PEN', 'name' => 'Sol peruano', 'symbol' => 'S/', 'rate' => 3.75, 'icon_path' => ''],
    ], JSON_UNESCAPED_UNICODE), 'multicurrency', 'json');
    Setting::set('default_currency', 'USD', 'multicurrency');
    Setting::set('supported_currencies', 'USD,PEN', 'multicurrency');
    Setting::set('exchange_rate_provider', 'api', 'multicurrency');

    app()->instance(FrankfurterService::class, new class extends FrankfurterService
    {
        public function currencies(): array
        {
            return [
                'USD' => 'US Dollar',
                'PEN' => 'Peruvian Sol',
            ];
        }

        public function latestRates(string $base = 'USD', array $symbols = []): array
        {
            return [
                'PEN' => 3.91,
            ];
        }
    });

    Livewire::test(AdminSettings::class)
        ->call('switchTab', 'multicurrency')
        ->set('exchange_rate_provider', 'api')
        ->call('syncExchangeRates')
        ->assertHasNoErrors();

    $currencies = json_decode((string) Setting::where('key', 'currencies')->value('value'), true);

    expect($currencies)->toMatchArray([
        ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$', 'rate' => 1.0, 'icon_path' => ''],
        ['code' => 'PEN', 'name' => 'Peruvian Sol', 'symbol' => 'S/', 'rate' => 3.91, 'icon_path' => ''],
    ]);
});
