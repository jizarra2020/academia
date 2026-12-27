<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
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
    @endphp
    <body class="min-h-screen bg-white antialiased dark:bg-linear-to-b dark:from-neutral-950 dark:to-neutral-900">
        <div class="bg-background flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
            <div class="flex w-full max-w-sm flex-col gap-2">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 font-medium" wire:navigate>
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="h-12 w-auto mb-1">
                    @else
                        <span class="flex h-9 w-9 mb-1 items-center justify-center rounded-md">
                            <x-app-logo-icon class="size-9 fill-current text-black dark:text-white" />
                        </span>
                    @endif
                    <span class="sr-only">{{ $siteName }}</span>
                </a>
                <div class="flex flex-col gap-6">
                    {{ $slot }}
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
