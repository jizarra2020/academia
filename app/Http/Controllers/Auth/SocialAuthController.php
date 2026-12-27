<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\FacebookProvider;

class SocialAuthController extends Controller
{
    public function redirectToGoogle(): RedirectResponse
    {
        return $this->redirectToProvider('google');
    }

    public function handleGoogleCallback(): RedirectResponse
    {
        return $this->handleProviderCallback('google');
    }

    public function redirectToFacebook(): RedirectResponse
    {
        return $this->redirectToProvider('facebook');
    }

    public function handleFacebookCallback(): RedirectResponse
    {
        return $this->handleProviderCallback('facebook');
    }

    public function redirectToProviderConnection(string $provider): RedirectResponse
    {
        return $this->redirectToProvider($provider, 'connect');
    }

    public function disconnectProvider(Request $request, string $provider): RedirectResponse
    {
        abort_unless($this->isSupportedProvider($provider), 404);

        $user = $request->user();
        $socialIdColumn = $this->socialIdColumn($provider);

        if (blank($user->{$socialIdColumn})) {
            return redirect()
                ->route('account.social-connections')
                ->with('error', 'Tu cuenta de '.$this->providerLabel($provider).' no estaba conectada.');
        }

        if (! $this->canDisconnectProvider($user, $provider)) {
            return redirect()
                ->route('account.social-connections')
                ->with('error', 'Debes mantener al menos otra red social conectada antes de desconectar '.$this->providerLabel($provider).'.');
        }

        $user->forceFill([
            $socialIdColumn => null,
        ])->save();

        return redirect()
            ->route('account.social-connections')
            ->with('success', 'Tu cuenta de '.$this->providerLabel($provider).' fue desconectada correctamente.');
    }

    protected function redirectToProvider(string $provider, string $intent = 'login'): RedirectResponse
    {
        abort_unless($this->isSupportedProvider($provider), 404);
        abort_unless(config("services.{$provider}.enabled"), 404);

        session()->forget(['social_auth_action', 'social_auth_provider']);

        if ($intent === 'connect') {
            session([
                'social_auth_action' => 'connect',
                'social_auth_provider' => $provider,
            ]);
        }

        return $this->configuredProvider($provider)->redirect();
    }

    protected function handleProviderCallback(string $provider): RedirectResponse
    {
        abort_unless($this->isSupportedProvider($provider), 404);
        abort_unless(config("services.{$provider}.enabled"), 404);

        try {
            $socialUser = $this->configuredProvider($provider)->user();

            if (
                Auth::check()
                && session('social_auth_action') === 'connect'
                && session('social_auth_provider') === $provider
            ) {
                session()->forget(['social_auth_action', 'social_auth_provider']);

                return $this->connectProviderToAuthenticatedUser($socialUser, $provider);
            }

            session()->forget(['social_auth_action', 'social_auth_provider']);

            return $this->findOrCreateUser($socialUser, $provider);
        } catch (\Throwable $exception) {
            session()->forget(['social_auth_action', 'social_auth_provider']);

            Log::warning('Social authentication failed.', [
                'provider' => $provider,
                'message' => $exception->getMessage(),
                'user_id' => Auth::id(),
            ]);

            return redirect()
                ->route(Auth::check() ? 'account.social-connections' : 'login')
                ->with('error', $this->providerErrorMessage($provider));
        }
    }

    protected function findOrCreateUser(SocialiteUser $socialUser, string $provider): RedirectResponse
    {
        $socialIdColumn = $provider.'_id';
        $user = User::where($socialIdColumn, $socialUser->getId())->first();

        if (! $user) {
            $email = $socialUser->getEmail();

            if (blank($email)) {
                return redirect()
                    ->route('login')
                    ->with('error', 'No pudimos obtener tu correo desde '.$this->providerLabel($provider).'. Asegura que tu cuenta comparta el email o usa otro método de acceso.');
            }

            $user = User::where('email', $email)->first();

            if ($user) {
                $user->update([$socialIdColumn => $socialUser->getId()]);
            } else {
                $user = User::create([
                    'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'Usuario',
                    'email' => $email,
                    'password' => Hash::make(Str::random(24)),
                    $socialIdColumn => $socialUser->getId(),
                    'email_verified_at' => now(),
                ]);

                $user->assignRole('student');
            }
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        if ($user->hasRole(['super-admin', 'admin'])) {
            return redirect('/admin');
        }

        if ($user->hasRole('partner')) {
            return redirect('/panel-socios');
        }

        return redirect('/mi-cuenta');
    }

    protected function connectProviderToAuthenticatedUser(SocialiteUser $socialUser, string $provider): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $socialIdColumn = $this->socialIdColumn($provider);
        $existingUser = User::where($socialIdColumn, $socialUser->getId())->first();

        if ($existingUser && ! $existingUser->is($user)) {
            return redirect()
                ->route('account.social-connections')
                ->with('error', 'Esta cuenta de '.$this->providerLabel($provider).' ya está vinculada a otro usuario.');
        }

        $user->forceFill([
            $socialIdColumn => $socialUser->getId(),
        ])->save();

        return redirect()
            ->route('account.social-connections')
            ->with('success', 'Tu cuenta de '.$this->providerLabel($provider).' fue conectada correctamente.');
    }

    protected function configuredProvider(string $provider)
    {
        $driver = Socialite::driver($provider);

        if ($provider === 'facebook') {
            /** @var FacebookProvider $driver */
            $driver->fields(['name', 'email']);
        }

        return $driver;
    }

    protected function socialIdColumn(string $provider): string
    {
        return $provider.'_id';
    }

    protected function providerLabel(string $provider): string
    {
        return match ($provider) {
            'google' => 'Google',
            'facebook' => 'Facebook',
            default => ucfirst($provider),
        };
    }

    protected function providerErrorMessage(string $provider): string
    {
        if ($provider === 'facebook') {
            return 'Error al autenticar con Facebook. Revisa que la app esté en modo Live, que la URI de redirección coincida exactamente y que el permiso de email esté disponible.';
        }

        return 'Error al autenticar con Google. Por favor intenta de nuevo.';
    }

    protected function canDisconnectProvider(User $user, string $provider): bool
    {
        return collect($this->supportedProviders())
            ->reject(fn (string $supportedProvider): bool => $supportedProvider === $provider)
            ->contains(fn (string $supportedProvider): bool => filled($user->{$this->socialIdColumn($supportedProvider)}));
    }

    protected function isSupportedProvider(string $provider): bool
    {
        return in_array($provider, $this->supportedProviders(), true);
    }

    /**
     * @return array<int, string>
     */
    protected function supportedProviders(): array
    {
        return ['google', 'facebook'];
    }
}
