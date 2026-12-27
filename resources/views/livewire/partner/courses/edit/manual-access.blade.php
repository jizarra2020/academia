<div class="mx-auto max-w-5xl space-y-8 animate-fade-in">
    <div class="rounded-xl border border-dark-border bg-dark-card p-6 md:p-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold text-white">
                    <ion-icon wire:ignore name="people-outline" class="text-gold-400"></ion-icon>
                    Estudiantes inscritos
                </h2>
                <p class="mt-2 max-w-3xl text-sm text-gray-400">
                    Aquí puedes ver a todos los usuarios inscritos en este curso, identificar si ingresaron por compra o por inscripción manual y añadir nuevos estudiantes desde un modal seguro.
                </p>
            </div>
            <div class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center">
                <div class="rounded-xl border border-gold-400/20 bg-gold-400/5 px-4 py-3 text-xs text-gold-300">
                    Solo puedes añadir manualmente afiliados vinculados a tu cuenta.
                </div>
                <button
                    type="button"
                    wire:click="openModal"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-gold-400 px-5 py-3 text-sm font-bold text-black transition-all hover:bg-gold-500"
                >
                    <ion-icon wire:ignore name="person-add-outline"></ion-icon>
                    Agregar estudiante
                </button>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-dark-border bg-dark-card p-6 md:p-8">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-bold text-white">Usuarios inscritos en el curso</h3>
                <p class="mt-1 text-sm text-gray-400">La lista incluye accesos manuales, compras directas, paquetes e inscripciones gratuitas.</p>
            </div>
            <span class="rounded-full border border-dark-border px-3 py-1 text-xs font-bold text-gray-300">{{ $enrollmentRows->count() }} inscrito(s)</span>
        </div>

        @if($enrollmentRows->isEmpty())
        <div class="mt-6 rounded-xl border border-dashed border-dark-border bg-dark-bg/60 p-8 text-center">
            <ion-icon wire:ignore name="school-outline" class="text-4xl text-gray-600"></ion-icon>
            <p class="mt-3 text-sm text-gray-400">Aún no hay estudiantes inscritos en este curso.</p>
        </div>
        @else
        <div class="mt-6 space-y-3">
            @foreach($enrollmentRows as $enrollmentRow)
                @php
                    $originClasses = match ($enrollmentRow['origin_key']) {
                        'manual' => 'border-amber-500/20 bg-amber-500/10 text-amber-200',
                        'purchase' => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-200',
                        'package' => 'border-sky-500/20 bg-sky-500/10 text-sky-200',
                        'free' => 'border-violet-500/20 bg-violet-500/10 text-violet-200',
                        default => 'border-dark-border bg-dark-card text-gray-300',
                    };
                @endphp
                <div class="flex flex-col gap-4 rounded-xl border border-dark-border bg-dark-bg/70 p-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="truncate font-semibold text-white">{{ $enrollmentRow['name'] }}</p>
                            <span class="rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $originClasses }}">{{ $enrollmentRow['origin'] }}</span>
                            <span class="rounded-full border border-dark-border px-2.5 py-1 text-[11px] font-bold text-gray-300">{{ $enrollmentRow['status'] }}</span>
                        </div>
                        <p class="mt-2 text-sm text-gray-400">{{ $enrollmentRow['email'] }}</p>
                        <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-500">
                            <span>Inscrito: {{ $enrollmentRow['enrolled_at_label'] }}</span>
                            @if($enrollmentRow['sponsor_name'])
                                <span>Patrocinador: {{ $enrollmentRow['sponsor_name'] }}</span>
                            @endif
                            @if($enrollmentRow['origin_key'] === 'manual' && $enrollmentRow['manual_granted_at_label'])
                                <span>Alta manual: {{ $enrollmentRow['manual_granted_at_label'] }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('courses.show', $course->slug) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg border border-dark-border px-3 py-2 text-xs font-bold text-gray-300 transition-colors hover:border-gold-400 hover:text-white">
                            <ion-icon wire:ignore name="open-outline"></ion-icon>
                            Ver landing
                        </a>
                        @if($enrollmentRow['can_revoke'])
                            <button
                                type="button"
                                wire:click="revokeAccess({{ $enrollmentRow['id'] }})"
                                wire:confirm="¿Revocar el acceso manual de {{ $enrollmentRow['name'] }}? Esta acción no afectará compras ni inscripciones legítimas."
                                class="inline-flex items-center gap-2 rounded-lg border border-red-500/20 bg-red-500/10 px-3 py-2 text-xs font-bold text-red-300 transition-colors hover:bg-red-500/20"
                            >
                                <ion-icon wire:ignore name="trash-outline"></ion-icon>
                                Revocar manual
                            </button>
                        @else
                            <span class="inline-flex items-center gap-2 rounded-lg border border-dark-border bg-dark-card px-3 py-2 text-xs font-bold text-gray-400">
                                <ion-icon wire:ignore name="lock-closed-outline"></ion-icon>
                                Protegido por origen
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        @endif
    </div>

    
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" wire:click="closeModal"></div>
        <div class="relative w-full max-w-4xl max-h-[90vh] overflow-hidden rounded-2xl border border-dark-border bg-dark-card shadow-2xl flex flex-col animate-fade-in-up">
            
            <div class="flex items-center justify-between border-b border-dark-border px-6 py-4 shrink-0">
                <div>
                    <h3 class="text-lg font-bold text-white">Agregar estudiante manualmente</h3>
                    <p class="mt-1 text-sm text-gray-400">Solo podrás seleccionar afiliados de tu propia red. Si ya están inscritos, aparecerán bloqueados.</p>
                </div>
                <button type="button" wire:click="closeModal" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-dark-border text-gray-400 transition-colors hover:text-white">
                    <ion-icon wire:ignore name="close-outline" class="text-xl"></ion-icon>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-5">
                <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1.2fr)_minmax(0,0.8fr)]">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-400">Buscar afiliados de tu red</label>
                            <div class="relative">
                                <ion-icon wire:ignore name="search-outline" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-lg text-gray-500"></ion-icon>
                                <input type="text" wire:model.live.debounce.300ms="search" class="w-full rounded-lg border border-dark-border bg-dark-input py-3 pl-12 pr-4 text-white transition-colors focus:border-gold-400 focus:outline-none" placeholder="Ej: alumno@correo.com" autocomplete="off" spellcheck="false">
                            </div>
                            <p class="mt-2 text-xs text-gray-500">La búsqueda es dinámica y solo devuelve usuarios afiliados a tu cuenta.</p>
                        </div>

                        @if(strlen($search) >= 2)
                        <div class="rounded-xl border border-dark-border bg-dark-bg/80 p-2 space-y-1">
                            @forelse($searchResults as $user)
                                @php
                                    $isSelected = collect($selectedUsers)->contains('id', $user['id']);
                                    $disabled = $user['already_has_access'] || $isSelected;
                                @endphp
                                <button type="button" 
                                    wire:click="selectUser({{ $user['id'] }}, '{{ addslashes($user['name']) }}', '{{ addslashes($user['email']) }}', {{ $user['already_has_access'] ? 'true' : 'false' }})" 
                                    class="flex w-full items-center justify-between gap-3 rounded-lg px-3 py-3 text-left transition-colors {{ $disabled ? 'cursor-not-allowed opacity-70' : 'hover:bg-dark-card' }}" 
                                    @if($disabled) disabled @endif
                                >
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-white">{{ $user['name'] }}</p>
                                        <p class="truncate text-xs text-gray-400">{{ $user['email'] }}</p>
                                    </div>
                                    <div class="shrink-0">
                                        @if($user['already_has_access'])
                                            <span class="rounded-full border border-blue-500/20 bg-blue-500/10 px-2.5 py-1 text-[11px] font-bold text-blue-200">{{ $user['access_origin_label'] ?? 'Ya inscrito' }}</span>
                                        @elseif($isSelected)
                                            <span class="rounded-full border border-gold-400/20 bg-gold-400/10 px-2.5 py-1 text-[11px] font-bold text-gold-300">Seleccionado</span>
                                        @else
                                            <span class="text-xs font-bold text-gold-300">Agregar</span>
                                        @endif
                                    </div>
                                </button>
                            @empty
                                <div class="rounded-lg px-3 py-4 text-sm text-gray-500">No se encontraron afiliados con ese criterio.</div>
                            @endforelse
                        </div>
                        @endif
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-xl border border-dark-border bg-dark-bg/70 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <h4 class="text-sm font-bold text-white">Estudiantes seleccionados</h4>
                                    <p class="mt-1 text-xs text-gray-500">Puedes inscribir varios estudiantes en una sola acción.</p>
                                </div>
                                <span class="rounded-full border border-dark-border px-2.5 py-1 text-xs font-bold text-gray-300">{{ count($selectedUsers) }}</span>
                            </div>
                            <div class="mt-4 flex min-h-24 flex-wrap gap-2 rounded-lg border border-dashed border-dark-border bg-dark-card p-3">
                                @forelse($selectedUsers as $index => $u)
                                    <div class="inline-flex items-center gap-2 rounded-full border border-gold-400/20 bg-gold-400/10 px-3 py-2 text-sm text-white">
                                        <span class="max-w-44 truncate">{{ $u['name'] }}</span>
                                        <span class="text-xs text-gray-400">{{ $u['email'] }}</span>
                                        <button type="button" wire:click="removeUser({{ $index }})" class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-dark-card text-gray-300 transition-colors hover:text-red-300">
                                            <ion-icon wire:ignore name="close-outline"></ion-icon>
                                        </button>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-500">Todavía no has seleccionado estudiantes.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="rounded-xl border border-dark-border bg-dark-bg/70 p-4">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <label class="font-semibold text-white cursor-pointer" for="send-notification">Notificar por correo</label>
                                    <p class="mt-1 text-xs text-gray-500">Si dejas el asunto y el mensaje vacíos, se enviará el correo predeterminado.</p>
                                </div>
                                <label class="relative inline-flex cursor-pointer items-center">
                                    <input type="checkbox" id="send-notification" wire:model.live="sendNotification" class="peer sr-only">
                                    <div class="h-6 w-11 rounded-full bg-gray-700 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:bg-gold-400 peer-checked:after:translate-x-full peer-checked:after:border-white"></div>
                                </label>
                            </div>

                            @if($sendNotification)
                            <div class="mt-4 grid grid-cols-1 gap-4 animate-fade-in">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-gray-400">Asunto personalizado</label>
                                    <input type="text" wire:model="emailSubject" class="w-full rounded-lg border border-dark-border bg-dark-input px-4 py-3 text-white transition-colors focus:border-gold-400 focus:outline-none" placeholder="Déjalo vacío para usar el asunto predeterminado">
                                </div>
                                <div wire:ignore x-data="richEditor('', 'emailMessage')">
                                    <label class="mb-2 block text-sm font-medium text-gray-400">Mensaje personalizado</label>
                                    <div class="overflow-hidden rounded-lg border border-dark-border bg-dark-input">
                                        <div class="flex flex-wrap gap-1 border-b border-dark-border bg-dark-hover/30 p-2 text-sm text-gray-400">
                                            <button type="button" @click="format('bold')" class="rounded p-1.5 transition-colors hover:bg-dark-hover hover:text-white" title="Negrita"><span class="text-lg font-bold">B</span></button>
                                            <button type="button" @click="format('italic')" class="rounded p-1.5 transition-colors hover:bg-dark-hover hover:text-white" title="Itálica"><ion-icon wire:ignore name="text"></ion-icon></button>
                                            <div class="my-auto h-5 w-px bg-dark-border"></div>
                                            <button type="button" @click="format('formatBlock', 'h2')" class="rounded p-1.5 font-bold transition-colors hover:bg-dark-hover hover:text-white" title="Título">H2</button>
                                            <button type="button" @click="format('insertUnorderedList')" class="rounded p-1.5 transition-colors hover:bg-dark-hover hover:text-white" title="Lista"><ion-icon wire:ignore name="list"></ion-icon></button>
                                            <button type="button" @click="format('insertOrderedList')" class="rounded p-1.5 transition-colors hover:bg-dark-hover hover:text-white" title="Lista numerada"><ion-icon wire:ignore name="list-circle"></ion-icon></button>
                                            <div class="my-auto h-5 w-px bg-dark-border"></div>
                                            <button type="button" @click="addLink()" class="rounded p-1.5 transition-colors hover:bg-dark-hover hover:text-white" title="Insertar link"><ion-icon wire:ignore name="link"></ion-icon></button>
                                            <button type="button" @click="format('undo')" class="rounded p-1.5 transition-colors hover:bg-dark-hover hover:text-white" title="Deshacer"><ion-icon wire:ignore name="arrow-undo"></ion-icon></button>
                                        </div>
                                        <div x-ref="editor" @input="update" class="rich-editor-content min-h-[180px] max-h-[300px] w-full overflow-y-auto bg-transparent p-4 text-white focus:outline-none" contenteditable="true" data-placeholder="Hola, {nombre_usuario}. Puedes usar {nombre_usuario}, {nombre_instructor} y {nombre_curso}."></div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-3 border-t border-dark-border px-6 py-4 sm:flex-row sm:items-center sm:justify-between shrink-0">
                <p class="text-xs text-gray-500">Las altas manuales quedarán marcadas por su origen y solo esas podrán revocarse desde esta pestaña.</p>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <button type="button" wire:click="closeModal" class="inline-flex items-center justify-center gap-2 rounded-lg border border-dark-border px-5 py-3 text-sm font-bold text-gray-300 transition-colors hover:text-white">
                        Cancelar
                    </button>
                    <button type="button" wire:click="grantAccess" class="inline-flex items-center justify-center gap-2 rounded-lg bg-gold-400 px-5 py-3 text-sm font-bold text-black transition-all hover:bg-gold-500 disabled:cursor-not-allowed disabled:opacity-60" @if(empty($selectedUsers)) disabled @endif>
                        <span wire:loading.remove wire:target="grantAccess" class="flex items-center gap-2"><ion-icon wire:ignore name="person-add-outline"></ion-icon> Inscribir manualmente</span>
                        <span wire:loading wire:target="grantAccess" class="flex items-center gap-2"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon> Procesando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
