<div class="hidden lg:block lg:col-span-3">
    <div class="sticky top-6 space-y-8">
        <div class="bg-dark-card rounded-2xl p-5 shadow-lg border border-gray-700/50">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4 px-2">Explorar Blog</h3>
            <nav class="space-y-1">
                <a href="{{ route('blog.index') }}" class="flex items-center space-x-3 text-gray-300 hover:text-white hover:bg-dark-hover px-3 py-2.5 rounded-xl transition-all group" wire:navigate>
                    <ion-icon wire:ignore name="compass-outline" class="text-lg group-hover:text-gold-400 transition-colors"></ion-icon>
                    <span class="font-medium text-sm">Descubrir</span>
                </a>
                <a href="#" class="flex items-center space-x-3 text-gray-300 hover:text-white hover:bg-dark-hover px-3 py-2.5 rounded-xl transition-all group">
                    <ion-icon wire:ignore name="trending-up-outline" class="text-lg group-hover:text-gold-400 transition-colors"></ion-icon>
                    <span class="font-medium text-sm">Tendencias</span>
                </a>
                <a href="{{ route('blog.index') }}" class="flex items-center space-x-3 text-black bg-gold-400 font-bold px-3 py-2.5 rounded-xl shadow-[0_0_15px_rgba(255,200,0,0.2)]" wire:navigate>
                    <ion-icon wire:ignore name="newspaper-outline" class="text-lg"></ion-icon>
                    <span class="text-sm">Artículos</span>
                </a>
                <a href="#" class="flex items-center space-x-3 text-gray-300 hover:text-white hover:bg-dark-hover px-3 py-2.5 rounded-xl transition-all group">
                    <ion-icon wire:ignore name="bookmark-outline" class="text-lg group-hover:text-gold-400 transition-colors"></ion-icon>
                    <span class="font-medium text-sm">Guardados</span>
                </a>
            </nav>
        </div>
        <div class="bg-dark-card rounded-2xl p-5 shadow-lg border border-gray-700/50">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4 px-2">Temas Populares</h3>
            <div class="flex flex-wrap gap-2">
                <a href="#" class="px-3 py-1 bg-dark-bg border border-gray-700 text-gray-400 text-xs rounded-full hover:border-gold-400 hover:text-gold-400 transition-all">Python</a>
                <a href="#" class="px-3 py-1 bg-dark-bg border border-gray-700 text-gray-400 text-xs rounded-full hover:border-gold-400 hover:text-gold-400 transition-all">React</a>
                <a href="#" class="px-3 py-1 bg-dark-bg border border-gray-700 text-gray-400 text-xs rounded-full hover:border-gold-400 hover:text-gold-400 transition-all">UI Design</a>
                <a href="#" class="px-3 py-1 bg-dark-bg border border-gray-700 text-gray-400 text-xs rounded-full hover:border-gold-400 hover:text-gold-400 transition-all">Backend</a>
                <a href="#" class="px-3 py-1 bg-dark-bg border border-gray-700 text-gray-400 text-xs rounded-full hover:border-gold-400 hover:text-gold-400 transition-all">CSS3</a>
            </div>
        </div>
        
        <div class="bg-gradient-to-br from-gold-500 to-gold-600 rounded-2xl p-6 shadow-lg text-black text-center relative overflow-hidden group">
            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-20 h-20 bg-white opacity-20 rounded-full blur-xl group-hover:scale-150 transition-transform duration-700"></div>
            <div class="w-12 h-12 bg-black/10 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-3">
                <ion-icon wire:ignore name="mail-open" class="text-2xl text-black"></ion-icon>
            </div>
            <h3 class="font-bold text-base mb-1">Únete al Newsletter</h3>
            <p class="text-xs opacity-80 mb-4 font-medium leading-relaxed">Recibe los mejores artículos semanalmente.</p>
            <input type="email" placeholder="Tu correo..." class="w-full px-3 py-2 rounded-lg bg-white/90 border-0 text-xs mb-2 focus:ring-2 focus:ring-black placeholder-gray-500 font-medium">
            <button class="w-full py-2 bg-black text-white text-xs font-bold rounded-lg hover:bg-gray-900 transition-colors shadow-lg">
                Suscribirse
            </button>
        </div>
    </div>
</div>
