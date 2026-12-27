<div class="mx-auto max-w-5xl space-y-8 animate-fade-in">
    <div class="rounded-xl border border-dark-border bg-dark-card p-6 md:p-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h2 class="flex items-center gap-2 text-xl font-bold text-white">
                    <ion-icon wire:ignore name="mail-outline" class="text-gold-400"></ion-icon>
                    Marketing por Email
                </h2>
                <p class="mt-2 max-w-3xl text-sm text-gray-400">
                    Envía campañas de email directamente a tus estudiantes inscritos. Estas campañas son privadas y no se publican como anuncios.
                </p>
            </div>
            <button
                type="button"
                wire:click="openModal"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-gold-400 px-5 py-3 text-sm font-bold text-black transition-all hover:bg-gold-500"
            >
                <ion-icon wire:ignore name="send-outline"></ion-icon>
                Enviar campaña
            </button>
        </div>
    </div>

    <div class="rounded-xl border border-dark-border bg-dark-card p-6 md:p-8">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-white">Historial de campañas</h3>
                <p class="mt-1 text-sm text-gray-400">Registro de todas las campañas de email enviadas</p>
            </div>
            <span class="rounded-full border border-dark-border px-3 py-1 text-xs font-bold text-gray-300">{{ $campaigns->count() }} campaña(s)</span>
        </div>

        @if($campaigns->isEmpty())
        <div class="mt-6 rounded-xl border border-dashed border-dark-border bg-dark-bg/60 p-8 text-center">
            <ion-icon wire:ignore name="mail-outline" class="text-4xl text-gray-600"></ion-icon>
            <p class="mt-3 text-sm text-gray-400">Aún no has enviado ninguna campaña de email.</p>
        </div>
        @else
        <div class="mt-6 space-y-4">
            @foreach($campaigns as $campaign)
            <div class="rounded-xl border border-dark-border bg-dark-bg/70 p-5 group" wire:key="campaign-{{ $campaign->id }}">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex items-center gap-3">
                            <h4 class="text-base font-bold text-white">{{ $campaign->subject }}</h4>
                            <span class="rounded-full border border-gold-400/20 bg-gold-400/10 px-2 py-0.5 text-[10px] font-bold text-gold-300">{{ $campaign->recipients_count }} destinatario(s)</span>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Enviada el {{ $campaign->created_at->format('d/m/Y H:i') }} por {{ $campaign->user->name }}</p>
                        <div class="mt-4 prose prose-sm prose-invert max-w-none text-gray-300 bg-dark-card p-4 rounded-lg border border-dark-border">
                            {!! $campaign->content !!}
                        </div>
                    </div>
                    <button type="button" wire:click="deleteCampaign({{ $campaign->id }})" wire:confirm="¿Eliminar este registro de campaña?" class="shrink-0 text-gray-500 hover:text-red-400 transition-colors">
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
            <form wire:submit="sendCampaign" class="flex flex-col flex-1 overflow-hidden">
            <div class="flex items-center justify-between border-b border-dark-border px-6 py-4 shrink-0">
                <div>
                    <h3 class="text-lg font-bold text-white">Nueva campaña de email</h3>
                    <p class="mt-1 text-sm text-gray-400">Envía mensajes promocionales o informativos a tus estudiantes</p>
                </div>
                <button type="button" wire:click="closeModal" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-dark-border text-gray-400 transition-colors hover:text-white">
                    <ion-icon wire:ignore name="close-outline" class="text-xl"></ion-icon>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-5 space-y-6">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-400">Asunto del email *</label>
                    <input type="text" wire:model="subject" class="w-full rounded-lg border border-dark-border bg-dark-input py-3 px-4 text-white transition-colors focus:border-gold-400 focus:outline-none" placeholder="Ej: Nueva actualización del curso disponible" maxlength="255">
                    @error('subject') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                </div>

                <div wire:ignore x-data="richEditor('', 'content')">
                    <label class="mb-2 block text-sm font-medium text-gray-400">Contenido del mensaje *</label>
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
                        <div x-ref="editor" @input="update" class="rich-editor-content min-h-[200px] w-full overflow-y-auto bg-transparent p-4 text-white focus:outline-none" contenteditable="true"></div>
                    </div>
                    @error('content') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-400">Destinatarios *</label>
                    <p class="mb-3 text-xs text-gray-500">Selecciona quiénes recibirán este email.</p>
                    <div class="space-y-3">
                        <label class="flex items-center gap-3 cursor-pointer rounded-lg border border-dark-border bg-dark-bg/70 p-4 transition-colors hover:border-gold-400/40">
                            <input type="radio" wire:model.live="recipientType" value="all" class="h-4 w-4 border-gray-600 bg-dark-input text-gold-400 focus:ring-gold-400 focus:ring-offset-dark-bg">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-white">Todos los estudiantes inscritos</p>
                                <p class="text-xs text-gray-500">Enviar a los {{ $enrolledStudents->count() }} estudiantes del curso</p>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 cursor-pointer rounded-lg border border-dark-border bg-dark-bg/70 p-4 transition-colors hover:border-gold-400/40">
                            <input type="radio" wire:model.live="recipientType" value="specific" class="h-4 w-4 border-gray-600 bg-dark-input text-gold-400 focus:ring-gold-400 focus:ring-offset-dark-bg">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-white">Estudiantes específicos</p>
                                <p class="text-xs text-gray-500">Seleccionar manualmente destinatarios</p>
                            </div>
                        </label>
                    </div>
                </div>

                @if($recipientType === 'specific')
                <div class="animate-fade-in">
                    <label class="mb-2 block text-sm font-medium text-gray-400">Seleccionar estudiantes</label>
                    <div class="max-h-64 overflow-y-auto rounded-lg border border-dark-border bg-dark-bg/70 p-3 space-y-2">
                        @foreach($enrolledStudents as $student)
                            <label class="flex items-center gap-3 cursor-pointer rounded-lg border border-dark-border bg-dark-card p-3 transition-colors hover:border-gold-400/40">
                                <input type="checkbox" wire:click="toggleStudentSelection({{ $student->id }})" @if(in_array($student->id, $selectedStudents)) checked @endif class="h-4 w-4 rounded border-gray-600 bg-dark-input text-gold-400 focus:ring-gold-400 focus:ring-offset-dark-bg">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-white truncate">{{ $student->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ $student->email }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('selectedStudents') <span class="text-red-400 text-xs">{{ $message }}</span> @enderror
                </div>
                @endif
            </div>

            <div class="flex flex-col gap-3 border-t border-dark-border px-6 py-4 sm:flex-row sm:items-center sm:justify-between shrink-0">
                <p class="text-xs text-gray-500">Las campañas son privadas y solo se envían por email.</p>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <button type="button" wire:click="closeModal" class="inline-flex items-center justify-center gap-2 rounded-lg border border-dark-border px-5 py-3 text-sm font-bold text-gray-300 transition-colors hover:text-white">
                        Cancelar
                    </button>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-gold-400 px-5 py-3 text-sm font-bold text-black transition-all hover:bg-gold-500">
                        <span wire:loading.remove wire:target="sendCampaign" class="flex items-center gap-2"><ion-icon wire:ignore name="send-outline"></ion-icon> Enviar campaña</span>
                        <span wire:loading wire:target="sendCampaign" class="flex items-center gap-2"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon> Procesando...</span>
                    </button>
                </div>
            </div>
            </form>
        </div>
    </div>
    @endif
</div>
