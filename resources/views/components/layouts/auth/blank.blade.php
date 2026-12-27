<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0A0A0F">
    @php
        $siteName = \App\Models\Setting::get('site_name', 'Elitmaster Academy');
        $siteDescription = \App\Models\Setting::get('site_description', 'Acceso a Elitmaster Academy - Iniciar Sesión o Registrarse');
        $bunnyActive = \App\Models\Setting::get('bunny_active');
        $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');

        // Favicon
        $favicon = \App\Models\Setting::get('site_favicon');
        $faviconUrl = asset('assets/images/favicon.png');
        if ($favicon) {
            if ($bunnyActive && !empty($pullZone)) {
                $faviconUrl = $pullZone . '/' . ltrim($favicon, '/');
            } elseif (str_starts_with($favicon, 'http')) {
                $faviconUrl = $favicon;
            } else {
                $faviconUrl = asset('storage/' . $favicon);
            }
        }

        // Social Image
        $socialImage = \App\Models\Setting::get('site_social_image');
        $socialImageUrl = null;
        if ($socialImage) {
            if ($bunnyActive && !empty($pullZone)) {
                $socialImageUrl = $pullZone . '/' . ltrim($socialImage, '/');
            } elseif (str_starts_with($socialImage, 'http')) {
                $socialImageUrl = $socialImage;
            } else {
                $socialImageUrl = asset('storage/' . $socialImage);
            }
        }
    @endphp
    <meta name="description" content="Acceso a {{ $siteName }} - Iniciar Sesión o Registrarse">
    <title>Acceso - {{ $siteName }}</title>
    <link href="{{ $faviconUrl }}" rel="icon" type="image/png">

    <meta property="og:title" content="Acceso - {{ $siteName }}">
    <meta property="og:description" content="Acceso a {{ $siteName }} - Iniciar Sesión o Registrarse">
    <meta property="og:type" content="website">
    @if($socialImageUrl)
    <meta property="og:image" content="{{ $socialImageUrl }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ $socialImageUrl }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v={{ filemtime(public_path('css/auth.css')) }}">
    @livewireStyles
</head>
<body>
    <div class="ambient" aria-hidden="true"></div>
    {{ $slot }}
    @livewireScripts
</body>
</html>
