@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto w-full">
    <div class="relative rounded-3xl overflow-hidden mb-20 bg-dark-card border border-dark-border shadow-2xl">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-gold-400/10 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="relative z-10 px-8 py-16 md:py-24 text-center">
            <span class="text-gold-400 font-bold uppercase tracking-widest text-xs mb-4 block">Nuestra Misión</span>
            <h1 class="text-4xl md:text-6xl font-display font-bold text-white mb-6 leading-tight">
                Democratizando la <br> 
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-400 to-yellow-200">Educación Digital</span>
            </h1>
            <p class="text-lg text-gray-400 max-w-3xl mx-auto leading-relaxed">
                En Elitmaster Academy, creemos que el conocimiento de alta calidad no debería ser un privilegio. Estamos construyendo el ecosistema definitivo para aprender, crear y crecer en la era digital.
            </p>
        </div>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-20">
        <div class="bg-dark-card p-6 rounded-2xl border border-dark-border text-center group hover:border-gold-400/50 transition-colors">
            <div class="text-4xl font-bold text-white mb-2 group-hover:text-gold-400 transition-colors">150k+</div>
            <div class="text-xs uppercase text-gray-500 font-bold tracking-wider">Estudiantes Activos</div>
        </div>
        <div class="bg-dark-card p-6 rounded-2xl border border-dark-border text-center group hover:border-gold-400/50 transition-colors">
            <div class="text-4xl font-bold text-white mb-2 group-hover:text-gold-400 transition-colors">1,200+</div>
            <div class="text-xs uppercase text-gray-500 font-bold tracking-wider">Instructores Expertos</div>
        </div>
        <div class="bg-dark-card p-6 rounded-2xl border border-dark-border text-center group hover:border-gold-400/50 transition-colors">
            <div class="text-4xl font-bold text-white mb-2 group-hover:text-gold-400 transition-colors">5,000+</div>
            <div class="text-xs uppercase text-gray-500 font-bold tracking-wider">Cursos Publicados</div>
        </div>
        <div class="bg-dark-card p-6 rounded-2xl border border-dark-border text-center group hover:border-gold-400/50 transition-colors">
            <div class="text-4xl font-bold text-white mb-2 group-hover:text-gold-400 transition-colors">4.8</div>
            <div class="text-xs uppercase text-gray-500 font-bold tracking-wider">Calificación Promedio</div>
        </div>
    </div>
    <div class="grid md:grid-cols-2 gap-12 items-center mb-20">
        <div class="relative">
            <div class="absolute -inset-4 bg-gold-400/20 rounded-2xl blur-lg opacity-50"></div>
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Team working" class="relative rounded-2xl border border-dark-border shadow-2xl w-full">
        </div>
        <div class="space-y-6">
            <h2 class="text-3xl font-display font-bold text-white">Nuestra Historia</h2>
            <p class="text-gray-400 leading-relaxed">
                Fundada en 2021, Elitmaster Academy nació de una frustración simple: la educación en línea estaba fragmentada. Tenías cursos en un lado, recursos en otro y comunidad en ningún lugar.
            </p>
            <p class="text-gray-400 leading-relaxed">
                Decidimos crear una plataforma "Todo en Uno". Un lugar donde no solo tomas un curso, sino que accedes a las herramientas (scripts, plantillas, prompts) para aplicar lo aprendido inmediatamente.
            </p>
            <div class="pt-4">
                <h3 class="text-white font-bold mb-4 flex items-center gap-2">
                    <ion-icon wire:ignore name="diamond" class="text-gold-400"></ion-icon> Nuestros Valores
                </h3>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3 text-sm text-gray-300">
                        <ion-icon wire:ignore name="checkmark-circle" class="text-gold-400 mt-1"></ion-icon>
                        <span><strong>Calidad sobre Cantidad:</strong> Cada recurso es verificado manualmente.</span>
                    </li>
                    <li class="flex items-start gap-3 text-sm text-gray-300">
                        <ion-icon wire:ignore name="checkmark-circle" class="text-gold-400 mt-1"></ion-icon>
                        <span><strong>Comunidad Primero:</strong> El aprendizaje es social, no solitario.</span>
                    </li>
                    <li class="flex items-start gap-3 text-sm text-gray-300">
                        <ion-icon wire:ignore name="checkmark-circle" class="text-gold-400 mt-1"></ion-icon>
                        <span><strong>Transparencia:</strong> Sin tarifas ocultas para instructores ni alumnos.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="mb-20">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-display font-bold text-white mb-4">El Equipo</h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Conoce a las mentes detrás de la plataforma.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-dark-card rounded-xl border border-dark-border overflow-hidden group hover:-translate-y-2 transition-transform duration-300">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500" alt="CEO">
                    <div class="absolute inset-0 bg-gradient-to-t from-dark-card to-transparent opacity-90"></div>
                    <div class="absolute bottom-4 left-4">
                        <h3 class="text-white font-bold text-lg">Carlos Mendoza</h3>
                        <p class="text-gold-400 text-xs uppercase font-bold tracking-wider">Fundador & CEO</p>
                    </div>
                </div>
            </div>
            <div class="bg-dark-card rounded-xl border border-dark-border overflow-hidden group hover:-translate-y-2 transition-transform duration-300">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500" alt="CTO">
                    <div class="absolute inset-0 bg-gradient-to-t from-dark-card to-transparent opacity-90"></div>
                    <div class="absolute bottom-4 left-4">
                        <h3 class="text-white font-bold text-lg">Ana Rivera</h3>
                        <p class="text-gold-400 text-xs uppercase font-bold tracking-wider">Directora de Tecnología</p>
                    </div>
                </div>
            </div>
            <div class="bg-dark-card rounded-xl border border-dark-border overflow-hidden group hover:-translate-y-2 transition-transform duration-300">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500" alt="Head of Content">
                    <div class="absolute inset-0 bg-gradient-to-t from-dark-card to-transparent opacity-90"></div>
                    <div class="absolute bottom-4 left-4">
                        <h3 class="text-white font-bold text-lg">David Chen</h3>
                        <p class="text-gold-400 text-xs uppercase font-bold tracking-wider">Jefe de Contenido</p>
                    </div>
                </div>
            </div>
            <div class="bg-dark-card rounded-xl border border-dark-border overflow-hidden group hover:-translate-y-2 transition-transform duration-300">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500" alt="Community Manager">
                    <div class="absolute inset-0 bg-gradient-to-t from-dark-card to-transparent opacity-90"></div>
                    <div class="absolute bottom-4 left-4">
                        <h3 class="text-white font-bold text-lg">Sofia L.</h3>
                        <p class="text-gold-400 text-xs uppercase font-bold tracking-wider">Comunidad</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-gradient-to-r from-gold-600 to-yellow-500 rounded-3xl p-10 md:p-16 text-center relative overflow-hidden group">
        <div class="relative z-10">
            <h2 class="text-3xl md:text-4xl font-display font-bold text-black mb-6">¿Quieres ser parte del cambio?</h2>
            <p class="text-black/80 font-medium text-lg mb-8 max-w-xl mx-auto">
                Estamos buscando instructores apasionados y creadores de contenido. Únete a nuestro equipo o comienza a enseñar hoy.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="/socio-vip" class="bg-black text-white px-8 py-3.5 rounded-xl font-bold hover:bg-gray-900 transition-transform hover:-translate-y-1 shadow-xl">
                    Convertirme en Socio
                </a>
                <a href="#" class="bg-white/20 border border-black/10 text-black px-8 py-3.5 rounded-xl font-bold hover:bg-white/30 transition-colors">
                    Ver Vacantes
                </a>
            </div>
        </div>
        <div class="absolute top-0 left-0 w-full h-full bg-[url('assets/images/pattern.png')] opacity-10"></div>
        <ion-icon wire:ignore name="rocket" class="absolute -bottom-10 -left-10 text-9xl text-black opacity-10 rotate-45 group-hover:translate-x-4 group-hover:-translate-y-4 transition-transform duration-700"></ion-icon>
    </div>
</div>
@endsection
