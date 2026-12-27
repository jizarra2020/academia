@extends('layouts.app')

@section('content')
<section class="relative rounded-2xl overflow-hidden min-h-[400px] flex items-center shadow-2xl mb-12 group">
    <img src="{{ asset('assets/images/hero-1.jpg') }}" alt="Hero" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" onerror="this.src='https://placehold.co/1200x600/1e293b/white?text=Hero+Image'">
    <div class="absolute inset-0 bg-gradient-to-r from-dark-bg via-dark-bg/80 to-transparent"></div>
    <div class="relative z-10 max-w-2xl px-6 lg:px-12 space-y-6">
        <span class="inline-block py-1 px-3 rounded-full bg-gold-400/20 text-gold-400 text-xs font-bold tracking-wider uppercase border border-gold-400/20 backdrop-blur-md">
            Nueva Temporada
        </span>
        <h1 class="text-4xl lg:text-6xl font-display font-bold text-white leading-tight">
            Aprende de los <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-400 to-yellow-200">Mejores Expertos</span>
        </h1>
        <p class="text-lg text-gray-300">Accede a más de 130,000 cursos online. Desarrolla tus habilidades hoy mismo.</p>
        <div class="flex gap-4 pt-2">
            <a href="#" class="px-8 py-3 bg-gold-400 text-black font-bold rounded-full hover:bg-yellow-300 transition-transform hover:scale-105 shadow-[0_0_20px_rgba(255,200,0,0.3)]">Empezar Ahora</a>
            <a href="#" class="px-8 py-3 bg-white/10 text-white font-semibold rounded-full hover:bg-white/20 backdrop-blur-md transition-all border border-white/10">Ver Planes</a>
        </div>
    </div>
