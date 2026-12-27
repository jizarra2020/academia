<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteName = \App\Models\Setting::get('site_name', 'Elitmaster Academy');
        $siteFavicon = \App\Models\Setting::get('site_favicon');

        $faviconUrl = asset('favicon.ico');
        if ($siteFavicon) {
            $bunnyActive = \App\Models\Setting::get('bunny_active');
            if ($bunnyActive) {
                $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
                $faviconUrl = $pullZone . '/' . ltrim($siteFavicon, '/');
                if (empty($pullZone)) $faviconUrl = \Illuminate\Support\Facades\Storage::disk('bunny')->url($siteFavicon);
            } else {
                $faviconUrl = \Illuminate\Support\Facades\Storage::url($siteFavicon);
            }
        }
    @endphp

    <title>@yield('title', 'Admin Dashboard') | {{ $siteName }}</title>

    <link rel="icon" type="image/x-icon" href="{{ $faviconUrl }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #ffc800; }
        .glass-effect {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="bg-dark-bg text-gray-300 font-sans antialiased selection:bg-gold-400 selection:text-black overflow-x-hidden" onclick="closeDropdowns(event)">
    @include('partials.admin.sidebar')

    <div class="lg:ml-64 flex flex-col min-h-screen pt-16">
        @include('partials.admin.header')

        <main class="flex-1 p-4 lg:p-8 space-y-8">
            @yield('content')
        </main>
    </div>
    <script>
        function toggleProfileMenu(e) {
            e.stopPropagation();
            const dropdown = document.getElementById('profile-dropdown');
            dropdown.classList.toggle('hidden');
        }
        function closeDropdowns(e) {
            const dropdown = document.getElementById('profile-dropdown');
            if (dropdown && !dropdown.classList.contains('hidden') && !e.target.closest('#profile-menu-container')) {
                dropdown.classList.add('hidden');
            }
        }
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
