<div class="w-full bg-dark-bg aspect-auto md:aspect-video relative overflow-hidden group flex items-start justify-center border-b border-dark-border">
    <div class="w-full max-w-4xl mx-auto px-4 py-8 md:py-12 relative z-10 overflow-y-auto h-full hide-scrollbar">
        @if($isLessonLocked)
            <div class="absolute inset-0 z-20 flex flex-col items-center justify-center p-6 text-center backdrop-blur-md bg-dark-bg/80">
                <div class="w-20 h-20 bg-orange-500/20 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-orange-400/10">
                    <ion-icon wire:ignore name="lock-closed" class="text-5xl text-orange-400"></ion-icon>
                </div>
                <h3 class="text-2xl font-bold text-white mb-3">Lectura Bloqueada</h3>
                <p class="text-slate-400 max-w-md mx-auto mb-8 text-sm md:text-base">
                    Esta lección requiere inscripción o un plan superior para acceder.
                </p>
                @if($lockedLessonInfo)
                    @if($lockedLessonInfo['main_plan'])
                        <a href="{{ route('courses.show', $course->slug) }}"
                           class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-3 px-8 rounded-full transition-all transform hover:scale-105 shadow-lg shadow-gold-400/20 flex items-center gap-2">
                            <ion-icon name="star" class="text-xl"></ion-icon>
                            Obtener {{ $lockedLessonInfo['main_plan']['name'] ?? 'Plan' }}
                        </a>
                    @endif
                @endif
            </div>
        @else
            @if($currentLesson->article_type === 'blog' && $currentLesson->blogPost)
                {{-- Diseño Estilo Blog Importado --}}
                <article class="bg-dark-card rounded-2xl overflow-hidden shadow-2xl border border-dark-border mb-8">
                    @if($currentLesson->blogPost->image_url)
                    <div class="relative h-64 sm:h-80 w-full group">
                        <img src="{{ $currentLesson->blogPost->image_url }}" alt="{{ $currentLesson->blogPost->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-dark-card to-transparent opacity-90"></div>
                        <div class="absolute bottom-4 left-4 sm:bottom-6 sm:left-6">
                            @if($currentLesson->blogPost->category)
                            <span class="bg-gold-400 text-black text-[10px] font-bold px-2 py-1 rounded mb-3 inline-block uppercase tracking-wider shadow-lg">{{ $currentLesson->blogPost->category->name }}</span>
                            @endif
                            <h1 class="text-2xl sm:text-3xl font-bold text-white leading-tight font-display mb-2 drop-shadow-md">
                                {{ $currentLesson->blogPost->title }}
                            </h1>
                        </div>
                    </div>
                    @else
                    <div class="p-6 sm:p-8 pb-0">
                        <h1 class="text-2xl sm:text-3xl font-bold text-white leading-tight font-display mb-2">
                            {{ $currentLesson->blogPost->title }}
                        </h1>
                    </div>
                    @endif
                    <div class="p-6 sm:p-8 pt-6">
                        <div class="flex items-center justify-between mb-8 pb-6 border-b border-dark-border">
                            <div class="flex items-center gap-3">
                                <img src="{{ $currentLesson->blogPost->user->profile_photo_url ?? 'https://placehold.co/100/1e293b/white?text=User' }}" alt="{{ $currentLesson->blogPost->user->name ?? 'Autor' }}" class="w-10 h-10 rounded-full border-2 border-gold-400" onerror="this.src='https://placehold.co/100/1e293b/white?text=User'">
                                <div>
                                    <div class="text-white font-bold text-sm">{{ $currentLesson->blogPost->user->name ?? 'Autor' }}</div>
                                    <div class="text-gray-500 text-xs flex items-center gap-1">
                                        <span>{{ $currentLesson->blogPost->published_at ? $currentLesson->blogPost->published_at->translatedFormat('d M, Y') : 'Publicado' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <x-ui.rich-text class="max-w-none text-gray-300 font-serif">
                             {!! $currentLesson->blogPost->content !!}
                        </x-ui.rich-text>
                    </div>
                </article>
            @else
                {{-- Diseño Personalizado Lectura Limpia --}}
                <article class="bg-dark-card rounded-2xl overflow-hidden shadow-2xl border border-dark-border mb-8 p-6 sm:p-10">
                    <h1 class="text-3xl sm:text-4xl font-bold text-white leading-tight font-display mb-8 pb-6 border-b border-dark-border">
                        {{ $currentLesson->title }}
                    </h1>
                    <x-ui.rich-text class="max-w-none text-gray-300 font-serif">
                         {!! $currentLesson->content !!}
                    </x-ui.rich-text>
                </article>
            @endif
        @endif
    </div>

    {{-- Overlay gradiente para estética del player --}}
    <div class="absolute inset-0 pointer-events-none bg-gradient-to-t from-dark-bg via-transparent to-transparent z-0"></div>
</div>
