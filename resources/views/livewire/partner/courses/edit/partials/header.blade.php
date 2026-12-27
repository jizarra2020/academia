    <header class="h-16 bg-dark-bg border-b border-dark-border flex items-center justify-between px-6 z-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('partner.courses.index') }}" class="md:hidden text-gray-400"><ion-icon name="arrow-back"></ion-icon></a>
            <div>
                <h1 class="text-lg font-bold text-white flex items-center gap-2">
                    {{ $title }}
                    <span class="px-2 py-0.5 rounded text-[10px] {{ $statusBadge['bg'] }}/20 {{ str_replace('text-', 'text-', $statusBadge['text_color']) }} font-bold border {{ $statusBadge['bg'] }}/30 uppercase">{{ $statusBadge['text'] }}</span>
                </h1>
                <p class="text-xs text-gray-500">Último guardado: {{ $course->updated_at->diffForHumans() }}</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a id="course-preview-link" href="{{ route('courses.show', $slug) }}" target="_blank" class="px-4 py-2 text-xs font-bold text-gray-400 hover:text-white bg-dark-card border border-dark-border rounded-lg transition-colors hidden sm:block">Previsualizar</a>

            <button wire:click="save" wire:loading.attr="disabled" class="px-5 py-2 text-xs font-bold text-black bg-gold-400 hover:bg-gold-500 rounded-lg shadow-lg shadow-gold-400/20 transition-all flex items-center gap-2">
                <ion-icon wire:loading.remove wire:target="save" name="save"></ion-icon>
                <ion-icon wire:loading wire:target="save" name="sync" class="animate-spin"></ion-icon>
                <span wire:loading.remove wire:target="save">Guardar Cambios</span>
                <span wire:loading wire:target="save">Guardando...</span>
            </button>

            <div class="relative" id="status-dropdown">
                <button @click.stop="statusDropdownOpen = !statusDropdownOpen" type="button" class="px-4 py-2 text-xs font-bold bg-dark-card border border-dark-border text-gray-400 hover:text-white rounded-lg transition-colors flex items-center gap-2">
                    <ion-icon name="rocket"></ion-icon>
                    <span class="hidden sm:inline">Estado</span>
                    <ion-icon name="chevron-down" class="text-xs"></ion-icon>
                </button>
                <div id="status-dropdown-menu" x-show="statusDropdownOpen" @click.outside="statusDropdownOpen = false" x-cloak class="absolute right-0 mt-2 w-56 bg-dark-card border border-dark-border rounded-xl shadow-2xl overflow-hidden z-50">
                    @if($status === 'published')
                        <div class="p-3 border-b border-dark-border">
                            <span class="text-green-400 text-xs font-bold flex items-center gap-2">
                                <ion-icon name="checkmark-circle"></ion-icon> Curso Publicado
                            </span>
                        </div>
                        <button type="button" wire:click="save('draft')" class="w-full text-left px-4 py-3 text-sm text-gray-300 hover:bg-dark-hover transition-colors flex items-center gap-3">
                            <ion-icon name="document-outline" class="text-gray-400"></ion-icon>
                            Convertir a Borrador
                        </button>
                        <button type="button" wire:click="save('closed')" onclick="return confirm('¿Cerrar este curso? Dejará de ser público.') || event.stopImmediatePropagation()" class="w-full text-left px-4 py-3 text-sm text-red-400 hover:bg-red-500/10 transition-colors flex items-center gap-3 border-t border-dark-border">
                            <ion-icon name="lock-closed-outline" class="text-red-400"></ion-icon>
                            <div>
                                <span class="font-bold">Cerrar el Curso</span>
                                <p class="text-xs text-gray-500">Solo conservarán acceso los inscritos</p>
                            </div>
                        </button>
                    @elseif($status === 'pending')
                        <div class="p-3 border-b border-dark-border">
                            <span class="text-yellow-400 text-xs font-bold flex items-center gap-2">
                                <ion-icon name="time"></ion-icon> En Revisión
                            </span>
                        </div>
                        <button type="button" wire:click="save('draft')" class="w-full text-left px-4 py-3 text-sm text-gray-300 hover:bg-dark-hover transition-colors flex items-center gap-3">
                            <ion-icon name="document-outline" class="text-gray-400"></ion-icon>
                            Cancelar y Guardar como Borrador
                        </button>
                    @else
                        @if($status === 'closed')
                            <div class="p-3 border-b border-dark-border">
                                <span class="text-gray-300 text-xs font-bold flex items-center gap-2">
                                    <ion-icon name="lock-closed-outline"></ion-icon> Curso Cerrado
                                </span>
                            </div>
                        @endif

                        @if($user->auto_publish)
                            <button type="button" wire:click="save('publish_now')" onclick="return confirm('¿Publicar este curso ahora?') || event.stopImmediatePropagation()" class="w-full text-left px-4 py-3 text-sm text-green-400 hover:bg-green-500/10 transition-colors flex items-center gap-3 border-b border-dark-border">
                                <ion-icon name="rocket" class="text-lg"></ion-icon>
                                <div>
                                    <span class="font-bold">Publicar Ahora</span>
                                    <p class="text-xs text-gray-500">Tu curso estará visible inmediatamente</p>
                                </div>
                            </button>
                        @else
                            <button type="button" wire:click="save('submit_for_review')" onclick="return confirm('¿Enviar este curso a revisión?') || event.stopImmediatePropagation()" class="w-full text-left px-4 py-3 text-sm text-gold-400 hover:bg-gold-400/10 transition-colors flex items-center gap-3 border-b border-dark-border">
                                <ion-icon name="send" class="text-lg"></ion-icon>
                                <div>
                                    <span class="font-bold">Enviar a Revisión</span>
                                    <p class="text-xs text-gray-500">Un admin revisará tu curso</p>
                                </div>
                            </button>
                        @endif
                        <button type="button" wire:click="save('save_draft')" class="w-full text-left px-4 py-3 text-sm text-gray-300 hover:bg-dark-hover transition-colors flex items-center gap-3">
                            <ion-icon name="document-outline" class="text-gray-400"></ion-icon>
                            Guardar como Borrador
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </header>
