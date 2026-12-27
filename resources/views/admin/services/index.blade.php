@extends('layouts.admin')

@php
    function resolveAssetUrl($path) {
        if (empty($path)) return null;
        $bunnyActive = \App\Models\Setting::get('bunny_active');
        if ($bunnyActive) {
            $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
            if (empty($pullZone)) return \Illuminate\Support\Facades\Storage::disk('bunny')->url($path);
            return $pullZone . '/' . ltrim($path, '/');
        }
        return asset('storage/' . $path);
    }
@endphp

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white font-display">Gestión de Servicios Freelance</h1>
            <p class="text-sm text-gray-500">Administra ofertas de servicios y categorías</p>
        </div>
    </div>

    @include('admin.services.partials.tabs')
    @include('admin.services.partials.tab-services')
    @include('admin.services.partials.tab-categories')
    @include('admin.services.partials.modals')
    @include('admin.services.partials.scripts')

@endsection
