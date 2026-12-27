<div x-data="{ mobileFiltersOpen: false }">
    <style>
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
        .custom-checkbox:checked {
            background-color: #ffc800;
            border-color: #ffc800;
        }
        .custom-checkbox:checked:after {
            content: '✔';
            color: black;
            font-size: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        /* Transición suave para el panel de filtros móvil */
        .mobile-filter-panel {
            transition: transform 0.3s ease-in-out;
        }
    </style>


    @include('livewire.recursos.mobile-filters')


    <div class="flex-1 overflow-y-auto overflow-x-hidden p-4 lg:p-8 scroll-smooth h-full">

        @include('livewire.recursos.header')


        <div class="lg:hidden mb-6">
            <div class="relative">
                <ion-icon wire:ignore name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar recursos..." class="w-full bg-dark-card border border-dark-border rounded-xl py-3 pl-10 pr-4 text-sm text-white focus:border-gold-400 focus:outline-none transition-colors">
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8 items-start">

            @include('livewire.recursos.sidebar')

            <div class="flex-1">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                    <p class="text-sm text-gray-400">
                        Mostrando <span class="text-white font-bold">{{ $resources->firstItem() ?? 0 }}-{{ $resources->lastItem() ?? 0 }}</span> de <span class="text-white font-bold">{{ $resources->total() }}</span> recursos
                    </p>
                    <div class="flex items-center gap-3">
                        <select wire:model.live="sortBy" class="bg-dark-card border border-dark-border text-sm rounded-lg px-3 py-2 text-gray-300 focus:border-gold-400 focus:outline-none">
                            <option value="latest">Más recientes</option>
                            <option value="downloads">Más descargados</option>
                            <option value="alphabetical">Alfabético A-Z</option>
                        </select>
                        <div class="flex bg-dark-card rounded-lg border border-dark-border p-1">
                            <button wire:click="$set('viewMode', 'grid')" class="p-1.5 rounded {{ $viewMode === 'grid' ? 'bg-dark-hover text-white' : 'text-gray-500 hover:text-white' }}">
                                <ion-icon wire:ignore name="grid"></ion-icon>
                            </button>
                            <button wire:click="$set('viewMode', 'list')" class="p-1.5 rounded {{ $viewMode === 'list' ? 'bg-dark-hover text-white' : 'text-gray-500 hover:text-white' }}">
                                <ion-icon wire:ignore name="list"></ion-icon>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6" wire:loading.class="opacity-50">
                    @forelse($resources as $resource)
                        <x-resource-card :resource="$resource" />
                    @empty
                        <div class="col-span-full text-center py-12 text-gray-500">
                            <ion-icon wire:ignore name="cube-outline" class="text-5xl mb-2"></ion-icon>
                            <p>No se encontraron recursos {{ $search ? 'con "' . $search . '"' : '' }}</p>
                            @if(!empty($selectedTypes) || !empty($selectedCategories) || !empty($selectedUsages) || $search)
                                <button wire:click="resetFilters" class="mt-4 px-4 py-2 bg-gold-400 text-black text-sm font-bold rounded-lg hover:bg-gold-500 transition-colors">
                                    Limpiar filtros
                                </button>
                            @endif
                        </div>
                    @endforelse
                </div>


                @if($resources->hasPages())
                    <div class="mt-12 flex justify-center">
                        {{ $resources->links('vendor.livewire.tailwind') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
