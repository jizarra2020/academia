@props(['resource'])

@php
    $imageUrl = $resource->image_url ?? 'https://placehold.co/600x400/1e293b/white?text=' . urlencode($resource->title);
    
    // Get spec values for display
    $versionSpec = $resource->getSpecValue('Versión') ?? $resource->getSpecValue('Version');
    $sizeSpec = $resource->getSpecValue('Tamaño') ?? $resource->getSpecValue('Size');
    $formatSpec = $resource->getSpecValue('Formato') ?? $resource->getSpecValue('Format');
    
    // Badge colors based on category/type
    $typeColors = [
        'default' => 'text-blue-400 bg-blue-400/10',
        'plugin' => 'text-purple-400 bg-purple-400/10',
        'tema' => 'text-green-400 bg-green-400/10',
        'dashboard' => 'text-pink-400 bg-pink-400/10',
        'ui kit' => 'text-cyan-400 bg-cyan-400/10',
        'iconos' => 'text-pink-400 bg-pink-400/10',
        'figma' => 'text-purple-400 bg-purple-400/10',
        'html5' => 'text-orange-400 bg-orange-400/10',
    ];
    
    $categoryColor = $typeColors['default'];
    if ($resource->category) {
        $categorySlug = strtolower($resource->category->name);
        $categoryColor = $typeColors[$categorySlug] ?? $typeColors['default'];
    }
    
    $typeColor = $typeColors['default'];
    if ($resource->type) {
        $typeSlug = strtolower($resource->type->name);
        $typeColor = $typeColors[$typeSlug] ?? $typeColors['default'];
    }
@endphp

<div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-all group hover:shadow-[0_0_15px_rgba(255,200,0,0.05)]">
    <a href="{{ route('resources.show', ['slug' => $resource->slug ?? $resource->id]) }}" wire:navigate class="block h-40 bg-gray-800 relative overflow-hidden">
        <img src="{{ $imageUrl }}" 
             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" 
             alt="{{ $resource->title }}"
             onerror="this.src='https://placehold.co/600x400/1e293b/white?text=Preview'">
        
        @if($versionSpec)
            <span class="absolute top-3 right-3 bg-dark-bg/90 border border-dark-border text-xs px-2 py-1 rounded text-white font-medium">
                v{{ $versionSpec }}
            </span>
        @endif
    </a>
    
    <div class="px-5 pt-4 pb-5">
        <div class="flex gap-2 mb-3 flex-wrap">
            @if($resource->category)
                <span class="text-[10px] font-bold uppercase tracking-wider {{ $categoryColor }} px-2 py-0.5 rounded">
                    {{ $resource->category->name }}
                </span>
            @endif
            @if($resource->type)
                <span class="text-[10px] font-bold uppercase tracking-wider {{ $typeColor }} px-2 py-0.5 rounded">
                    {{ $resource->type->name }}
                </span>
            @endif
        </div>
        
        <a href="{{ route('resources.show', ['slug' => $resource->slug ?? $resource->id]) }}" wire:navigate class="block">
            <h3 class="text-lg font-bold text-white mb-2 group-hover:text-gold-400 transition-colors line-clamp-1">
                {{ $resource->title }}
            </h3>
        </a>
        
        <p class="text-sm text-gray-400 line-clamp-2 mb-4">
            {{ strip_tags($resource->description) ?? 'Recurso premium para acelerar tus proyectos.' }}
        </p>
        
        <div class="flex items-center justify-between pt-4 border-t border-dark-border">
            <div class="text-xs text-gray-500">
                @if($resource->price > 0)
                    <span class="block">Precio</span>
                    <span class="text-gold-400 font-bold">{{ $resource->formatted_price }}</span>
                @elseif($resource->license)
                    <span class="block">Licencia</span>
                    <span class="text-green-400">{{ $resource->license->name }}</span>
                @elseif($sizeSpec)
                    <span class="block">Tamaño</span>
                    <span class="text-gray-300">{{ $sizeSpec }}</span>
                @elseif($formatSpec)
                    <span class="block">Formato</span>
                    <span class="text-gray-300">{{ $formatSpec }}</span>
                @else
                    <span class="block">Acceso</span>
                    <span class="text-green-400">Gratis</span>
                @endif
            </div>
            
            <a href="{{ route('resources.show', ['slug' => $resource->slug ?? $resource->id]) }}" 
               wire:navigate
               class="flex items-center gap-2 px-3 py-1.5 bg-dark-hover hover:bg-gold-400 hover:text-black text-white text-xs font-bold rounded-lg transition-all border border-gray-600 hover:border-gold-400">
                <ion-icon wire:ignore name="eye-outline" class="text-base"></ion-icon>
                Ver Detalles
            </a>
        </div>
    </div>
</div>
