        <header class="h-16 flex items-center justify-between px-4 border-b border-dark-border bg-dark-bg z-20">
            <div class="flex items-center gap-3 min-w-0">
                <a wire:navigate href="{{ route('courses.show', $course->slug) }}" class="hidden sm:flex text-slate-400 hover:text-white transition-colors" title="Volver al curso">
                    <ion-icon wire:ignore name="arrow-back-outline" class="text-2xl"></ion-icon>
                </a>
                
                <a wire:navigate href="{{ route('courses.show', $course->slug) }}" class="flex items-center gap-3 group min-w-0">
                    <div class="hidden sm:block w-10 h-10 rounded-lg overflow-hidden shrink-0 border border-slate-700 relative">
                        <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                            <ion-icon wire:ignore name="play" class="text-white text-xl"></ion-icon>
                        </div>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-sm md:text-base font-bold text-white truncate" title="{{ $course->title }}">{{ $course->title }}</h1>
                        @if($currentLesson)
                            <h2 class="text-xs text-slate-400 truncate" title="{{ $currentLesson->title }}">{{ $currentLesson->title }}</h2>
                        @endif
                    </div>
                </a>
            </div>
            
            <div class="flex items-center gap-3 flex-shrink-0">
                <button
                    wire:click="goToPreviousLesson"
                    class="text-slate-400 hover:text-white p-1.5 hover:bg-slate-800 rounded-md transition-colors"
                    title="Lección anterior"
                >
                    <ion-icon wire:ignore name="chevron-back-outline" class="text-xl"></ion-icon>
                </button>
                <button
                    wire:click="goToNextLesson"
                    class="text-slate-400 hover:text-white p-1.5 hover:bg-slate-800 rounded-md transition-colors"
                    title="Siguiente lección"
                >
                    <ion-icon wire:ignore name="chevron-forward-outline" class="text-xl"></ion-icon>
                </button>

                @if($currentLesson && !$isLessonLocked && !in_array($currentLesson->id, $completedLessons))
                    <button
                        wire:click="markAsComplete({{ $currentLesson->id }})"
                        class="hidden md:inline-flex items-center gap-2 rounded-full bg-gold-400 px-3 py-2 text-sm font-bold text-slate-950 transition-colors hover:bg-yellow-300"
                        title="Marcar lección como completada"
                    >
                        <ion-icon wire:ignore name="checkmark-circle-outline" class="text-lg"></ion-icon>
                        <span class="hidden sm:inline">Marcar completada</span>
                    </button>
                @endif
                
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-2">
                            <img src="{{ Auth::user()->profile_photo_url }}" class="w-8 h-8 rounded-full border-2 border-slate-700" alt="Avatar de {{ Auth::user()->name }}">
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-slate-800 border border-slate-700 rounded-lg shadow-xl z-50" x-cloak>
                            <a href="{{ route('courses.show', $course->slug) }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-700 hover:text-white rounded-t-lg">Volver al curso</a>
                            <a href="{{ route('courses.index') }}" class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-700 hover:text-white">Todos los cursos</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-slate-700 rounded-b-lg">Cerrar Sesión</button>
                            </form>
                        </div>
                    </div>
                @endauth
                
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-slate-400 hover:text-white transition-colors ml-1 p-1.5 hover:bg-slate-800 rounded-md">
                    <ion-icon wire:ignore name="menu-outline" class="text-3xl"></ion-icon>
                </button>
            </div>
        </header>
