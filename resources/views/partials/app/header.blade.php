@php
    $siteName = \App\Models\Setting::get('site_name', 'ElitMaster Academy');
    $siteLogo = \App\Models\Setting::get('site_logo');
    $bunnyActive = \App\Models\Setting::get('bunny_active');
    $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');

    $headerLogoUrl = null;
    if ($siteLogo) {
        if ($bunnyActive && !empty($pullZone)) {
            $headerLogoUrl = $pullZone . '/' . ltrim($siteLogo, '/');
        } elseif (str_starts_with($siteLogo, 'http')) {
            $headerLogoUrl = $siteLogo;
        } else {
            $headerLogoUrl = asset('storage/' . $siteLogo);
        }
    }
@endphp

<header class="h-20 flex items-center justify-between px-4 lg:px-8 sticky top-0 z-50" style="background-color: var(--theme-header-bg, #000000); border-bottom: 1px solid var(--theme-header-border, #1f2937);">
    <div class="flex items-center gap-4 flex-shrink min-w-0 md:w-full md:max-w-xl">
        <button onclick="toggleSidebar()" class="lg:hidden p-2 text-white hover:text-gold-400 flex-shrink-0">
            <ion-icon name="menu-outline" class="text-2xl"></ion-icon>
        </button>

        {{-- Logo visible solo en móvil (cuando el sidebar está oculto) --}}
        <a href="{{ route('home') }}" class="lg:hidden flex items-center gap-2 flex-shrink-0" wire:navigate>
            @if($headerLogoUrl)
                <img src="{{ $headerLogoUrl }}" alt="{{ $siteName }}" class="h-9 w-auto">
            @else
                <div class="w-8 h-8 bg-gold-400 rounded-lg flex items-center justify-center text-black font-bold text-xl">
                    {{ substr($siteName, 0, 1) }}
                </div>
                <span class="text-lg font-display font-bold text-white tracking-wide">{{ $siteName }}</span>
            @endif
        </a>

        <div class="hidden md:block w-full">
            @livewire('global-search')
        </div>
    </div>
    <div class="flex items-center gap-2 sm:gap-3 lg:gap-6 flex-shrink-0">
        @livewire('currency-selector')

        @livewire('cart.cart-tray')


        @livewire('notifications.notification-tray')


        @auth
        <div class="relative" x-data="{ open: false }" @click.away="open = false">
            <button @click="open = !open" class="flex items-center gap-3 focus:outline-none group">
                <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}"
                     class="w-9 h-9 rounded-full object-cover border-2 border-transparent group-hover:border-gold-400 transition-all">
                <div class="hidden md:block text-left">
                    <p class="text-sm font-semibold text-white leading-tight">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gold-400">{{ Auth::user()->currentPlan?->name ?? 'Gratuito' }}</p>
                </div>
                <ion-icon wire:ignore name="chevron-down-outline" class="text-gray-500 text-xs hidden md:block transition-transform" :class="open ? 'rotate-180' : ''"></ion-icon>
            </button>
            <div x-show="open" x-cloak
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute right-0 top-full mt-2 w-48 bg-dark-card border border-gray-700 rounded-xl shadow-2xl z-[100]">
                <div class="py-1">
                    <a href="{{ route('account.index') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-dark-hover hover:text-gold-400" wire:navigate>Mi Cuenta</a>
                    <a href="{{ route('account.purchases') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-dark-hover hover:text-gold-400" wire:navigate>Mis Compras</a>
                    <a href="{{ route('account.courses') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-dark-hover hover:text-gold-400" wire:navigate>Mis Cursos</a>
                    @if(Auth::user()->hasRole('partner'))
                    <a href="{{ route('partner.dashboard') }}" target="_blank" class="block px-4 py-2 text-sm text-gray-300 hover:bg-dark-hover hover:text-gold-400">Panel Socios</a>
                    @endif
                    @if(Auth::user()->hasRole(['admin', 'super-admin']))
                    <a href="{{ route('admin.dashboard') }}" target="_blank" class="block px-4 py-2 text-sm text-gray-300 hover:bg-dark-hover hover:text-gold-400">Admin Panel</a>
                    @endif
                    <a href="{{ route('account.settings') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-dark-hover hover:text-gold-400" wire:navigate>Configuración</a>
                    <hr class="border-gray-700 my-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-dark-hover">
                            Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @else
        <div class="flex items-center gap-2">
            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-white hover:text-gold-400 transition-colors" wire:navigate>
                Acceso
            </a>
            <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-bold bg-gold-400 hover:bg-gold-500 text-black rounded-lg transition-colors" wire:navigate>
                Crear cuenta
            </a>
        </div>
        @endauth
    </div>
</header>
