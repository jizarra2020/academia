<div>
    <div class="mb-10">
        <h1 class="text-3xl font-display font-bold text-white mb-2">Explora paquetes de cursos</h1>
        <p class="text-gray-400 mb-6">Elige entre {{ $packages->total() }} paquetes con cursos incluidos.</p>

        <div class="flex gap-3 overflow-x-auto hide-scroll pb-2">
            <button
                wire:click="selectCategory(null)"
                class="px-5 py-2 {{ ! $selectedCategory ? 'bg-gold-400 text-black' : 'bg-dark-card border border-gray-700 text-gray-300 hover:border-gold-400 hover:text-white' }} font-bold rounded-full text-sm transition-colors whitespace-nowrap"
            >
                Todos
            </button>
            @foreach ($popularCategories as $category)
                <button
                    wire:click="selectCategory({{ $category->id }})"
                    class="px-5 py-2 {{ $selectedCategory == $category->id ? 'bg-gold-400 text-black' : 'bg-dark-card border border-gray-700 text-gray-300 hover:border-gold-400 hover:text-white' }} font-bold rounded-full text-sm transition-colors whitespace-nowrap"
                >
                    {{ $category->name }}
                </button>
            @endforeach
        </div>
    </div>

    @if ($featuredPackages->count() > 0 && ! $search && ! $selectedCategory)
        <section class="mb-12">
            <div class="flex items-end justify-between mb-4">
                <h2 class="text-xl font-display font-bold text-white flex items-center gap-2">
                    <ion-icon wire:ignore name="star" class="text-gold-400"></ion-icon> Destacado Hoy
                </h2>
                <div class="flex gap-2">
                    <button
                        onclick="scrollContainer('featured-packages-scroll', -300)"
                        class="w-8 h-8 rounded-full bg-dark-card border border-gray-700 flex items-center justify-center hover:border-gold-400 hover:text-gold-400 transition-all"
                    >
                        <ion-icon wire:ignore name="chevron-back"></ion-icon>
                    </button>
                    <button
                        onclick="scrollContainer('featured-packages-scroll', 300)"
                        class="w-8 h-8 rounded-full bg-dark-card border border-gray-700 flex items-center justify-center hover:border-gold-400 hover:text-gold-400 transition-all"
                    >
                        <ion-icon wire:ignore name="chevron-forward"></ion-icon>
                    </button>
                </div>
            </div>
            <div id="featured-packages-scroll" class="flex gap-4 overflow-x-auto hide-scroll pb-4 snap-x snap-mandatory">
                @foreach ($featuredPackages as $package)
                    <div class="min-w-[280px] md:min-w-[320px] bg-dark-card rounded-xl overflow-hidden border border-gray-800 hover:border-gold-400/50 transition-all group snap-center shadow-lg">
                        <a href="{{ route('packages.show', $package->slug) }}" class="block" wire:navigate>
                            <div class="relative h-40">
                                <img
                                    src="{{ $package->image_url ?: 'https://placehold.co/320x160/1e293b/white?text=' . urlencode($package->title) }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                >
                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <ion-icon wire:ignore name="cube" class="text-5xl text-white drop-shadow-lg"></ion-icon>
                                </div>
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-white line-clamp-2 mb-2 group-hover:text-gold-400 transition-colors">{{ $package->title }}</h3>
                                <div class="flex items-center text-xs text-gray-400 gap-2 mb-3">
                                    <span>{{ $package->courses_count ?? 0 }} {{ Str::plural('curso', $package->courses_count ?? 0) }}</span>
                                </div>
                                <div class="flex justify-between items-center pt-2 border-t border-gray-700/50">
                                    <span class="text-sm font-medium text-gray-300">{{ $package->user->name }}</span>
                                    <span class="text-lg font-bold text-gold-400">${{ number_format($package->display_price, 2) }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($popularCategories->count() > 0 && ! $search && ! $selectedCategory)
        <section class="mb-12">
            <div class="flex items-end justify-between mb-4">
                <h2 class="text-xl font-display font-bold text-white">Categorías Populares</h2>
            </div>
            <div class="flex gap-4 overflow-x-auto hide-scroll pb-2">
                @foreach ($popularCategories as $category)
                    <div
                        wire:click="selectCategory({{ $category->id }})"
                        class="min-w-[160px] h-36 rounded-xl relative overflow-hidden group cursor-pointer"
                    >
                        <img
                            src="{{ $category->image_url ?: 'https://placehold.co/160x144/1e293b/white?text=' . urlencode($category->name) }}"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>
                        <span class="absolute bottom-3 left-3 font-bold text-white text-lg">{{ $category->name }}</span>
                        <span class="absolute top-3 right-3 bg-black/60 backdrop-blur-sm text-white text-xs px-2 py-1 rounded font-bold">{{ $category->packages_count }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 pt-6 border-t border-gray-800">
        <div>
            <h2 class="text-xl font-bold text-white">
                {{ $selectedCategory ? (optional($categories->find($selectedCategory))->name ?: 'Todos los Paquetes') : 'Todos los Paquetes' }}
            </h2>
            <p class="text-sm text-gray-500">Mostrando {{ $packages->count() }} de {{ $packages->total() }} paquetes</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="relative flex-1 md:w-64">
                <ion-icon wire:ignore name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Buscar paquetes..."
                    class="w-full pl-10 pr-4 py-2 bg-dark-card border border-gray-700 rounded-lg text-sm text-white focus:outline-none focus:border-gold-400 transition-colors"
                >
            </div>

            <div class="bg-dark-card border border-gray-700 rounded-lg p-1 flex">
                <button wire:click="$set('viewMode', 'grid')" class="p-1.5 {{ $viewMode === 'grid' ? 'text-gold-400 bg-gray-800' : 'text-gray-400 hover:text-white' }} rounded">
                    <ion-icon wire:ignore name="grid"></ion-icon>
                </button>
                <button wire:click="$set('viewMode', 'list')" class="p-1.5 {{ $viewMode === 'list' ? 'text-gold-400 bg-gray-800' : 'text-gray-400 hover:text-white' }} rounded">
                    <ion-icon wire:ignore name="list"></ion-icon>
                </button>
            </div>

            <button wire:click="toggleFilterSidebar" class="flex items-center gap-2 px-4 py-2 bg-dark-card border border-gray-700 hover:border-gold-400 text-gray-300 hover:text-white rounded-lg transition-all">
                <ion-icon wire:ignore name="filter"></ion-icon>
                <span>Filtros</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 {{ $viewMode === 'grid' ? 'md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4' : '' }} gap-6 mb-12" wire:loading.class="opacity-50">
        @forelse ($packages as $package)
            <div class="bg-dark-card rounded-2xl overflow-hidden border border-gray-800 hover:border-gold-400/50 hover:shadow-[0_0_15px_rgba(255,200,0,0.1)] transition-all group">
                <a href="{{ route('packages.show', $package->slug) }}" class="block" wire:navigate>
                    <div class="relative h-44 overflow-hidden">
                        <img
                            src="{{ $package->image_url ?: 'https://placehold.co/400x250/1e293b/white?text=' . urlencode($package->title) }}"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        >
                        <span class="absolute top-3 right-3 bg-black/60 backdrop-blur-sm text-white text-xs px-2 py-1 rounded font-bold">{{ $package->courses_count ?? 0 }} {{ Str::plural('curso', $package->courses_count ?? 0) }}</span>
                        <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <ion-icon wire:ignore name="cube" class="text-4xl text-white"></ion-icon>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-white line-clamp-2 mb-2 group-hover:text-gold-400 transition-colors">{{ $package->title }}</h3>
                        <div class="flex items-center text-xs text-gray-400 mb-3 space-x-2">
                            <span>{{ $package->user->name }}</span>
                            <span>•</span>
                            <span>{{ $package->category?->name ?? 'Sin categoría' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-medium text-gray-300">
                                @if ($package->sale_price && $package->sale_price > 0 && $package->sale_price < $package->price)
                                    <span class="text-gray-500 line-through mr-2">${{ number_format($package->price, 2) }}</span>
                                @endif
                                <span class="text-lg font-bold text-white">${{ number_format($package->display_price, 2) }}</span>
                            </div>
                            <div class="text-xs font-bold {{ $package->is_free ? 'text-green-400' : 'text-gray-500' }}">
                                {{ $package->is_free ? 'Gratis' : 'De pago' }}
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-gray-500">
                <ion-icon wire:ignore name="cube-outline" class="text-5xl mb-2"></ion-icon>
                <p>No se encontraron paquetes {{ $search ? 'con \"' . $search . '\"' : '' }}</p>
            </div>
        @endforelse
    </div>

    <div class="flex justify-center mb-12">
        {{ $packages->links() }}
    </div>

    @if ($filterSidebarOpen)
        <div>
            <div wire:click="toggleFilterSidebar" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 transition-opacity duration-300"></div>
            <div class="fixed inset-y-0 right-0 w-80 bg-dark-card border-l border-gray-700 z-50 shadow-2xl overflow-y-auto">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-xl font-bold text-white">Filtrar Paquetes</h3>
                        <button wire:click="toggleFilterSidebar" class="text-gray-400 hover:text-white">
                            <ion-icon wire:ignore name="close" class="text-2xl"></ion-icon>
                        </button>
                    </div>
                    <div class="space-y-8">
                        <div>
                            <h4 class="font-semibold text-white mb-3">Precio</h4>
                            <div class="space-y-2">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" wire:model.live="priceFilter" value="all" class="w-4 h-4 border-gray-600 bg-gray-800 text-gold-400 focus:ring-gold-400/50">
                                    <span class="text-gray-400 group-hover:text-gold-400 transition-colors">Todos</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" wire:model.live="priceFilter" value="paid" class="w-4 h-4 border-gray-600 bg-gray-800 text-gold-400 focus:ring-gold-400/50">
                                    <span class="text-gray-400 group-hover:text-gold-400 transition-colors">De Pago</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" wire:model.live="priceFilter" value="free" class="w-4 h-4 border-gray-600 bg-gray-800 text-gold-400 focus:ring-gold-400/50">
                                    <span class="text-gray-400 group-hover:text-gold-400 transition-colors">Gratis</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-semibold text-white mb-3">Ordenar por</h4>
                            <select wire:model.live="sortBy" class="w-full bg-dark-bg border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                                <option value="latest">Más Recientes</option>
                                <option value="popular">Más Populares</option>
                                <option value="price_low">Precio: Menor a Mayor</option>
                                <option value="price_high">Precio: Mayor a Menor</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-10 grid grid-cols-2 gap-3">
                        <button wire:click="resetFilters" class="py-2.5 rounded-lg border border-gray-600 text-gray-300 hover:bg-gray-800 transition-colors">Restablecer</button>
                        <button wire:click="toggleFilterSidebar" class="py-2.5 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors">Aplicar</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        function scrollContainer(id, amount) {
            document.getElementById(id).scrollBy({ left: amount, behavior: 'smooth' });
        }
    </script>
</div>
