<div class="mx-auto max-w-5xl space-y-8 animate-fade-in">
    <div class="rounded-xl border border-dark-border bg-dark-card p-6 md:p-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold text-white">
                    <ion-icon wire:ignore name="megaphone-outline" class="text-gold-400"></ion-icon>
                    Anuncios del curso
                </h2>
                <p class="mt-2 max-w-3xl text-sm text-gray-400">
                    Comunica actualizaciones importantes a tus estudiantes. Puedes enviar mensajes a todos los inscritos o a alguien en específico, con la opción de notificarlos por correo.
                </p>
            </div>
            <button
                type="button"
                wire:click="openModal"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-gold-400 px-5 py-3 text-sm font-bold text-black transition-all hover:bg-gold-500"
            >
                <ion-icon wire:ignore name="add-outline"></ion-icon>
                Crear anuncio
            </button>
        </div>
    </div>

    <div class="rounded-xl border border-dark-border bg-dark-card p-6 md:p-8">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-white">Historial de anuncios</h3>
                <p class="mt-1 text-sm text-gray-400">Todos los anuncios publicados en este curso</p>
            </div>
            <span class="rounded-full border border-dark-border px-3 py-1 text-xs font-bold text-gray-300">{{ $announcements->count() }} anuncio(s)</span>
        </div>

        @if($announcements->isEmpty())
        <div class="mt-6 rounded-xl border border-dashed border-dark-border bg-dark-bg/60 p-8 text-center">
            <ion-icon wire:ignore name="megaphone-outline" class="text-4xl text-gray-600"></ion-icon>
            <p class="mt-3 text-sm text-gray-400">Aún no has creado ningún anuncio.</p>
        </div>
        @else
        <div class="mt-6 space-y-4">
            @foreach($announcements as $announcement)
            <div class="rounded-xl border border-dark-border bg-dark-bg/70 p-5 group" wire:key="announcement-{{ $announcement->id }}">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex items-center gap-3">
                            <h4 class="text-base font-bold text-white">{{ $announcement->title }}</h4>
                            @if($announcement->notify_students)
                                <span class="rounded-full border border-blue-500/20 bg-blue-500/10 px-2 py-0.5 text-[10px] font-bold text-blue-200">Notificado por correo</span>
                            @endif
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Publicado el {{ $announcement->created_at->format('d/m/Y H:i') }} por {{ $announcement->user->name }}</p>
                        <div class="mt-4 prose prose-sm prose-invert max-w-none text-gray-300">
                            {!! $announcement->content !!}
                        </div>
                    </div>
                    <button type="button" wire:click="deleteAnnouncement({{ $announcement->id }})" wire:confirm="¿Estás seguro de eliminar este anuncio?" class="shrink-0 text-gray-500 hover:text-red-400 transition-colors">
                        <ion-icon wire:ignore name="trash-outline" class="text-lg"></ion-icon>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" wire:click="closeModal"></div>
        <div class="relative w-full max-w-3xl max-h-[90vh] overflow-hidden rounded-2xl border border-dark-border bg-dark-card shadow-2xl flex flex-col animate-fade-in-up">
            <form wire:submit="createAnnouncement" class="flex flex-col flex-1 overflow-hidden">
            <div class="flex items-center justify-between border-b border-dark-border px-6 py-4 shrink-0">
                <div>
                    <h3 class="text-lg font-bold text-white">Crear nuevo anuncio</h3>
                    <p class="mt-1 text-sm text-gray-400">Envía mensajes importantes a tus estudiantes</p>
                </div>
                <button type="button" wire:click="closeModal" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-dark-border text-gray-400 transition-colors hover:text-white">
                    <ion-icon wire:ignore name="close-outline" class="text-xl"></ion-icon>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-5 space-y-6">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-400">Título del anuncio *</label>
                    <input type="text" wire:model="title" class="w-full rounded-lg border border-dark-border bg-dark-input py-3 px-4 text-white transition-colors focus:border-gold-400 focus:outline-none" placeholder="Ej: Nueva lección agregada" maxlength="255">
                    @error('title') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                </div>

                <div wire:ignore x-data="richEditor('', 'content')">
                    <label class="mb-2 block text-sm font-medium text-gray-400">Mensaje *</label>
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
                        <div x-ref="editor" @input="update" class="rich-editor-content min-h-[180px] w-full overflow-y-auto bg-transparent p-4 text-white focus:outline-none" contenteditable="true"></div>
                    </div>
                    @error('content') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-400">¿A quién enviar el correo de notificación?</label>
                    <p class="mb-3 text-xs text-gray-500">El anuncio será visible públicamente en la página del curso. Esta opción solo controla a quién se envía el email de notificación.</p>
                    <div class="space-y-3">
                        <label class="flex items-center gap-3 cursor-pointer rounded-lg border border-dark-border bg-dark-bg/70 p-4 transition-colors hover:border-gold-400/40">
                            <input type="radio" wire:model.live="recipientType" value="all" class="h-4 w-4 border-gray-600 bg-dark-input text-gold-400 focus:ring-gold-400 focus:ring-offset-dark-bg">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-white">Todos los estudiantes inscritos</p>
                                <p class="text-xs text-gray-500">Enviar email de notificación a los {{ $enrolledStudents->count() }} estudiantes del curso</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer rounded-lg border border-dark-border bg-dark-bg/70 p-4 transition-colors hover:border-gold-400/40">
                            <input type="radio" wire:model.live="recipientType" value="specific" class="h-4 w-4 border-gray-600 bg-dark-input text-gold-400 focus:ring-gold-400 focus:ring-offset-dark-bg">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-white">Estudiante específico</p>
                                <p class="text-xs text-gray-500">Enviar email solo a un estudiante en particular</p>
                            </div>
                        </label>
                    </div>
                </div>

                @if($recipientType === 'specific')
                <div class="animate-fade-in">
                    <label class="mb-2 block text-sm font-medium text-gray-400">Seleccionar estudiante</label>
                    <select wire:model="recipientId" class="w-full rounded-lg border border-dark-border bg-dark-input py-3 px-4 text-white transition-colors focus:border-gold-400 focus:outline-none">
                        <option value="">Selecciona un estudiante...</option>
                        @foreach($enrolledStudents as $student)
                            <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->email }})</option>
                        @endforeach
                    </select>
                    @error('recipientId') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                </div>
                @endif

                <div class="rounded-xl border border-dark-border bg-dark-bg/70 p-4">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <label class="font-semibold text-white cursor-pointer" for="announcement-notify">Notificar por correo electrónico</label>
                            <p class="mt-1 text-xs text-gray-500">Los estudiantes recibirán un email con el contenido del anuncio</p>
                        </div>
                        <label class="relative inline-flex cursor-pointer items-center">
                            <input type="checkbox" id="announcement-notify" wire:model="notifyStudents" class="peer sr-only">
                            <div class="h-6 w-11 rounded-full bg-gray-700 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:bg-gold-400 peer-checked:after:translate-x-full peer-checked:after:border-white"></div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-3 border-t border-dark-border px-6 py-4 sm:flex-row sm:items-center sm:justify-between shrink-0">
                <p class="text-xs text-gray-500">Los anuncios son visibles públicamente en la página del curso. Todos pueden verlos.</p>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <button type="button" wire:click="closeModal" class="inline-flex items-center justify-center gap-2 rounded-lg border border-dark-border px-5 py-3 text-sm font-bold text-gray-300 transition-colors hover:text-white">
                        Cancelar
                    </button>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-gold-400 px-5 py-3 text-sm font-bold text-black transition-all hover:bg-gold-500">
                        <span wire:loading.remove wire:target="createAnnouncement" class="flex items-center gap-2"><ion-icon wire:ignore name="paper-plane-outline"></ion-icon> Publicar anuncio</span>
                        <span wire:loading wire:target="createAnnouncement" class="flex items-center gap-2"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon> Procesando...</span>
                    </button>
                </div>
            </div>
            </form>
        </div>
    </div>
    @endif
</div>
