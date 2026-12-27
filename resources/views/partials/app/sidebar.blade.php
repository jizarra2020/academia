@php
    $siteName = \App\Models\Setting::get('site_name', 'ElitMaster Academy');
    $siteLogo = \App\Models\Setting::get('site_logo');
    $bunnyActive = \App\Models\Setting::get('bunny_active');
    $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');

    // Logo URL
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
    $linkClasses = 'flex items-center gap-3 px-3 py-2.5 text-gray-400 hover:bg-gold-400/10 hover:text-gold-400 rounded-xl transition-all group';
    $activeClasses = '!bg-gold-400/10 !text-gold-400';
@endphp

@persist('app-sidebar')
<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out" style="background-color: var(--theme-sidebar-bg, #000000); border-right: 1px solid var(--theme-sidebar-border, #1f2937);">
    <div class="h-20 shrink-0 flex items-center px-4" style="border-bottom: 1px solid var(--theme-sidebar-border, #1f2937);">
        <a href="{{ route('home') }}" class="flex items-center gap-2" wire:navigate>
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="h-10 w-auto">
            @else
                <div class="w-8 h-8 bg-gold-400 rounded-lg flex items-center justify-center text-black font-bold text-xl">
                    {{ substr($siteName, 0, 1) }}
                </div>
                <span class="text-xl font-display font-bold text-white tracking-wide">{{ $siteName }}</span>
            @endif
        </a>
    </div>

    <div class="p-4 pt-0 space-y-8 overflow-y-auto flex-1">
        <div>
            <h3 class="-mx-4 px-6 py-3 text-sm font-bold uppercase tracking-wider mb-4 shadow-sm" style="background: linear-gradient(45deg, var(--theme-sidebar-grad-start, #D1A51A), var(--theme-sidebar-grad-mid, #FFE71D), var(--theme-sidebar-grad-end, #DFB619)); color: var(--theme-sidebar-grad-text, #000000);">
                Menú Principal
            </h3>

            <ul class="space-y-1">
                <li>
                    <a href="{{ route('home') }}"
                       class="{{ $linkClasses }}"
                       wire:navigate
                       wire:current.exact="{{ $activeClasses }}">
                        <ion-icon wire:ignore name="home" class="text-xl transition-colors"></ion-icon>
                        <span class="font-medium">Inicio</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('pricing') }}"
                       class="{{ $linkClasses }}"
                       wire:navigate
                       wire:current.exact="{{ $activeClasses }}">
                        <ion-icon wire:ignore name="pricetags" class="text-xl transition-colors"></ion-icon>
                        <span class="font-medium">Precios</span>
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <h3 class="-mx-4 px-6 py-3 text-sm font-bold uppercase tracking-wider mb-4 shadow-sm" style="background: linear-gradient(45deg, var(--theme-sidebar-grad-start, #D1A51A), var(--theme-sidebar-grad-mid, #FFE71D), var(--theme-sidebar-grad-end, #DFB619)); color: var(--theme-sidebar-grad-text, #000000);">
                Mercado
            </h3>

            <ul class="space-y-1">
                <li>
                    <a href="{{ route('courses.index') }}"
                       class="{{ $linkClasses }}"
                       wire:navigate
                       wire:current="{{ $activeClasses }}">
                        <ion-icon wire:ignore name="play-circle" class="text-xl transition-colors"></ion-icon>
                        <span class="font-medium">Cursos</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('packages.index') }}"
                       class="{{ $linkClasses }}"
                       wire:navigate
                       wire:current="{{ $activeClasses }}">
                        <ion-icon wire:ignore name="cube" class="text-xl transition-colors"></ion-icon>
                        <span class="font-medium">Paquetes</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('recursos.index') }}"
                       class="{{ $linkClasses }}"
                       wire:navigate
                       wire:current="{{ $activeClasses }}">
                        <ion-icon wire:ignore name="library" class="text-xl transition-colors"></ion-icon>
                        <span class="font-medium">Recursos</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('services.index') }}"
                       class="{{ $linkClasses }}"
                       wire:navigate
                       wire:current="{{ $activeClasses }}">
                        <ion-icon wire:ignore name="briefcase" class="text-xl transition-colors"></ion-icon>
                        <span class="font-medium">Servicios</span>
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <h3 class="-mx-4 px-6 py-3 text-sm font-bold uppercase tracking-wider mb-4 shadow-sm" style="background: linear-gradient(45deg, var(--theme-sidebar-grad-start, #D1A51A), var(--theme-sidebar-grad-mid, #FFE71D), var(--theme-sidebar-grad-end, #DFB619)); color: var(--theme-sidebar-grad-text, #000000);">
                Extras
            </h3>

            <ul class="space-y-1">
                <li>
                    <a href="{{ route('prompts.index') }}"
                       class="{{ $linkClasses }}"
                       wire:navigate
                       wire:current="{{ $activeClasses }}">
                        <ion-icon wire:ignore name="map" class="text-xl transition-colors"></ion-icon>
                        <span class="font-medium">Prompts IA</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('blog.index') }}"
                       class="{{ $linkClasses }}"
                       wire:navigate
                       wire:current="{{ $activeClasses }}">
                        <ion-icon wire:ignore name="newspaper" class="text-xl transition-colors"></ion-icon>
                        <span class="font-medium">Blog</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="p-4 pt-0 shrink-0" style="border-top: 1px solid var(--theme-sidebar-border, #1f2937);">
        <h3 class="-mx-4 px-6 py-3 text-sm font-bold uppercase tracking-wider mb-4 shadow-sm" style="background: linear-gradient(45deg, var(--theme-sidebar-grad-start, #D1A51A), var(--theme-sidebar-grad-mid, #FFE71D), var(--theme-sidebar-grad-end, #DFB619)); color: var(--theme-sidebar-grad-text, #000000);">
            Socios
        </h3>

        <ul class="space-y-1">
            <li>
                <a href="{{ route('affiliates') }}"
                   class="{{ $linkClasses }}"
                   wire:navigate
                   wire:current.exact="{{ $activeClasses }}">
                    <ion-icon wire:ignore name="share-social" class="text-xl transition-colors"></ion-icon>
                    <span class="font-medium">Afiliados</span>
                </a>
            </li>

            {{--
            <li>
                <a href="{{ route('instructors') }}"
                   class="{{ $linkClasses }}"
                   wire:navigate
                   wire:current.exact="{{ $activeClasses }}">
                    <ion-icon wire:ignore name="school" class="text-xl transition-colors"></ion-icon>
                    <span class="font-medium">Instructores</span>
                </a>
            </li>
            --}}

            <li>
                <a href="{{ route('vip') }}"
                   class="{{ $linkClasses }}"
                   wire:navigate
                   wire:current.exact="{{ $activeClasses }}">
                    <ion-icon wire:ignore name="diamond" class="text-xl transition-colors"></ion-icon>
                    <span class="font-medium">Socios VIP</span>
                </a>
            </li>
        </ul>
    </div>
</aside>
@endpersist