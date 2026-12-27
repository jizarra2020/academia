<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Panel de Socios - {{ \App\Models\Setting::get('site_name', 'Elitmaster Academy') }}">
    <title>@yield('title', 'Dashboard') - {{ \App\Models\Setting::get('site_name', 'Elitmaster Academy') }}</title>
    @php
        $favicon = \App\Models\Setting::get('site_favicon');
        $bunnyActive = \App\Models\Setting::get('bunny_active');
        $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
        $faviconUrl = $favicon
            ? ($bunnyActive && $pullZone ? $pullZone . '/' . ltrim($favicon, '/') : asset('storage/' . $favicon))
            : asset('assets/images/favicon.png');
    @endphp
    <link href="{{ $faviconUrl }}" rel="icon" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #ffc800; }
        .hide-scroll::-webkit-scrollbar { display: none; }
        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .glass-header {
             background: rgba(15, 23, 42, 0.8);
             backdrop-filter: blur(10px);
             border-bottom: 1px solid rgba(51, 65, 85, 0.5);
        }
    </style>
</head>
<body class="bg-dark-bg text-gray-300 font-sans antialiased overflow-hidden h-screen flex selection:bg-gold-400 selection:text-black">
    @include('partials.partner.sidebar')

    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden glass backdrop-blur-sm transition-opacity" onclick="toggleSidebar()"></div>

    <div class="flex-1 flex flex-col h-screen overflow-hidden relative w-full bg-dark-bg">
        @include('partials.partner.header')

        <main class="flex-1 overflow-y-auto overflow-x-hidden p-6 lg:p-8 scroll-smooth">
            @yield('content')

            <footer class="mt-10 pt-6 border-t border-dark-border text-center">
                <p class="text-xs text-gray-500">&copy; 2025 Elitmaster Academy Partner Hub. Todos los derechos reservados.</p>
            </footer>
        </main>
    </div>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if(!sidebar) return;
            const isClosed = sidebar.classList.contains('-translate-x-full');
            if (isClosed) {
                sidebar.classList.remove('-translate-x-full');
                if (overlay) overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                if (overlay) overlay.classList.add('hidden');
            }
        }
        
        document.addEventListener('livewire:navigating', () => {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if (sidebar) sidebar.classList.add('-translate-x-full');
            if (overlay) overlay.classList.add('hidden');
        });
        function toggleCreateMenu() {
            const menu = document.getElementById('create-menu');
            const btn = document.getElementById('create-btn');
            const icon = btn ? btn.querySelector('ion-icon[name="chevron-down-outline"]') : null;
            if (!menu) return;
            if (menu.classList.contains('invisible')) {
                menu.classList.remove('invisible', 'opacity-0', 'scale-95');
                menu.classList.add('opacity-100', 'scale-100');
                if(icon) icon.style.transform = 'rotate(180deg)';
            } else {
                menu.classList.add('invisible', 'opacity-0', 'scale-95');
                menu.classList.remove('opacity-100', 'scale-100');
                if(icon) icon.style.transform = 'rotate(0deg)';
            }
        }
        window.addEventListener('click', function(e) {
            const menu = document.getElementById('create-menu');
            const btn = document.getElementById('create-btn');
            if (menu && !menu.classList.contains('invisible') && !menu.contains(e.target) && btn && !btn.contains(e.target)) {
                toggleCreateMenu();
            }
        });
        // Recargar automáticamente cuando la página expire
        document.addEventListener('livewire:init', () => {
            Livewire.hook('request', ({ fail }) => {
                fail(({ status, response }) => {
                    if (status === 419) {
                        window.location.reload();
                    }
                });
            });
        });
    </script>
</body>
</html>
