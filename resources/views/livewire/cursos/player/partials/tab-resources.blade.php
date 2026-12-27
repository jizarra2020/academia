                @if($activeTab === 'resources')
                    <div class="bg-dark-surface p-6 rounded-xl border border-dark-border">
                        <h4 class="text-sm uppercase tracking-wide text-slate-500 font-bold mb-4">Recursos de la lección</h4>
                        @if($isLessonLocked)
                            <div class="text-center py-8">
                                <ion-icon wire:ignore name="lock-closed" class="text-4xl text-orange-400 mb-3"></ion-icon>
                                <p class="text-slate-500 text-sm">Los recursos están bloqueados. Desbloquea esta lección para acceder.</p>
                            </div>
                        @elseif($currentLesson && $currentLesson->resources && count($currentLesson->resources) > 0)
                            <div class="space-y-3">
                                @foreach($currentLesson->resources as $resource)
                                    <a href="{{ $resource['url'] ?? '#' }}" target="_blank" class="flex items-center text-slate-400 hover:text-gold-400 transition-colors">
                                        <ion-icon wire:ignore name="document-text-outline" class="mr-3 text-lg"></ion-icon>
                                        <span class="text-sm">{{ $resource['name'] ?? 'Recurso' }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="text-slate-500 text-sm">No hay recursos disponibles para esta lección.</p>
                        @endif
                    </div>
                @endif
