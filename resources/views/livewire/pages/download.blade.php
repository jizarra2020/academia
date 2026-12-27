<div>
    <style>
        .ad-pattern {
            background-image: radial-gradient(#334155 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>

    @if($isValid)
    <div class="max-w-5xl mx-auto" wire:poll.1000ms="decrementCountdown">
        <div class="text-center mb-8">
            <h1 class="text-2xl md:text-3xl font-display font-bold text-white mb-2">
                Preparando tu descarga
            </h1>
            <p class="text-gray-400 text-sm">Estás descargando: <span class="text-gold-400 font-semibold">{{ $fileName }}</span></p>
            <p class="text-gray-500 text-xs mt-1">Recurso: {{ $resourceTitle }}</p>
        </div>

        <div class="w-full h-24 bg-dark-card border border-dark-border rounded-xl mb-8 flex flex-col items-center justify-center relative overflow-hidden group ad-pattern">
            <span class="text-[10px] text-gray-600 uppercase tracking-widest font-bold absolute top-1 right-2">Publicidad</span>
            <div class="text-gray-500 font-medium flex items-center gap-2">
                <i class="fa-brands fa-google"></i> Google Ads (728x90)
            </div>
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -translate-x-full group-hover:animate-[shimmer_2s_infinite]"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="w-full h-64 bg-dark-card border border-dark-border rounded-xl flex flex-col items-center justify-center relative overflow-hidden group ad-pattern">
                    <span class="text-[10px] text-gray-600 uppercase tracking-widest font-bold absolute top-1 right-2">Publicidad</span>
                    <div class="text-center">
                        <div class="text-gray-500 font-medium mb-2"><i class="fa-brands fa-google"></i> Google Ads</div>
                        <p class="text-xs text-gray-600">Anuncio responsivo o banner personalizado</p>
                    </div>
                </div>

                <div class="bg-dark-card border border-dark-border rounded-2xl p-8 shadow-2xl text-center relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-dark-card via-gold-400 to-dark-card"></div>

                    @if(!$isReady)

                    <div class="py-8">
                        <div class="relative w-32 h-32 mx-auto flex items-center justify-center mb-6">
                            <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
                                <circle cx="50" cy="50" r="45" fill="none" stroke="#334155" stroke-width="8"></circle>
                                <circle cx="50" cy="50" r="45" fill="none" stroke="#ffc800" stroke-width="8" stroke-dasharray="283" stroke-dashoffset="{{ 283 - ($countdown / 15) * 283 }}" class="transition-all duration-1000 ease-linear"></circle>
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center flex-col">
                                <span class="text-4xl font-bold text-white font-mono">{{ $countdown }}</span>
                                <span class="text-[10px] text-gray-500 uppercase font-bold">Segundos</span>
                            </div>
                        </div>
                        <h2 class="text-xl font-bold text-white mb-2 animate-pulse">Generando enlace seguro...</h2>
                        <p class="text-sm text-gray-400 px-4">Por favor espera mientras verificamos el archivo y preparamos el servidor.</p>
                    </div>
                    @else

                    <div class="py-4 animate-[fadeIn_0.5s_ease-out]">
                        <div class="w-16 h-16 bg-green-500/10 rounded-full flex items-center justify-center mx-auto mb-4 text-green-500 border border-green-500/20">
                            <ion-icon name="checkmark-circle" class="text-3xl"></ion-icon>
                        </div>
                        <h2 class="text-2xl font-bold text-white mb-2">¡Enlace Generado!</h2>
                        <p class="text-sm text-gray-400 mb-6">Tu archivo está listo para ser descargado.</p>
                        <a href="{{ $downloadUrl }}" download="{{ $fileName }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-3 w-full sm:w-auto px-8 py-4 bg-gold-400 hover:bg-yellow-300 text-black font-bold text-lg rounded-xl shadow-[0_0_20px_rgba(255,200,0,0.3)] transition-all transform hover:-translate-y-1">
                            <ion-icon name="cloud-download" class="text-2xl"></ion-icon>
                            DESCARGAR AHORA
                        </a>
                        <p class="text-xs text-gray-500 mt-4">
                            {{ $fileSize }} • {{ $isExternal ? 'Enlace externo' : 'Servidor: Seguro' }}
                        </p>
                    </div>
                    @endif
                </div>

                <div class="w-full h-64 bg-dark-card border border-dark-border rounded-xl flex flex-col items-center justify-center relative overflow-hidden group ad-pattern">
                    <span class="text-[10px] text-gray-600 uppercase tracking-widest font-bold absolute top-1 right-2">Publicidad</span>
                    <div class="text-center">
                        <div class="text-gray-500 font-medium mb-2"><i class="fa-brands fa-google"></i> Google Ads</div>
                        <p class="text-xs text-gray-600">Anuncio responsivo o banner personalizado</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-6">
                <div class="w-full h-[400px] bg-dark-card border border-dark-border rounded-xl flex flex-col items-center justify-center overflow-hidden group ad-pattern sticky top-6">
                    <span class="text-[10px] text-gray-600 uppercase tracking-widest font-bold absolute top-1 right-2">Publicidad</span>
                    <div class="text-center px-4">
                        <div class="w-16 h-16 bg-gray-700/50 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <i class="fa-solid fa-rocket text-2xl text-gray-500"></i>
                        </div>
                        <div class="text-gray-500 font-medium mb-2">Hosting de Alto Rendimiento</div>
                        <p class="text-xs text-gray-600 mb-4">Oferta especial para desarrolladores WordPress.</p>
                        <button class="px-4 py-2 border border-gray-600 text-gray-400 text-xs rounded hover:bg-white hover:text-black transition-colors">Ver Oferta</button>
                    </div>
                </div>

                <div class="bg-gold-400 rounded-xl p-6 text-black relative overflow-hidden shadow-[0_0_20px_rgba(255,200,0,0.2)] group hover:scale-[1.02] transition-transform duration-300">
                    <div class="absolute -right-6 -bottom-6 text-black/10 transform rotate-12 group-hover:scale-110 transition-transform duration-500">
                        <ion-icon name="flash" class="text-9xl"></ion-icon>
                    </div>
                    <h3 class="font-display font-bold text-xl mb-3 flex items-center gap-2 relative z-10">
                        <ion-icon name="time" class="text-2xl"></ion-icon>
                        ¿Odias esperar?
                    </h3>
                    <p class="text-sm font-semibold mb-5 opacity-90 relative z-10 leading-relaxed">
                        Los miembros VIP disfrutan de descargas directas sin esperas ni anuncios.
                    </p>
                    <a href="/precios" class="flex items-center justify-center gap-2 w-full py-3 bg-black text-white font-bold rounded-lg hover:bg-gray-900 transition-all shadow-lg relative z-10">
                        <ion-icon name="diamond"></ion-icon>
                        Hacerme VIP hoy
                    </a>
                </div>

                <div class="bg-dark-card/50 border border-dark-border/50 rounded-xl p-4">
                    <h4 class="text-white text-sm font-bold mb-2 flex items-center gap-2">
                        <ion-icon name="help-circle" class="text-gold-400"></ion-icon> ¿Problemas?
                    </h4>
                    <p class="text-xs text-gray-400 mb-3">Si la descarga no inicia automáticamente o el contador se detiene.</p>
                    <a href="#" class="text-xs text-gold-400 hover:text-white underline">Reportar enlace roto</a>
                </div>
            </div>
        </div>
    </div>
    @else

    <div class="max-w-2xl mx-auto">
        <div class="bg-dark-card border border-dark-border rounded-2xl p-8 md:p-12 shadow-2xl text-center relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-dark-card via-red-500 to-dark-card"></div>

            <div class="w-20 h-20 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-6 text-red-500 border border-red-500/20">
                <ion-icon name="close-circle" class="text-5xl"></ion-icon>
            </div>

            <h1 class="text-2xl md:text-3xl font-display font-bold text-white mb-4">
                Descarga no disponible
            </h1>

            <p class="text-gray-400 mb-8 max-w-md mx-auto">
                {{ $errorMessage }}
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('recursos.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gold-400 hover:bg-yellow-300 text-black font-bold rounded-xl transition-all">
                    <ion-icon name="library" class="text-xl"></ion-icon>
                    Ir a la Biblioteca
                </a>
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-dark-border hover:bg-gray-600 text-white font-bold rounded-xl transition-all">
                    <ion-icon name="home" class="text-xl"></ion-icon>
                    Volver al Inicio
                </a>
            </div>

            <div class="mt-8 pt-6 border-t border-dark-border">
                <p class="text-xs text-gray-500">
                    <ion-icon name="shield-checkmark" class="text-gold-400 align-middle"></ion-icon>
                    Este sistema protege los recursos de descargas no autorizadas.
                </p>
            </div>
        </div>
    </div>
    @endif
</div>
