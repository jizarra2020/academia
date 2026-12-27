<button
    @click="mobileFiltersOpen = true"
    class="lg:hidden fixed bottom-6 right-6 z-40 w-14 h-14 bg-gradient-to-br from-gold-500 to-gold-600 rounded-full shadow-lg flex items-center justify-center text-black hover:from-gold-400 hover:to-gold-500 transition-all duration-300 hover:scale-110"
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
    class="lg:hidden fixed top-0 right-0 h-full w-80 max-w-[85vw] bg-dark-bg z-50 overflow-y-auto mobile-filter-panel shadow-2xl"
>
    <div class="sticky top-0 bg-dark-bg border-b border-gray-800 p-4 flex items-center justify-between z-10">
        <h2 class="text-lg font-bold text-white flex items-center gap-2">
            <ion-icon wire:ignore name="options" class="text-gold-400"></ion-icon>
            Filtros
        </h2>
        <button
            @click="mobileFiltersOpen = false"
            class="w-10 h-10 rounded-full bg-dark-card flex items-center justify-center text-gray-400 hover:text-white hover:bg-dark-hover transition-colors"
        >
            <ion-icon wire:ignore name="close" class="text-xl"></ion-icon>
        </button>
    </div>

    <div class="p-4 space-y-6">
        <div class="bg-dark-card rounded-xl p-5 border border-gray-800">
            <h3 class="text-lg font-bold text-white mb-4">Buscar</h3>
            <div class="relative">
                <ion-icon wire:ignore name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar artículos..." class="w-full bg-dark-bg border border-gray-700 rounded-lg py-2.5 pl-10 pr-4 text-sm text-white focus:border-gold-400 focus:outline-none transition-colors">
            </div>
        </div>

        <div class="bg-dark-card rounded-xl p-5 border border-gray-800">
            <h3 class="text-lg font-bold text-white mb-4">Categorías Populares</h3>
            <ul class="space-y-3">
                @foreach($this->subCategories as $subCat)
                <li wire:key="mobile-cat-{{ $subCat->id }}">
                    <button wire:click="selectCategory({{ $subCat->id }})" @click="mobileFiltersOpen = false" class="w-full flex justify-between items-center text-gray-400 hover:text-gold-400 transition-colors group text-left">
                        <span>{{ $subCat->name }}</span>
                        <span class="bg-gray-800 text-xs px-2 py-1 rounded-full group-hover:bg-gold-400 group-hover:text-black transition-colors">{{ $subCat->posts_count }}</span>
                    </button>
                </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-dark-card rounded-xl p-5 border border-gray-800">
            <h3 class="text-lg font-bold text-white mb-4">Etiquetas Populares</h3>
            <div class="flex flex-wrap gap-2">
                <a href="#" class="px-3 py-1 bg-dark-bg border border-gray-700 rounded text-xs text-gray-400 hover:border-gold-400 hover:text-gold-400 transition-colors">#react</a>
                <a href="#" class="px-3 py-1 bg-dark-bg border border-gray-700 rounded text-xs text-gray-400 hover:border-gold-400 hover:text-gold-400 transition-colors">#javascript</a>
                <a href="#" class="px-3 py-1 bg-dark-bg border border-gray-700 rounded text-xs text-gray-400 hover:border-gold-400 hover:text-gold-400 transition-colors">#css</a>
                <a href="#" class="px-3 py-1 bg-dark-bg border border-gray-700 rounded text-xs text-gray-400 hover:border-gold-400 hover:text-gold-400 transition-colors">#freelance</a>
                <a href="#" class="px-3 py-1 bg-dark-bg border border-gray-700 rounded text-xs text-gray-400 hover:border-gold-400 hover:text-gold-400 transition-colors">#python</a>
                <a href="#" class="px-3 py-1 bg-dark-bg border border-gray-700 rounded text-xs text-gray-400 hover:border-gold-400 hover:text-gold-400 transition-colors">#chatgpt</a>
            </div>
        </div>

        <button
            @click="mobileFiltersOpen = false"
            class="w-full py-3 bg-gradient-to-r from-gold-500 to-gold-600 text-black font-bold rounded-xl hover:from-gold-400 hover:to-gold-500 transition-all"
        >
            Aplicar Filtros
        </button>

        <div class="bg-gradient-to-br from-gold-600 to-gold-400 rounded-xl p-6 text-center text-black shadow-lg">
            <div class="w-12 h-12 bg-black/10 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-sm">
                <ion-icon wire:ignore name="mail-outline" class="text-2xl"></ion-icon>
            </div>
            <h3 class="font-bold text-xl mb-2">Suscríbete al Boletín</h3>
            <p class="text-sm opacity-80 mb-4 font-medium">Recibe los mejores artículos y recursos gratuitos cada semana.</p>
            <form class="space-y-2" onsubmit="event.preventDefault();">
                <input type="email" placeholder="Tu correo electrónico" class="w-full px-4 py-2 rounded-lg text-sm bg-white/90 border-0 focus:ring-2 focus:ring-black/20 placeholder-gray-500">
                <button class="w-full py-2 bg-black text-white font-bold text-sm rounded-lg hover:bg-gray-900 transition-colors shadow-lg">
                    Suscribirme
                </button>
            </form>
        </div>
    </div>
</div>
