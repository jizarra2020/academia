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
    $googleOn = config('services.google.enabled');
    $facebookOn = config('services.facebook.enabled');
    $socialOn = $googleOn || $facebookOn;

    $captchaProvider = \App\Models\Setting::get('captcha_provider', 'none');
    $turnstileSiteKey = \App\Models\Setting::get('cloudflare_turnstile_site_key');
    $recaptchaSiteKey = \App\Models\Setting::get('google_recaptcha_site_key');
@endphp

@if($captchaProvider === 'cloudflare')
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit" async defer></script>
@elseif($captchaProvider === 'google')
    <script src="https://www.google.com/recaptcha/api.js?render=explicit" async defer></script>
@endif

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
                Te damos la bienvenida a Elitmaster Academy
            </span>
            <h1 class="brand__title">
                Cursos, <em>servicios</em>, <em>recursos</em> y mucho más.
            </h1>
            <p class="brand__sub">
                Accede a contenido exclusivo y obtén beneficios únicos como miembro de Elitmaster Academy.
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
            <p>“La mejor plataforma para acceder a contenido exclusivo y obtener beneficios únicos como miembro de Elitmaster Academy.”</p>
            <figcaption class="who">
                <span class="avatar" aria-hidden="true">JG</span>
                <span>Jorge G. · Cliente desde 2025</span>
            </figcaption>
        </figure>
    </aside>

    <section class="formside" aria-label="Formulario de acceso">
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
                @if($mode === 'login')
                    <button type="button" class="link" wire:click="switchMode('register')">Crear cuenta</button>
                @else
                    <button type="button" class="link" wire:click="switchMode('login')">Iniciar sesión</button>
                @endif
            </div>

            {{-- ============ LOGIN ============ --}}
            @if($mode === 'login')
            <form wire:submit="login" wire:key="form-login" class="card" novalidate>
                <header class="card__header">
                    <h2 class="card__title">Bienvenido de vuelta</h2>
                    <p class="card__sub">Ingresa con tu cuenta para continuar. ¿Aún no tienes una? <button type="button" wire:click="switchMode('register')">Crear cuenta</button>.</p>
                </header>

                @if(session('error'))
                <div class="alert alert--error" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                <div class="field @error('login_email') field--invalid @enderror">
                    <label class="field__label" for="login_email">Correo electrónico</label>
                    <div class="field__wrap">
                        <span class="field__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2.5" />
                                <path d="m3 7 9 6 9-6" />
                            </svg>
                        </span>
                        <input id="login_email" type="email" wire:model="login_email" inputmode="email" autocomplete="username" placeholder="tu@correo.com" required />
                    </div>
                    @error('login_email')
                    <div class="field__error" role="alert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
                </div>

                <div class="field @error('login_password') field--invalid @enderror" x-data="{ show: false }">
                    <label class="field__label" for="login_password">Contraseña</label>
                    <div class="field__wrap">
                        <span class="field__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="11" width="16" height="10" rx="2.5" />
                                <path d="M8 11V8a4 4 0 1 1 8 0v3" />
                            </svg>
                        </span>
                        <input id="login_password" :type="show ? 'text' : 'password'" wire:model="login_password" autocomplete="current-password" placeholder="••••••••" required />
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
                    @error('login_password')
                    <div class="field__error" role="alert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
                </div>

                <div class="row">
                    <label class="check">
                        <input type="checkbox" wire:model="remember" />
                        <span class="check__box" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7" /></svg>
                        </span>
                        <span class="check__label">Recordar sesión</span>
                    </label>
                    <button type="button" class="link" wire:click="switchMode('forgot')">¿Olvidaste tu contraseña?</button>
                </div>

                @if($captchaProvider === 'cloudflare')
                    <div x-data="{
                        init() {
                            let renderCaptcha = () => {
                                if (typeof turnstile !== 'undefined') {
                                    turnstile.render(this.$refs.captcha, {
                                        sitekey: '{{ $turnstileSiteKey }}',
                                        callback: (token) => $wire.set('captcha_token', token),
                                        theme: 'dark'
                                    });
                                } else {
                                    setTimeout(renderCaptcha, 100);
                                }
                            };
                            renderCaptcha();
                        }
                    }" style="margin-top: 16px;">
                        <div x-ref="captcha" wire:ignore></div>
                        @error('captcha')
                        <div class="field__error" role="alert" style="margin-top: 8px;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>
                @elseif($captchaProvider === 'google')
                    <div x-data="{
                        init() {
                            let renderCaptcha = () => {
                                if (typeof grecaptcha !== 'undefined' && typeof grecaptcha.render !== 'undefined') {
                                    grecaptcha.ready(() => {
                                        grecaptcha.render(this.$refs.captcha, {
                                            sitekey: '{{ $recaptchaSiteKey }}',
                                            callback: (token) => $wire.set('captcha_token', token),
                                            theme: 'dark'
                                        });
                                    });
                                } else {
                                    setTimeout(renderCaptcha, 100);
                                }
                            };
                            renderCaptcha();
                        }
                    }" style="margin-top: 16px;">
                        <div x-ref="captcha" wire:ignore></div>
                        @error('captcha')
                        <div class="field__error" role="alert" style="margin-top: 8px;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>
                @endif

                <button type="submit" class="btn" style="margin-top: 16px;" wire:loading.attr="disabled" wire:target="login">
                    <span>Iniciar sesión</span>
                    <svg wire:loading.remove wire:target="login" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                    <span class="spinner" wire:loading wire:target="login" aria-hidden="true"></span>
                </button>

                @if($socialOn)
                <div class="divider" role="separator" aria-label="o continúa con">
                    <span>o continúa con</span>
                </div>
                <div class="social {{ ($googleOn && $facebookOn) ? '' : 'social--single' }}">
                    @if($googleOn)
                    <a href="{{ route('auth.google') }}" class="social__btn" aria-label="Continuar con Google">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#FFC107" d="M21.8 12.2c0-.7-.1-1.4-.2-2H12v3.8h5.5c-.2 1.3-1 2.4-2.1 3.1v2.6h3.4c2-1.8 3-4.5 3-7.5Z"/>
                            <path fill="#FF3D00" d="M12 22c2.7 0 5-.9 6.7-2.4l-3.4-2.6c-.9.6-2.1 1-3.3 1-2.6 0-4.7-1.7-5.5-4.1H3v2.6C4.7 19.7 8.1 22 12 22Z"/>
                            <path fill="#4CAF50" d="M6.5 13.9c-.2-.6-.3-1.2-.3-1.9s.1-1.3.3-1.9V7.5H3a10 10 0 0 0 0 9l3.5-2.6Z"/>
                            <path fill="#1976D2" d="M12 5.9c1.5 0 2.8.5 3.8 1.5l2.9-2.9C17 2.9 14.7 2 12 2 8.1 2 4.7 4.3 3 7.5l3.5 2.6c.8-2.4 2.9-4.1 5.5-4.1Z"/>
                        </svg>
                        Google
                    </a>
                    @endif
                    @if($facebookOn)
                    <a href="{{ route('auth.facebook') }}" class="social__btn" aria-label="Continuar con Facebook">
                        <svg viewBox="0 0 24 24" fill="#1877F2" aria-hidden="true">
                            <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/>
                        </svg>
                        Facebook
                    </a>
                    @endif
                </div>
                @endif

                <p class="signup">
                    ¿Aún no tienes cuenta?
                    <button type="button" wire:click="switchMode('register')">Crear cuenta gratis</button>
                </p>
            </form>
            @endif

            {{-- ============ REGISTRO ============ --}}
            @if($mode === 'register')
            <form wire:submit="register" wire:key="form-register" class="card" novalidate
                  x-data="{ step: {{ ($errors->any() || ! $socialOn) ? "'email'" : "'social'" }} }">
                <header class="card__header">
                    <h2 class="card__title">Crea tu cuenta</h2>
                    <p class="card__sub">Únete para acceder a beneficios exclusivos. ¿Ya tienes cuenta? <button type="button" wire:click="switchMode('login')">Iniciar sesión</button>.</p>
                </header>

                @if($sponsor)
                <div class="sponsor">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" width="18" height="18" style="color: var(--gold-2); flex-shrink: 0;">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <span>Invitado por <strong>{{ $sponsor->name }}</strong></span>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert--error" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                @if($socialOn)
                <div x-show="step === 'social'">
                    <div class="social {{ ($googleOn && $facebookOn) ? '' : 'social--single' }}" style="margin-bottom: 24px;">
                        @if($googleOn)
                        <a href="{{ route('auth.google') }}" class="social__btn" aria-label="Continuar con Google">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#FFC107" d="M21.8 12.2c0-.7-.1-1.4-.2-2H12v3.8h5.5c-.2 1.3-1 2.4-2.1 3.1v2.6h3.4c2-1.8 3-4.5 3-7.5Z"/>
                                <path fill="#FF3D00" d="M12 22c2.7 0 5-.9 6.7-2.4l-3.4-2.6c-.9.6-2.1 1-3.3 1-2.6 0-4.7-1.7-5.5-4.1H3v2.6C4.7 19.7 8.1 22 12 22Z"/>
                                <path fill="#4CAF50" d="M6.5 13.9c-.2-.6-.3-1.2-.3-1.9s.1-1.3.3-1.9V7.5H3a10 10 0 0 0 0 9l3.5-2.6Z"/>
                                <path fill="#1976D2" d="M12 5.9c1.5 0 2.8.5 3.8 1.5l2.9-2.9C17 2.9 14.7 2 12 2 8.1 2 4.7 4.3 3 7.5l3.5 2.6c.8-2.4 2.9-4.1 5.5-4.1Z"/>
                            </svg>
                            Google
                        </a>
                        @endif
                        @if($facebookOn)
                        <a href="{{ route('auth.facebook') }}" class="social__btn" aria-label="Continuar con Facebook">
                            <svg viewBox="0 0 24 24" fill="#1877F2" aria-hidden="true">
                                <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/>
                            </svg>
                            Facebook
                        </a>
                        @endif
                    </div>
                    <div class="divider" role="separator" aria-label="o regístrate con correo">
                        <span>o regístrate con correo</span>
                    </div>
                    <button type="button" class="btn btn--ghost" @click="step = 'email'">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2.5" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>
                        Continuar con Email
                    </button>
                </div>
                @endif

                <div @if($socialOn) x-show="step === 'email'" x-cloak @endif>
                    <div class="field--grid">
                        <div class="field @error('first_name') field--invalid @enderror">
                            <label class="field__label" for="first_name">Nombre</label>
                            <div class="field__wrap">
                                <span class="field__icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                </span>
                                <input id="first_name" type="text" wire:model="first_name" autocomplete="given-name" placeholder="Tu nombre" required />
                            </div>
                            @error('first_name')
                            <div class="field__error" role="alert">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                                <span>{{ $message }}</span>
                            </div>
                            @enderror
                        </div>
                        <div class="field @error('last_name') field--invalid @enderror">
                            <label class="field__label" for="last_name">Apellido</label>
                            <div class="field__wrap">
                                <span class="field__icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                </span>
                                <input id="last_name" type="text" wire:model="last_name" autocomplete="family-name" placeholder="Tu apellido" required />
                            </div>
                            @error('last_name')
                            <div class="field__error" role="alert">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                                <span>{{ $message }}</span>
                            </div>
                            @enderror
                        </div>
                    </div>

                    <div class="field @error('register_email') field--invalid @enderror">
                        <label class="field__label" for="register_email">Correo electrónico</label>
                        <div class="field__wrap">
                            <span class="field__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="5" width="18" height="14" rx="2.5" />
                                    <path d="m3 7 9 6 9-6" />
                                </svg>
                            </span>
                            <input id="register_email" type="email" wire:model="register_email" inputmode="email" autocomplete="email" placeholder="tu@correo.com" required />
                        </div>
                        @error('register_email')
                        <div class="field__error" role="alert">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>

                    <div class="field @error('register_password') field--invalid @enderror" x-data="{ show: false }">
                        <label class="field__label" for="register_password">Contraseña</label>
                        <div class="field__wrap">
                            <span class="field__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="4" y="11" width="16" height="10" rx="2.5" />
                                    <path d="M8 11V8a4 4 0 1 1 8 0v3" />
                                </svg>
                            </span>
                            <input id="register_password" :type="show ? 'text' : 'password'" wire:model="register_password" autocomplete="new-password" placeholder="Mínimo 8 caracteres" required minlength="8" />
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
                        @error('register_password')
                        <div class="field__error" role="alert">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>

                    <div class="field" x-data="{ show: false }">
                        <label class="field__label" for="register_password_confirmation">Confirmar contraseña</label>
                        <div class="field__wrap">
                            <span class="field__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="4" y="11" width="16" height="10" rx="2.5" />
                                    <path d="M8 11V8a4 4 0 1 1 8 0v3" />
                                </svg>
                            </span>
                            <input id="register_password_confirmation" :type="show ? 'text' : 'password'" wire:model="register_password_confirmation" autocomplete="new-password" placeholder="Repite tu contraseña" required />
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

                    @if($captchaProvider === 'cloudflare')
                        <div x-data="{
                            init() {
                                let renderCaptcha = () => {
                                    if (typeof turnstile !== 'undefined') {
                                        turnstile.render(this.$refs.captcha, {
                                            sitekey: '{{ $turnstileSiteKey }}',
                                            callback: (token) => $wire.set('captcha_token', token),
                                            theme: 'dark'
                                        });
                                    } else {
                                        setTimeout(renderCaptcha, 100);
                                    }
                                };
                                renderCaptcha();
                            }
                        }" style="margin-top: 16px;">
                            <div x-ref="captcha" wire:ignore></div>
                            @error('captcha')
                            <div class="field__error" role="alert" style="margin-top: 8px;">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                                <span>{{ $message }}</span>
                            </div>
                            @enderror
                        </div>
                    @elseif($captchaProvider === 'google')
                        <div x-data="{
                            init() {
                                let renderCaptcha = () => {
                                    if (typeof grecaptcha !== 'undefined' && typeof grecaptcha.render !== 'undefined') {
                                        grecaptcha.ready(() => {
                                            grecaptcha.render(this.$refs.captcha, {
                                                sitekey: '{{ $recaptchaSiteKey }}',
                                                callback: (token) => $wire.set('captcha_token', token),
                                                theme: 'dark'
                                            });
                                        });
                                    } else {
                                        setTimeout(renderCaptcha, 100);
                                    }
                                };
                                renderCaptcha();
                            }
                        }" style="margin-top: 16px;">
                            <div x-ref="captcha" wire:ignore></div>
                            @error('captcha')
                            <div class="field__error" role="alert" style="margin-top: 8px;">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                                <span>{{ $message }}</span>
                            </div>
                            @enderror
                        </div>
                    @endif

                    <button type="submit" class="btn" style="margin-top: 24px;" wire:loading.attr="disabled" wire:target="register">
                        <span>Crear cuenta</span>
                        <svg wire:loading.remove wire:target="register" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                        <span class="spinner" wire:loading wire:target="register" aria-hidden="true"></span>
                    </button>

                    @if($socialOn)
                    <button type="button" class="btn btn--plain" style="margin-top: 12px;" @click="step = 'social'">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7" /></svg>
                        Atrás
                    </button>
                    @endif
                </div>

                <p class="legal">
                    Al registrarte aceptas nuestros
                    <a href="{{ route('legal.terms') }}" target="_blank">Términos</a> y la
                    <a href="{{ route('legal.privacy') }}" target="_blank">Política de privacidad</a>.
                </p>
            </form>
            @endif

            {{-- ============ RECUPERAR CONTRASEÑA ============ --}}
            @if($mode === 'forgot')
            <form wire:submit="forgotPassword" wire:key="form-forgot" class="card" novalidate>
                <header class="card__header">
                    <h2 class="card__title">Recuperar contraseña</h2>
                    <p class="card__sub">Ingresa tu correo y te enviaremos un enlace para restablecerla.</p>
                </header>

                @if(session()->has('status'))
                <div class="alert alert--success" role="status">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" /><path d="M22 4 12 14.01l-3-3" /></svg>
                    <span>{{ session('status') }}</span>
                </div>
                @endif

                <div class="field @error('forgot_email') field--invalid @enderror">
                    <label class="field__label" for="forgot_email">Correo electrónico</label>
                    <div class="field__wrap">
                        <span class="field__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2.5" />
                                <path d="m3 7 9 6 9-6" />
                            </svg>
                        </span>
                        <input id="forgot_email" type="email" wire:model="forgot_email" inputmode="email" autocomplete="email" placeholder="tu@correo.com" required />
                    </div>
                    @error('forgot_email')
                    <div class="field__error" role="alert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
                </div>

                @if($captchaProvider === 'cloudflare')
                    <div x-data="{
                        init() {
                            let renderCaptcha = () => {
                                if (typeof turnstile !== 'undefined') {
                                    turnstile.render(this.$refs.captcha, {
                                        sitekey: '{{ $turnstileSiteKey }}',
                                        callback: (token) => $wire.set('captcha_token', token),
                                        theme: 'dark'
                                    });
                                } else {
                                    setTimeout(renderCaptcha, 100);
                                }
                            };
                            renderCaptcha();
                        }
                    }" style="margin-top: 16px;">
                        <div x-ref="captcha" wire:ignore></div>
                        @error('captcha')
                        <div class="field__error" role="alert" style="margin-top: 8px;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>
                @elseif($captchaProvider === 'google')
                    <div x-data="{
                        init() {
                            let renderCaptcha = () => {
                                if (typeof grecaptcha !== 'undefined' && typeof grecaptcha.render !== 'undefined') {
                                    grecaptcha.ready(() => {
                                        grecaptcha.render(this.$refs.captcha, {
                                            sitekey: '{{ $recaptchaSiteKey }}',
                                            callback: (token) => $wire.set('captcha_token', token),
                                            theme: 'dark'
                                        });
                                    });
                                } else {
                                    setTimeout(renderCaptcha, 100);
                                }
                            };
                            renderCaptcha();
                        }
                    }" style="margin-top: 16px;">
                        <div x-ref="captcha" wire:ignore></div>
                        @error('captcha')
                        <div class="field__error" role="alert" style="margin-top: 8px;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M12 8v5M12 16h.01" /></svg>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>
                @endif

                <button type="submit" class="btn" style="margin-top: 16px;" wire:loading.attr="disabled" wire:target="forgotPassword">
                    <span>Enviar enlace de recuperación</span>
                    <svg wire:loading.remove wire:target="forgotPassword" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                    <span class="spinner" wire:loading wire:target="forgotPassword" aria-hidden="true"></span>
                </button>

                <button type="button" class="btn btn--plain" style="margin-top: 12px;" wire:click="switchMode('login')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7" /></svg>
                    Volver al inicio de sesión
                </button>
            </form>
            @endif
        </div>
    </section>
</main>

<script src="{{ asset('js/fingerprint.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', async function() {
        if (typeof window.Livewire === 'undefined') {
            console.warn('Livewire not available for fingerprinting');
            return;
        }
        if (typeof DeviceFingerprinter === 'undefined') {
            console.warn('DeviceFingerprinter not available');
            return;
        }
        const fingerprinter = new DeviceFingerprinter();
        try {
            const data = await fingerprinter.getData();
            const component = Livewire.find(document.querySelector('[wire\\:id]')?.getAttribute('wire:id'));
            if (component) {
                component.set('fingerprint_hash', data.fingerprint_hash);
                component.set('fingerprint_data', data);
                console.log('Device fingerprint collected');
            }
        } catch (error) {
            console.warn('Fingerprint collection skipped:', error.message);
        }
    });
</script>
</div>
