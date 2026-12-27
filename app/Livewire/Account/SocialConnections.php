<?php

namespace App\Livewire\Account;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class SocialConnections extends Component
{
    /**
     * @return array<int, array<string, mixed>>
     */
    protected function providers(): array
    {
        $user = auth()->user();

        return [
            [
                'key' => 'google',
                'name' => 'Google',
                'icon' => 'logo-google',
                'enabled' => (bool) config('services.google.enabled'),
                'connected' => filled($user?->google_id),
                'can_disconnect' => filled($user?->google_id) && filled($user?->facebook_id),
                'description' => 'Usa tu cuenta de Google para entrar más rápido y recuperar acceso sin contraseña.',
            ],
            [
                'key' => 'facebook',
                'name' => 'Facebook',
                'icon' => 'logo-facebook',
                'enabled' => (bool) config('services.facebook.enabled'),
                'connected' => filled($user?->facebook_id),
                'can_disconnect' => filled($user?->facebook_id) && filled($user?->google_id),
                'description' => 'Conecta Facebook como acceso alternativo para iniciar sesión desde cualquier dispositivo.',
            ],
        ];
    }

    public function render(): View
    {
        return view('livewire.account.social-connections', [
            'providers' => $this->providers(),
        ])->layout('layouts.account');
    }
}
