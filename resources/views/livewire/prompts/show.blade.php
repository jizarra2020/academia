<div class="max-w-5xl mx-auto">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes copyPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .animate-copy {
            animation: copyPulse 0.2s ease-in-out;
        }
        [x-cloak] { display: none !important; }
    </style>


    <a wire:ignore href="{{ route('prompts.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white mb-6 transition-colors">
        <ion-icon name="arrow-back"></ion-icon> Volver a la librería
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 space-y-8">
            <div>
                <div class="flex items-center gap-3 mb-3">
                    <span class="bg-purple-500/10 text-purple-400 border border-purple-500/20 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-image"></i> {{ $prompt->aiModel->name ?? 'AI Model' }}
                    </span>
                    @if($prompt->price <= 0)
                        <span class="bg-green-500/10 text-green-400 border border-green-500/20 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                            <i class="fa-solid fa-gift mr-1"></i> Gratis
                        </span>
                    @else
                        <span class="bg-gold-400/10 text-gold-400 border border-gold-400/20 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                            <i class="fa-solid fa-crown mr-1"></i> Premium
                        </span>
                    @endif
                    <span class="text-gray-500 text-xs">Publicado {{ $prompt->created_at->diffForHumans() }}</span>
                </div>
                <h1 class="text-3xl md:text-4xl font-display font-bold text-white mb-4 leading-tight">
                    {{ $prompt->title }}
                </h1>
                <p class="text-gray-400 text-lg leading-relaxed mb-6">
                    {{ $prompt->description }}
                </p>
                <div class="flex flex-wrap items-center gap-6 py-4 border-y border-dark-border">
                    <div class="flex items-center gap-2 text-gray-300" title="Vistas Totales">
                        <div class="w-8 h-8 rounded-full bg-dark-card flex items-center justify-center text-blue-400">

                            <ion-icon wire:ignore name="eye"></ion-icon>
                        </div>
                        <div>
                            <span class="block text-sm font-bold text-white">{{ number_format($views) }}</span>
                            <span class="text-[10px] text-gray-500 uppercase">Vistas</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-gray-300" title="Copias Totales">
                        <div class="w-8 h-8 rounded-full bg-dark-card flex items-center justify-center text-green-400">

                            <ion-icon wire:ignore name="copy"></ion-icon>
                        </div>
                        <div>
                            <span class="block text-sm font-bold text-white">{{ $prompt->usage_count }}</span>
                            <span class="text-[10px] text-gray-500 uppercase">Copias</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-gray-300" title="Me Gusta">

                        <button wire:click="toggleLike" class="w-8 h-8 rounded-full bg-dark-card flex items-center justify-center {{ $isLiked ? 'text-red-500 bg-red-500/10' : 'text-gray-400 hover:text-red-500 hover:bg-red-500/10' }} transition-all">
                            @if($isLiked)
                                <i class="fa-solid fa-heart"></i>
                            @else
                                <i class="fa-regular fa-heart"></i>
                            @endif
                        </button>
                        <div>
                            <span class="block text-sm font-bold text-white">{{ number_format($likes) }}</span>
                            <span class="text-[10px] text-gray-500 uppercase">Likes</span>
                        </div>
                    </div>
                </div>
            </div>

            @php
                $galleryImages = collect();
                if($prompt->image_path) {
                    $galleryImages->push((object)[
                        'id' => 'cover',
                        'url' => $prompt->image_url,
                        'alt' => $prompt->title
                    ]);
                }
                if($prompt->images && $prompt->images->count() > 0) {
                    foreach($prompt->images as $idx => $img) {
                        $galleryImages->push((object)[
                            'id' => $img->id,
                            'url' => $prompt->fileUrl($img->image_path),
                            'alt' => $prompt->title . ' - Resultado ' . ($idx + 1)
                        ]);
                    }
                }
                $hasMultipleImages = $galleryImages->count() > 1;
            @endphp


            @if($galleryImages->count() > 0)
            <div x-data="{
                isOpen: false,
                images: {{ $galleryImages->map(fn($img) => ['url' => $img->url, 'alt' => $img->alt])->values()->toJson() }},
                currentIndex: 0,

                init() {
                    this.$watch('isOpen', value => {
                        if (value) {
                            document.body.style.overflow = 'hidden';
                        } else {
                            document.body.style.overflow = '';
                        }
                    });
                },

                openGallery(index) {
                    this.currentIndex = index;
                    this.isOpen = true;
                },

                closeGallery() {
                    this.isOpen = false;
                },

                nextImage() {
                    if (this.images.length === 0) return;
                    this.currentIndex = (this.currentIndex + 1) % this.images.length;
                },

                prevImage() {
                    if (this.images.length === 0) return;
                    this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
                },

                get currentImage() {
                    return this.images[this.currentIndex] || {};
                }
            }"
            @keydown.escape.window="closeGallery()"
            @keydown.arrow-right.window="nextImage()"
            @keydown.arrow-left.window="prevImage()">

                <h3 class="text-white font-bold mb-4 flex items-center gap-2">

                    <ion-icon wire:ignore name="images-outline" class="text-gold-400"></ion-icon> Resultados del Prompt
                </h3>

                @if($hasMultipleImages)

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($galleryImages as $index => $image)
                        @if($index === 0)

                        <div class="col-span-2 row-span-2 aspect-square md:aspect-auto rounded-xl overflow-hidden border border-gray-700 relative group cursor-pointer hover:border-gold-400 transition-colors"
                             @click="openGallery({{ $index }})">
                            <img src="{{ $image->url }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="{{ $image->alt }}">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors"></div>
                            <div class="absolute bottom-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button class="bg-black/70 text-white p-2 rounded-lg backdrop-blur-sm hover:bg-gold-400 hover:text-black transition-colors"><ion-icon wire:ignore name="expand"></ion-icon></button>
                            </div>
                            <div class="absolute top-3 left-3 bg-black/70 text-white text-xs px-2 py-1 rounded-lg backdrop-blur-sm">
                                <ion-icon wire:ignore name="images" class="mr-1"></ion-icon> {{ $galleryImages->count() }}
                            </div>
                        </div>
                        @else

                        <div class="aspect-square rounded-xl overflow-hidden border border-gray-700 relative group cursor-pointer hover:border-gold-400 transition-colors"
                             @click="openGallery({{ $index }})">
                            <img src="{{ $image->url }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="{{ $image->alt }}">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors"></div>
                        </div>
                        @endif
                    @endforeach
                </div>
                @else

                <div class="aspect-video rounded-xl overflow-hidden border border-gray-700 relative group cursor-pointer hover:border-gold-400 transition-colors max-h-96"
                     @click="openGallery(0)">
                    <img src="{{ $galleryImages->first()->url }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="{{ $galleryImages->first()->alt }}">
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors"></div>
                    <div class="absolute bottom-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button class="bg-black/70 text-white p-2 rounded-lg backdrop-blur-sm hover:bg-gold-400 hover:text-black transition-colors"><ion-icon wire:ignore name="expand"></ion-icon></button>
                    </div>
                </div>
                @endif


                <template x-teleport="body">

                    <div x-show="isOpen"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="fixed inset-0 z-[100000] flex items-center justify-center"
                         style="background: linear-gradient(135deg, rgba(0,0,0,0.98) 0%, rgba(15,23,42,0.99) 100%);">


                        <div class="absolute inset-0 overflow-hidden pointer-events-none">
                            <div class="absolute -top-1/2 -left-1/2 w-full h-full bg-gradient-to-br from-gold-400/5 via-transparent to-purple-500/5 rounded-full blur-3xl animate-pulse"></div>
                            <div class="absolute -bottom-1/2 -right-1/2 w-full h-full bg-gradient-to-tl from-blue-500/5 via-transparent to-gold-400/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
                        </div>


                        <div class="absolute top-0 left-0 right-0 z-50 flex items-center justify-between px-3 md:px-8 py-3 md:py-4">

                            <div class="flex items-center gap-2 md:gap-3 bg-white/5 backdrop-blur-xl border border-white/10 rounded-full px-3 md:px-4 py-2 shadow-lg">
                                <ion-icon wire:ignore name="images" class="text-gold-400 text-sm md:text-base"></ion-icon>
                                <span class="text-white/90 text-xs md:text-sm font-medium">
                                    <span class="text-gold-400 font-bold" x-text="currentIndex + 1"></span>
                                    <span class="text-white/50 mx-1">/</span>
                                    <span x-text="images.length"></span>
                                </span>
                            </div>


                            <button @click="closeGallery()" class="group flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 border border-red-400/50 rounded-full px-6 py-3 text-white transition-all shadow-2xl active:scale-95">
                                <span class="text-sm font-bold uppercase tracking-wider">Cerrar</span>
                                <i class="fa-solid fa-xmark text-lg"></i>
                            </button>
                        </div>


                        <button x-show="images.length > 1" @click.stop="prevImage()" class="absolute left-4 md:left-8 top-1/2 -translate-y-1/2 z-50 w-12 h-12 md:w-14 md:h-14 flex items-center justify-center bg-white/5 backdrop-blur-xl border border-white/10 rounded-full text-white/80 hover:text-white hover:bg-white/15 hover:border-gold-400/50 hover:scale-110 transition-all shadow-xl group">
                            <ion-icon wire:ignore name="chevron-back" class="text-xl md:text-2xl group-hover:-translate-x-0.5 transition-transform"></ion-icon>
                        </button>
                        <button x-show="images.length > 1" @click.stop="nextImage()" class="absolute right-4 md:right-8 top-1/2 -translate-y-1/2 z-50 w-12 h-12 md:w-14 md:h-14 flex items-center justify-center bg-white/5 backdrop-blur-xl border border-white/10 rounded-full text-white/80 hover:text-white hover:bg-white/15 hover:border-gold-400/50 hover:scale-110 transition-all shadow-xl group">
                            <ion-icon wire:ignore name="chevron-forward" class="text-xl md:text-2xl group-hover:translate-x-0.5 transition-transform"></ion-icon>
                        </button>


                        <div class="flex items-center justify-center w-full h-full px-4 md:px-24 py-20 md:py-24" @click.self="closeGallery()">
                            <div class="relative max-w-5xl w-full h-full flex items-center justify-center">
                                <div class="relative group">
                                    <img :src="currentImage.url"
                                         :alt="currentImage.alt"
                                         class="max-w-full max-h-[70vh] object-contain rounded-2xl shadow-[0_25px_60px_-15px_rgba(0,0,0,0.5)] transition-all duration-300 ring-1 ring-white/10"
                                         x-transition:enter="transition ease-out duration-300"
                                         x-transition:enter-start="opacity-0 scale-90"
                                         x-transition:enter-end="opacity-100 scale-100">


                                    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-gold-400/10 via-transparent to-purple-500/10 blur-3xl scale-110 opacity-50"></div>
                                </div>
                            </div>
                        </div>


                        <div x-show="images.length > 1" class="absolute bottom-6 left-1/2 -translate-x-1/2 z-50 max-w-[90vw] overflow-x-auto">
                            <div class="flex gap-2 p-2 bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl shadow-2xl">
                                <template x-for="(img, idx) in images" :key="idx">
                                    <button @click.stop="openGallery(idx)"
                                            class="relative w-14 h-14 rounded-xl overflow-hidden border-2 transition-all duration-200"
                                            :class="currentIndex === idx ? 'border-gold-400 opacity-100 scale-105' : 'border-transparent opacity-50 hover:opacity-100 hover:scale-105'">
                                        <img :src="img.url" class="w-full h-full object-cover">
                                    </button>
                                </template>
                            </div>
                        </div>


                        <div class="absolute bottom-6 right-6 hidden lg:flex items-center gap-4 text-white/30 text-xs">
                            <span class="flex items-center gap-1"><kbd class="px-1.5 py-0.5 bg-white/10 rounded text-[10px]">←</kbd><kbd class="px-1.5 py-0.5 bg-white/10 rounded text-[10px]">→</kbd> Navegar</span>
                            <span class="flex items-center gap-1"><kbd class="px-2 py-0.5 bg-white/10 rounded text-[10px]">ESC</kbd> Cerrar</span>
                        </div>
                    </div>
                </template>
            </div>
            @endif


            <div class="bg-dark-card border border-gray-700 rounded-xl p-6 mb-8">
                <h4 class="text-white text-base font-bold mb-4 flex items-center gap-2">

                    <ion-icon wire:ignore name="information-circle" class="text-blue-400"></ion-icon> Descripción y guia de uso
                </h4>
                <div class="rich-content text-gray-400 leading-relaxed text-sm">
                    @if($instructions)
                        <div class="mb-3 whitespace-pre-line">{!! $instructions !!}</div>
                    @else
                        <p class="mb-3">
                            Para obtener los mejores resultados, copia el prompt completo y pégalo directamente en la herramienta IA correspondiente.
                        </p>
                    @endif
                </div>
            </div>


            <div id="prompt-section">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-white font-bold flex items-center gap-2">

                        <ion-icon wire:ignore name="terminal-outline" class="text-gold-400"></ion-icon> El Prompt
                    </h3>
                    <span class="text-xs text-gray-500 bg-dark-card px-2 py-1 rounded border border-gray-700">Inglés</span>
                </div>

                @auth
                <div class="mb-4" wire:key="prompt-counter-{{ $remainingPrompts }}">
                    @if($hasPurchased)
                    <div class="bg-gradient-to-r from-green-500/10 to-green-600/5 border border-green-500/30 rounded-lg px-4 py-2 flex items-center justify-center gap-2 text-sm">
                        <ion-icon wire:ignore name="checkmark-circle" class="text-green-400 text-lg"></ion-icon>
                        <span class="text-green-400 font-bold">¡Prompt Comprado!</span>
                        <span class="text-gray-300">Acceso ilimitado</span>
                    </div>
                    @elseif($hasUnlimited)
                    <div class="bg-gradient-to-r from-[#ffc800]/10 to-yellow-600/5 border border-[#ffc800]/30 rounded-lg px-4 py-2 flex items-center justify-center gap-2 text-sm">
                        <ion-icon wire:ignore name="infinite" class="text-[#ffc800] text-lg"></ion-icon>
                        <span class="text-gray-300">Prompts <span class="text-[#ffc800] font-bold">ilimitados</span></span>
                    </div>
                    @elseif($canCopy || $alreadyCopiedToday)
                    <div class="bg-dark-card border border-dark-border rounded-lg px-4 py-2 flex items-center justify-between text-sm">
                        <span class="text-gray-400">Prompts restantes hoy:</span>
                        <span class="text-white font-bold" wire:poll.keep-alive>{{ $remainingPrompts }} <span class="text-gray-500">/ {{ $dailyLimit }}</span></span>
                    </div>
                    @endif
                </div>
                @endauth

                @if($hasAccess && ($canCopy || $alreadyCopiedToday))

                    <div class="bg-dark-code rounded-xl border border-gray-700 relative group overflow-hidden">
                        <div class="bg-dark-card border-b border-gray-700 px-4 py-2 flex items-center gap-2">
                            <div class="flex gap-1.5">
                                <div class="w-3 h-3 rounded-full bg-red-500/50"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-500/50"></div>
                                <div class="w-3 h-3 rounded-full bg-green-500/50"></div>
                            </div>
                            <span class="ml-2 text-xs text-gray-500 font-mono">prompt.txt</span>
                        </div>
                        <div class="p-6 relative">
                            <p id="prompt-text" class="font-mono text-gray-300 text-sm md:text-base leading-relaxed selection:bg-gold-400 selection:text-black">
                                {{ $promptText }}
                            </p>
                        </div>
                    </div>
                @elseif($hasAccess && $limitReached && auth()->check())

                    <div class="bg-dark-code rounded-xl border border-red-500/30 relative overflow-hidden">
                         <div class="bg-dark-card border-b border-gray-700 px-4 py-2 flex items-center gap-2 filter blur-[2px]">

                            <div class="flex gap-1.5">
                                <div class="w-3 h-3 rounded-full bg-red-500/50"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-500/50"></div>
                                <div class="w-3 h-3 rounded-full bg-green-500/50"></div>
                            </div>
                            <span class="ml-2 text-xs text-gray-500 font-mono">prompt.txt</span>
                        </div>
                        <div class="p-6 relative min-h-[320px]">
                            <div class="filter blur-md select-none opacity-50">
                                <p class="font-mono text-gray-300 text-sm md:text-base leading-relaxed">
                                    Midjourney prompt for creating high quality realistic images. This is a very long text to simulate the blurred content that you cannot see because you have reached your daily limit. Upgrade to premium.
                                    --v 6.0 --style raw --ar 16:9
                                </p>
                                <p class="font-mono text-gray-300 text-sm md:text-base leading-relaxed mt-4">
                                    Additional parameters and settings hidden. Upgrade to premium for unlimited access.
                                </p>
                            </div>
                            <div class="absolute inset-0 z-20 flex flex-col items-center justify-center p-8 bg-gradient-to-t from-dark-bg via-dark-bg/90 to-dark-bg/40">
                                <ion-icon wire:ignore name="ban" class="text-5xl text-red-400 mb-4 drop-shadow-[0_0_15px_rgba(239,68,68,0.3)]"></ion-icon>
                                <h3 class="text-2xl font-bold text-white mb-2">Límite Diario Alcanzado</h3>
                                <p class="text-gray-300 text-center mb-4 max-w-md text-sm leading-relaxed">
                                    Has usado tus <strong class="text-white">{{ $dailyLimit }} prompts diarios</strong>. Vuelve mañana o mejora tu plan para acceso ilimitado.
                                </p>
                                <div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
                                    <ion-icon wire:ignore name="time-outline"></ion-icon>
                                    <span>Se reinicia a medianoche</span>
                                </div>
                                <a href="{{ route('pricing') }}" class="bg-[#ffc800] hover:bg-yellow-300 text-black font-bold py-3.5 px-8 rounded-xl transition-all shadow-[0_0_20px_rgba(255,200,0,0.3)] hover:shadow-[0_0_30px_rgba(255,200,0,0.5)] flex items-center gap-2 transform hover:-translate-y-1">
                                    <ion-icon wire:ignore name="diamond"></ion-icon>
                                    <span>Obtener Premium</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @else

                    <div class="bg-dark-code rounded-xl border border-gray-700 relative overflow-hidden">
                        <div class="bg-dark-card border-b border-gray-700 px-4 py-2 flex items-center gap-2 filter blur-[2px]">
                            <div class="flex gap-1.5">
                                <div class="w-3 h-3 rounded-full bg-red-500/50"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-500/50"></div>
                                <div class="w-3 h-3 rounded-full bg-green-500/50"></div>
                            </div>
                            <span class="ml-2 text-xs text-gray-500 font-mono">prompt.txt</span>
                        </div>
                        <div class="p-6 relative min-h-[320px]">
                            <div class="filter blur-md select-none opacity-50">
                                <p class="font-mono text-gray-300 text-sm md:text-base leading-relaxed">
                                    Midjourney prompt for creating high quality realistic images. This is a very long text to simulate the blurred content that you cannot see because you have not purchased this prompt yet. Please purchase to unlock.
                                    --v 6.0 --style raw --ar 16:9
                                </p>
                                <p class="font-mono text-gray-300 text-sm md:text-base leading-relaxed mt-4">
                                    Additional parameters and settings hidden. Create an account to unlock this content.
                                </p>
                            </div>
                            <div class="absolute inset-0 z-20 flex flex-col items-center justify-center p-8 bg-gradient-to-t from-dark-bg via-dark-bg/90 to-dark-bg/40">
                                @guest
                                @if($prompt->price <= 0)

                                <ion-icon wire:ignore name="gift" class="text-5xl text-green-400 mb-4 drop-shadow-[0_0_15px_rgba(34,197,94,0.3)]"></ion-icon>
                                <h3 class="text-2xl font-bold text-white mb-2">¡Este Prompt es Gratis!</h3>
                                <p class="text-gray-300 text-center mb-8 max-w-md text-base leading-relaxed">
                                    Regístrate gratis para acceder a este prompt y disfrutar de {{ $dailyLimit ?? 3 }} prompts diarios sin costo.
                                </p>
                                <div class="flex flex-col sm:flex-row gap-4 w-full justify-center items-center">
                                    <a href="{{ route('register') }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-3.5 px-8 rounded-xl transition-all shadow-[0_0_20px_rgba(34,197,94,0.2)] flex items-center gap-2">
                                        <ion-icon wire:ignore name="person-add"></ion-icon>
                                        Crear cuenta gratis
                                    </a>
                                    <a href="{{ route('login') }}" class="bg-dark-hover border border-gray-600 text-white font-bold py-3.5 px-8 rounded-xl transition-all flex items-center gap-2">
                                        <ion-icon wire:ignore name="log-in"></ion-icon>
                                        Ya tengo cuenta
                                    </a>
                                </div>
                                @else

                                <ion-icon wire:ignore name="diamond" class="text-5xl text-gold-400 mb-4 drop-shadow-[0_0_15px_rgba(255,200,0,0.3)]"></ion-icon>
                                <h3 class="text-2xl font-bold text-white mb-2">Prompt Premium</h3>
                                <p class="text-gray-300 text-center mb-6 max-w-md text-base leading-relaxed">
                                    Este es un prompt exclusivo. Inicia sesión si ya lo compraste o explora nuestros planes de membresía.
                                </p>
                                <div class="flex flex-col sm:flex-row gap-4 w-full justify-center items-center">
                                    <a href="{{ route('login') }}" class="bg-dark-hover border border-gray-600 text-white font-bold py-3.5 px-8 rounded-xl transition-all flex items-center gap-2">
                                        <ion-icon wire:ignore name="log-in"></ion-icon>
                                        Iniciar Sesión
                                    </a>
                                    <a href="{{ route('pricing') }}" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-3.5 px-8 rounded-xl transition-all shadow-[0_0_20px_rgba(255,200,0,0.2)] flex items-center gap-2">
                                        <ion-icon wire:ignore name="diamond"></ion-icon>
                                        Ver Planes
                                    </a>
                                </div>
                                @endif
                                @else
                                <ion-icon wire:ignore name="lock-closed" class="text-5xl text-gold-400 mb-4 drop-shadow-[0_0_15px_rgba(255,200,0,0.3)]"></ion-icon>
                                <h3 class="text-2xl font-bold text-white mb-2">Prompt Bloqueado</h3>
                                <p class="text-gray-300 text-center mb-8 max-w-md text-base leading-relaxed">
                                    Este prompt es contenido premium. Adquiérelo para acceder al prompt completo y los parámetros detallados.
                                </p>
                                <div class="flex flex-col sm:flex-row gap-4 w-full justify-center items-center">
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="type" value="prompt">
                                        <input type="hidden" name="id" value="{{ $prompt->id }}">
                                        <button type="submit" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-3.5 px-8 rounded-xl transition-all shadow-[0_0_20px_rgba(255,200,0,0.2)] hover:shadow-[0_0_30px_rgba(255,200,0,0.4)] transform hover:-translate-y-1 flex items-center gap-2 font-display">
                                            <span>Comprar por {{ $prompt->price_display }}</span>
                                            <ion-icon wire:ignore name="cart"></ion-icon>
                                        </button>
                                    </form>
                                </div>
                                @endguest
                            </div>
                        </div>
                    </div>
                @endif

                @if($hasAccess && ($canCopy || $alreadyCopiedToday))
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                    <button wire:ignore onclick="copyPrompt()" id="btn-copy" class="py-3.5 bg-gold-400 hover:bg-gold-500 text-black font-bold rounded-xl shadow-[0_0_15px_rgba(255,200,0,0.2)] transition-all flex items-center justify-center gap-2 group">
                        <ion-icon wire:ignore name="copy-outline" class="text-xl"></ion-icon>
                        <span id="btn-text">Copiar Prompt</span>
                    </button>
                    <div class="flex gap-2">
                        <button class="flex-1 py-3.5 bg-dark-card hover:bg-dark-hover border border-gray-700 text-white font-medium rounded-xl transition-all flex items-center justify-center gap-2">
                            <ion-icon wire:ignore name="logo-twitter" class="text-blue-400"></ion-icon> Twittear
                        </button>
                        <button class="px-4 py-3.5 bg-dark-card hover:bg-dark-hover border border-gray-700 text-white font-medium rounded-xl transition-all flex items-center justify-center" title="Más opciones">
                            <ion-icon wire:ignore name="share-social-outline"></ion-icon>
                        </button>
                    </div>
                </div>
                @endif
            </div>

            @if($hasAccess && $parameters && is_array($parameters))
            <div class="bg-dark-card border border-gray-700 rounded-xl p-6 mt-6">
                <h4 class="text-white text-base font-bold mb-4 flex items-center gap-2">

                    <ion-icon wire:ignore name="options-outline" class="text-gold-400"></ion-icon> Parámetros
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($parameters as $key => $parameter)
                        @if(is_array($parameter) && isset($parameter['name']) && isset($parameter['value']))
                            <div class="bg-dark-bg p-3 rounded-lg border border-gray-700/50">
                                <span class="text-xs text-gray-500 uppercase tracking-wider block mb-1">{{ $parameter['name'] }}</span>
                                <span class="text-white font-mono text-sm">{{ $parameter['value'] }}</span>
                            </div>
                        @else
                            <div class="bg-dark-bg p-3 rounded-lg border border-gray-700/50">
                                <span class="text-xs text-gray-500 uppercase tracking-wider block mb-1">{{ str_replace('_', ' ', $key) }}</span>
                                <span class="text-white font-mono text-sm">{{ is_array($parameter) ? json_encode($parameter) : $parameter }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif
        </div>


        <div class="lg:col-span-1 space-y-6">
            <div class="bg-dark-card rounded-2xl p-6 border border-gray-700 text-center relative overflow-hidden group">
                <div class="relative w-20 h-20 mx-auto mb-4">
                    <div class="absolute inset-0 rounded-full border-2 border-gold-400 animate-[spin_10s_linear_infinite] border-dashed"></div>
                    <img src="{{ $prompt->user->profile_photo_url ?? asset('assets/images/avatars/avatar-2.jpg') }}" alt="{{ $prompt->user->name ?? 'User' }}" class="w-full h-full rounded-full object-cover p-1" onerror="this.src='https://placehold.co/100/1e293b/white?text=AD'">
                    <div class="absolute bottom-0 right-0 w-5 h-5 bg-green-500 border-4 border-dark-card rounded-full" title="Online"></div>
                </div>
                <h3 class="text-white font-bold text-xl mb-1 flex items-center justify-center gap-2">
                    {{ $prompt->user->name ?? 'Usuario' }} <ion-icon wire:ignore name="checkmark-circle" class="text-blue-400 text-base"></ion-icon>
                </h3>
                <p class="text-sm text-gray-400 mb-3">Prompt Engineer</p>
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="bg-gold-400/20 text-gold-400 text-[10px] font-bold px-2 py-0.5 rounded uppercase border border-gold-400/20">PRO</span>
                </div>
                <a wire:ignore href="{{ route('profile.show', $prompt->user->id) }}" class="w-full py-2.5 bg-dark-hover hover:bg-gold-400 hover:text-black text-white font-bold rounded-xl transition-all border border-gray-600 mb-4 flex items-center justify-center gap-2 group">
                    <ion-icon wire:ignore name="person-outline" class="group-hover:scale-110 transition-transform"></ion-icon>
                    Ver Perfil
                </a>

                @if($prompt->price > 0 && !$hasPurchased)
                <div class="border-t border-gray-700 pt-4 mb-4">
                    <div class="flex items-center justify-center gap-2 mb-3">
                        <span class="text-2xl font-bold text-gold-400">{{ $prompt->price_display }}</span>
                    </div>
                    <button
                        wire:click="addToCart"
                        wire:loading.attr="disabled"
                        class="w-full py-3 bg-gold-400 hover:bg-gold-500 text-black font-bold rounded-xl transition-all shadow-[0_0_15px_rgba(255,200,0,0.2)] flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-wait">
                        <span wire:loading.remove wire:target="addToCart" class="flex items-center gap-2">
                            <ion-icon wire:ignore name="cart-outline" class="text-xl"></ion-icon>
                            Añadir al Carrito
                        </span>
                        <span wire:loading wire:target="addToCart" class="flex items-center gap-2">
                            <i class="fas fa-spinner fa-spin"></i>
                            Añadiendo...
                        </span>
                    </button>
                </div>
                @elseif($hasPurchased)
                <div class="border-t border-gray-700 pt-4 mb-4">
                    <div class="bg-green-500/10 border border-green-500/30 rounded-lg px-4 py-3 flex items-center justify-center gap-2">
                        <ion-icon wire:ignore name="checkmark-circle" class="text-green-400 text-xl"></ion-icon>
                        <span class="text-green-400 font-bold">Ya tienes este prompt</span>
                    </div>
                </div>
                @endif
                <div class="grid grid-cols-3 gap-2 pt-4 border-t border-gray-700">
                    <div>
                        <span class="block text-lg font-bold text-white">142</span>
                        <span class="text-[10px] text-gray-500 uppercase">Prompts</span>
                    </div>
                    <div>
                        <span class="block text-lg font-bold text-white">8.5k</span>
                        <span class="text-[10px] text-gray-500 uppercase">Seguidores</span>
                    </div>
                    <div>
                        <span class="block text-lg font-bold text-white">4.9</span>
                        <span class="text-[10px] text-gray-500 uppercase">Rating</span>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-b from-gray-800 to-gray-900 rounded-2xl p-6 border border-gray-700 text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-gold-400/20 rounded-full blur-3xl"></div>
                <ion-icon wire:ignore name="diamond" class="text-4xl text-gold-400 mb-3"></ion-icon>
                <h3 class="text-white font-bold text-lg mb-2">Únete a Premium</h3>
                <p class="text-sm text-gray-400 mb-4">Desbloquea más prompts con un solo pago y accede a contenido exclusivo sin límites.</p>
                <a href="{{ route('pricing') }}" class="w-full py-2.5 bg-gold-400 hover:bg-gold-500 text-black font-bold rounded-lg transition-colors flex items-center justify-center gap-2 shadow-[0_0_15px_rgba(255,200,0,0.2)]">
                    <ion-icon wire:ignore name="rocket-outline"></ion-icon>
                    Ver Planes Premium
                </a>
            </div>

            <div>
                <h4 class="text-gray-400 font-bold text-sm uppercase tracking-wider mb-4">Relacionados</h4>
                <div class="space-y-4">
                    @foreach($relatedPrompts as $related)
                    <a href="{{ route('prompts.show', $related->slug) }}" class="flex gap-3 group">
                        <div class="w-20 h-16 rounded-lg overflow-hidden flex-shrink-0 relative">
                             @if($related->image_path)
                                <img src="{{ $related->image_url }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                             @else
                                <div class="w-full h-full bg-gray-800 flex items-center justify-center">
                                    <ion-icon wire:ignore name="image-outline" class="text-gray-500"></ion-icon>
                                </div>
                             @endif
                        </div>
                        <div>
                            <h5 class="text-sm font-bold text-white group-hover:text-gold-400 transition-colors line-clamp-2">{{ $related->title }}</h5>
                            <span class="text-xs text-gray-500">{{ $related->aiModel->name ?? 'AI' }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="mt-12 pt-8 border-t border-gray-800 lg:w-2/3">
        <h3 class="text-xl font-display font-bold text-white mb-6">Comentarios ({{ $this->comments->count() }})</h3>

        @if(session()->has('comment_message'))
            <div class="mb-6 rounded-xl border border-gold-400/30 bg-gold-400/10 px-4 py-3 text-sm text-gold-200">
                {{ session('comment_message') }}
            </div>
        @endif

        <div class="space-y-6 mb-8">
            @forelse($this->comments as $comment)
                <div class="flex gap-4 group">
                    <img src="{{ $comment->user->profile_photo_url }}" alt="{{ $comment->user->name }}" class="w-10 h-10 rounded-full border border-gray-600 object-cover" onerror="this.src='https://placehold.co/100/1e293b/white?text={{ substr($comment->user->name, 0, 1) }}'">
                    <div class="flex-1">
                        <div class="bg-dark-card rounded-xl rounded-tl-none p-4 border border-gray-700/50 group-hover:border-gray-600 transition-colors">
                            <div class="flex justify-between items-center mb-2 gap-3">
                                <h4 class="font-bold text-white text-sm flex items-center gap-2">
                                    {{ $comment->user->name }}
                                    @if($prompt->user_id === $comment->user_id)
                                        <span class="px-1.5 py-0.5 bg-gold-400 text-black text-[9px] rounded font-bold uppercase tracking-wider">Autor</span>
                                    @endif
                                </h4>
                                <span class="text-gray-500 text-xs">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-300 text-sm">{{ $comment->content }}</p>
                        </div>

                        @if($comment->replies->isNotEmpty())
                            <div class="mt-3 ml-2 space-y-3">
                                @foreach($comment->replies as $reply)
                                    <div class="rounded-xl border border-gray-700/50 bg-dark-card px-4 py-3">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="text-xs font-bold text-gold-400">{{ $reply->user->name }}</span>
                                            <span class="text-[11px] text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-sm text-gray-300">{{ $reply->content }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-sm text-center py-4">Sé el primero en comentar.</p>
            @endforelse
        </div>

        <div class="flex gap-4 mb-8">
            @auth
                <div class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center flex-shrink-0 overflow-hidden">
                    <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                </div>
                <div class="flex-1">
                    <form wire:submit.prevent="saveComment">
                        <textarea wire:model.live.debounce.300ms="newComment" class="w-full bg-dark-card border border-gray-700 rounded-xl p-4 text-white focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400 transition-all resize-none" rows="3" placeholder="Comparte tu resultado o haz una pregunta..."></textarea>
                        @error('newComment') <span class="text-rose-400 text-xs mt-1 block">{{ $message }}</span> @enderror
                        <div class="flex justify-end mt-2">
                            <button type="submit" class="px-6 py-2 bg-white text-black font-bold rounded-lg hover:bg-gray-200 transition-colors text-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                <span wire:loading.remove wire:target="saveComment">Publicar</span>
                                <span wire:loading wire:target="saveComment">Publicando...</span>
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="w-full text-center py-4 bg-dark-card rounded-xl border border-gray-700">
                    <p class="text-gray-400 text-sm">Debes <a href="{{ route('login') }}" class="text-gold-400 hover:underline">iniciar sesión</a> para comentar.</p>
                </div>
            @endauth
        </div>
    </div>
</div>


<script>
    function copyPrompt() {
        const textElement = document.getElementById('prompt-text');
        if(!textElement) return;
        const text = textElement.innerText;

        const btn = document.getElementById('btn-copy');
        const btnText = document.getElementById('btn-text');
        const icon = btn.querySelector('ion-icon');

        if(!btn || !icon) return;

        navigator.clipboard.writeText(text).then(() => {
            @this.incrementCopy();
            btn.classList.add('bg-green-500', 'hover:bg-green-600', 'text-white', 'animate-copy');
            btn.classList.remove('bg-gold-400', 'hover:bg-gold-500', 'text-black');
            btnText.innerText = "¡Copiado!";
            icon.name = "checkmark-circle";

            // Opcional: Revertir después de un tiempo
            setTimeout(() => {
                btn.classList.remove('bg-green-500', 'hover:bg-green-600', 'text-white', 'animate-copy');
                btn.classList.add('bg-gold-400', 'hover:bg-gold-500', 'text-black');
                btnText.innerText = "Copiar Prompt";
                icon.name = "copy-outline";
            }, 3000);
        });
    }
</script>
