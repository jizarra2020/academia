@php
    use App\Support\CurrencyManager;

    $underTenLabel = CurrencyManager::formatConverted(10);
    $tenToFiftyMinLabel = CurrencyManager::formatConverted(10);
    $tenToFiftyMaxLabel = CurrencyManager::formatConverted(50);
    $overFiftyLabel = CurrencyManager::formatConverted(50);
@endphp

<div class="relative min-h-screen" x-data="{ mobileFiltersOpen: false }">
    @section('styles')
    <style>
        .custom-checkbox:checked {
            background-color: #ffc800;
            border-color: #ffc800;
        }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #ffc800; }
        .mobile-filter-panel {
            transition: transform 0.3s ease-in-out;
        }
    </style>
    @endsection


    <button
        @click="mobileFiltersOpen = true"
        class="lg:hidden fixed bottom-6 right-6 z-40 w-14 h-14 bg-gradient-to-br from-[#e6b400] to-[#ffc800] rounded-full shadow-lg flex items-center justify-center text-black hover:from-[#ffc800] hover:to-[#e6b400] transition-all duration-300 hover:scale-110"
        aria-label="Abrir filtros"
    >
        <ion-icon wire:ignore name="options" class="text-2xl"></ion-icon>
    </button>


    <div
        x-show="mobileFiltersOpen"
        x-transition:enter="transition-opacity duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="mobileFiltersOpen = false"
        class="lg:hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-40"
    ></div>


    <div
        x-show="mobileFiltersOpen"
        x-transition:enter="transition-transform duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition-transform duration-300"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="lg:hidden fixed top-0 right-0 h-full w-80 max-w-[85vw] bg-[#0c0c0c] z-50 overflow-y-auto mobile-filter-panel shadow-2xl"
    >

        <div class="sticky top-0 bg-[#0c0c0c] border-b border-[#334155] p-4 flex items-center justify-between z-10">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <ion-icon wire:ignore name="options" class="text-[#ffc800]"></ion-icon>
                Filtros
            </h2>
            <button
                @click="mobileFiltersOpen = false"
                class="w-10 h-10 rounded-full bg-[#000000] flex items-center justify-center text-gray-400 hover:text-white hover:bg-[#1c1700] transition-colors"
            >
                <ion-icon wire:ignore name="close" class="text-xl"></ion-icon>
            </button>
        </div>


        <div class="p-4 space-y-6">

            <div class="bg-[#000000] border border-[#334155] rounded-xl p-5">
                <h3 class="font-bold text-white text-sm uppercase tracking-wider mb-4 border-b border-gray-700 pb-2">Categorías</h3>
                <div class="space-y-4">
                    @foreach($this->parentCategories as $parentCat)
                    <div class="space-y-2" wire:key="mobile-parent-{{ $parentCat->id }}">

                        <label class="flex items-center justify-between cursor-pointer group">
                            <div class="flex items-center gap-3">
                                <input type="checkbox" wire:model.live="selectedCategories" value="{{ $parentCat->id }}" class="custom-checkbox w-4 h-4 rounded border-gray-600 bg-[#0c0c0c] text-[#ffc800] focus:ring-[#ffc800]/50">
                                <span class="text-sm font-bold text-white group-hover:text-[#ffc800] transition-colors">{{ $parentCat->name }}</span>
                            </div>
                            <span class="text-xs text-gray-500 bg-[#0c0c0c] px-2 py-0.5 rounded-full">{{ $parentCat->services_count }}</span>
                        </label>

                        @if($parentCat->children->count() > 0)
                        <div class="pl-7 space-y-2 border-l-2 border-gray-700 ml-2">
                            @foreach($parentCat->children as $subCat)
                            <label class="flex items-center justify-between cursor-pointer group" wire:key="mobile-sub-{{ $subCat->id }}">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" wire:model.live="selectedCategories" value="{{ $subCat->id }}" class="custom-checkbox w-3.5 h-3.5 rounded border-gray-600 bg-[#0c0c0c] text-[#ffc800] focus:ring-[#ffc800]/50">
                                    <span class="text-xs text-gray-400 group-hover:text-white transition-colors">{{ $subCat->name }}</span>
                                </div>
                                <span class="text-[10px] text-gray-500 bg-[#0c0c0c] px-1.5 py-0.5 rounded-full">{{ $subCat->services_count }}</span>
                            </label>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>


            <div class="bg-[#000000] border border-[#334155] rounded-xl p-5">
                <h3 class="font-bold text-white text-sm uppercase tracking-wider mb-4 border-b border-gray-700 pb-2">Precio</h3>
                <div class="space-y-3">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="radio" wire:model.live="priceRange" value="under10" class="custom-checkbox w-4 h-4 border-gray-600 bg-[#0c0c0c] text-[#ffc800] focus:ring-[#ffc800]/50">
                        <span class="text-sm text-gray-300 group-hover:text-white transition-colors">Menos de {{ $underTenLabel }}</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="radio" wire:model.live="priceRange" value="10to50" class="custom-checkbox w-4 h-4 border-gray-600 bg-[#0c0c0c] text-[#ffc800] focus:ring-[#ffc800]/50">
                        <span class="text-sm text-gray-300 group-hover:text-white transition-colors">{{ $tenToFiftyMinLabel }} - {{ $tenToFiftyMaxLabel }}</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="radio" wire:model.live="priceRange" value="over50" class="custom-checkbox w-4 h-4 border-gray-600 bg-[#0c0c0c] text-[#ffc800] focus:ring-[#ffc800]/50">
                        <span class="text-sm text-gray-300 group-hover:text-white transition-colors">Más de {{ $overFiftyLabel }}</span>
                    </label>
                </div>
            </div>


            <button
                @click="mobileFiltersOpen = false"
                class="w-full py-3 bg-gradient-to-r from-[#e6b400] to-[#ffc800] text-black font-bold rounded-xl hover:from-[#ffc800] hover:to-[#e6b400] transition-all"
            >
                Aplicar Filtros
            </button>


            <div class="bg-gradient-to-br from-[#cca000] to-[#ffc800] rounded-xl p-6 text-black text-center relative overflow-hidden shadow-lg group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-white/20 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="w-12 h-12 bg-black/10 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-3">
                    <ion-icon wire:ignore name="storefront" class="text-2xl"></ion-icon>
                </div>
                <h3 class="font-bold text-lg leading-tight mb-2">¿Vendes Servicios?</h3>
                <p class="text-xs font-medium opacity-80 mb-4">Únete como socio y empieza a generar ingresos hoy.</p>
                <a href="{{ route('register') }}" class="w-full py-2 bg-black text-white text-xs font-bold rounded-lg hover:bg-gray-900 transition-colors shadow-lg flex items-center justify-center gap-2">
                    Convertirme en Socio <ion-icon wire:ignore name="arrow-forward"></ion-icon>
                </a>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-['Poppins'] font-bold text-white flex items-center gap-2">
                <ion-icon wire:ignore name="briefcase" class="text-[#ffc800]"></ion-icon> Marketplace de Servicios
            </h1>
            <p class="text-sm text-gray-400 mt-1">Explora {{ number_format($totalServices) }} servicios profesionales disponibles</p>
        </div>
        <div class="flex gap-3 w-full md:w-auto">
            <div class="relative flex-1 md:w-64">
                <ion-icon wire:ignore name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar servicios..." class="w-full bg-[#000000] border border-gray-700 rounded-lg py-2 pl-9 pr-4 text-sm text-white focus:border-[#ffc800] focus:outline-none transition-colors">
            </div>
            <select wire:model.live="sort" class="bg-[#000000] border border-gray-700 text-sm rounded-lg px-3 py-2 text-gray-300 focus:border-[#ffc800] focus:outline-none cursor-pointer">
                <option value="relevance">Relevancia</option>
                <option value="price_low">Precio: Bajo a Alto</option>
                <option value="price_high">Precio: Alto a Bajo</option>
                <option value="newest">Nuevos</option>
            </select>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-8 items-start">


        <aside class="hidden lg:block w-full lg:w-64 flex-shrink-0 space-y-6">

            <div class="bg-[#000000] border border-[#334155] rounded-xl p-5">
                <h3 class="font-bold text-white text-sm uppercase tracking-wider mb-4 border-b border-gray-700 pb-2">Categorías</h3>
                <div class="space-y-4">
                    @foreach($this->parentCategories as $parentCat)
                    <div class="space-y-2" wire:key="desktop-parent-{{ $parentCat->id }}">

                        <label class="flex items-center justify-between cursor-pointer group">
                            <div class="flex items-center gap-3">
                                <input type="checkbox" wire:model.live="selectedCategories" value="{{ $parentCat->id }}" class="custom-checkbox w-4 h-4 rounded border-gray-600 bg-[#0c0c0c] text-[#ffc800] focus:ring-[#ffc800]/50">
                                <span class="text-sm font-bold text-white group-hover:text-[#ffc800] transition-colors">{{ $parentCat->name }}</span>
                            </div>
                            <span class="text-xs text-gray-500 bg-[#0c0c0c] px-2 py-0.5 rounded-full">{{ $parentCat->services_count }}</span>
                        </label>

                        @if($parentCat->children->count() > 0)
                        <div class="pl-7 space-y-2 border-l-2 border-gray-700 ml-2">
                            @foreach($parentCat->children as $subCat)
                            <label class="flex items-center justify-between cursor-pointer group" wire:key="desktop-sub-{{ $subCat->id }}">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" wire:model.live="selectedCategories" value="{{ $subCat->id }}" class="custom-checkbox w-3.5 h-3.5 rounded border-gray-600 bg-[#0c0c0c] text-[#ffc800] focus:ring-[#ffc800]/50">
                                    <span class="text-xs text-gray-400 group-hover:text-white transition-colors">{{ $subCat->name }}</span>
                                </div>
                                <span class="text-[10px] text-gray-500 bg-[#0c0c0c] px-1.5 py-0.5 rounded-full">{{ $subCat->services_count }}</span>
                            </label>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>


            <div class="bg-[#000000] border border-[#334155] rounded-xl p-5">
                <h3 class="font-bold text-white text-sm uppercase tracking-wider mb-4 border-b border-gray-700 pb-2">Precio</h3>
                <div class="space-y-3">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="radio" wire:model.live="priceRange" value="under10" class="custom-checkbox w-4 h-4 border-gray-600 bg-[#0c0c0c] text-[#ffc800] focus:ring-[#ffc800]/50">
                        <span class="text-sm text-gray-300 group-hover:text-white transition-colors">Menos de {{ $underTenLabel }}</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="radio" wire:model.live="priceRange" value="10to50" class="custom-checkbox w-4 h-4 border-gray-600 bg-[#0c0c0c] text-[#ffc800] focus:ring-[#ffc800]/50">
                        <span class="text-sm text-gray-300 group-hover:text-white transition-colors">{{ $tenToFiftyMinLabel }} - {{ $tenToFiftyMaxLabel }}</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="radio" wire:model.live="priceRange" value="over50" class="custom-checkbox w-4 h-4 border-gray-600 bg-[#0c0c0c] text-[#ffc800] focus:ring-[#ffc800]/50">
                        <span class="text-sm text-gray-300 group-hover:text-white transition-colors">Más de {{ $overFiftyLabel }}</span>
                    </label>
                </div>
            </div>


            <div class="bg-gradient-to-br from-[#cca000] to-[#ffc800] rounded-xl p-6 text-black text-center relative overflow-hidden shadow-lg group">
                <div class="absolute top-0 right-0 w-24 h-24 bg-white/20 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="w-12 h-12 bg-black/10 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-3">
                    <ion-icon wire:ignore name="storefront" class="text-2xl"></ion-icon>
                </div>
                <h3 class="font-bold text-lg leading-tight mb-2">¿Vendes Servicios?</h3>
                <p class="text-xs font-medium opacity-80 mb-4">Únete como socio y empieza a generar ingresos hoy.</p>
                <a href="{{ route('register') }}" class="w-full py-2 bg-black text-white text-xs font-bold rounded-lg hover:bg-gray-900 transition-colors shadow-lg flex items-center justify-center gap-2">
                    Convertirme en Socio <ion-icon wire:ignore name="arrow-forward"></ion-icon>
                </a>
            </div>
        </aside>


        <div class="flex-1 w-full">

            @if(!empty($selectedCategories) || $priceRange || $search)
            <div class="flex flex-wrap gap-2 mb-6">
                @if($search)
                <span class="px-3 py-1 rounded-full bg-[#ffc800]/10 border border-[#ffc800]/30 text-[#ffc800] text-xs font-bold flex items-center gap-2">
                    "{{ $search }}" <button wire:click="$set('search', '')" class="hover:text-white"><ion-icon wire:ignore name="close"></ion-icon></button>
                </span>
                @endif

                @foreach($selectedCategories as $catId)
                    @php $cat = $categories->find($catId); @endphp
                    @if($cat)
                    <span class="px-3 py-1 rounded-full bg-[#ffc800]/10 border border-[#ffc800]/30 text-[#ffc800] text-xs font-bold flex items-center gap-2">
                        {{ $cat->name }} <button wire:click="removeCategory({{ $catId }})" class="hover:text-white"><ion-icon wire:ignore name="close"></ion-icon></button>
                    </span>
                    @endif
                @endforeach

                @if($priceRange)
                <span class="px-3 py-1 rounded-full bg-[#ffc800]/10 border border-[#ffc800]/30 text-[#ffc800] text-xs font-bold flex items-center gap-2">
                    @switch($priceRange)
                        @case('under10') Menos de {{ $underTenLabel }} @break
                        @case('10to50') {{ $tenToFiftyMinLabel }} - {{ $tenToFiftyMaxLabel }} @break
                        @case('over50') Más de {{ $overFiftyLabel }} @break
                    @endswitch
                    <button wire:click="clearPriceFilter" class="hover:text-white"><ion-icon wire:ignore name="close"></ion-icon></button>
                </span>
                @endif

                <button wire:click="clearFilters" class="px-3 py-1 rounded-full bg-[#000000] border border-gray-700 text-gray-400 text-xs flex items-center gap-2 hover:text-white hover:border-gray-500 transition-colors">
                    Limpiar filtros
                </button>
            </div>
            @endif


            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6 -mx-1 lg:mx-0">
                @forelse($services as $service)
                @php
                    $minPackage = $service->packages->sortBy('price')->first();
                    $minPrice = $minPackage ? $minPackage->price : 0;
                @endphp
                <div class="bg-[#000000] border border-[#334155] rounded-xl overflow-hidden hover:border-[#ffc800]/50 transition-all group hover:shadow-lg hover:shadow-[#ffc800]/5 flex flex-col mx-1 lg:mx-0">
                    <a href="{{ route('services.show', ['slug' => $service->slug]) }}" wire:navigate class="block h-40 relative overflow-hidden">
                        @if($service->image_url)
                        <img src="{{ $service->image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $service->title }}">
                        @else
                        <div class="w-full h-full bg-gray-800 flex items-center justify-center">
                            <ion-icon wire:ignore name="briefcase-outline" class="text-4xl text-gray-600"></ion-icon>
                        </div>
                        @endif
                        @if($service->category)
                        <span class="absolute top-2 right-2 bg-black/70 backdrop-blur text-white text-[10px] font-bold px-2 py-1 rounded border border-gray-700">{{ $service->category->name }}</span>
                        @endif
                    </a>
                    <div class="p-4 flex-1 flex flex-col">
                        <div class="flex justify-between items-start mb-2">
                            <a href="{{ route('services.show', ['slug' => $service->slug]) }}" wire:navigate class="text-base font-bold text-white line-clamp-2 group-hover:text-[#ffc800] transition-colors">{{ $service->title }}</a>
                        </div>
                        <div class="flex items-center gap-2 mb-3 pb-3 border-b border-gray-700/50">
                            <img src="{{ $service->user->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($service->user->name ?? 'User') . '&background=random' }}" class="w-6 h-6 rounded-full" alt="Vendedor">
                            <span class="text-xs text-gray-400 truncate">Vendido por <span class="text-gray-300 font-medium">{{ $service->user->name ?? 'Usuario' }}</span></span>
                            @if($service->user && $service->user->hasRole('partner'))
                            <span class="text-[10px] text-green-400 bg-green-400/10 px-1.5 rounded ml-auto flex items-center gap-1"><ion-icon wire:ignore name="checkmark-circle"></ion-icon> Verificado</span>
                            @endif
                        </div>
                        <div class="mt-auto flex items-center justify-between">
                            <div class="flex items-center gap-1 text-[#ffc800] text-xs">
                                <ion-icon wire:ignore name="star"></ion-icon>
                                <span class="font-bold text-white">5.0</span>
                                <span class="text-gray-500">(0)</span>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="text-[10px] text-gray-500">Desde</span>
                                <span class="text-lg font-bold text-white">{{ $minPackage ? $minPackage->formatted_price : CurrencyManager::formatConverted($minPrice) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12 text-gray-500">
                    <ion-icon wire:ignore name="search-outline" class="text-4xl mb-4 opacity-50"></ion-icon>
                    <p>No se encontraron servicios con los filtros seleccionados.</p>
                    @if(!empty($selectedCategories) || $priceRange || $search)
                    <button wire:click="clearFilters" class="mt-4 text-[#ffc800] hover:underline">Limpiar filtros</button>
                    @endif
                </div>
                @endforelse
            </div>


            @if($services->hasPages())
            <div class="mt-12 flex justify-center">
                {{ $services->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
