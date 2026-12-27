                    <section x-show="activeTab === 'curriculum'" x-transition class="scroll-mt-32">
                        <div class="flex justify-between items-end mb-6">
                            <h3 class="text-2xl font-bold text-white">Contenido del curso</h3>
                            <span class="text-sm text-gray-400">{{ $course->modules->count() }} Secciones • {{ $course->modules->sum(fn($m) => $m->lessons->count()) }} Clases • {{ $course->duration ?? 'N/A' }}</span>
                        </div>
                        <div class="space-y-4">
                            @forelse($course->modules as $module)
                                <details class="group bg-dark-card rounded-xl border border-gray-800 overflow-hidden transition-all duration-300 open:ring-1 open:ring-gold-400/50">
                                    <summary class="flex items-center justify-between p-5 cursor-pointer bg-gray-800/50 hover:bg-gray-800 transition select-none">
                                        <div class="flex items-center gap-4">
                                            <i class="fas fa-chevron-down text-gray-400 transition-transform group-open:rotate-180"></i>
                                            <div>
                                                <h4 class="font-semibold text-white">{{ $module->title }}</h4>
                                                <span class="text-xs text-gray-400">{{ $module->lessons->count() }} clases</span>
                                            </div>
                                        </div>
                                    </summary>
                                    <div class="p-0 border-t border-gray-700 bg-gray-900/50">
                                        <ul class="text-sm">
                                            @foreach($module->lessons as $lesson)
                                                @php
                                                    $isFreeLesson = $lesson->access_level === 'free';
                                                    $lessonVideoUrl = $lesson->video_url ?? $lesson->video_embed_url;
                                                @endphp
                                                <li
                                                    class="flex items-center justify-between p-4 hover:bg-gray-800/50 transition border-b border-gray-800/50 last:border-0 {{ $isFreeLesson && $lessonVideoUrl ? 'cursor-pointer' : '' }}"
                                                    @if($isFreeLesson && $lessonVideoUrl)
                                                        @click="openPreview({ id: {{ $lesson->id }}, title: '{{ addslashes($lesson->title) }}', video_url: '{{ $lessonVideoUrl }}', duration: '{{ $lesson->duration ? gmdate('i:s', $lesson->duration) : '00:00' }}' })"
                                                    @endif
                                                >
                                                    <div class="flex items-center gap-3">
                                                        <i class="fas {{ $isFreeLesson ? 'fa-play-circle text-gold-400' : 'fa-lock text-gray-500' }}"></i>
                                                        <span class="text-gray-300 {{ $isFreeLesson && $lessonVideoUrl ? 'group-hover:text-gold-400' : '' }}">{{ $lesson->title }}</span>
                                                    </div>
                                                    <div class="flex items-center gap-4">
                                                        @if($isFreeLesson)
                                                            <span class="text-gold-400 text-xs border border-gold-400/30 px-2 py-0.5 rounded bg-gold-400/10">Vista previa</span>
                                                        @endif
                                                        <span class="text-gray-500 text-xs">{{ $lesson->duration ? gmdate('i:s', $lesson->duration) : '00:00' }}</span>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </details>
                            @empty
                                <p class="text-gray-500 text-center py-8">No hay contenido disponible aún.</p>
                            @endforelse
                        </div>
                    </section>
