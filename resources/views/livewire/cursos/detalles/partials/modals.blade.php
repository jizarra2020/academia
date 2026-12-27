        @if($course->promo_video_url_full)
            @php
                $videoUrl = $course->promo_video_url_full;
                $isYoutube = str_contains($videoUrl, 'youtube.com') || str_contains($videoUrl, 'youtu.be');
                $isVimeo = str_contains($videoUrl, 'vimeo.com');
                $isBunny = str_contains($videoUrl, 'iframe.mediadelivery.net') || str_contains($videoUrl, 'b-cdn.net') || str_contains($videoUrl, 'bunnycdn');

                if ($isYoutube) {
                    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $videoUrl, $matches);
                    $embedUrl = isset($matches[1]) ? "https://www.youtube.com/embed/{$matches[1]}?autoplay=1&rel=0" : null;
                    $videoType = 'iframe';
                } elseif ($isVimeo) {
                    preg_match('/vimeo\.com\/(\d+)/', $videoUrl, $matches);
                    $embedUrl = isset($matches[1]) ? "https://player.vimeo.com/video/{$matches[1]}?autoplay=1" : null;
                    $videoType = 'iframe';
                } elseif ($isBunny) {
                    // BunnyNet embed or iframe URL
                    if (str_contains($videoUrl, 'iframe.mediadelivery.net')) {
                        $embedUrl = $videoUrl;
                        $videoType = 'iframe';
                    } else {
                        $embedUrl = $videoUrl;
                        $videoType = 'video';
                    }
                } else {
                    // Direct video file (MP4, WebM, etc.)
                }
            @endphp
            <template x-teleport="body">
                <div
                    x-show="showVideoModal"
                    x-cloak
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 flex items-center justify-center p-4"
                    style="z-index: 99999;"
                    @keydown.escape.window="showVideoModal = false"
                >

                    <div class="absolute inset-0 bg-black/95 backdrop-blur-sm" @click="showVideoModal = false"></div>


                    <div
                        x-show="showVideoModal"
                        x-transition:enter="transition ease-out duration-300 delay-100"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="relative w-full max-w-5xl bg-dark-card rounded-2xl shadow-2xl border border-gray-700 overflow-hidden"
                        style="z-index: 100000;"
                    >

                        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-700 bg-gradient-to-r from-dark-card to-dark-bg">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gold-400/20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-play text-gold-400"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-white">Vista Previa del Curso</h3>
                                    <p class="text-sm text-gray-400 truncate max-w-md">{{ $course->title }}</p>
                                </div>
                            </div>
                            <button @click="showVideoModal = false" class="text-gray-400 hover:text-white transition-colors p-2 hover:bg-gray-700/50 rounded-lg">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>


                        <div class="aspect-video bg-black relative">
                            <template x-if="showVideoModal">
                                @if($videoType === 'iframe' && $embedUrl)
                                    <iframe
                                        src="{{ $embedUrl }}"
                                        class="w-full h-full absolute inset-0"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen
                                    ></iframe>
                                @else
                                    <video
                                        src="{{ $embedUrl }}"
                                        class="w-full h-full absolute inset-0"
                                        controls
                                        autoplay
                                        playsinline
                                    >
                                        Tu navegador no soporta la reproducción de video.
                                    </video>
                                @endif
                            </template>
                        </div>


                        <div class="flex items-center justify-between px-6 py-4 border-t border-gray-700 bg-dark-bg/50">
                            <div class="flex items-center gap-4 text-sm text-gray-400">
                                <span><i class="fas fa-clock mr-1"></i> {{ $course->total_duration ?? 'N/A' }}</span>
                                <span><i class="fas fa-layer-group mr-1"></i> {{ $course->modules->count() }} módulos</span>
                            </div>
                            <button @click="showVideoModal = false" class="px-5 py-2 bg-gray-700 hover:bg-gray-600 text-white font-medium rounded-lg transition-colors">
                                Cerrar
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        @endif


        @php
            $freeLessons = collect();
            foreach($course->modules as $module) {
                foreach($module->lessons as $lesson) {
                    if($lesson->access_level === 'free' && ($lesson->video_url || $lesson->video_embed_url)) {
                        $freeLessons->push([
                            'id' => $lesson->id,
                            'title' => $lesson->title,
                            'video_url' => $lesson->video_url ?? $lesson->video_embed_url,
                            'duration' => $lesson->duration ? gmdate('i:s', $lesson->duration) : '00:00',
                            'module' => $module->title
                        ]);
                    }
                }
            }
        @endphp

        @if($freeLessons->count() > 0)
        <template x-teleport="body">
            <div
                x-show="showPreviewModal"
                x-cloak
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 flex items-center justify-center p-4"
                style="z-index: 99999;"
                @keydown.escape.window="showPreviewModal = false"
            >

                <div class="absolute inset-0 bg-black/95 backdrop-blur-sm" @click="showPreviewModal = false"></div>


                <div
                    x-show="showPreviewModal"
                    x-transition:enter="transition ease-out duration-300 delay-100"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="relative w-full max-w-5xl bg-dark-card rounded-2xl shadow-2xl border border-gray-700 overflow-hidden"
                    style="z-index: 100000;"
                >

                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-700 bg-gradient-to-r from-dark-card to-dark-bg">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gold-400/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-play text-gold-400"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white" x-text="currentPreviewLesson?.title || 'Vista Previa'"></h3>
                                <p class="text-sm text-gray-400">Vista previa gratuita</p>
                            </div>
                        </div>
                        <button @click="showPreviewModal = false; currentPreviewLesson = null" class="text-gray-400 hover:text-white transition-colors p-2 hover:bg-gray-700/50 rounded-lg">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>


                    <div class="aspect-video bg-black relative">
                        <template x-if="showPreviewModal && currentPreviewLesson">
                            <div class="w-full h-full">
                                <template x-if="currentPreviewLesson.video_url.includes('youtube.com') || currentPreviewLesson.video_url.includes('youtu.be')">
                                    <iframe
                                        :src="currentPreviewLesson.video_url.includes('youtu.be')
                                            ? 'https://www.youtube.com/embed/' + currentPreviewLesson.video_url.split('/').pop().split('?')[0] + '?autoplay=1&rel=0'
                                            : 'https://www.youtube.com/embed/' + (currentPreviewLesson.video_url.match(/[?&]v=([^&]+)/) || ['',''])[1] + '?autoplay=1&rel=0'"
                                        class="w-full h-full absolute inset-0"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen
                                    ></iframe>
                                </template>
                                <template x-if="currentPreviewLesson.video_url.includes('vimeo.com')">
                                    <iframe
                                        :src="'https://player.vimeo.com/video/' + currentPreviewLesson.video_url.match(/vimeo\.com\/(\d+)/)?.[1] + '?autoplay=1'"
                                        class="w-full h-full absolute inset-0"
                                        frameborder="0"
                                        allow="autoplay; fullscreen; picture-in-picture"
                                        allowfullscreen
                                    ></iframe>
                                </template>
                                <template x-if="currentPreviewLesson.video_url.includes('iframe.mediadelivery.net') || currentPreviewLesson.video_url.includes('bunnycdn')">
                                    <iframe
                                        :src="currentPreviewLesson.video_url"
                                        class="w-full h-full absolute inset-0"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen
                                    ></iframe>
                                </template>
                                <template x-if="!currentPreviewLesson.video_url.includes('youtube') && !currentPreviewLesson.video_url.includes('youtu.be') && !currentPreviewLesson.video_url.includes('vimeo') && !currentPreviewLesson.video_url.includes('iframe.mediadelivery') && !currentPreviewLesson.video_url.includes('bunnycdn')">
                                    <video
                                        :src="currentPreviewLesson.video_url"
                                        class="w-full h-full absolute inset-0"
                                        controls
                                        autoplay
                                        playsinline
                                    >
                                        Tu navegador no soporta la reproducción de video.
                                    </video>
                                </template>
                            </div>
                        </template>
                    </div>


                    @if($freeLessons->count() > 1)
                    <div class="border-t border-gray-700 bg-dark-bg/50 max-h-48 overflow-y-auto">
                        <div class="px-4 py-2 text-xs font-bold text-gray-400 uppercase tracking-wide sticky top-0 bg-dark-bg/90 backdrop-blur">
                            <i class="fas fa-list mr-2"></i> Lecciones de Vista Previa ({{ $freeLessons->count() }})
                        </div>
                        <div class="divide-y divide-gray-800">
                            @foreach($freeLessons as $freeLesson)
                            <div
                                class="flex items-center gap-3 px-4 py-3 hover:bg-gray-800/50 transition cursor-pointer"
                                :class="currentPreviewLesson?.id === {{ $freeLesson['id'] }} ? 'bg-gold-400/10 border-l-2 border-gold-400' : ''"
                                @click="playLesson({ id: {{ $freeLesson['id'] }}, title: '{{ addslashes($freeLesson['title']) }}', video_url: '{{ $freeLesson['video_url'] }}', duration: '{{ $freeLesson['duration'] }}' })"
                            >
                                <div class="w-8 h-8 rounded flex items-center justify-center flex-shrink-0"
                                    :class="currentPreviewLesson?.id === {{ $freeLesson['id'] }} ? 'bg-gold-400 text-gray-900' : 'bg-gray-700 text-gray-400'">
                                    <i class="fas" :class="currentPreviewLesson?.id === {{ $freeLesson['id'] }} ? 'fa-pause' : 'fa-play'" style="font-size: 10px;"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-white truncate" :class="currentPreviewLesson?.id === {{ $freeLesson['id'] }} ? 'text-gold-400 font-bold' : ''">{{ $freeLesson['title'] }}</p>
                                    <p class="text-[10px] text-gray-500">{{ $freeLesson['module'] }}</p>
                                </div>
                                <span class="text-xs text-gray-500">{{ $freeLesson['duration'] }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif


                    <div class="flex items-center justify-between px-6 py-4 border-t border-gray-700 bg-dark-bg/50">
                        <div class="flex items-center gap-4 text-sm text-gray-400">
                            <span><i class="fas fa-eye mr-1"></i> {{ $freeLessons->count() }} lecciones gratis</span>
                        </div>
                        <button @click="showPreviewModal = false; currentPreviewLesson = null" class="px-5 py-2 bg-gray-700 hover:bg-gray-600 text-white font-medium rounded-lg transition-colors">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </template>
        @endif
