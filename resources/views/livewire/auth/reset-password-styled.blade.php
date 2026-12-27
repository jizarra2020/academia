<div>
@php
    $siteName = \App\Models\Setting::get('site_name', 'ElitMaster Academy');
    $siteLogo = \App\Models\Setting::get('site_logo');
    $bunnyActive = \App\Models\Setting::get('bunny_active');
    $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
    $logoUrl = null;
    if ($siteLogo) {
        if ($bunnyActive && !empty($pullZone)) {
            $logoUrl = $pullZone . '/' . ltrim($siteLogo, '/');
        } elseif (str_starts_with($siteLogo, 'http')) {
            $logoUrl = $siteLogo;
        } else {
            $logoUrl = asset('storage/' . $siteLogo);
        }
    }
@endphp

<main class="login" role="main">
    <aside class="brand" aria-label="Información de marca">
        <a href="{{ route('home') }}" class="brand__logo" aria-label="{{ $siteName }}">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $siteName }}" style="height: 48px; width: auto;">
            @else
                <span class="brand__mark">{{ strtoupper(substr($siteName, 0, 1)) }}</span>
                <span>{{ $siteName }}</span>
            @endif
        </a>
        <div class="brand__hero">
            <span class="brand__eyebrow">
                <span class="dot" aria-hidden="true"></span>
                Seguridad
            </span>
            <h1 class="brand__title">
                Restablece tu <em>contraseña</em>
            </h1>
            <p class="brand__sub">
                Ingresa tu nueva contraseña para recuperar el acceso a tu cuenta.
            </p>
        </div>
        <div class="brand__art" aria-hidden="true">
            <div class="ring"></div>
            <div class="ring ring--1"></div>
            <div class="ring ring--2"></div>
            <div class="orb"></div>
            <span class="spark spark--1"></span>
            <span class="spark spark--2"></span>
            <span class="spark spark--3"></span>
            <span class="spark spark--4"></span>
        </div>
        <figure class="brand__quote">
            <p>“Cambió por completo la forma en que administramos nuestros proyectos. La interfaz se siente premium de verdad.”</p>
            <figcaption class="who">
                <span class="avatar" aria-hidden="true">CR</span>
                <span>Carla R. · Cliente desde 2024</span>
            </figcaption>
        </figure>
    </aside>

    <section class="formside" aria-label="Restablecer contraseña">
        <div class="formside__inner">
            <div class="formside__top">
                <a class="brand__logo" href="{{ route('home') }}" aria-label="Inicio">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $siteName }}" style="height: 38px; width: auto;">
                    @else
                        <span class="brand__mark">{{ strtoupper(substr($siteName, 0, 1)) }}</span>
                        <span>{{ $siteName }}</span>
                    @endif
                </a>
                <a class="link" href="{{ route('login') }}">Iniciar sesión</a>
            </div>

            <form wire:submit="resetPassword" class="card" novalidate>
                <header class="card__header">
                    <h2 class="card__title">Nueva contraseña</h2>
                    <p class="card__sub">Ingresa tu nueva contraseña segura para continuar.</p>
                </header>

                @if(session()->has('status'))
                <div class="alert alert--success" role="status">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" /><path d="M22 4 12 14.01l-3-3" /></svg>
                    <span>{{ session('status') }}</span>
                </div>
                @endif

                <div class="field @error('email') field--invalid @enderror">
                    <label class="field__label" for="email">Correo electrónico</label>
                    <div class="field__wrap">
                        <span class="field__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2.5" />
                                <path d="m3 7 9 6 9-6" />
                            </svg>
                        </span>
                        <input id="email" type="email" wire:model="email" inputmode="email" autocomplete="email" placeholder="tu@correo.com" required />
                    </div>
                    @error('email')
                    <div class="field__error" role="alert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
                </div>

                <div class="field @error('password') field--invalid @enderror" x-data="{ show: false }">
                    <label class="field__label" for="password">Nueva contraseña</label>
                    <div class="field__wrap">
                        <span class="field__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="11" width="16" height="10" rx="2.5" />
                                <path d="M8 11V8a4 4 0 1 1 8 0v3" />
                            </svg>
                        </span>
                        <input id="password" :type="show ? 'text' : 'password'" wire:model="password" autocomplete="new-password" placeholder="Mínimo 8 caracteres" required minlength="8" />
                        <button type="button" class="field__action" @click="show = !show" :aria-pressed="show" :aria-label="show ? 'Ocultar contraseña' : 'Mostrar contraseña'">
                            <svg x-show="!show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg x-show="show" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3l18 18" />
                                <path d="M10.6 6.2A10.8 10.8 0 0 1 12 6c6.5 0 10 6 10 6a17.6 17.6 0 0 1-3.2 4" />
                                <path d="M6.6 6.6A17.7 17.7 0 0 0 2 12s3.5 6 10 6a10.7 10.7 0 0 0 4.4-1" />
                                <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                    <div class="field__error" role="alert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
                </div>

                <div class="field" x-data="{ show: false }">
                    <label class="field__label" for="password_confirmation">Confirmar contraseña</label>
                    <div class="field__wrap">
                        <span class="field__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="11" width="16" height="10" rx="2.5" />
                                <path d="M8 11V8a4 4 0 1 1 8 0v3" />
                            </svg>
                        </span>
                        <input id="password_confirmation" :type="show ? 'text' : 'password'" wire:model="password_confirmation" autocomplete="new-password" placeholder="Repite tu contraseña" required />
                        <button type="button" class="field__action" @click="show = !show" :aria-pressed="show" :aria-label="show ? 'Ocultar contraseña' : 'Mostrar contraseña'">
                            <svg x-show="!show" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg x-show="show" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3l18 18" />
                                <path d="M10.6 6.2A10.8 10.8 0 0 1 12 6c6.5 0 10 6 10 6a17.6 17.6 0 0 1-3.2 4" />
                                <path d="M6.6 6.6A17.7 17.7 0 0 0 2 12s3.5 6 10 6a10.7 10.7 0 0 0 4.4-1" />
                                <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn" wire:loading.attr="disabled" wire:target="resetPassword">
                    <span>Restablecer contraseña</span>
                    <svg wire:loading.remove wire:target="resetPassword" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                    <span class="spinner" wire:loading wire:target="resetPassword" aria-hidden="true"></span>
                </button>

                <a href="{{ route('login') }}" class="btn btn--plain" style="margin-top: 12px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7" /></svg>
                    Volver al inicio de sesión
                </a>
            </form>
        </div>
    </section>
</main>
</div>
