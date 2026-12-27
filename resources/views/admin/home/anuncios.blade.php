<div class="p-6">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Anuncios del Inicio</h1>
            <p class="text-gray-400 text-sm mt-1">Gestiona los slides del carrusel en la página principal</p>
        </div>
        <button wire:click="openModal" class="px-4 py-2 bg-gold-400 text-black font-bold rounded-lg hover:bg-yellow-300 transition-colors flex items-center gap-2">
            <ion-icon name="add-circle"></ion-icon>
            Nuevo Anuncio
        </button>
    </div>


    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-green-500/20 border border-green-500/50 rounded-lg text-green-400 text-sm">
            {{ session('message') }}
        </div>
    @endif



    <div class="grid gap-4">
        @php

            if (!function_exists('getAssetUrl')) {
                function getAssetUrl($path) {
                    if (!$path) return null;

                    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                        return $path;
                    }

                    if (str_starts_with($path, '/storage/')) {
                        return $path;
                    }
                    $bunnyActive = \App\Models\Setting::get('bunny_active');
                    if ($bunnyActive) {
                        $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
                        if (empty($pullZone)) return \Illuminate\Support\Facades\Storage::disk('bunny')->url($path);
                        return $pullZone . '/' . ltrim($path, '/');
                    }
                    return \Illuminate\Support\Facades\Storage::url($path);
                }
            }
        @endphp

        @forelse($ads as $ad)
            <div class="bg-dark-card border border-gray-800 rounded-xl overflow-hidden flex flex-col md:flex-row {{ !$ad->is_active ? 'opacity-50' : '' }}">

                <div class="md:w-64 h-40 md:h-auto relative flex-shrink-0">
                    @if($ad->image)
                        <img src="{{ getAssetUrl($ad->image) }}" alt="{{ $ad->title }}" class="absolute inset-0 w-full h-full object-cover">
                    @else
                        <div class="absolute inset-0 bg-gray-800 flex items-center justify-center">
                            <ion-icon name="image-outline" class="text-4xl text-gray-600"></ion-icon>
                        </div>>
                    @endif
                    <div class="absolute top-2 left-2">
                        <span class="text-xs font-bold px-2 py-1 rounded {{ $ad->is_active ? 'bg-green-500/80 text-white' : 'bg-gray-600 text-gray-300' }}">
                            {{ $ad->is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                </div>


                <div class="flex-1 p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                @if($ad->badge_text)
                                    <span class="text-xs text-gold-400 font-bold uppercase tracking-wide">{{ $ad->badge_text }}</span>
                                @endif
                                <h3 class="text-lg font-bold text-white">{{ $ad->title }}</h3>
                                @if($ad->subtitle)
                                    <p class="text-sm text-gray-400">{{ $ad->subtitle }}</p>
                                @endif
                            </div>
                            <span class="text-xs text-gray-500 bg-gray-800 px-2 py-1 rounded">Orden: {{ $ad->sort_order }}</span>
                        </div>

                        @if($ad->description)
                            <p class="text-sm text-gray-400 mt-2 line-clamp-2">{{ $ad->description }}</p>
                        @endif

                        <div class="flex gap-2 mt-3">
                            @if($ad->cta_text)
                                <span class="text-xs bg-gold-400/20 text-gold-400 px-2 py-1 rounded">{{ $ad->cta_text }}</span>
                            @endif
                            @if($ad->cta_secondary_text)
                                <span class="text-xs bg-gray-700 text-gray-300 px-2 py-1 rounded">{{ $ad->cta_secondary_text }}</span>
                            @endif
                        </div>
                    </div>


                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-700">
                        <div class="text-xs text-gray-500">
                            @if($ad->starts_at || $ad->ends_at)
                                <ion-icon name="calendar-outline" class="mr-1"></ion-icon>
                                {{ $ad->starts_at ? $ad->starts_at->format('d/m/Y') : 'Sin inicio' }}
                                -
                                {{ $ad->ends_at ? $ad->ends_at->format('d/m/Y') : 'Sin fin' }}
                            @else
                                Siempre visible
                            @endif
                        </div>
                        <div class="flex gap-2">
                            <button wire:click="toggleActive({{ $ad->id }})" class="p-2 rounded-lg {{ $ad->is_active ? 'bg-green-500/20 text-green-400 hover:bg-green-500/30' : 'bg-gray-700 text-gray-400 hover:bg-gray-600' }} transition-colors" title="{{ $ad->is_active ? 'Desactivar' : 'Activar' }}">
                                <ion-icon name="{{ $ad->is_active ? 'eye' : 'eye-off' }}"></ion-icon>
                            </button>
                            <button wire:click="edit({{ $ad->id }})" class="p-2 rounded-lg bg-blue-500/20 text-blue-400 hover:bg-blue-500/30 transition-colors" title="Editar">
                                <ion-icon name="create"></ion-icon>
                            </button>
                            <button wire:click="delete({{ $ad->id }})" wire:confirm="¿Estás seguro de eliminar este anuncio?" class="p-2 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500/30 transition-colors" title="Eliminar">
                                <ion-icon name="trash"></ion-icon>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-dark-card border border-gray-800 rounded-xl">
                <ion-icon name="megaphone-outline" class="text-6xl text-gray-600 mb-4"></ion-icon>
                <h3 class="text-xl font-bold text-white mb-2">No hay anuncios</h3>
                <p class="text-gray-400 mb-4">Crea tu primer anuncio para el slider del inicio</p>
                <button wire:click="openModal" class="px-6 py-2 bg-gold-400 text-black font-bold rounded-lg hover:bg-yellow-300 transition-colors">
                    Crear Anuncio
                </button>
            </div>
        @endforelse
    </div>


    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm">
        <div class="bg-dark-card border border-gray-700 rounded-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto shadow-2xl mx-4">
            <div class="p-6 border-b border-gray-700 flex items-center justify-between">
                <h2 class="text-xl font-bold text-white">{{ $editingId ? 'Editar Anuncio' : 'Nuevo Anuncio' }}</h2>
                <button wire:click="$set('showModal', false)" class="text-gray-400 hover:text-white transition-colors">
                    <ion-icon name="close" class="text-2xl"></ion-icon>
                </button>
            </div>

            <form wire:submit="save" class="p-6 space-y-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Título *</label>
                        <input type="text" wire:model="title" class="w-full px-4 py-2 bg-dark-hover border border-gray-700 rounded-lg text-white focus:border-gold-400 focus:outline-none" placeholder="Aprende de los Mejores">
                        @error('title') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Subtítulo</label>
                        <input type="text" wire:model="subtitle" class="w-full px-4 py-2 bg-dark-hover border border-gray-700 rounded-lg text-white focus:border-gold-400 focus:outline-none" placeholder="Expertos del mundo digital">
                    </div>
                </div>


                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Descripción</label>
                    <textarea wire:model="description" rows="3" class="w-full px-4 py-2 bg-dark-hover border border-gray-700 rounded-lg text-white focus:border-gold-400 focus:outline-none resize-none" placeholder="Accede a más de 130,000 cursos online..."></textarea>
                </div>


                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Imagen del Banner</label>


                        @if($newImage)
                            <div class="relative mb-3 rounded-lg overflow-hidden h-32">
                                <img src="{{ $newImage->temporaryUrl() }}" alt="Preview" class="w-full h-full object-cover">
                                <button type="button" wire:click="removeImage" class="absolute top-2 right-2 p-1 bg-red-500 text-white rounded-full hover:bg-red-600">
                                    <ion-icon name="close" class="text-sm"></ion-icon>
                                </button>
                            </div>
                        @elseif($image)
                            <div class="relative mb-3 rounded-lg overflow-hidden h-32">
                                <img src="{{ $image }}" alt="Current image" class="w-full h-full object-cover">
                                <button type="button" wire:click="removeImage" class="absolute top-2 right-2 p-1 bg-red-500 text-white rounded-full hover:bg-red-600">
                                    <ion-icon name="close" class="text-sm"></ion-icon>
                                </button>
                            </div>
                        @endif


                        <div class="relative">
                            <input type="file" wire:model="newImage" accept="image/*" id="image-upload" class="hidden">
                            <label for="image-upload" class="flex items-center justify-center gap-2 w-full px-4 py-3 bg-dark-hover border border-gray-700 border-dashed rounded-lg text-gray-400 cursor-pointer hover:border-gold-400 hover:text-gold-400 transition-colors">
                                <ion-icon name="cloud-upload-outline" class="text-xl"></ion-icon>
                                <span>{{ $image || $newImage ? 'Cambiar imagen' : 'Subir imagen' }}</span>
                            </label>
                            <div wire:loading wire:target="newImage" class="absolute inset-0 bg-dark-hover/80 flex items-center justify-center rounded-lg">
                                <div class="flex items-center gap-2 text-gold-400">
                                    <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-sm">Subiendo...</span>
                                </div>
                            </div>
                        </div>
                        @error('newImage') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        <p class="text-xs text-gray-500 mt-2">JPG, PNG, GIF, WebP, AVIF, SVG. Máximo 10MB</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Badge <span class="text-gray-500">(Ej: Nueva Temporada)</span></label>
                        <input type="text" wire:model="badge_text" class="w-full px-4 py-2 bg-dark-hover border border-gray-700 rounded-lg text-white focus:border-gold-400 focus:outline-none" placeholder="Nueva Temporada">
                    </div>
                </div>


                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Botón Principal (Texto)</label>
                        <input type="text" wire:model="cta_text" class="w-full px-4 py-2 bg-dark-hover border border-gray-700 rounded-lg text-white focus:border-gold-400 focus:outline-none" placeholder="Empezar Ahora">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Botón Principal (URL)</label>
                        <input type="text" wire:model="cta_url" class="w-full px-4 py-2 bg-dark-hover border border-gray-700 rounded-lg text-white focus:border-gold-400 focus:outline-none" placeholder="/cursos">
                    </div>
                </div>


                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Botón Secundario (Texto)</label>
                        <input type="text" wire:model="cta_secondary_text" class="w-full px-4 py-2 bg-dark-hover border border-gray-700 rounded-lg text-white focus:border-gold-400 focus:outline-none" placeholder="Ver Planes">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Botón Secundario (URL)</label>
                        <input type="text" wire:model="cta_secondary_url" class="w-full px-4 py-2 bg-dark-hover border border-gray-700 rounded-lg text-white focus:border-gold-400 focus:outline-none" placeholder="/precios">
                    </div>
                </div>


                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Orden</label>
                        <input type="number" wire:model="sort_order" min="0" class="w-full px-4 py-2 bg-dark-hover border border-gray-700 rounded-lg text-white focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Fecha Inicio</label>
                        <input type="datetime-local" wire:model="starts_at" class="w-full px-4 py-2 bg-dark-hover border border-gray-700 rounded-lg text-white focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Fecha Fin</label>
                        <input type="datetime-local" wire:model="ends_at" class="w-full px-4 py-2 bg-dark-hover border border-gray-700 rounded-lg text-white focus:border-gold-400 focus:outline-none">
                    </div>
                </div>


                <div class="flex items-center gap-3">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="is_active" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gold-400"></div>
                    </label>
                    <span class="text-sm text-gray-300">Anuncio Activo</span>
                </div>


                <div class="flex gap-3 pt-4 border-t border-gray-700">
                    <button type="button" wire:click="$set('showModal', false)" class="flex-1 py-3 bg-gray-700 text-white font-semibold rounded-lg hover:bg-gray-600 transition-colors">
                        Cancelar
                    </button>
                    <button type="submit" class="flex-1 py-3 bg-gold-400 text-black font-bold rounded-lg hover:bg-yellow-300 transition-colors">
                        {{ $editingId ? 'Actualizar' : 'Crear' }} Anuncio
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
