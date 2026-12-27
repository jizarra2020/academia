<aside class="hidden lg:block space-y-8">
    <div class="bg-dark-card rounded-xl p-6 border border-gray-800">
        <h3 class="text-lg font-bold text-white mb-4">Buscar</h3>
        <div class="relative">
            <ion-icon wire:ignore name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar artículos..." class="w-full bg-dark-bg border border-gray-700 rounded-lg py-2.5 pl-10 pr-4 text-sm text-white focus:border-gold-400 focus:outline-none transition-colors">
        </div>
    </div>
    <div class="bg-dark-card rounded-xl p-6 border border-gray-800">
        <h3 class="text-lg font-bold text-white mb-4">Categorías Populares</h3>
        <ul class="space-y-3">
            @foreach($this->subCategories as $subCat)
            <li wire:key="desktop-cat-{{ $subCat->id }}">
                <button wire:click="selectCategory({{ $subCat->id }})" class="w-full flex justify-between items-center text-gray-400 hover:text-gold-400 transition-colors group text-left">
                    <span>{{ $subCat->name }}</span>
                    <span class="bg-gray-800 text-xs px-2 py-1 rounded-full group-hover:bg-gold-400 group-hover:text-black transition-colors">{{ $subCat->posts_count }}</span>
                </button>
            </li>
            @endforeach
        </ul>
    </div>
    <div class="bg-dark-card rounded-xl p-6 border border-gray-800">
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
</aside>
