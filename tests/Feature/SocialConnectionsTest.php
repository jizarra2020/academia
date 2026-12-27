<?php

use App\Models\User;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Laravel\Socialite\Facades\Socialite;

afterEach(function () {
    Mockery::close();
});

test('authenticated users can view the social connections page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('account.social-connections'))
        ->assertSuccessful()
        ->assertSee('Conexiones Sociales');
});

test('authenticated users can connect their google account', function () {
    $user = User::factory()->create([
        'google_id' => null,
        'facebook_id' => 'facebook-existing',
    ]);

    $socialUser = Mockery::mock(SocialiteUserContract::class);
    $socialUser->shouldReceive('getId')->once()->andReturn('google-123');
    $socialUser->shouldReceive('getEmail')->zeroOrMoreTimes()->andReturn($user->email);
    $socialUser->shouldReceive('getName')->zeroOrMoreTimes()->andReturn($user->name);
    $socialUser->shouldReceive('getNickname')->zeroOrMoreTimes()->andReturn(null);

    $provider = Mockery::mock();
    $provider->shouldReceive('user')->once()->andReturn($socialUser);

    Socialite::shouldReceive('driver')->once()->with('google')->andReturn($provider);

    $this->actingAs($user)
        ->withSession([
            'social_auth_action' => 'connect',
            'social_auth_provider' => 'google',
        ])
        ->get(route('auth.google.callback'))
        ->assertRedirect(route('account.social-connections'))
        ->assertSessionHas('success');

    expect($user->refresh()->google_id)->toBe('google-123');
});

test('facebook callback redirects back to login when no email is returned for a new account', function () {
    $socialUser = Mockery::mock(SocialiteUserContract::class);
    $socialUser->shouldReceive('getId')->once()->andReturn('facebook-123');
    $socialUser->shouldReceive('getEmail')->once()->andReturn(null);

    $provider = Mockery::mock();
    $provider->shouldReceive('fields')->once()->with(['name', 'email'])->andReturnSelf();
    $provider->shouldReceive('user')->once()->andReturn($socialUser);

    Socialite::shouldReceive('driver')->once()->with('facebook')->andReturn($provider);

    $this->get(route('auth.facebook.callback'))
        ->assertRedirect(route('login'))
        ->assertSessionHas('error');

    expect(User::query()->where('facebook_id', 'facebook-123')->exists())->toBeFalse();
});

test('a social provider cannot be disconnected when it is the only linked access', function () {
    $user = User::factory()->create([
        'google_id' => 'google-123',
        'facebook_id' => null,
    ]);

    $this->actingAs($user)
        ->delete(route('account.social.disconnect', 'google'))
        ->assertRedirect(route('account.social-connections'))
        ->assertSessionHas('error');

    expect($user->refresh()->google_id)->toBe('google-123');
});

test('a social provider can be disconnected when another one remains linked', function () {
    $user = User::factory()->create([
        'google_id' => 'google-123',
        'facebook_id' => 'facebook-123',
    ]);

    $this->actingAs($user)
        ->delete(route('account.social.disconnect', 'google'))
        ->assertRedirect(route('account.social-connections'))
        ->assertSessionHas('success');

    expect($user->refresh()->google_id)->toBeNull()
        ->and($user->facebook_id)->toBe('facebook-123');
});
