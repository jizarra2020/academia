@php
    $user = auth()->user();
    $sponsor = $user->sponsor ?? null;

    // Obtener logo desde configuración
    $siteLogo = \App\Models\Setting::get('site_logo');
    $bunnyActive = \App\Models\Setting::get('bunny_active');
    $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
    $logoUrl = $siteLogo
        ? ($bunnyActive && $pullZone ? $pullZone . '/' . ltrim($siteLogo, '/') : asset('storage/' . $siteLogo))
        : null;
    $siteName = \App\Models\Setting::get('site_name', 'Elitmaster Academy');
@endphp

<aside id="sidebar" class="sidebar-transition fixed lg:static inset-y-0 left-0 z-50 w-64 bg-dark-bg border-r border-dark-border flex flex-col transform -translate-x-full lg:translate-x-0 h-full">
    <div class="h-16 flex items-center px-6 border-b border-dark-border">
        <a href="{{ route('partner.dashboard') }}" class="flex items-center gap-2 group">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="h-8 group-hover:scale-105 transition-transform">
            @else
                <div class="w-8 h-8 bg-gold-400 rounded-lg flex items-center justify-center text-black font-bold text-xl group-hover:scale-110 transition-transform">EA</div>
                <span class="text-xl font-display font-bold text-white tracking-wide">Partner<span class="text-gold-400">Hub</span></span>
            @endif
        </a>
    </div>
    <nav class="flex-1 overflow-y-auto p-4 space-y-6">
        <div>
            <p class="px-2 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Principal</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('partner.dashboard') }}"
                       @class([
                           'flex items-center gap-3 px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.dashboard'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.dashboard')
                       ])>
                        <ion-icon name="grid-outline" class="text-lg {{ request()->routeIs('partner.dashboard') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                        <span class="font-medium text-sm">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('partner.analytics.index') }}"
                       @class([
                           'flex items-center gap-3 px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.analytics.index'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.analytics.index')
                       ])>
                        <ion-icon name="analytics-outline" class="text-lg {{ request()->routeIs('partner.analytics.index') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                        <span class="font-medium text-sm">Analíticas</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('partner.affiliates.index') }}"
                       @class([
                           'flex items-center gap-3 px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.affiliates.index'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.affiliates.index')
                       ])>
                        <ion-icon name="people-circle-outline" class="text-lg {{ request()->routeIs('partner.affiliates.index') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                        <span class="font-medium text-sm">Mis Afiliados</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('partner.clients.index') }}"
                       @class([
                           'flex items-center gap-3 px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.clients.index'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.clients.index')
                       ])>
                        <ion-icon name="person-outline" class="text-lg {{ request()->routeIs('partner.clients.index') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                        <span class="font-medium text-sm">Mis Clientes</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('partner.profile.show') }}"
                       @class([
                           'flex items-center gap-3 px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.profile.show'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.profile.show')
                       ])>
                        <ion-icon name="id-card-outline" class="text-lg {{ request()->routeIs('partner.profile.show') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                        <span class="font-medium text-sm">Mi Perfil Público</span>
                    </a>
                </li>
            </ul>
        </div>
        <div>
            <p class="px-2 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Gestión de Contenido</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('partner.courses.index') }}"
                       @class([
                           'flex items-center justify-between px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.courses.*'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.courses.*')
                       ])>
                        <div class="flex items-center gap-3">
                            <ion-icon name="videocam-outline" class="text-lg {{ request()->routeIs('partner.courses.*') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                            <span class="font-medium text-sm">Mis Cursos</span>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="{{ route('partner.packages.index') }}"
                       @class([
                           'flex items-center justify-between px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.packages.*'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.packages.*')
                       ])>
                        <div class="flex items-center gap-3">
                            <ion-icon name="albums-outline" class="text-lg {{ request()->routeIs('partner.packages.*') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                            <span class="font-medium text-sm">Mis Paquetes</span>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="{{ route('partner.resources.index') }}"
                       @class([
                           'flex items-center gap-3 px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.resources.*'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.resources.*')
                       ])>
                        <ion-icon name="cube-outline" class="text-lg {{ request()->routeIs('partner.resources.*') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                        <span class="font-medium text-sm">Mis Recursos</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('partner.prompts.index') }}"
                       @class([
                           'flex items-center gap-3 px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.prompts.*'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.prompts.*')
                       ])>
                        <ion-icon name="sparkles-outline" class="text-lg {{ request()->routeIs('partner.prompts.*') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                        <span class="font-medium text-sm">Mis Prompts</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('partner.blog.index') }}"
                       @class([
                           'flex items-center gap-3 px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.blog.index'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.blog.index')
                       ])>
                        <ion-icon name="newspaper-outline" class="text-lg {{ request()->routeIs('partner.blog.index') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                        <span class="font-medium text-sm">Mis Blogs</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('partner.services.index') }}"
                       @class([
                           'flex items-center gap-3 px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.services.*'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.services.*')
                       ])>
                        <ion-icon name="briefcase-outline" class="text-lg {{ request()->routeIs('partner.services.*') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                        <span class="font-medium text-sm">Mis Servicios</span>
                    </a>
                </li>
            </ul>
        </div>
        <div>
            <p class="px-2 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Finanzas</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('partner.finance.wallet') }}"
                       @class([
                           'flex items-center gap-3 px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.finance.wallet'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.finance.wallet')
                       ])>
                        <ion-icon name="wallet-outline" class="text-lg {{ request()->routeIs('partner.finance.wallet') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                        <span class="font-medium text-sm">Billetera</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('partner.finance.payouts') }}"
                       @class([
                           'flex items-center gap-3 px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.finance.payouts'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.finance.payouts')
                       ])>
                        <ion-icon name="receipt-outline" class="text-lg {{ request()->routeIs('partner.finance.payouts') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                        <span class="font-medium text-sm">Historial de Pagos</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('partner.settings.payment') }}"
                       @class([
                           'flex items-center gap-3 px-3 py-2.5 transition-all group',
                           'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.settings.payment'),
                           'text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg' => !request()->routeIs('partner.settings.payment')
                       ])>
                        <ion-icon name="card-outline" class="text-lg {{ request()->routeIs('partner.settings.payment') ? '' : 'group-hover:text-gold-400 transition-colors' }}"></ion-icon>
                        <span class="font-medium text-sm">Configuración de Pago</span>
                    </a>
                </li>
            </ul>
        </div>
            <div>
                <p class="px-2 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Comunidad</p>
                <div class="space-y-1">
                    <li>
                        <a href="{{ route('partner.messages.index') }}"
                           @class([
                               'nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors justify-between',
                               'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.messages.index'),
                               'text-gray-400 hover:text-white hover:bg-dark-hover' => !request()->routeIs('partner.messages.index')
                           ])>
                            <div class="flex items-center gap-3">
                                <ion-icon name="chatbubbles-outline" class="text-lg {{ request()->routeIs('partner.messages.index') ? 'text-gold-400' : 'text-gray-400' }} transition-colors"></ion-icon>
                                Mensajes
                            </div>
                        <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                    </a>
                    </li>
                    <li>
                        <a href="{{ route('partner.comments.index') }}"
                           @class([
                               'nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors',
                               'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.comments.index'),
                               'text-gray-400 hover:text-white hover:bg-dark-hover' => !request()->routeIs('partner.comments.index')
                           ])>
                        <ion-icon name="chatbox-ellipses-outline" class="text-lg {{ request()->routeIs('partner.comments.index') ? 'text-gold-400' : 'text-gray-400' }} transition-colors"></ion-icon>
                        Comentarios
                    </a>
                    </li>
                    <li>
                        <a href="{{ route('partner.reviews.index') }}"
                           @class([
                               'nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors',
                               'bg-gold-400/10 text-gold-400 border-r-2 border-gold-400 rounded-l-lg' => request()->routeIs('partner.reviews.index'),
                               'text-gray-400 hover:text-white hover:bg-dark-hover' => !request()->routeIs('partner.reviews.index')
                           ])>
                        <ion-icon name="star-outline" class="text-lg {{ request()->routeIs('partner.reviews.index') ? 'text-gold-400' : 'text-gray-400' }} transition-colors"></ion-icon>
                        Reseñas
                    </a>
                    </li>
                </div>
            </div>
    </nav>

    <div class="p-4 border-t border-dark-border bg-dark-card/10">
        @if($sponsor)
            <p class="px-2 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">Tu Patrocinador</p>
            <div class="flex items-center gap-3 mb-3 px-1">
                <div class="relative">
                    <img src="{{ $sponsor->profile_photo_url }}" alt="{{ $sponsor->name }}" class="w-10 h-10 rounded-full border border-gray-600 object-cover">
                    <div class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-dark-bg rounded-full"></div>
                </div>
                <div class="overflow-hidden flex-1">
                    <h4 class="text-sm font-bold text-white truncate">{{ $sponsor->name }}</h4>
                    @php
                        $sponsorRole = $sponsor->getRoleNames()->first() ?? 'partner';
                        $sponsorBadge = match($sponsorRole) {
                            'super-admin' => 'Fundador',
                            'admin' => 'Admin',
                            'partner' => 'Socio',
                            default => 'Usuario'
                        };
                    @endphp
                    <span class="text-[10px] text-gold-400 bg-gold-400/10 px-1.5 py-0.5 rounded border border-gold-400/20 uppercase font-bold tracking-wider">{{ $sponsorBadge }}</span>
                </div>
            </div>
            @php
                $sponsorProfile = $sponsor->partnerProfile;
                $socialLinks = $sponsorProfile?->social_links ?? [];
            @endphp
            @if(!empty(array_filter($socialLinks)))
            <div class="flex items-center justify-around pt-2 border-t border-gray-800/50 mb-3">
                @if(!empty($socialLinks['whatsapp']))
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $socialLinks['whatsapp']) }}" target="_blank" class="text-gray-400 hover:text-green-500 transition-colors p-1" title="WhatsApp">
                    <ion-icon name="logo-whatsapp" class="text-xl"></ion-icon>
                </a>
                @endif
                @if(!empty($socialLinks['telegram']))
                <a href="https://t.me/{{ $socialLinks['telegram'] }}" target="_blank" class="text-gray-400 hover:text-blue-400 transition-colors p-1" title="Telegram">
                    <ion-icon name="paper-plane-outline" class="text-xl"></ion-icon>
                </a>
                @endif
                @if(!empty($socialLinks['instagram']))
                <a href="{{ $socialLinks['instagram'] }}" target="_blank" class="text-gray-400 hover:text-pink-500 transition-colors p-1" title="Instagram">
                    <ion-icon name="logo-instagram" class="text-xl"></ion-icon>
                </a>
                @endif
            </div>
            @endif
        @endif


        <a href="{{ url('/') }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-2.5 bg-dark-hover hover:bg-gold-400/10 border border-dark-border hover:border-gold-400/50 rounded-lg text-gray-300 hover:text-gold-400 text-sm font-medium transition-all">
            <ion-icon name="home-outline"></ion-icon>
            Ver Inicio
            <ion-icon name="open-outline" class="text-xs opacity-60"></ion-icon>
        </a>
    </div>
</aside>
