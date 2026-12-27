                @if($activeTab === 'overview')
                    <div>
                        @if($currentLesson)
                            <div>
                                <h3 class="text-xl font-bold text-white mb-3">{{ $currentLesson->title }}</h3>
                                @if($currentLesson->description)
                                    <x-ui.rich-text class="text-slate-400 leading-relaxed max-w-none">
                                        {!! $currentLesson->description !!}
                                    </x-ui.rich-text>
                                @else
                                    <p class="text-slate-500">No hay descripción disponible para esta lección.</p>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif
