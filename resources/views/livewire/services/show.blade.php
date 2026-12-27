@php
    $serviceVideoUrl = $service->promo_video_url_full;
    $serviceDemoUrl = $service->demo_url;
    $serviceVideoType = null;
    $serviceVideoEmbedUrl = null;
    $serviceGalleryImages = collect();

    if ($serviceVideoUrl) {
        $isYoutube = str_contains($serviceVideoUrl, 'youtube.com') || str_contains($serviceVideoUrl, 'youtu.be');
        $isVimeo = str_contains($serviceVideoUrl, 'vimeo.com');
        $isGoogleDrive = str_contains($serviceVideoUrl, 'drive.google.com');
        $isBunnyEmbed = str_contains($serviceVideoUrl, 'iframe.mediadelivery.net');
        $isDirectVideo = preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $serviceVideoUrl) === 1;

        if ($isYoutube) {
            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $serviceVideoUrl, $matches);
            $serviceVideoEmbedUrl = isset($matches[1]) ? "https://www.youtube.com/embed/{$matches[1]}?autoplay=1&rel=0" : null;
            $serviceVideoType = 'iframe';
        } elseif ($isVimeo) {
            preg_match('/vimeo\.com\/(\d+)/', $serviceVideoUrl, $matches);
            $serviceVideoEmbedUrl = isset($matches[1]) ? "https://player.vimeo.com/video/{$matches[1]}?autoplay=1" : null;
            $serviceVideoType = 'iframe';
        } elseif ($isGoogleDrive) {
            preg_match('/\/file\/d\/([^\/]+)/', $serviceVideoUrl, $matches);

            if (! isset($matches[1])) {
                preg_match('/[?&]id=([^&]+)/', $serviceVideoUrl, $matches);
            }

            $serviceVideoEmbedUrl = isset($matches[1]) ? "https://drive.google.com/file/d/{$matches[1]}/preview" : null;
            $serviceVideoType = 'iframe';
        } elseif ($isBunnyEmbed) {
            $serviceVideoEmbedUrl = $serviceVideoUrl;
            $serviceVideoType = 'iframe';
        } elseif ($isDirectVideo || str_starts_with($serviceVideoUrl, 'http')) {
            $serviceVideoEmbedUrl = $serviceVideoUrl;
            $serviceVideoType = 'video';
        }
    }

    if ($service->image_url) {
        $serviceGalleryImages->push([
            'url' => $service->image_url,
            'alt' => $service->title,
        ]);
    }

    foreach ($service->images ?? [] as $image) {
        $serviceGalleryImages->push([
            'url' => $image->image_url,
            'alt' => $service->title.' - Galería',
        ]);
    }

    $hasMultipleServiceImages = $serviceGalleryImages->count() > 1;
@endphp
<div
    class="max-w-7xl mx-auto w-full"
    x-data='{
        activeMedia: "image",
        galleryOpen: false,
        imageIndex: 0,
        images: @json($serviceGalleryImages->values()),
        openGallery(index = this.imageIndex) {
            if (!this.images.length) return;
            this.imageIndex = index;
            this.galleryOpen = true;
            document.body.style.overflow = "hidden";
        },
        closeGallery() {
            this.galleryOpen = false;
            document.body.style.overflow = "";
        },
        nextImage() {
            if (this.images.length <= 1) return;
            this.imageIndex = (this.imageIndex + 1) % this.images.length;
        },
        prevImage() {
            if (this.images.length <= 1) return;
            this.imageIndex = (this.imageIndex - 1 + this.images.length) % this.images.length;
        }
    }'
    @keydown.escape.window="closeGallery()"
    @keydown.arrow-right.window="galleryOpen && nextImage()"
    @keydown.arrow-left.window="galleryOpen && prevImage()"
>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <nav class="flex mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-2">
            <li><a href="{{ route('home') }}" class="hover:text-[#ffc800] transition-colors" wire:navigate>Inicio</a></li>
            <li><ion-icon wire:ignore name="chevron-forward" class="text-xs"></ion-icon></li>
            <li><a href="{{ route('services.index') }}" class="hover:text-[#ffc800] transition-colors" wire:navigate>Servicios</a></li>
            <li><ion-icon wire:ignore name="chevron-forward" class="text-xs"></ion-icon></li>
            <li class="text-white font-medium">{{ $service->category->name ?? 'Servicio' }}</li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 space-y-8">

            <div>
                <h1 class="text-3xl font-['Poppins'] font-bold text-white mb-4 leading-tight">
                    {{ $service->title }}
                </h1>
                <div
                    class="w-full aspect-video bg-[#000000] rounded-2xl overflow-hidden border border-gray-700 shadow-2xl relative group mb-4"
                    @click="activeMedia === 'image' && images.length ? openGallery(imageIndex) : null"
                >
                    <div x-show="activeMedia === 'image'" x-cloak class="w-full h-full">
                        @if($serviceGalleryImages->isNotEmpty())
                        <img
                            id="main-image"
                            x-bind:src="images[imageIndex]?.url"
                            x-bind:alt="images[imageIndex]?.alt || @js($service->title)"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 cursor-pointer"
                        >
                        @if($hasMultipleServiceImages)
                        <div class="absolute top-3 left-3 bg-black/70 text-white text-xs px-2.5 py-1 rounded-lg backdrop-blur-sm">
                            <span x-text="`${imageIndex + 1} / ${images.length}`"></span>
                        </div>
                        @endif
                        <div class="absolute bottom-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button type="button" class="bg-black/70 text-white p-2 rounded-lg backdrop-blur-sm hover:bg-[#ffc800] hover:text-black transition-colors">
                                <ion-icon wire:ignore name="expand"></ion-icon>
                            </button>
                        </div>
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-800">
                            <ion-icon wire:ignore name="briefcase-outline" class="text-6xl text-gray-600"></ion-icon>
                        </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a]/60 to-transparent"></div>
                    </div>
                    @if($serviceVideoEmbedUrl && $serviceVideoType)
                    <div x-show="activeMedia === 'video'" x-cloak class="w-full h-full bg-black">
                        @if($serviceVideoType === 'iframe')
                        <iframe
                            src="{{ $serviceVideoEmbedUrl }}"
                            class="w-full h-full"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen
                            loading="lazy"
                        ></iframe>
                        @else
                        <video
                            src="{{ $serviceVideoEmbedUrl }}"
                            class="w-full h-full"
                            controls
                            playsinline
                            preload="metadata"
                        >
                            Tu navegador no soporta la reproducción de video.
                        </video>
                        @endif
                    </div>
                    @endif
                </div>
                @if($hasMultipleServiceImages)
                <div x-show="activeMedia === 'image'" x-cloak class="flex justify-center gap-2 mb-4">
                    <template x-for="(image, index) in images" :key="index">
                        <button
                            type="button"
                            @click="imageIndex = index"
                            x-bind:aria-label="`Ver imagen ${index + 1}`"
                            class="h-2.5 rounded-full transition-all"
                            x-bind:class="imageIndex === index ? 'w-8 bg-[#ffc800]' : 'w-2.5 bg-white/30 hover:bg-white/50'"
                        ></button>
                    </template>
                </div>
                @endif
                @if($serviceDemoUrl || $serviceVideoEmbedUrl || ($service->relatedCourse && $service->relatedCourse->status === 'published'))
                <div class="flex flex-wrap justify-center gap-4 mb-2">
                    @if($serviceDemoUrl)
                    <a
                        href="{{ $serviceDemoUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-w-[170px] justify-center items-center gap-2 px-6 py-3 bg-[#ffc800] text-black font-bold rounded-xl hover:bg-yellow-300 transition-colors"
                    >
                        <ion-icon wire:ignore name="open-outline"></ion-icon>
                        <span>Ver Demo</span>
                    </a>
                    @endif
                    @if($serviceVideoEmbedUrl)
                    <button
                        type="button"
                        @click="activeMedia = activeMedia === 'video' ? 'image' : 'video'"
                        class="inline-flex min-w-[170px] justify-center items-center gap-2 px-6 py-3 bg-[#000000] border border-gray-700 text-white font-bold rounded-xl hover:border-[#ffc800] hover:text-[#ffc800] transition-colors"
                    >
                        <ion-icon wire:ignore name="play-circle-outline"></ion-icon>
                        <span x-text="activeMedia === 'video' ? 'Ver Portada' : 'Ver Video'"></span>
                    </button>
                    @endif
                    @if($service->relatedCourse && $service->relatedCourse->status === 'published')
                    <a
                        href="{{ route('courses.show', $service->relatedCourse->slug) }}"
                        class="inline-flex min-w-[170px] justify-center items-center gap-2 px-6 py-3 bg-[#0c0c0c] border border-[#ffc800]/40 text-[#ffc800] font-bold rounded-xl hover:bg-[#ffc800]/10 hover:border-[#ffc800] transition-colors"
                    >
                        <ion-icon wire:ignore name="school-outline"></ion-icon>
                        <span>Ver Curso</span>
                    </a>
                    @endif
                </div>
                @endif
            </div>

            @if($serviceGalleryImages->isNotEmpty())
            <template x-teleport="body">
                <div
                    x-show="galleryOpen"
                    x-cloak
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 z-[100000] flex items-center justify-center"
                    style="background: linear-gradient(135deg, rgba(0,0,0,0.98) 0%, rgba(15,23,42,0.99) 100%);"
                >
                    <div class="absolute inset-0 overflow-hidden pointer-events-none">
                        <div class="absolute -top-1/2 -left-1/2 w-full h-full bg-gradient-to-br from-[#ffc800]/5 via-transparent to-purple-500/5 rounded-full blur-3xl animate-pulse"></div>
                        <div class="absolute -bottom-1/2 -right-1/2 w-full h-full bg-gradient-to-tl from-blue-500/5 via-transparent to-[#ffc800]/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
                    </div>

                    <div class="absolute top-0 left-0 right-0 z-50 flex items-center justify-between px-3 md:px-8 py-3 md:py-4">
                        <div class="flex items-center gap-2 md:gap-3 bg-white/5 backdrop-blur-xl border border-white/10 rounded-full px-3 md:px-4 py-2 shadow-lg">
                            <ion-icon wire:ignore name="images" class="text-[#ffc800] text-sm md:text-base"></ion-icon>
                            <span class="text-white/90 text-xs md:text-sm font-medium">
                                <span class="text-[#ffc800] font-bold" x-text="imageIndex + 1"></span>
                                <span class="text-white/50 mx-1">/</span>
                                <span x-text="images.length"></span>
                            </span>
                        </div>

                        <button @click="closeGallery()" class="group flex items-center justify-center gap-2 bg-red-500 hover:bg-red-600 border border-red-400/50 rounded-full px-6 py-3 text-white transition-all shadow-2xl active:scale-95">
                            <span class="text-sm font-bold uppercase tracking-wider">Cerrar</span>
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>
                    </div>

                    <button x-show="images.length > 1" @click.stop="prevImage()" class="absolute left-4 md:left-8 top-1/2 -translate-y-1/2 z-50 w-12 h-12 md:w-14 md:h-14 flex items-center justify-center bg-white/5 backdrop-blur-xl border border-white/10 rounded-full text-white/80 hover:text-white hover:bg-white/15 hover:border-[#ffc800]/50 hover:scale-110 transition-all shadow-xl group">
                        <ion-icon wire:ignore name="chevron-back" class="text-xl md:text-2xl group-hover:-translate-x-0.5 transition-transform"></ion-icon>
                    </button>
                    <button x-show="images.length > 1" @click.stop="nextImage()" class="absolute right-4 md:right-8 top-1/2 -translate-y-1/2 z-50 w-12 h-12 md:w-14 md:h-14 flex items-center justify-center bg-white/5 backdrop-blur-xl border border-white/10 rounded-full text-white/80 hover:text-white hover:bg-white/15 hover:border-[#ffc800]/50 hover:scale-110 transition-all shadow-xl group">
                        <ion-icon wire:ignore name="chevron-forward" class="text-xl md:text-2xl group-hover:translate-x-0.5 transition-transform"></ion-icon>
                    </button>

                    <div class="flex items-center justify-center w-full h-full px-4 md:px-24 py-20 md:py-24" @click.self="closeGallery()">
                        <div class="relative max-w-5xl w-full h-full flex items-center justify-center">
                            <div class="relative group">
                                <img
                                    x-bind:src="images[imageIndex]?.url"
                                    x-bind:alt="images[imageIndex]?.alt || @js($service->title)"
                                    class="max-w-full max-h-[70vh] object-contain rounded-2xl shadow-[0_25px_60px_-15px_rgba(0,0,0,0.5)] transition-all duration-300 ring-1 ring-white/10"
                                >
                                <div class="absolute inset-0 -z-10 bg-gradient-to-b from-[#ffc800]/10 via-transparent to-purple-500/10 blur-3xl scale-110 opacity-50"></div>
                            </div>
                        </div>
                    </div>

                    <div x-show="images.length > 1" class="absolute bottom-6 left-1/2 -translate-x-1/2 z-50 max-w-[90vw] overflow-x-auto">
                        <div class="flex gap-2 p-2 bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl shadow-2xl">
                            <template x-for="(image, index) in images" :key="index">
                                <button
                                    @click.stop="imageIndex = index"
                                    class="w-16 h-16 md:w-20 md:h-20 rounded-xl overflow-hidden border-2 transition-all flex-shrink-0"
                                    x-bind:class="imageIndex === index ? 'border-[#ffc800] scale-105' : 'border-white/10 opacity-60 hover:opacity-100 hover:border-white/30'"
                                >
                                    <img x-bind:src="image.url" x-bind:alt="image.alt" class="w-full h-full object-cover">
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
            @endif


            <div class="bg-[#000000] border border-gray-700 rounded-2xl shadow-lg overflow-hidden">
                <div class="flex border-b border-gray-700 overflow-x-auto hide-scroll">
                    <button wire:click="setTab('desc')" class="tab-btn px-6 py-4 text-sm font-bold {{ $activeTab === 'desc' ? 'text-[#ffc800] border-b-2 border-[#ffc800]' : 'text-gray-400 border-b-2 border-transparent' }} hover:bg-[#1c1700] transition-colors whitespace-nowrap">Descripción</button>
                    <button wire:click="setTab('faq')" class="tab-btn px-6 py-4 text-sm font-bold {{ $activeTab === 'faq' ? 'text-[#ffc800] border-b-2 border-[#ffc800]' : 'text-gray-400 border-b-2 border-transparent' }} hover:bg-[#1c1700] transition-colors whitespace-nowrap">Preguntas Frecuentes</button>
                    <button wire:click="setTab('reviews')" class="tab-btn px-6 py-4 text-sm font-bold {{ $activeTab === 'reviews' ? 'text-[#ffc800] border-b-2 border-[#ffc800]' : 'text-gray-400 border-b-2 border-transparent' }} hover:bg-[#1c1700] transition-colors whitespace-nowrap">Reseñas ({{ $reviewStats['total'] }})</button>
                </div>


                <div id="desc" class="tab-content p-6 sm:p-8 {{ $activeTab !== 'desc' ? 'hidden' : '' }} animate-[fadeIn_0.3s_ease-out]">
                    <h3 class="text-xl font-bold text-white mb-4">Acerca de este servicio</h3>
                    <div class="prose prose-invert max-w-none text-sm text-gray-400 space-y-4">
                        {!! $service->description !!}

                        @if($service->includes && count($service->includes) > 0)
                        <h4 class="text-white font-bold text-base mt-6 mb-3">¿Qué incluye el servicio?</h4>
                        <ul class="grid sm:grid-cols-2 gap-3 list-none pl-0">
                            @foreach($service->includes as $include)
                            <li class="flex items-start gap-3">
                                <ion-icon wire:ignore name="checkmark-circle" class="text-[#ffc800] mt-1 flex-shrink-0 text-lg"></ion-icon>
                                <span>{{ $include }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>


                <div id="faq" class="tab-content p-6 sm:p-8 {{ $activeTab !== 'faq' ? 'hidden' : '' }} animate-[fadeIn_0.3s_ease-out]">
                    <div class="space-y-4">
                        @forelse($service->faqs as $faq)
                        <details class="group bg-[#0c0c0c] border border-gray-700 rounded-lg open:border-[#ffc800]/50 transition-colors">
                            <summary class="flex items-center justify-between p-4 cursor-pointer font-medium text-white select-none">
                                <span>{{ $faq->question }}</span>
                                <ion-icon wire:ignore name="chevron-down" class="text-gray-400 group-open:rotate-180 transition-transform"></ion-icon>
                            </summary>
                            <div class="px-4 pb-4 text-sm text-gray-400 pt-2 border-t border-gray-700 group-open:border-[#ffc800]/20">
                                {{ $faq->answer }}
                            </div>
                        </details>
                        @empty
                        <p class="text-gray-500 text-center py-4">No hay preguntas frecuentes para este servicio.</p>
                        @endforelse
                    </div>
                </div>


                <div id="reviews" class="tab-content p-6 sm:p-8 {{ $activeTab !== 'reviews' ? 'hidden' : '' }} animate-[fadeIn_0.3s_ease-out]">
                    <div class="grid gap-6 lg:grid-cols-[280px_minmax(0,1fr)] mb-8">
                        <div class="bg-[#0c0c0c] border border-gray-700 rounded-2xl p-6 text-center">
                            <span class="block text-4xl font-bold text-white">{{ number_format($reviewStats['average'], 1) }}</span>
                            <div class="text-[#ffc800] text-sm my-3 flex justify-center gap-0.5">
                                @for($star = 1; $star <= 5; $star++)
                                    <ion-icon wire:ignore name="{{ $star <= floor($reviewStats['average']) ? 'star' : ($star - 0.5 <= $reviewStats['average'] ? 'star-half' : 'star-outline') }}"></ion-icon>
                                @endfor
                            </div>
                            <span class="text-xs text-gray-500">{{ $reviewStats['total'] }} {{ \Illuminate\Support\Str::plural('reseña', $reviewStats['total']) }}</span>
                        </div>
                        <div class="bg-[#0c0c0c] border border-gray-700 rounded-2xl p-6 space-y-3">
                            @foreach($reviewStats['distribution'] as $rating => $distribution)
                                <div class="flex items-center gap-3 text-xs">
                                    <span class="w-10 text-gray-400 flex items-center gap-1">{{ $rating }} <ion-icon wire:ignore name="star" class="text-[10px]"></ion-icon></span>
                                    <div class="flex-1 h-2 bg-gray-700 rounded-full overflow-hidden">
                                        <div class="h-full bg-[#ffc800] transition-all" style="width: {{ $distribution['percentage'] }}%"></div>
                                    </div>
                                    <span class="w-12 text-right text-gray-400">{{ $distribution['percentage'] }}%</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if (session()->has('review_message'))
                        <div class="mb-6 rounded-xl border border-[#ffc800]/30 bg-[#ffc800]/10 px-4 py-3 text-sm text-[#ffe082]">
                            {{ session('review_message') }}
                        </div>
                    @endif

                    <div class="bg-[#0c0c0c] border border-gray-700 rounded-2xl p-6 mb-8">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-bold text-white">Comparte tu experiencia</h3>
                                <p class="text-sm text-gray-400">Las reseñas ayudan a otros compradores a tomar una mejor decisión.</p>
                            </div>
                            @auth
                                @if($hasPurchasedService)
                                    <span class="inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-bold text-emerald-400">
                                        <ion-icon wire:ignore name="shield-checkmark-outline"></ion-icon>
                                        Comprador verificado
                                    </span>
                                @endif
                            @endauth
                        </div>

                        @guest
                            <div class="rounded-xl border border-gray-700 bg-[#111827] px-4 py-4 text-sm text-gray-300">
                                <p class="mb-3">Inicia sesión para dejar tu reseña cuando completes la compra.</p>
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#ffc800] px-4 py-2 font-bold text-black hover:bg-yellow-300 transition-colors">
                                    <ion-icon wire:ignore name="log-in-outline"></ion-icon>
                                    Acceder
                                </a>
                            </div>
                        @else
                            @if($userReview)
                                <div class="rounded-xl border px-4 py-4 text-sm {{ $userReview->status === 'pending' ? 'border-amber-500/30 bg-amber-500/10 text-amber-200' : ($userReview->status === 'approved' ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-200' : 'border-rose-500/30 bg-rose-500/10 text-rose-200') }}">
                                    <div class="flex items-center gap-2 font-bold mb-2">
                                        <ion-icon wire:ignore name="{{ $userReview->status === 'pending' ? 'time-outline' : ($userReview->status === 'approved' ? 'checkmark-circle-outline' : 'alert-circle-outline') }}"></ion-icon>
                                        <span>
                                            {{ $userReview->status === 'pending' ? 'Tu reseña está en revisión.' : ($userReview->status === 'approved' ? 'Ya publicaste una reseña.' : 'Tu reseña fue rechazada.') }}
                                        </span>
                                    </div>
                                    <p>{{ $userReview->content }}</p>
                                </div>
                            @elseif($canReview)
                                <div class="space-y-4">
                                    <div>
                                        <p class="text-sm font-bold text-white mb-3">Calificación</p>
                                        <div class="flex flex-wrap gap-2">
                                            @for($star = 1; $star <= 5; $star++)
                                                <button
                                                    type="button"
                                                    wire:click="$set('reviewRating', {{ $star }})"
                                                    class="inline-flex items-center gap-2 rounded-xl border px-4 py-2 text-sm font-bold transition-colors {{ $reviewRating === $star ? 'border-[#ffc800] bg-[#ffc800]/10 text-[#ffc800]' : 'border-gray-700 bg-[#111827] text-gray-300 hover:border-[#ffc800]/40 hover:text-white' }}"
                                                >
                                                    <ion-icon wire:ignore name="star"></ion-icon>
                                                    {{ $star }}
                                                </button>
                                            @endfor
                                        </div>
                                        @error('reviewRating') <p class="mt-2 text-xs text-rose-400">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label for="service-review-content" class="block text-sm font-bold text-white mb-2">Comentario</label>
                                        <textarea
                                            id="service-review-content"
                                            wire:model.live.debounce.300ms="reviewContent"
                                            rows="5"
                                            class="w-full rounded-2xl border border-gray-700 bg-[#111827] px-4 py-3 text-sm text-white placeholder:text-gray-500 focus:border-[#ffc800] focus:outline-none"
                                            placeholder="Cuéntale a otros compradores cómo fue tu experiencia con este servicio..."
                                        ></textarea>
                                        @error('reviewContent') <p class="mt-2 text-xs text-rose-400">{{ $message }}</p> @enderror
                                    </div>

                                    <button
                                        type="button"
                                        wire:click="saveReview"
                                        wire:loading.attr="disabled"
                                        class="inline-flex items-center gap-2 rounded-xl bg-[#ffc800] px-5 py-3 font-bold text-black hover:bg-yellow-300 transition-colors disabled:opacity-60"
                                    >
                                        <span wire:loading.remove wire:target="saveReview">Publicar reseña</span>
                                        <span wire:loading wire:target="saveReview">Enviando...</span>
                                    </button>
                                </div>
                            @else
                                <div class="rounded-xl border border-gray-700 bg-[#111827] px-4 py-4 text-sm text-gray-300">
                                    Solo los compradores verificados pueden dejar comentarios con reseña en este servicio.
                                </div>
                            @endif
                        @endguest
                    </div>

                    <div class="space-y-4">
                        @forelse($approvedReviews as $review)
                            <article class="rounded-2xl border border-gray-700 bg-[#0c0c0c] p-5">
                                <div class="flex items-start gap-4">
                                    <img
                                        src="{{ $review->user->profile_photo_url }}"
                                        alt="{{ $review->user->name }}"
                                        class="h-12 w-12 rounded-full object-cover"
                                    >
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between mb-2">
                                            <div>
                                                <h4 class="font-bold text-white">{{ $review->user->name }}</h4>
                                                <p class="text-xs text-gray-500">{{ $review->created_at->translatedFormat('d M Y') }}</p>
                                            </div>
                                            <div class="flex items-center gap-1 text-[#ffc800]">
                                                @for($star = 1; $star <= 5; $star++)
                                                    <ion-icon wire:ignore name="{{ $star <= $review->rating ? 'star' : 'star-outline' }}"></ion-icon>
                                                @endfor
                                            </div>
                                        </div>

                                        <p class="text-sm leading-relaxed text-gray-300">{{ $review->content }}</p>

                                        @if($review->replies->isNotEmpty())
                                            <div class="mt-4 space-y-3 border-t border-gray-800 pt-4">
                                                @foreach($review->replies as $reply)
                                                    <div class="rounded-xl border border-gray-800 bg-[#111827] px-4 py-3">
                                                        <div class="flex items-center gap-2 mb-1">
                                                            <span class="text-xs font-bold text-[#ffc800]">{{ $reply->user->name }}</span>
                                                            <span class="text-[11px] text-gray-500">{{ $reply->created_at->translatedFormat('d M Y') }}</span>
                                                        </div>
                                                        <p class="text-sm text-gray-300">{{ $reply->content }}</p>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @empty
                            <p class="text-gray-500 text-center py-4">No hay reseñas para este servicio todavía.</p>
                        @endforelse
                    </div>
                </div>
            </div>


            @if($packages->count() > 1)
            <div class="bg-[#000000] border border-gray-700 rounded-2xl shadow-lg p-6 sm:p-8 mt-8">
                <h3 class="text-xl font-bold text-white mb-6">Comparar Paquetes</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-200 uppercase bg-[#1c1700] border-b border-gray-700">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-bold">Características</th>
                                @foreach($packages as $index => $pkg)
                                <th scope="col" class="px-6 py-4 text-center {{ $index == $selectedPackageIndex ? 'text-[#ffc800]' : '' }}">{{ $pkg->name }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            <tr class="hover:bg-[#1c1700]/30 transition-colors">
                                <td class="px-6 py-4 font-medium text-white">Precio</td>
                                @foreach($packages as $index => $pkg)
                                <td class="px-6 py-4 text-center text-lg font-bold {{ $index == $selectedPackageIndex ? 'text-[#ffc800]' : 'text-white' }}">{{ $pkg->formatted_price }}</td>
                                @endforeach
                            </tr>
                            <tr class="hover:bg-[#1c1700]/30 transition-colors">
                                <td class="px-6 py-4 font-medium text-white">Cobro</td>
                                @foreach($packages as $index => $pkg)
                                <td class="px-6 py-4 text-center text-sm font-medium {{ $index == $selectedPackageIndex ? 'text-[#ffc800]' : 'text-gray-300' }}">{{ $pkg->billing_period_label }}</td>
                                @endforeach
                            </tr>
                            @php
                                $allFeatures = collect();
                                foreach($packages as $pkg) {
                                    if($pkg->features) {
                                        foreach($pkg->features as $f) {
                                            $allFeatures->push($f['name'] ?? '');
                                        }
                                    }
                                }
                                $allFeatures = $allFeatures->unique()->filter();
                            @endphp
                            @foreach($allFeatures as $featureName)
                            <tr class="hover:bg-[#1c1700]/30 transition-colors">
                                <td class="px-6 py-4">{{ $featureName }}</td>
                                @foreach($packages as $pkg)
                                @php
                                    $included = false;
                                    if($pkg->features) {
                                        foreach($pkg->features as $f) {
                                            if(($f['name'] ?? '') === $featureName && ($f['included'] ?? false)) {
                                                $included = true;
                                                break;
                                            }
                                        }
                                    }
                                @endphp
                                <td class="px-6 py-4 text-center">
                                    @if($included)
                                    <ion-icon wire:ignore name="checkmark-circle" class="text-green-400 text-lg"></ion-icon>
                                    @else
                                    <ion-icon wire:ignore name="close-circle" class="text-gray-600 text-lg"></ion-icon>
                                    @endif
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                            <tr>
                                <td class="px-6 py-6"></td>
                                @foreach($packages as $index => $pkg)
                                <td class="px-6 py-6 text-center">
                                    <button wire:click="choosePlan({{ $index }})" class="w-full py-2 {{ $index == $selectedPackageIndex ? 'bg-[#ffc800] text-black shadow-lg shadow-[#ffc800]/20' : 'bg-[#0c0c0c] border border-gray-600 hover:border-white text-white' }} text-xs font-bold rounded-lg transition-colors">Elegir plan</button>
                                </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>


        <div class="lg:col-span-1 space-y-6">

            <div class="bg-[#000000] border border-gray-700 rounded-2xl overflow-hidden shadow-2xl sticky top-4 z-20">
                @if($packages->count() > 0)
                <div class="grid grid-cols-{{ min($packages->count(), 3) }} text-center text-xs font-bold border-b border-gray-700">
                    @foreach($packages as $index => $pkg)
                    <button wire:click="selectPackage({{ $index }})" id="btn-pkg-{{ $index }}" class="py-3 {{ $index == $selectedPackageIndex ? 'bg-[#1c1700] text-[#ffc800] border-b-2 border-[#ffc800]' : 'bg-[#000000] text-gray-400 hover:text-white border-b-2 border-transparent' }} transition-colors">{{ $pkg->name }}</button>
                    @endforeach
                </div>
                <div class="p-6">
                    <div id="pkg-content">
                        <div class="flex justify-between items-end mb-4 animate-[fadeIn_0.3s_ease-out]">
                            <h3 class="text-white font-bold text-lg">{{ $selectedPackage->name }}</h3>
                            <div class="text-right">
                                <span class="block text-2xl font-bold text-[#ffc800]">{{ $selectedPackage->formatted_price }}</span>
                                <span class="text-xs font-medium text-gray-400">{{ $selectedPackage->billing_period_label }}</span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mb-6">
                            {{ $selectedPackage->description ?? 'Paquete de servicio profesional.' }}
                        </p>
                        <div class="flex items-center gap-4 text-xs font-bold text-white mb-6">
                            <div class="flex items-center gap-1"><ion-icon wire:ignore name="pricetag-outline"></ion-icon> {{ $selectedPackage->formatted_price_with_billing }}</div>
                        </div>
                        @if($selectedPackage->features && count($selectedPackage->features) > 0)
                        <ul class="space-y-2 text-xs text-gray-400 mb-8">
                            @foreach($selectedPackage->features as $feature)
                            <li class="flex items-center gap-2 {{ ($feature['included'] ?? false) ? 'text-green-400' : 'text-gray-600' }}">
                                <ion-icon wire:ignore name="{{ ($feature['included'] ?? false) ? 'checkmark' : 'close' }}"></ion-icon>
                                {{ $feature['name'] ?? $feature }}
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                    <div class="space-y-3">

                        <button
                            wire:click="addToCart"
                            wire:loading.attr="disabled"
                            class="w-full py-3.5 bg-[#ffc800] text-black font-bold rounded-xl hover:bg-yellow-300 transition-all shadow-[0_0_20px_rgba(255,200,0,0.2)] flex items-center justify-center gap-2 group disabled:opacity-50 disabled:cursor-wait">
                            <span wire:loading.remove wire:target="addToCart" class="flex items-center gap-2">
                                <ion-icon wire:ignore name="cart-outline" class="text-xl"></ion-icon>
                                <span>Añadir al Carrito</span>
                            </span>
                            <span wire:loading wire:target="addToCart" class="flex items-center gap-2">
                                <i class="fas fa-spinner fa-spin"></i>
                                <span>Añadiendo...</span>
                            </span>
                        </button>


                        <button
                            type="button"
                            wire:click="buyNow"
                            wire:loading.attr="disabled"
                            class="w-full py-2.5 bg-transparent border border-[#ffc800] text-[#ffc800] font-bold rounded-xl hover:bg-[#ffc800]/10 transition-all flex items-center justify-center gap-2 group disabled:opacity-50 disabled:cursor-wait"
                        >
                            <span wire:loading.remove wire:target="buyNow" class="flex items-center justify-center gap-2">
                                <span>Comprar Ahora</span>
                                <ion-icon wire:ignore name="arrow-forward" class="group-hover:translate-x-1 transition-transform"></ion-icon>
                            </span>
                            <span wire:loading wire:target="buyNow" class="flex items-center justify-center gap-2">
                                <i class="fas fa-spinner fa-spin"></i>
                                <span>Redirigiendo...</span>
                            </span>
                        </button>
                    </div>
                    <a href="#" class="block w-full mt-3 py-2.5 bg-transparent border border-gray-600 text-gray-300 font-bold rounded-xl hover:bg-gray-700 hover:text-white transition-all text-xs text-center">
                        Contactar Vendedor
                    </a>
                </div>
                @else
                <div class="p-6 text-center text-gray-500">
                    <p>Este servicio no tiene paquetes disponibles.</p>
                </div>
                @endif
            </div>


            <div class="relative z-0 overflow-hidden bg-[#000000] border border-gray-700 rounded-2xl p-6">
                <div class="flex items-center gap-4 mb-4">
                    <a href="{{ route('profile.show', $service->user) }}" class="relative group">
                        <img src="{{ $service->user->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($service->user->name ?? 'User') . '&background=random' }}" alt="Vendedor" class="w-12 h-12 rounded-full object-cover transition-transform group-hover:scale-105">
                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-[#1e293b] rounded-full"></div>
                    </a>
                    <div>
                        <a href="{{ route('profile.show', $service->user) }}">
                            <h4 class="text-white font-bold text-sm hover:text-[#ffc800] transition-colors">{{ $service->user->name ?? 'Usuario' }}</h4>
                        </a>
                        <p class="text-xs text-gray-400">{{ $service->user->partnerProfile->professional_title ?? 'Profesional' }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 border-t border-gray-700 pt-4 mb-4">
                    <div>
                        <span class="block text-gray-500 text-[10px] uppercase">Desde</span>
                        <span class="text-white text-xs font-bold">{{ $service->user->created_at?->translatedFormat('d M Y') ?? 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-500 text-[10px] uppercase">Ubicación</span>
                        <span class="text-white text-xs font-bold">{{ $service->user->country ?? 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="block text-gray-500 text-[10px] uppercase">Respuesta prom.</span>
                        <span class="text-white text-xs font-bold">1 Hora</span>
                    </div>
                    <div>
                        <span class="block text-gray-500 text-[10px] uppercase">Idiomas</span>
                        <span class="text-white text-xs font-bold">{{ $service->languages ?? 'Español' }}</span>
                    </div>
                </div>
                @if($service->user->partnerProfile && $service->user->partnerProfile->bio)
                <div class="prose prose-invert text-xs text-gray-400 line-clamp-3 mb-2">
                    {{ $service->user->partnerProfile->bio }}
                </div>
                @endif
            </div>


            <div class="bg-[#0c0c0c] border border-gray-800 rounded-3xl p-5 flex items-start gap-3 shadow-md">
                <ion-icon wire:ignore name="shield-checkmark" class="text-2xl text-gray-500 mt-1"></ion-icon>
                <div>
                    <h5 class="text-sm font-bold text-white">Seguro para el vendedor</h5>
                    <p class="text-xs text-gray-500 leading-tight mt-1">Para entregar el proyecto o trabajo debe subirlo a la plataforma, y cuando el cliente realiza el pago se lo entregamos.</p>
                </div>
            </div>
            <div class="bg-[#0c0c0c] border border-gray-800 rounded-3xl p-5 flex items-start gap-3 shadow-md">
                <ion-icon wire:ignore name="shield-checkmark" class="text-2xl text-gray-500 mt-1"></ion-icon>
                <div>
                    <h5 class="text-sm font-bold text-white">Seguro para el comprador</h5>
                    <p class="text-xs text-gray-500 leading-tight mt-1">En caso de problemas se realiza un reembolso total. solo si pagaste por la plataforma.</p>
                </div>
            </div>
        </div>
    </div>
</div>
