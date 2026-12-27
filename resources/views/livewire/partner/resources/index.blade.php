<div>
    @section('title', 'Mis Servicios')

    <style>
        div.resource-card:hover img.cover-img {
            transform: scale(1.05);
        }
    </style>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Mis Recursos</h1>
            <p class="text-gray-400 text-sm">Gestiona tus recursos, códigos, plantillas, scripts y otros recursos digitales.</p>
        </div>
        <button wire:click="openCreateModal" class="flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-black px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-gold-400/20 hover:-translate-y-1">
            <ion-icon wire:ignore name="add-circle"></ion-icon>
            Nuevo Recurso
        </button>
    </div>
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8 bg-dark-card border border-dark-border p-4 rounded-xl">
        <div class="relative w-full sm:w-auto">
            <ion-icon wire:ignore name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar servicio..." class="w-full sm:w-64 pl-10 pr-4 py-2 bg-dark-bg border border-dark-border rounded-lg text-sm text-white focus:outline-none focus:border-gold-400 transition-colors">
        </div>
        <div class="flex gap-2 w-full sm:w-auto overflow-x-auto pb-1 sm:pb-0">
            <button wire:click="$set('typeFilter', '')" class="px-4 py-2 text-xs font-bold bg-dark-bg border {{ $typeFilter === '' ? 'border-gold-400 text-gold-400' : 'border-dark-border text-gray-400 hover:text-white' }} rounded-lg whitespace-nowrap transition-colors">Todos</button>
            @foreach($types as $type)
                <button wire:click="$set('typeFilter', '{{ $type->slug }}')" class="px-4 py-2 text-xs font-bold bg-dark-bg border {{ $typeFilter === $type->slug ? 'border-gold-400 text-gold-400' : 'border-dark-border text-gray-400 hover:text-white' }} rounded-lg whitespace-nowrap transition-colors">{{ $type->name }}</button>
            @endforeach
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6">
        @forelse($resources as $resource)
        <div class="resource-card group bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-all hover:shadow-xl hover:shadow-gold-400/5 cursor-pointer" onclick="window.location.href='{{ route('partner.resources.edit', $resource->id) }}'">
            <div class="relative aspect-video overflow-hidden">
                <img src="{{ $resource->image_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($resource->title) . '&background=random' }}" class="cover-img w-full h-full object-cover transition-transform duration-500">
                @php
                    $statusLabel = $resource->status;
                    $statusColor = 'red';

                    if ($resource->status === 'active') {
                        if ($resource->draft && $resource->draft->status === 'draft') {
                            $statusLabel = 'Borrador y Publicado';
                            $statusColor = 'orange'; // Indicates work in progress on active item
                        } elseif ($resource->draft && $resource->draft->status === 'pending') {
                            $statusLabel = 'En Revisión y Publicado';
                            $statusColor = 'blue'; // Indicates review in progress
                        } else {
                            $statusLabel = 'Publicado';
                            $statusColor = 'green';
                        }
                    } elseif ($resource->status === 'draft') {
                        $statusLabel = 'Borrador';
                        $statusColor = 'yellow';
                    } elseif ($resource->status === 'pending') {
                        $statusLabel = 'Pendiente';
                        $statusColor = 'yellow';
                    } elseif ($resource->status === 'rejected') {
                         $statusLabel = 'Rechazado';
                         $statusColor = 'red';
                    }
                @endphp
                <div class="absolute top-3 right-3 bg-{{ $statusColor }}-500 text-black text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider">{{ $statusLabel }}</div>
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity duration-300">
                    <span class="bg-gold-400 text-black px-4 py-2 rounded-lg font-bold text-sm transform translate-y-4 group-hover:translate-y-0 transition-transform">Editar</span>
                </div>
            </div>
            <div class="p-5">
                <div class="flex gap-2 mb-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-400 bg-blue-400/10 px-2 py-0.5 rounded">{{ $resource->category->name ?? 'Sin Categoría' }}</span>
                </div>
                <h3 class="font-bold text-white text-lg mb-2 line-clamp-1 group-hover:text-gold-400 transition-colors">{{ $resource->title }}</h3>
                <div class="flex items-center gap-4 text-xs text-gray-400 mb-4">
                    <span class="flex items-center gap-1"><ion-icon wire:ignore name="download"></ion-icon> 0 Ventas</span>
                    <span class="flex items-center gap-1"><ion-icon wire:ignore name="time"></ion-icon> {{ $resource->updated_at->diffForHumans() }}</span>
                </div>
                <div class="flex items-center justify-between pt-4 border-t border-dark-border">
                    <span class="text-gold-400 font-bold text-lg">${{ number_format($resource->price, 2) }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full flex flex-col items-center justify-center py-12 text-gray-500">
            <ion-icon wire:ignore name="cube-outline" class="text-6xl mb-4"></ion-icon>
            <p>No tienes recursos creados aún.</p>
        </div>
        @endforelse

         <div wire:click="openCreateModal" class="group border-2 border-dashed border-dark-border rounded-xl flex flex-col items-center justify-center p-8 cursor-pointer hover:border-gold-400 hover:bg-dark-card/30 transition-all h-full min-h-[300px]">
            <div class="w-16 h-16 rounded-full bg-dark-card border border-dark-border flex items-center justify-center mb-4 group-hover:scale-110 transition-transform group-hover:border-gold-400">
                <ion-icon wire:ignore name="add" class="text-3xl text-gray-400 group-hover:text-gold-400 transition-colors"></ion-icon>
            </div>
            <h3 class="font-bold text-gray-400 group-hover:text-white transition-colors">Crear Nuevo Servicio</h3>
            <p class="text-xs text-gray-600 mt-2 text-center group-hover:text-gray-400">Publica un plugin, tema o servicio digital.</p>
        </div>
    </div>
    <div class="mt-6">
        {{ $resources->links() }}
    </div>


    @if($showCreateModal)
    <div class="fixed inset-0 z-50">
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" wire:click="closeCreateModal"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-dark-card border border-dark-border rounded-2xl p-8 w-full max-w-md shadow-2xl relative">
                <button wire:click="closeCreateModal" class="absolute top-4 right-4 text-gray-400 hover:text-white"><ion-icon wire:ignore name="close" class="text-xl"></ion-icon></button>
                <h2 class="text-2xl font-bold text-white mb-2">Nuevo Servicio 🚀</h2>
                <p class="text-gray-400 text-sm mb-6">Comienza con la información básica.</p>
            <form wire:submit="createResource">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nombre del Servicio</label>
                        <input type="text" wire:model="newTitle" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors" placeholder="Ej. Ultimate SEO Plugin..." autofocus required>
                        @error('newTitle') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tipo de Recurso</label>
                        <select wire:model="newTypeId" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors appearance-none" required>
                            <option value="" disabled selected>Selecciona un tipo...</option>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                        @error('newTypeId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="mt-8 flex gap-3">
                    <button type="button" wire:click="closeCreateModal" class="flex-1 py-3 rounded-xl border border-dark-border text-gray-400 font-bold hover:bg-dark-bg hover:text-white transition-all">Cancelar</button>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-gold-400 text-black font-bold hover:bg-gold-500 hover:scale-[1.02] transition-all shadow-lg shadow-gold-400/20">Continuar y Editar</button>
                </div>
            </form>
            </div>
        </div>
    </div>
    @endif
</div>
