<div>
    @php

        if (!function_exists('getAssetUrl')) {
            function getAssetUrl($path) {
                if (!$path) return null;

                if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/storage/')) {
                    return $path;
                }
                $bunnyActive = \App\Models\Setting::get('bunny_active');
                if ($bunnyActive) {
                    $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
                    if (empty($pullZone)) return \Illuminate\Support\Facades\Storage::disk('bunny')->url($path);
                    return $pullZone . '/' . ltrim($path, '/');
                }
                return \Illuminate\Support\Facades\Storage::url($path);
            }
        }
    @endphp



    <section class="relative rounded-2xl overflow-hidden h-[500px] flex items-center shadow-2xl mb-12 bg-gray-900"
             x-data="{
                 currentSlide: 0,
                 totalSlides: {{ $ads->count() }},
                 autoplay: null,
                 startAutoplay() {
                     if (this.totalSlides <= 1) return;
                     this.autoplay = setInterval(() => {
                         this.nextSlide();
                     }, 5000);
                 },
                 stopAutoplay() {
                     if (this.autoplay) clearInterval(this.autoplay);
                 },
                 nextSlide() {
                     this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                 },
                 prevSlide() {
                     this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
                 },
                 goToSlide(index) {
                     this.currentSlide = index;
                 }
             }"
             x-init="startAutoplay()"
             @mouseenter="stopAutoplay()"
             @mouseleave="startAutoplay()">

        @forelse($ads as $index => $ad)

            <div wire:key="ad-slide-{{ $ad->id ?? $index }}"
                 x-show="currentSlide === {{ $index }}"
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 transform translate-x-8"
                 x-transition:enter-end="opacity-100 transform translate-x-0"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0 w-full h-full">


                @if($ad->image)
                    <img src="{{ getAssetUrl($ad->image) }}" alt="{{ $ad->title }}" class="absolute inset-0 w-full h-full object-cover">
                @else
                    <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900"></div>
                @endif


                <div class="absolute inset-0 bg-gradient-to-r from-dark-bg via-dark-bg/80 to-transparent"></div>


                <div class="relative z-10 max-w-2xl px-6 lg:px-12 py-12 space-y-6 h-full flex flex-col justify-center">
                    @if($ad->badge_text)
                        <span class="inline-block w-fit py-1 px-3 rounded-full bg-gold-400/20 text-gold-400 text-xs font-bold tracking-wider uppercase border border-gold-400/20 backdrop-blur-md">
                            {{ $ad->badge_text }}
                        </span>
                    @endif

                    <h1 class="text-4xl lg:text-5xl font-display font-bold text-white leading-tight">
                        {!! nl2br(e($ad->title)) !!}
                    </h1>

                    @if($ad->description)
                        <p class="text-lg text-gray-300">{{ $ad->description }}</p>
                    @endif

                    <div class="flex gap-4 pt-2">
                        @if($ad->cta_text && $ad->cta_url)
                            @php
                                $isExternalCta = str_starts_with($ad->cta_url, 'http://') || str_starts_with($ad->cta_url, 'https://');
                            @endphp
                            @if($isExternalCta)
                                <a href="{{ $ad->cta_url }}" target="_blank" rel="noopener noreferrer" class="px-8 py-3 bg-gold-400 text-black font-bold rounded-full hover:bg-yellow-300 transition-transform hover:scale-105 shadow-[0_0_20px_rgba(255,200,0,0.3)]">
                                    {{ $ad->cta_text }}
                                </a>
                            @else
                                <a href="{{ $ad->cta_url }}" class="px-8 py-3 bg-gold-400 text-black font-bold rounded-full hover:bg-yellow-300 transition-transform hover:scale-105 shadow-[0_0_20px_rgba(255,200,0,0.3)]" wire:navigate>
                                    {{ $ad->cta_text }}
                                </a>
                            @endif
                        @endif
                        @if($ad->cta_secondary_text && $ad->cta_secondary_url)
                            @php
                                $isExternalSecondary = str_starts_with($ad->cta_secondary_url, 'http://') || str_starts_with($ad->cta_secondary_url, 'https://');
                            @endphp
                            @if($isExternalSecondary)
                                <a href="{{ $ad->cta_secondary_url }}" target="_blank" rel="noopener noreferrer" class="px-8 py-3 bg-white/10 text-white font-semibold rounded-full hover:bg-white/20 backdrop-blur-md transition-all border border-white/10">
                                    {{ $ad->cta_secondary_text }}
                                </a>
                            @else
                                <a href="{{ $ad->cta_secondary_url }}" class="px-8 py-3 bg-white/10 text-white font-semibold rounded-full hover:bg-white/20 backdrop-blur-md transition-all border border-white/10" wire:navigate>
                                    {{ $ad->cta_secondary_text }}
                                </a>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        @empty

            <div class="absolute inset-0 w-full h-full">
                <img src="{{ asset('assets/images/hero-1.jpg') }}" alt="Hero" class="absolute inset-0 w-full h-full object-cover" onerror="this.src='https://placehold.co/1200x600/1e293b/white?text=Hero+Image'">
                <div class="absolute inset-0 bg-gradient-to-r from-dark-bg via-dark-bg/80 to-transparent"></div>
                <div class="relative z-10 max-w-2xl px-6 lg:px-12 space-y-6 h-full flex flex-col justify-center">
                    <span class="inline-block w-fit py-1 px-3 rounded-full bg-gold-400/20 text-gold-400 text-xs font-bold tracking-wider uppercase border border-gold-400/20 backdrop-blur-md">
                        Nueva Temporada
                    </span>
                    <h1 class="text-4xl lg:text-6xl font-display font-bold text-white leading-tight">
                        Aprende de los <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-400 to-yellow-200">Mejores Expertos</span>
                    </h1>
                    <p class="text-lg text-gray-300">Accede a más de 130,000 cursos online. Desarrolla tus habilidades hoy mismo.</p>
                    <div class="flex gap-4 pt-2">
                        <a href="{{ route('courses.index') }}" class="px-8 py-3 bg-gold-400 text-black font-bold rounded-full hover:bg-yellow-300 transition-transform hover:scale-105 shadow-[0_0_20px_rgba(255,200,0,0.3)]" wire:navigate>Empezar Ahora</a>
                        <a href="{{ route('pricing') }}" class="px-8 py-3 bg-white/10 text-white font-semibold rounded-full hover:bg-white/20 backdrop-blur-md transition-all border border-white/10" wire:navigate>Ver Planes</a>
                    </div>
                </div>
            </div>
        @endforelse


        @if($ads->count() > 1)

            <button @click="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/50 backdrop-blur-md border border-white/10 flex items-center justify-center text-white hover:bg-black/70 transition-all z-20 cursor-pointer">
                <ion-icon name="chevron-back"></ion-icon>
            </button>
            <button @click="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/50 backdrop-blur-md border border-white/10 flex items-center justify-center text-white hover:bg-black/70 transition-all z-20 cursor-pointer">
                <ion-icon name="chevron-forward"></ion-icon>
            </button>


            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-20">
                @foreach($ads as $index => $ad)
                    <button @click="goToSlide({{ $index }})"
                            class="w-2 h-2 rounded-full transition-all duration-300"
                            :class="currentSlide === {{ $index }} ? 'bg-gold-400 w-6' : 'bg-white/50 hover:bg-white/80'">
                    </button>
                @endforeach
            </div>
        @endif
    </section>


    @if($featuredCourses->count() > 0)
    <section class="mb-16">
        <div class="flex items-end justify-between mb-8">
            <div>
                <span class="text-gold-400 text-xs font-bold uppercase tracking-widest mb-1 block">Aprende Hoy</span>
                <h2 class="text-3xl font-display font-bold text-white">Cursos Destacados</h2>
            </div>
            <a href="{{ route('courses.index') }}" class="hidden md:flex items-center gap-2 text-gold-400 text-sm font-semibold hover:text-white transition-colors group" wire:navigate>
                Ver todos
                <ion-icon name="arrow-forward" class="group-hover:translate-x-1 transition-transform"></ion-icon>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredCourses->take(4) as $course)
                <a href="{{ route('courses.show', $course->slug) }}" class="bg-dark-card rounded-2xl overflow-hidden border border-gray-800 hover:border-gold-400/50 hover:shadow-[0_0_20px_rgba(255,200,0,0.1)] transition-all group" wire:navigate>
                    <div class="relative h-44 overflow-hidden">
                        <img src="{{ $course->thumbnail ? getAssetUrl($course->thumbnail) : 'https://placehold.co/400x300/1e293b/white?text=Curso' }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="{{ $course->title }}">
                        @if($course->is_featured)
                            <span class="absolute top-3 left-3 bg-red-800 text-white text-xs px-2 py-1 rounded font-bold">Destacado</span>
                        @endif
                        @if($course->duration_hours)
                            <span class="absolute top-3 right-3 bg-black/60 backdrop-blur-sm text-white text-xs px-2 py-1 rounded font-bold">{{ $course->duration_hours }}h</span>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="text-base font-bold text-white line-clamp-2 mb-2 group-hover:text-gold-400 transition-colors">{{ $course->title }}</h3>
                        <div class="flex items-center text-xs text-gray-400 mb-3 space-x-2">
                            <span>{{ $course->lessons_count ?? 0 }} Lecciones</span>
                            <span>•</span>
                            <span>{{ ucfirst($course->level ?? 'Todos') }}</span>
                        </div>
                        <div class="flex items-center justify-between pt-3 border-t border-gray-700">
                            <div class="flex items-center gap-2">
                                @if($course->user)
                                    <img src="{{ $course->user->profile_photo_url ?? 'https://placehold.co/40/1e293b/white?text=U' }}" class="w-6 h-6 rounded-full object-cover" alt="">
                                    <span class="text-xs text-gray-400">{{ $course->user->name }}</span>
                                @endif
                            </div>
                            <div class="text-lg font-bold {{ ($course->display_price > 0 || $course->pricing_type === 'plans') ? 'text-gold-400' : 'text-green-400' }}">
                                {{ $course->formatted_price }}
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="text-center mt-6 md:hidden">
            <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-2 text-gold-400 font-semibold" wire:navigate>
                Ver todos los cursos <ion-icon name="arrow-forward"></ion-icon>
            </a>
        </div>
    </section>
    @endif


    @if($featuredResources->count() > 0)
    <section class="mb-16">
        <div class="flex items-end justify-between mb-8">
            <div>
                <span class="text-purple-400 text-xs font-bold uppercase tracking-widest mb-1 block">Recursos Premium</span>
                <h2 class="text-3xl font-display font-bold text-white">Recursos Destacados</h2>
            </div>
            <a href="{{ route('recursos.index') }}" class="hidden md:flex items-center gap-2 text-purple-400 text-sm font-semibold hover:text-white transition-colors group" wire:navigate>
                Ver biblioteca
                <ion-icon name="arrow-forward" class="group-hover:translate-x-1 transition-transform"></ion-icon>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredResources as $resource)
                <a href="{{ route('resources.show', $resource->slug) }}" class="bg-dark-card rounded-2xl overflow-hidden border border-gray-800 hover:border-purple-500/50 hover:shadow-[0_0_20px_rgba(168,85,247,0.1)] transition-all group" wire:navigate>
                    <div class="relative h-40 overflow-hidden">
                        <img src="{{ $resource->image_url ?? 'https://placehold.co/400x250/1e293b/white?text=Recurso' }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="{{ $resource->title }}">
                        @if($resource->category)
                            <span class="absolute top-3 left-3 bg-purple-500/80 text-white text-xs px-2 py-1 rounded font-medium">{{ $resource->category->name }}</span>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="text-base font-bold text-white line-clamp-2 mb-2 group-hover:text-purple-400 transition-colors">{{ $resource->title }}</h3>
                        <p class="text-sm text-gray-400 line-clamp-2 mb-4">{{ Str::limit(strip_tags($resource->description), 100) }}</p>
                        <div class="flex items-center justify-between pt-3 border-t border-gray-700">
                            <div class="flex items-center gap-2">
                                @if($resource->user)
                                    <img src="{{ $resource->user->profile_photo_url ?? 'https://placehold.co/40/1e293b/white?text=U' }}" class="w-6 h-6 rounded-full object-cover" alt="">
                                    <span class="text-xs text-gray-400">{{ $resource->user->name }}</span>
                                @endif
                            </div>
                            <div class="text-lg font-bold {{ $resource->price > 0 ? 'text-purple-400' : 'text-green-400' }}">
                                {{ $resource->formatted_price }}
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif


    <section class="mb-16">
        <div class="flex items-end justify-between mb-8">
            <div>
                <span class="text-gold-400 text-xs font-bold uppercase tracking-widest mb-1 block">Creatividad IA</span>
                <h2 class="text-3xl font-display font-bold text-white">Prompts Populares</h2>
            </div>
            <a href="{{ route('prompts.index') }}" class="hidden md:flex items-center gap-2 text-gold-400 text-sm font-semibold hover:text-white transition-colors group" wire:navigate>
                Ver todos
                <ion-icon name="arrow-forward" class="group-hover:translate-x-1 transition-transform"></ion-icon>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            @forelse($latestPrompts as $prompt)
                <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-all group flex flex-col h-full hover:shadow-lg hover:shadow-gold-400/5">
                    <div class="h-40 bg-gray-800 relative overflow-hidden group-hover:bg-gray-700 transition-colors flex items-center justify-center">
                        @if($prompt->image_path)
                            <img src="{{ $prompt->image_url }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" alt="{{ $prompt->title }}">
                        @else
                            <div class="text-5xl text-ai-{{ $prompt->aiModel->slug ?? 'default' }} opacity-50 group-hover:opacity-100 group-hover:scale-110 transition-all">
                                <ion-icon name="sparkles"></ion-icon>
                            </div>
                        @endif

                        <div class="absolute top-3 left-3 flex gap-2">
                            <span class="bg-black/50 backdrop-blur-sm text-white text-[10px] font-bold px-2 py-1 rounded shadow-lg uppercase tracking-wide border border-white/10">
                                {{ $prompt->aiModel->name ?? 'AI' }}
                            </span>
                        </div>
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <div class="mb-2">
                            <span class="text-[10px] font-medium text-purple-400 bg-purple-400/10 px-2 py-0.5 rounded">{{ $prompt->category->name ?? 'General' }}</span>
                        </div>
                        <h3 class="text-base font-bold text-white mb-2 line-clamp-1 group-hover:text-gold-400 transition-colors">{{ $prompt->title }}</h3>
                        <p class="text-sm text-gray-400 line-clamp-2 mb-4 flex-1 italic">
                            "{{ Str::limit($prompt->prompt_text, 80) }}"
                        </p>
                        <div class="flex items-center justify-between pt-3 border-t border-dark-border mt-auto">
                            <div class="flex items-center gap-3 text-xs text-gray-500">
                                <span class="flex items-center gap-1"><ion-icon name="copy-outline"></ion-icon> {{ $prompt->usage_count }}</span>
                                @if($prompt->price > 0)
                                    <span class="text-gold-400 font-bold">{{ $prompt->price_display }}</span>
                                @else
                                    <span class="text-green-400 font-medium">Gratis</span>
                                @endif
                            </div>
                            <a href="{{ route('prompts.show', ['slug' => $prompt->slug]) }}" class="text-gold-400 hover:text-white text-xs font-bold transition-colors" wire:navigate>
                                Ver Prompt
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center border border-dashed border-gray-700 rounded-xl bg-dark-card/50">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-800 mb-4">
                        <ion-icon name="sparkles" class="text-3xl text-gray-600"></ion-icon>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-1">Se el primero en publicar</h3>
                    <p class="text-gray-400 text-sm mb-4">Aún no hay prompts destacados. ¡Comparte tus mejores prompts!</p>
                </div>
            @endforelse
        </div>
    </section>


    <section class="mb-16">
        <div class="flex items-end justify-between mb-8">
            <div>
                <span class="text-green-400 text-xs font-bold uppercase tracking-widest mb-1 block">Freelancers Expertos</span>
                <h2 class="text-3xl font-display font-bold text-white">Servicios Profesionales</h2>
            </div>
            <a href="{{ route('services.index') }}" class="hidden md:flex items-center gap-2 text-green-400 text-sm font-semibold hover:text-white transition-colors group" wire:navigate>
                Explorar servicios
                <ion-icon name="arrow-forward" class="group-hover:translate-x-1 transition-transform"></ion-icon>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            @forelse($latestServices as $service)
                @php
                    $minPackage = $service->packages->sortBy('price')->first();
                    $minPrice = $minPackage ? $minPackage->price : 0;
                @endphp
                <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-green-400/50 transition-all group hover:shadow-lg hover:shadow-green-400/5 flex flex-col">
                    <div class="h-40 relative overflow-hidden">
                        <img src="{{ $service->image_url ?? 'https://placehold.co/400x250/1e293b/white?text=Servicio' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $service->title }}">
                        @if($service->category)
                            <span class="absolute top-2 right-2 bg-black/70 backdrop-blur text-white text-[10px] font-bold px-2 py-1 rounded border border-gray-700">{{ $service->category->name }}</span>
                        @endif
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <h3 class="text-base font-bold text-white line-clamp-2 mb-2 group-hover:text-green-400 transition-colors">
                            <a href="{{ route('services.show', ['slug' => $service->slug]) }}" wire:navigate>{{ $service->title }}</a>
                        </h3>
                        <div class="flex items-center gap-2 mb-3 pb-3 border-b border-gray-700/50">
                            <img src="{{ $service->user->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($service->user->name ?? 'User') . '&background=random' }}" class="w-6 h-6 rounded-full" alt="Vendedor">
                            <span class="text-xs text-gray-400 truncate">{{ $service->user->name ?? 'Usuario' }}</span>
                        </div>
                        <div class="mt-auto flex items-center justify-between">
                            <div class="flex items-center gap-1 text-gold-400 text-xs">
                                <ion-icon name="star"></ion-icon>
                                <span class="font-bold text-white">5.0</span>
                            </div>
                            <div class="flex flex-col items-end">
                                <span class="text-[10px] text-gray-500">Desde</span>
                                <span class="text-lg font-bold text-white">{{ $minPackage ? $minPackage->formatted_price : \App\Support\CurrencyManager::formatConverted($minPrice) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center border border-dashed border-gray-700 rounded-xl bg-dark-card/50">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-800 mb-4">
                        <ion-icon name="briefcase" class="text-3xl text-gray-600"></ion-icon>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-1">Encuentra a tu experto ideal</h3>
                    <p class="text-gray-400 text-sm mb-4">Aún no hay servicios destacados disponibles.</p>
                </div>
            @endforelse
        </div>
    </section>


    @if($latestPosts->count() > 0)
    <section class="mb-16">
        <div class="flex items-end justify-between mb-8">
            <div>
                <span class="text-blue-400 text-xs font-bold uppercase tracking-widest mb-1 block">Últimas Noticias</span>
                <h2 class="text-3xl font-display font-bold text-white">Blog & Artículos</h2>
            </div>
            <a href="{{ route('blog.index') }}" class="hidden md:flex items-center gap-2 text-blue-400 text-sm font-semibold hover:text-white transition-colors group" wire:navigate>
                Ver blog
                <ion-icon name="arrow-forward" class="group-hover:translate-x-1 transition-transform"></ion-icon>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($latestPosts as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="bg-dark-card rounded-2xl overflow-hidden border border-gray-800 hover:border-blue-500/50 hover:shadow-[0_0_20px_rgba(59,130,246,0.1)] transition-all group" wire:navigate>
                    <div class="relative h-36 overflow-hidden">
                        <img src="{{ $post->image_url ?? 'https://placehold.co/400x200/1e293b/white?text=Blog' }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="{{ $post->title }}">
                    </div>
                    <div class="p-4">
                        <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                            <ion-icon name="calendar-outline"></ion-icon>
                            {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}
                        </div>
                        <h3 class="text-sm font-bold text-white line-clamp-2 group-hover:text-blue-400 transition-colors">{{ $post->title }}</h3>
                        @if($post->user)
                            <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-700">
                                <img src="{{ $post->user->profile_photo_url ?? 'https://placehold.co/30/1e293b/white?text=U' }}" class="w-5 h-5 rounded-full object-cover" alt="">
                                <span class="text-xs text-gray-400">{{ $post->user->name }}</span>
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif


    @guest
    <section class="mb-12">
        <div class="bg-gradient-to-r from-gold-400/20 via-purple-500/20 to-blue-500/20 rounded-3xl p-10 border border-gold-400/30 relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5"></div>
            <div class="relative z-10 text-center max-w-2xl mx-auto">
                <h2 class="text-3xl font-display font-bold text-white mb-4">¿Listo para comenzar tu viaje?</h2>
                <p class="text-gray-300 mb-8">Únete a miles de estudiantes y profesionales que ya están aprendiendo con nosotros.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="px-8 py-3 bg-gold-400 text-black font-bold rounded-full hover:bg-yellow-300 transition-all hover:scale-105" wire:navigate>
                        Crear Cuenta Gratis
                    </a>
                    <a href="{{ route('pricing') }}" class="px-8 py-3 bg-white/10 text-white font-semibold rounded-full hover:bg-white/20 border border-white/20 transition-all" wire:navigate>
                        Ver Planes Premium
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endguest
</div>
