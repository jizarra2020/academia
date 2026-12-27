@php
    // Helper function to resolve asset URLs (Local vs Bunny) - same as in settings
    $getAssetUrl = function($path) {
        if (!$path) return null;
        $bunnyActive = \App\Models\Setting::get('bunny_active');
        if ($bunnyActive) {
            $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
            if (empty($pullZone)) return \Illuminate\Support\Facades\Storage::disk('bunny')->url($path);
            return $pullZone . '/' . ltrim($path, '/');
        }
        return \Illuminate\Support\Facades\Storage::url($path);
    };

    $siteLogo = \App\Models\Setting::get('site_logo');
    $siteName = \App\Models\Setting::get('site_name', 'AdminPanel');
    $logoUrl = $siteLogo ? $getAssetUrl($siteLogo) : null;
@endphp
<aside class="fixed inset-y-0 left-0 z-50 w-64 bg-dark-card border-r border-dark-border flex flex-col transition-transform duration-300 transform -translate-x-full lg:translate-x-0" id="sidebar">
    <div class="h-16 flex items-center px-6 border-b border-dark-border">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 group">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="h-8 object-contain group-hover:scale-105 transition-transform">
            @else
                <div class="w-8 h-8 bg-gold-400 rounded-lg flex items-center justify-center text-black font-bold text-xl group-hover:scale-110 transition-transform">EA</div>
                <span class="text-xl font-display font-bold text-white tracking-wide">Admin<span class="text-gold-400">Panel</span></span>
            @endif
        </a>
    </div>
    <nav class="flex-1 overflow-y-auto p-4 space-y-6">
        <div>
            <p class="px-2 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">General</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.dashboard') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all">
                        <ion-icon name="grid-outline" class="text-lg {{ request()->routeIs('admin.dashboard') ? '' : 'group-hover:text-gold-400' }}"></ion-icon>
                        <span class="font-medium text-sm">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.users.*') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="people-outline" class="text-lg {{ request()->routeIs('admin.users.*') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Usuarios</span>
                    </a>
                </li>
                @if(auth()->user()->hasRole('super-admin'))
                <li>
                    <a href="{{ route('admin.roles.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.roles.*') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="shield-outline" class="text-lg {{ request()->routeIs('admin.roles.*') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Roles y Permisos</span>
                    </a>
                </li>
                @endif
                <li>
                    <a href="{{ route('admin.affiliates.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.affiliates.*') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="person-add-outline" class="text-lg {{ request()->routeIs('admin.affiliates.*') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Afiliados</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.achievements.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.achievements.*') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="trophy-outline" class="text-lg {{ request()->routeIs('admin.achievements.*') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Logros</span>
                    </a>
                </li>
            </ul>
        </div>
        <div>
            <p class="px-2 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Gestión</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.prompts.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.prompts.*') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group justify-between">
                        <div class="flex items-center gap-3">
                            <ion-icon name="sparkles-outline" class="text-lg {{ request()->routeIs('admin.prompts.*') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                            <span class="font-medium text-sm">Prompts</span>
                        </div>
                        <span class="bg-red-500/20 text-red-400 text-[10px] font-bold px-2 py-0.5 rounded-full">5</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.courses.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.courses.*') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="videocam-outline" class="text-lg {{ request()->routeIs('admin.courses.*') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Cursos</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.resources.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.resources.*') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="library-outline" class="text-lg {{ request()->routeIs('admin.resources.*') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Recursos</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.blog.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.blog.*') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="book-outline" class="text-lg {{ request()->routeIs('admin.blog.*') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Blogs</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.comments.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.comments.*') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="chatbubbles-outline" class="text-lg {{ request()->routeIs('admin.comments.*') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Comentarios</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.services.*') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="business-outline" class="text-lg {{ request()->routeIs('admin.services.*') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Servicios</span>
                    </a>
                </li>
            </ul>
        </div>
        <div>
            <p class="px-2 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Finanzas</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.plans.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.plans.*') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="card-outline" class="text-lg {{ request()->routeIs('admin.plans.*') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Planes de membresía</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.finance.transactions') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.finance.transactions') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="wallet-outline" class="text-lg {{ request()->routeIs('admin.finance.transactions') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Transacciones</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.finance.payouts') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.finance.payouts') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="cash-outline" class="text-lg {{ request()->routeIs('admin.finance.payouts') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Pagos Partner</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.home-ads.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.home-ads.*') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="megaphone-outline" class="text-lg {{ request()->routeIs('admin.home-ads.*') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Anuncios</span>
                    </a>
                </li>
            </ul>
        </div>
        <div>
            <p class="px-2 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Extras</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('admin.extras.appearance') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.extras.appearance*') ? 'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' : 'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' }} transition-all group">
                        <ion-icon name="color-palette-outline" class="text-lg {{ request()->routeIs('admin.extras.appearance*') ? '' : 'group-hover:text-gold-400' }} transition-colors"></ion-icon>
                        <span class="font-medium text-sm">Apariencia</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    <div class="p-4 border-t border-dark-border bg-dark-bg/20">
        <div class="flex items-center gap-3">
            <div class="overflow-hidden">
                <h4 class="text-sm font-bold text-white truncate">Configuración</h4>

                @if(auth()->user()->hasRole('super-admin'))
                <a href="{{ route('admin.settings.index') }}" class="text-[10px] {{ request()->routeIs('admin.settings.index') ? 'text-gold-400' : 'text-gray-400' }} hover:text-gold-400 transition-colors font-medium flex items-center gap-1">
                    <ion-icon name="settings-outline"></ion-icon> Ajustes del sitio
                </a>
                @endif
                <a href="{{ route('admin.legal.index') }}" class="text-[10px] {{ request()->routeIs('admin.legal.index') ? 'text-gold-400' : 'text-gray-400' }} hover:text-gold-400 transition-colors font-medium flex items-center gap-1 mt-1">
                    <ion-icon name="document-text-outline"></ion-icon> Políticas Legales
                </a>
            </div>
        </div>
    </div>
</aside>
