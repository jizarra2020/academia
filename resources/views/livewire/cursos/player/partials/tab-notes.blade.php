                @if($activeTab === 'notes')
                    <div class="bg-dark-surface p-6 rounded-xl border border-dark-border">
                        <h4 class="text-sm uppercase tracking-wide text-slate-500 font-bold mb-4">Tus notas</h4>
                        @if($isLessonLocked)
                            <div class="text-center py-8">
                                <ion-icon wire:ignore name="lock-closed" class="text-4xl text-orange-400 mb-3"></ion-icon>
                                <p class="text-slate-500 text-sm">Las notas están bloqueadas. Desbloquea esta lección para escribir notas.</p>
                            </div>
                        @else
                            <flux:textarea
                                wire:model="lessonNote"
                                rows="6"
                                placeholder="Escribe tus notas sobre esta lección..."
                                class="w-full resize-none"
                            />
                            <div class="flex items-center justify-between mt-3">
                                <p class="text-xs text-slate-500">Tus notas son privadas y solo tú puedes verlas.</p>
                                <flux:button
                                    wire:click="saveNote"
                                    variant="primary"
                                    class="!bg-gold-400 hover:!bg-yellow-300 !text-gray-900 !border-0 font-bold"
                                >
                                    <ion-icon wire:ignore name="save-outline" class="text-lg mr-2"></ion-icon> Guardar Nota
                                </flux:button>
                            </div>
                        @endif
                    </div>
                @endif
