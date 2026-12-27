@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@php
    $siteName = \App\Models\Setting::get('site_name', config('app.name'));
    $siteLogo = \App\Models\Setting::get('site_logo');
    $bunnyActive = \App\Models\Setting::get('bunny_active');
    $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone', ''), '/');
    
    // Build logo URL intelligently
    $logoUrl = null;
    if ($siteLogo) {
        // Check if it's already a full URL (from Bunny CDN or external)
        if (str_starts_with($siteLogo, 'http://') || str_starts_with($siteLogo, 'https://')) {
            $logoUrl = $siteLogo;
        }
        // If Bunny is active and we have a pull zone, build the CDN URL
        elseif ($bunnyActive && !empty($pullZone)) {
            $logoUrl = $pullZone . '/' . ltrim($siteLogo, '/');
        }
        // Fallback to local storage with full URL for emails
        else {
            $logoUrl = config('app.url') . '/storage/' . ltrim($siteLogo, '/');
        }
    }
@endphp
@if($logoUrl)
<img src="{{ $logoUrl }}" class="logo" alt="{{ $siteName }}" style="height: 50px; width: auto; max-width: 200px;">
@else
<span style="color: #D4AF37; font-size: 24px; font-weight: bold; letter-spacing: 0.5px;">{{ $siteName }}</span>
@endif
</a>
</td>
</tr>
