    <aside
        x-data="{ sidebarTab: 'comments' }"
        class="sidebar-transition fixed inset-y-0 right-0 z-50 w-96 bg-dark-surface border-l border-dark-border flex flex-col shadow-2xl lg:shadow-none lg:relative"
        :class="sidebarOpen ? 'translate-x-0' : 'translate-x-full lg:w-0 lg:overflow-hidden'"
    >

        <div class="p-4 border-b border-dark-border flex items-center justify-end shrink-0 lg:hidden">
            <button wire:ignore @click="sidebarOpen = false" class="text-slate-400 hover:text-white">
                <ion-icon wire:ignore name="close-outline" class="text-2xl"></ion-icon>
            </button>
        </div>

        <div class="flex border-b border-dark-border shrink-0">
            <button @click="sidebarTab = 'comments'" :class="sidebarTab === 'comments' ? 'text-gold-400 border-b-2 border-gold-400 bg-gold-400/5' : 'text-slate-400 hover:text-white hover:bg-slate-800/50'" class="flex-1 py-3 text-sm font-bold transition-all">
                Comentarios
            </button>
            <button @click="sidebarTab = 'classes'" :class="sidebarTab === 'classes' ? 'text-gold-400 border-b-2 border-gold-400 bg-gold-400/5' : 'text-slate-400 hover:text-white hover:bg-slate-800/50'" class="flex-1 py-3 text-sm font-bold transition-all">
                Ver Clases
            </button>
        </div>

        
        <div x-show="sidebarTab === 'classes'" class="flex-1 flex flex-col overflow-hidden">
            <div class="p-4 pb-2 shrink-0">
                <h1 class="text-base font-bold text-white leading-tight mb-3 line-clamp-2">{{ $course->title }}</h1>
                <div class="flex justify-between text-xs font-semibold mb-2 text-gold-400">
                    <span>{{ $progress }}% Completado</span>
                    <span>{{ $this->completedCount }}/{{ $this->totalLessons }} Lecciones</span>
                </div>
                <div class="w-full bg-slate-700 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-gold-400 h-1.5 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-3 space-y-3">
                @foreach($this->modules as $moduleIndex => $module)
                    <div wire:key="module-{{ $module->id }}" x-data="{ open: {{ $currentLesson && $module->lessons->contains('id', $currentLesson->id) ? 'true' : 'false' }} }">
                        <button
                            @click="open = !open"
                            class="flex items-center justify-between w-full p-3 bg-slate-700/50 rounded-lg hover:bg-slate-700 transition-colors text-left group"
                        >
                            <div class="flex-1 min-w-0">
                                <span class="text-[10px] uppercase tracking-wider text-slate-500 font-bold block">Sección {{ $moduleIndex + 1 }}</span>
                                <span class="font-medium text-white text-sm truncate block">{{ $module->title }}</span>
                            </div>

                            <ion-icon
                                wire:ignore
                                name="chevron-down-outline"
                                class="text-slate-400 transition-transform duration-300 flex-shrink-0 ml-2"
                                :class="open ? 'rotate-180' : ''"
                            ></ion-icon>
                        </button>
                        <div x-show="open" x-collapse class="mt-1 space-y-0.5 pl-1">
                            @foreach($module->lessons as $lesson)
                                <button
                                    wire:key="lesson-{{ $lesson->id }}"
                                    wire:click="selectLesson({{ $lesson->id }})"
                                    class="w-full flex items-center p-2.5 rounded-md hover:bg-slate-700/50 transition-colors cursor-pointer group text-left {{ $currentLesson && $currentLesson->id === $lesson->id ? 'active-lesson' : '' }}"
                                >
                                    @php
                                        $lessonAccessible = $this->canAccessLesson($lesson);
                                    @endphp
                                    @if(in_array($lesson->id, $completedLessons))
                                        <ion-icon wire:ignore name="checkmark-circle" class="text-lg mr-2.5 text-green-500 flex-shrink-0"></ion-icon>
                                    @elseif(!$lessonAccessible)
                                        <ion-icon wire:ignore name="lock-closed" class="text-lg mr-2.5 text-orange-400 flex-shrink-0"></ion-icon>
                                    @elseif($currentLesson && $currentLesson->id === $lesson->id)
                                        <ion-icon wire:ignore name="play-circle" class="text-lg mr-2.5 text-gold-400 flex-shrink-0"></ion-icon>
                                    @else
                                        <ion-icon wire:ignore name="play-circle-outline" class="text-lg mr-2.5 text-slate-500 group-hover:text-gold-400 transition-colors flex-shrink-0"></ion-icon>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium truncate {{ $currentLesson && $currentLesson->id === $lesson->id ? 'text-gold-400' : ($lessonAccessible ? 'text-slate-300 group-hover:text-white' : 'text-slate-400') }} transition-colors">{{ $lesson->title }}</p>
                                        <span class="text-xs text-slate-500">{{ $lesson->duration ? gmdate('i:s', $lesson->duration) : '00:00' }}</span>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            @if($course->community_link)
            <div class="p-3 border-t border-dark-border shrink-0">
                <a href="{{ $course->community_link }}" target="_blank" wire:ignore class="w-full flex items-center justify-center gap-2 bg-slate-700 hover:bg-slate-600 text-white py-2 rounded-lg transition-colors text-sm font-medium">
                    <ion-icon wire:ignore name="chatbubble-ellipses-outline"></ion-icon>
                    <span>Soporte</span>
                </a>
            </div>
            @endif
        </div>

        
        <div x-show="sidebarTab === 'comments'" x-cloak class="flex-1 flex flex-col overflow-hidden bg-dark-bg">
            @if($currentLesson)
                <livewire:cursos.player.lesson-comments 
                    :lesson="$currentLesson" 
                    :key="'lesson-comments-'.$currentLesson->id" 
                />
            @else
                <div class="flex-1 flex items-center justify-center text-slate-500 text-sm">
                    Selecciona una lección para ver los comentarios.
                </div>
            @endif
        </div>

    </aside>
