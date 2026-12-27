@extends('layouts.app')

@section('title', 'Buscar: ' . $query)

@php

$getImageUrl = function($path) {
    if (!$path) return null;

    if (Str::startsWith($path, ['http://', 'https://'])) {
        return $path;
    }

    $bunnyActive = \App\Models\Setting::get('bunny_active');
    if ($bunnyActive) {
        $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
        if (!empty($pullZone)) {
            return $pullZone . '/' . ltrim($path, '/');
        }
    }

    return asset('storage/' . $path);
};
@endphp

@section('content')
<div class="min-h-screen bg-dark-bg py-8">
    <div class="container mx-auto px-4 lg:px-8">

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-white mb-2">
                Resultados de búsqueda para: "<span class="text-gold-400">{{ $query }}</span>"
            </h1>
            @php
                $totalResults = $courses->count() + $prompts->count() + $resources->count() + $services->count() + $blogs->count();
            @endphp
            <p class="text-gray-400">{{ $totalResults }} resultado(s) encontrado(s)</p>
        </div>

        @if($totalResults === 0)
        <div class="text-center py-16">
            <ion-icon name="search-outline" class="text-6xl text-gray-600 mb-4"></ion-icon>
            <h2 class="text-xl font-bold text-white mb-2">No se encontraron resultados</h2>
            <p class="text-gray-400 mb-6">Intenta con otros términos de búsqueda</p>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-black font-bold py-3 px-6 rounded-xl transition-colors">
                <ion-icon name="home-outline"></ion-icon>
                Volver al inicio
            </a>
        </div>
        @else


        <div class="space-y-12">

            @if($courses->count() > 0)
            <section>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <ion-icon name="school-outline" class="text-gold-400"></ion-icon>
                        Cursos <span class="text-sm text-gray-400 font-normal">({{ $courses->count() }})</span>
                    </h2>
                    <a href="{{ route('courses.index') }}" class="text-sm text-gold-400 hover:underline">Ver todos</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($courses as $course)
                    <a href="{{ route('courses.show', $course->slug) }}" class="bg-dark-card border border-gray-700 rounded-xl overflow-hidden hover:border-gold-400 transition-all group">
                        <div class="aspect-video bg-gray-800 relative overflow-hidden">
                            @if($course->thumbnail_url)
                            <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                            <div class="w-full h-full flex items-center justify-center">
                                <ion-icon name="school-outline" class="text-4xl text-gray-600"></ion-icon>
                            </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-white group-hover:text-gold-400 transition-colors line-clamp-2">{{ $course->title }}</h3>
                            <p class="text-sm text-gray-400 mt-1 line-clamp-2">{{ Str::limit(strip_tags($course->description), 100) }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </section>
            @endif


            @if($prompts->count() > 0)
            <section>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <ion-icon name="flash-outline" class="text-gold-400"></ion-icon>
                        Prompts <span class="text-sm text-gray-400 font-normal">({{ $prompts->count() }})</span>
                    </h2>
                    <a href="{{ route('prompts.index') }}" class="text-sm text-gold-400 hover:underline">Ver todos</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($prompts as $prompt)
                    <a href="{{ route('prompts.show', $prompt->slug) }}" class="bg-dark-card border border-gray-700 rounded-xl overflow-hidden hover:border-gold-400 transition-all group p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 bg-gray-800 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                @if($prompt->image_path)
                                <img src="{{ $getImageUrl($prompt->image_path) }}" alt="{{ $prompt->title }}" class="w-full h-full object-cover">
                                @else
                                <ion-icon name="flash-outline" class="text-2xl text-gold-400"></ion-icon>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-semibold text-white group-hover:text-gold-400 transition-colors line-clamp-2">{{ $prompt->title }}</h3>
                                <p class="text-sm text-gray-400 mt-1 line-clamp-2">{{ Str::limit(strip_tags($prompt->description), 80) }}</p>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </section>
            @endif


            @if($resources->count() > 0)
            <section>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <ion-icon name="document-outline" class="text-gold-400"></ion-icon>
                        Recursos <span class="text-sm text-gray-400 font-normal">({{ $resources->count() }})</span>
                    </h2>
                    <a href="{{ route('recursos.index') }}" class="text-sm text-gold-400 hover:underline">Ver todos</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($resources as $resource)
                    <a href="{{ route('resources.show', $resource->slug) }}" class="bg-dark-card border border-gray-700 rounded-xl overflow-hidden hover:border-gold-400 transition-all group p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 bg-gray-800 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                @if($resource->image_path)
                                <img src="{{ $getImageUrl($resource->image_path) }}" alt="{{ $resource->title }}" class="w-full h-full object-cover">
                                @else
                                <ion-icon name="document-outline" class="text-2xl text-gold-400"></ion-icon>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-semibold text-white group-hover:text-gold-400 transition-colors line-clamp-2">{{ $resource->title }}</h3>
                                <p class="text-sm text-gray-400 mt-1 line-clamp-2">{{ Str::limit(strip_tags($resource->description), 80) }}</p>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </section>
            @endif


            @if($services->count() > 0)
            <section>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <ion-icon name="briefcase-outline" class="text-gold-400"></ion-icon>
                        Servicios <span class="text-sm text-gray-400 font-normal">({{ $services->count() }})</span>
                    </h2>
                    <a href="{{ route('services.index') }}" class="text-sm text-gold-400 hover:underline">Ver todos</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($services as $service)
                    <a href="{{ route('services.show', $service->slug) }}" class="bg-dark-card border border-gray-700 rounded-xl overflow-hidden hover:border-gold-400 transition-all group p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 bg-gray-800 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                @if($service->image_path)
                                <img src="{{ $getImageUrl($service->image_path) }}" alt="{{ $service->title }}" class="w-full h-full object-cover">
                                @else
                                <ion-icon name="briefcase-outline" class="text-2xl text-gold-400"></ion-icon>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-semibold text-white group-hover:text-gold-400 transition-colors line-clamp-2">{{ $service->title }}</h3>
                                <p class="text-sm text-gray-400 mt-1 line-clamp-2">{{ Str::limit(strip_tags($service->description), 80) }}</p>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </section>
            @endif


            @if($blogs->count() > 0)
            <section>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <ion-icon name="newspaper-outline" class="text-gold-400"></ion-icon>
                        Blog <span class="text-sm text-gray-400 font-normal">({{ $blogs->count() }})</span>
                    </h2>
                    <a href="{{ route('blog.index') }}" class="text-sm text-gold-400 hover:underline">Ver todos</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($blogs as $post)
                    <a href="{{ route('blog.show', $post->slug) }}" class="bg-dark-card border border-gray-700 rounded-xl overflow-hidden hover:border-gold-400 transition-all group">
                        <div class="aspect-video bg-gray-800 relative overflow-hidden">
                            @if($post->image_path)
                            <img src="{{ $getImageUrl($post->image_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                            <div class="w-full h-full flex items-center justify-center">
                                <ion-icon name="newspaper-outline" class="text-4xl text-gray-600"></ion-icon>
                            </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-white group-hover:text-gold-400 transition-colors line-clamp-2">{{ $post->title }}</h3>
                            <p class="text-sm text-gray-400 mt-1 line-clamp-2">{{ Str::limit(strip_tags($post->content), 100) }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </section>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection
