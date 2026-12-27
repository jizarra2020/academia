            <div
                id="course-player-video-shell"
                class="w-full bg-black relative shadow-lg"
                data-lesson-id="{{ $currentLesson?->id }}"
                data-lesson-completed="{{ $currentLesson && in_array($currentLesson->id, $completedLessons) ? '1' : '0' }}"
                data-lesson-locked="{{ $isLessonLocked ? '1' : '0' }}"
            >
                <div class="aspect-w-16 aspect-h-9 relative" style="padding-top: 56.25%;">
                    @if($isLessonLocked)

                        <div class="absolute top-0 left-0 w-full h-full flex items-center justify-center bg-gradient-to-b from-slate-900 to-black">
                            <div class="text-center p-8 max-w-md">
                                <div class="w-20 h-20 bg-orange-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <ion-icon wire:ignore name="lock-closed" class="text-5xl text-orange-400"></ion-icon>
                                </div>
                                <h3 class="text-2xl font-bold text-white mb-3">Lección Bloqueada</h3>
                                <p class="text-slate-400 mb-6">
                                    Esta lección requiere un plan superior para acceder.
                                </p>
                                @if($lockedLessonInfo)
                                    @if($lockedLessonInfo['required_plan'])
                                        <div class="bg-slate-800/50 border border-slate-700 rounded-xl p-4 mb-4">
                                            <p class="text-sm text-slate-400 mb-2">Plan requerido:</p>
                                            <p class="text-lg font-bold text-gold-400">{{ $lockedLessonInfo['required_plan']['name'] ?? 'Plan' }}</p>
                                            <p class="text-2xl font-bold text-white">${{ number_format($lockedLessonInfo['required_plan']['price'] ?? 0, 2) }}</p>
                                        </div>
                                    @endif
                                    @if($lockedLessonInfo['main_plan'])
                                        <div class="space-y-3">
                                            <a href="{{ route('courses.show', $course->slug) }}"
                                               class="block w-full bg-gold-400 hover:bg-gold-500 text-black font-bold py-3 px-6 rounded-lg transition-colors">
                                                <ion-icon name="star" class="mr-2"></ion-icon>
                                                Obtener {{ $lockedLessonInfo['main_plan']['name'] ?? 'Plan Completo' }} - ${{ number_format($lockedLessonInfo['main_plan']['price'] ?? 0, 2) }}
                                            </a>
                                            <p class="text-xs text-slate-500">Desbloquea todas las lecciones del curso</p>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @elseif($currentLesson)
                        @if(in_array($currentLesson->video_provider, ['youtube', 'vimeo']))
                            
                            <div wire:key="plyr-wrapper-{{ $currentLesson->id }}">
                                <div class="absolute top-0 left-0 w-full h-full" wire:ignore>
                                    <div id="course-video-player" data-plyr-provider="{{ $currentLesson->video_provider }}" data-plyr-embed-id="{{ $currentLesson->video_provider === 'youtube' ? $currentLesson->youtube_id : $currentLesson->vimeo_id }}" data-poster="{{ $currentLesson->course->thumbnail_url ?? '' }}"></div>
                                </div>
                            </div>
                        @elseif($currentLesson->video_provider === 'html5')
                            
                            <div wire:key="html5-wrapper-{{ $currentLesson->id }}">
                                <div class="absolute top-0 left-0 w-full h-full" wire:ignore>
                                    <video id="course-video-player" playsinline controls data-poster="{{ $currentLesson->course->thumbnail_url }}">
                                        <source src="{{ $currentLesson->video_url }}" type="video/mp4" />
                                    </video>
                                </div>
                            </div>
                        @elseif($currentLesson->video_url)
                            
                            <div wire:key="fallback-wrapper-{{ $currentLesson->id }}" class="absolute top-0 left-0 w-full h-full">
                                <iframe
                                    id="course-player-video-iframe"
                                    class="w-full h-full"
                                    src="{{ $currentLesson->video_embed_url }}"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen
                                ></iframe>
                            </div>
                        @elseif($currentLesson->video_path)
                            
                            <div wire:key="bunny-wrapper-{{ $currentLesson->id }}" class="absolute top-0 left-0 w-full h-full">
                                <iframe
                                    id="course-player-video-iframe"
                                    class="w-full h-full"
                                    src="{{ $currentLesson->video_embed_url }}"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen
                                ></iframe>
                            </div>
                        @else
                            <div class="absolute top-0 left-0 w-full h-full flex items-center justify-center bg-slate-800">
                                <p class="text-slate-400">No hay video disponible para esta lección</p>
                            </div>
                        @endif
                    @else
                        <div class="absolute top-0 left-0 w-full h-full flex items-center justify-center bg-slate-800">
                            <p class="text-slate-400">Selecciona una lección para comenzar</p>
                        </div>
                    @endif
                </div>
            </div>
