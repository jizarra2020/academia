<!DOCTYPE html>
<html lang="es" class="dark">
<head>
@php
    $siteName = \App\Models\Setting::get('site_name', 'Elitmaster Academy');
    $siteDescription = \App\Models\Setting::get('site_description', 'Descubre, aprende y domina nuevas habilidades desde cualquier lugar.');
    $siteKeywords = \App\Models\Setting::get('site_keywords', 'cursos, aprendizaje, online, elitmaster');
    $siteAuthor = \App\Models\Setting::get('site_author', 'Elitmaster Academy');
    $siteFavicon = \App\Models\Setting::get('site_favicon');
    $bunnyActive = \App\Models\Setting::get('bunny_active');
    $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
    $faviconUrl = asset('assets/images/favicon.png');
    if ($siteFavicon) {
        if ($bunnyActive && !empty($pullZone)) {
            $faviconUrl = $pullZone . '/' . ltrim($siteFavicon, '/');
        } elseif (str_starts_with($siteFavicon, 'http')) {
            $faviconUrl = $siteFavicon;
        } else {
            $faviconUrl = asset('storage/' . $siteFavicon);
        }
    }
    $siteSocialImage = \App\Models\Setting::get('site_social_image');
    $socialImageUrl = asset('assets/images/social-card.png');
    if ($siteSocialImage) {
        if ($bunnyActive && !empty($pullZone)) {
            $socialImageUrl = $pullZone . '/' . ltrim($siteSocialImage, '/');
        } elseif (str_starts_with($siteSocialImage, 'http')) {
            $socialImageUrl = $siteSocialImage;
        } else {
            $socialImageUrl = asset('storage/' . $siteSocialImage);
        }
    }
@endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="{{ $description ?? $siteDescription }}">
    <meta name="keywords" content="{{ $keywords ?? $siteKeywords }}">
    <meta name="author" content="{{ $author ?? $siteAuthor }}">

    <meta property="og:title" content="@hasSection('title') @yield('title') @else {{ $title ?? $siteName }} @endif">
    <meta property="og:description" content="{{ $description ?? $siteDescription }}">
    <meta property="og:image" content="{{ $image ?? $socialImageUrl }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="{{ $type ?? 'website' }}">
    <meta name="twitter:card" content="summary_large_image">
    <title>@hasSection('title') @yield('title') - {{ $siteName }} @else {{ isset($title) ? $title . ' - ' . $siteName : $siteName }} @endif</title>
    <link href="{{ $faviconUrl }}" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0f172a;
        }
        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #ffc800;
        }
        .hide-scroll::-webkit-scrollbar {
            display: none;
        }
        .hide-scroll {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
    {!! \App\Services\ThemeService::renderCssVariables() !!}
</head>
<body class="bg-dark-bg text-gray-300 font-sans antialiased overflow-x-hidden selection:bg-gold-400 selection:text-black">
    <div class="flex h-screen overflow-visible">
        @include('partials.app.sidebar')
        <div class="flex-1 flex flex-col h-screen overflow-hidden lg:ml-64 relative w-full">
            <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden glass backdrop-blur-sm" onclick="toggleSidebar()"></div>
            @include('partials.app.header')
            <main class="flex-1 overflow-y-auto overflow-x-hidden p-4 lg:p-8 scroll-smooth">
                @hasSection('content')
                    @yield('content')
                @else
                    {{ $slot ?? '' }}
                @endif
                @include('partials.app.footer')
            </main>
        </div>
    </div>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if (!sidebar || !overlay) return;
            const isClosed = sidebar.classList.contains('-translate-x-full');
            if (isClosed) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }
        
        document.addEventListener('livewire:navigating', () => {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if (sidebar) sidebar.classList.add('-translate-x-full');
            if (overlay) overlay.classList.add('hidden');
        });

        function scrollContainer(id, distance) {
            const container = document.getElementById(id);
            if(container) {
                container.scrollBy({
                    left: distance,
                    behavior: 'smooth'
                });
            }
        }
    </script>
    @livewireScripts
    <script>
        // Recargar automáticamente cuando la página expire (sin mostrar modal)
        document.addEventListener('livewire:init', () => {
            Livewire.hook('request', ({ fail }) => {
                fail(({ status, response }) => {
                    if (status === 419) {
                        // 419 = CSRF token mismatch / Session expired
                        window.location.reload();
                    }
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