</section>
<section class="mb-12">
    <div class="flex items-end justify-between mb-6">
        <div>
            <h2 class="text-2xl font-display font-bold text-white">Clases Destacadas</h2>
            <p class="text-gray-400 text-sm mt-1">Selección de la semana</p>
        </div>
        <div class="flex gap-2">
            <button onclick="scrollContainer('featured-scroll', -300)" class="w-10 h-10 rounded-full bg-dark-card border border-gray-700 flex items-center justify-center text-white hover:border-gold-400 hover:text-gold-400 transition-all"><ion-icon wire:ignore name="chevron-back"></ion-icon></button>
            <button onclick="scrollContainer('featured-scroll', 300)" class="w-10 h-10 rounded-full bg-dark-card border border-gray-700 flex items-center justify-center text-white hover:border-gold-400 hover:text-gold-400 transition-all"><ion-icon wire:ignore name="chevron-forward"></ion-icon></button>
        </div>
    </div>
    <div id="featured-scroll" class="flex gap-6 overflow-x-auto hide-scroll pb-4 snap-x snap-mandatory">
        <div class="min-w-[300px] md:min-w-[500px] bg-dark-card rounded-2xl overflow-hidden border border-gray-800 hover:border-gray-700 transition-all group snap-center shadow-lg">
            <div class="flex flex-col md:flex-row h-full">
                <div class="md:w-5/12 relative h-48 md:h-auto overflow-hidden">
                    <img src="{{ asset('assets/images/courses/img-6.jpg') }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="" onerror="this.src='https://placehold.co/600x400/1e293b/white?text=Curso+Web'">
                    <div class="absolute inset-0 bg-black/30 group-hover:bg-black/10 transition-colors flex items-center justify-center">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white border border-white/30 group-hover:scale-110 transition-transform">
                            <ion-icon wire:ignore name="play" class="text-2xl ml-1"></ion-icon>
                        </div>
                    </div>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white leading-snug mb-2 group-hover:text-gold-400 transition-colors">Diseño Web Adaptable con HTML5, CSS3 y Bootstrap</h3>
                        <p class="text-sm text-gray-400 line-clamp-2">Domina las bases del diseño moderno responsive y crea sitios increíbles desde cero.</p>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-700 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <img src="{{ asset('assets/images/avatars/avatar-2.jpg') }}" class="w-6 h-6 rounded-full" onerror="this.src='https://placehold.co/100/1e293b/white?text=JM'">
                            <span class="text-xs font-medium text-gray-300">John Michael</span>
                        </div>
                        <span class="text-gold-400 font-bold text-lg">$14.99</span>
                    </div>
                </div>
            </div>
        </div>
            <div class="min-w-[300px] md:min-w-[500px] bg-dark-card rounded-2xl overflow-hidden border border-gray-800 hover:border-gray-700 transition-all group snap-center shadow-lg">
            <div class="flex flex-col md:flex-row h-full">
                <div class="md:w-5/12 relative h-48 md:h-auto overflow-hidden">
                    <img src="{{ asset('assets/images/courses/img-1.jpg') }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="" onerror="this.src='https://placehold.co/600x400/1e293b/white?text=Curso+JS'">
                    <div class="absolute inset-0 bg-black/30 group-hover:bg-black/10 transition-colors flex items-center justify-center">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white border border-white/30 group-hover:scale-110 transition-transform">
                            <ion-icon wire:ignore name="play" class="text-2xl ml-1"></ion-icon>
                        </div>
                    </div>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white leading-snug mb-2 group-hover:text-gold-400 transition-colors">JavaScript y Express: De Cero a Experto</h3>
                        <p class="text-sm text-gray-400 line-clamp-2">El curso definitivo para backend moderno. Aprende APIs, bases de datos y más.</p>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-700 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <img src="{{ asset('assets/images/avatars/avatar-3.jpg') }}" class="w-6 h-6 rounded-full" onerror="this.src='https://placehold.co/100/1e293b/white?text=AM'">
                            <span class="text-xs font-medium text-gray-300">Adrian M.</span>
                        </div>
                        <span class="text-gold-400 font-bold text-lg">$19.99</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="mb-12">
    <div class="flex items-end justify-between mb-6">
        <h2 class="text-2xl font-display font-bold text-white">Más Populares</h2>
        <a href="#" class="text-gold-400 text-sm font-semibold hover:text-white transition-colors">Ver todo</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-dark-card rounded-2xl overflow-hidden border border-gray-800 hover:border-gold-400/50 hover:shadow-[0_0_15px_rgba(255,200,0,0.1)] transition-all group">
            <div class="relative h-44 overflow-hidden">
                <img src="{{ asset('assets/images/courses/img-1.jpg') }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="" onerror="this.src='https://placehold.co/400x300/1e293b/white?text=JS'">
                <span class="absolute top-3 right-3 bg-black/60 backdrop-blur-sm text-white text-xs px-2 py-1 rounded font-bold">13h 20m</span>
            </div>
            <div class="p-4">
                <h3 class="text-base font-bold text-white line-clamp-2 mb-2 group-hover:text-gold-400 transition-colors">JavaScript Moderno Guía Definitiva</h3>
                <div class="flex items-center text-xs text-gray-400 mb-3 space-x-2">
                    <span>32 Lecciones</span>
                    <span>•</span>
                    <span>Intermedio</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="text-sm font-medium text-gray-300">John Michael</div>
                    <div class="text-lg font-bold text-white">$14.99</div>
                </div>
            </div>
        </div>
            <div class="bg-dark-card rounded-2xl overflow-hidden border border-gray-800 hover:border-gold-400/50 hover:shadow-[0_0_15px_rgba(255,200,0,0.1)] transition-all group">
            <div class="relative h-44 overflow-hidden">
                <img src="{{ asset('assets/images/courses/img-2.jpg') }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="" onerror="this.src='https://placehold.co/400x300/1e293b/white?text=NG'">
                <span class="absolute top-3 right-3 bg-black/60 backdrop-blur-sm text-white text-xs px-2 py-1 rounded font-bold">26h 10m</span>
            </div>
            <div class="p-4">
                <h3 class="text-base font-bold text-white line-clamp-2 mb-2 group-hover:text-gold-400 transition-colors">Angular: De Principiante a Avanzado</h3>
                <div class="flex items-center text-xs text-gray-400 mb-3 space-x-2">
                    <span>26 Lecciones</span>
                    <span>•</span>
                    <span>Avanzado</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="text-sm font-medium text-gray-300">Stella Johnson</div>
                    <div class="text-lg font-bold text-white">$18.99</div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="mb-12">
        <div class="flex items-end justify-between mb-6">
        <h2 class="text-2xl font-display font-bold text-white">Últimos Libros</h2>
        <a href="#" class="text-gold-400 text-sm font-semibold hover:text-white transition-colors">Ver Biblioteca</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        <a href="#" class="group block">
            <div class="aspect-[2/3] rounded-lg overflow-hidden relative shadow-lg mb-3">
                <img src="{{ asset('assets/images/book/book1.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="" onerror="this.src='https://placehold.co/200x300/1e293b/white?text=Vue'">
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                    <ion-icon wire:ignore name="eye" class="text-3xl text-white"></ion-icon>
                </div>
            </div>
            <h4 class="text-sm font-medium text-center text-gray-300 group-hover:text-gold-400 transition-colors">Vue.js Basics</h4>
        </a>
    </div>
</section>
@endsection
