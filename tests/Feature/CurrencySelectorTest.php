<?php

declare(strict_types=1);

use App\Livewire\CurrencySelector;
use App\Models\Setting;
use App\Services\GeoLocationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Setting::set('multicurrency_enabled', true, 'multicurrency', 'boolean');
    Setting::set('currency_auto_detect', true, 'multicurrency', 'boolean');
    Setting::set('default_currency', 'USD', 'multicurrency');
    Setting::set('currencies', json_encode([
        ['code' => 'USD', 'name' => 'Dólar estadounidense', 'symbol' => '$', 'rate' => 1, 'icon_path' => 'currencies/icons/usd.svg'],
        ['code' => 'PEN', 'name' => 'Sol peruano', 'symbol' => 'S/', 'rate' => 3.75, 'icon_path' => ''],
        ['code' => 'EUR', 'name' => 'Euro', 'symbol' => 'EUR ', 'rate' => 0.92, 'icon_path' => ''],
    ], JSON_UNESCAPED_UNICODE), 'multicurrency', 'json');
});

it('detecta la moneda desde el idioma del navegador cuando no existe una seleccion previa', function () {
    app()->instance(GeoLocationService::class, new class extends GeoLocationService
    {
        public function detectCountry(?string $ip = null): array
        {
            return [
                'code' => 'PE',
                'name' => 'Peru',
                'phone_code' => '+51',
                'flag' => '🇵🇪',
                'detected' => true,
            ];
        }
    });

    $this->withHeader('Accept-Language', 'en-US,en;q=0.9')
        ->get(route('about'))
        ->assertSessionHas('selected_currency', 'USD');
});

it('usa la geolocalizacion cuando el idioma no resuelve una moneda soportada', function () {
    app()->instance(GeoLocationService::class, new class extends GeoLocationService
    {
        public function detectCountry(?string $ip = null): array
        {
            return [
                'code' => 'PE',
                'name' => 'Peru',
                'phone_code' => '+51',
                'flag' => '🇵🇪',
                'detected' => true,
            ];
        }
    });

    $this->withHeader('Accept-Language', 'ja-JP,ja;q=0.9')
        ->get(route('about'))
        ->assertSessionHas('selected_currency', 'PEN');
});

it('permite cambiar la moneda manualmente desde el selector', function () {
    session(['selected_currency' => 'USD']);

    Livewire::test(CurrencySelector::class)
        ->set('selectedCurrency', 'PEN')
        ->assertSet('selectedCurrency', 'PEN')
        ->assertDispatched('currency-updated');

    expect(session('selected_currency'))->toBe('PEN');
});

it('expone la url del icono configurado y deja placeholder cuando no existe', function () {
    $component = Livewire::test(CurrencySelector::class)->instance();

    $currencyOptions = $component->getCurrencyOptionsProperty();

    expect($currencyOptions[0]['icon_url'])->toContain('/storage/currencies/icons/usd.svg')
        ->and($currencyOptions[1]['icon_url'])->toBeNull();
});
