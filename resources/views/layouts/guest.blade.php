<!DOCTYPE html>
<html lang="es" class="dark">
<head>
@php

    $siteName = \App\Models\Setting::get('site_name', 'Elitmaster Academy');
    $siteDescription = \App\Models\Setting::get('site_description', 'Acceso a Elitmaster Academy - Iniciar Sesión o Registrarse');
    $siteKeywords = \App\Models\Setting::get('site_keywords', 'cursos, aprendizaje, online, elitmaster');
    $siteAuthor = \App\Models\Setting::get('site_author', 'Elitmaster Academy');


    $siteFavicon = \App\Models\Setting::get('site_favicon');
    $bunnyActive = \App\Models\Setting::get('bunny_active');
    $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');

    $faviconUrl = asset('assets/images/favicon.png'); // Default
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
    $socialImageUrl = asset('assets/images/social-card.png'); // Default fallback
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


    <meta name="description" content="{{ $siteDescription }}">
    <meta name="keywords" content="{{ $siteKeywords }}">
    <meta name="author" content="{{ $siteAuthor }}">


    <meta property="og:title" content="{{ config('app.name', 'Elitmaster Academy') }}">
    <meta property="og:description" content="{{ $siteDescription }}">
    <meta property="og:image" content="{{ $socialImageUrl }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <title>{{ config('app.name', $siteName) }}</title>

    <link href="{{ $faviconUrl }}" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        gold: {
                            400: '#ffc800',
                            500: '#e6b400',
                            600: '#cca000',
                        },
                        dark: {
                            bg: '#0f172a',
                            card: '#1e293b',
                            hover: '#334155',
                            input: '#1e293b',
                            border: '#334155'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Poppins', 'sans-serif'],
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.5s ease-out forwards',
                        'blob': 'blob 7s infinite',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #ffc800; }
        .hide-scroll::-webkit-scrollbar { display: none; }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active{
            -webkit-box-shadow: 0 0 0 30px #1e293b inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-dark-bg text-gray-300 font-sans antialiased h-screen w-full overflow-hidden flex selection:bg-gold-400 selection:text-black">
    {{ $slot }}
    <script>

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
    @stack('scripts')
</body>
</html>
