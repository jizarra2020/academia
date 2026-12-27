<?php

declare(strict_types=1);

use App\Models\Plan;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('muestra solo las pasarelas compatibles con la moneda activa en checkout', function () {
    $user = User::factory()->create([
        'country' => 'PE',
        'phone' => '999999999',
        'phone_code' => '+51',
    ]);

    $plan = Plan::create([
        'name' => 'Plan Pro',
        'slug' => 'plan-pro',
        'description' => 'Plan de prueba',
        'type' => 'subscription',
        'price' => 49.99,
        'billing_cycle' => 'monthly',
        'features' => [],
        'metadata' => [],
        'is_active' => true,
    ]);

    Setting::set('default_currency', 'USD', 'multicurrency');
    Setting::set('currencies', json_encode([
        ['code' => 'USD', 'name' => 'Dólar estadounidense', 'symbol' => '$', 'rate' => 1],
        ['code' => 'PEN', 'name' => 'Sol peruano', 'symbol' => 'S/', 'rate' => 3.75],
        ['code' => 'EUR', 'name' => 'Euro', 'symbol' => 'EUR ', 'rate' => 0.92],
    ], JSON_UNESCAPED_UNICODE), 'multicurrency', 'json');
    Setting::set('currency_symbol_position', 'prefix', 'multicurrency');
    Setting::set('currency_decimal_places', 2, 'multicurrency', 'integer');
    Setting::set('currency_thousands_separator', ',', 'multicurrency');
    Setting::set('currency_decimal_separator', '.', 'multicurrency');
    Setting::set('paypal_active', true, 'payments', 'boolean');
    Setting::set('paypal_supported_currencies', 'USD,EUR', 'payments');
    Setting::set('paypal_client_id', 'test-client-id', 'payments');
    Setting::set('izipay_active', true, 'payments', 'boolean');
    Setting::set('izipay_supported_currencies', 'PEN', 'payments');
    Setting::set('izipay_public_key', 'test-public-key', 'payments');

    $response = $this->actingAs($user)
        ->withSession([
            'selected_currency' => 'PEN',
            'cart' => [
                'plan_'.$plan->id => [
                    'type' => 'plan',
                    'id' => $plan->id,
                    'billing_cycle' => 'monthly',
                ],
            ],
        ])
        ->get(route('checkout'));

    $response->assertSuccessful()
        ->assertSee('Tarjeta de Crédito / Débito')
        ->assertSee('S/187.46')
        ->assertDontSee('Paga rápido con tu cuenta PayPal');
});

it('vuelve a usd en checkout cuando la moneda activa no tiene pasarelas compatibles', function () {
    $user = User::factory()->create([
        'country' => 'PE',
        'phone' => '999999999',
        'phone_code' => '+51',
    ]);

    $plan = Plan::create([
        'name' => 'Plan Pro',
        'slug' => 'plan-pro-usd',
        'description' => 'Plan de prueba',
        'type' => 'subscription',
        'price' => 49.99,
        'billing_cycle' => 'monthly',
        'features' => [],
        'metadata' => [],
        'is_active' => true,
    ]);

    Setting::set('default_currency', 'USD', 'multicurrency');
    Setting::set('currencies', json_encode([
        ['code' => 'USD', 'name' => 'Dólar estadounidense', 'symbol' => '$', 'rate' => 1],
        ['code' => 'PEN', 'name' => 'Sol peruano', 'symbol' => 'S/', 'rate' => 3.75],
        ['code' => 'EUR', 'name' => 'Euro', 'symbol' => 'EUR ', 'rate' => 0.92],
    ], JSON_UNESCAPED_UNICODE), 'multicurrency', 'json');
    Setting::set('currency_symbol_position', 'prefix', 'multicurrency');
    Setting::set('currency_decimal_places', 2, 'multicurrency', 'integer');
    Setting::set('currency_thousands_separator', ',', 'multicurrency');
    Setting::set('currency_decimal_separator', '.', 'multicurrency');
    Setting::set('paypal_active', true, 'payments', 'boolean');
    Setting::set('paypal_supported_currencies', 'USD', 'payments');
    Setting::set('paypal_client_id', 'test-client-id', 'payments');
    Setting::set('izipay_active', true, 'payments', 'boolean');
    Setting::set('izipay_supported_currencies', 'PEN', 'payments');
    Setting::set('izipay_public_key', 'test-public-key', 'payments');

    $response = $this->actingAs($user)
        ->withSession([
            'selected_currency' => 'EUR',
            'cart' => [
                'plan_'.$plan->id => [
                    'type' => 'plan',
                    'id' => $plan->id,
                    'billing_cycle' => 'monthly',
                ],
            ],
        ])
        ->get(route('checkout'));

    $response->assertSuccessful()
        ->assertSessionHas('selected_currency', 'USD')
        ->assertSee('Paga rápido con tu cuenta PayPal')
        ->assertDontSee('No hay pasarelas disponibles para');
});
