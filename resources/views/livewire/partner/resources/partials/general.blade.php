@php
    $resourceSlugOwner = $resource->parent ?? $resource;
    $resourceSlugLocked = filled($resourceSlugOwner->slug_locked_at ?? null) || ($resource->parent_id !== null);
@endphp
<div x-show="activeTab === 'general'" id="view-general" class="max-w-4xl mx-auto space-y-8" style="display: none;">
    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
        <h2 class="text-xl font-bold text-white mb-6">Información Principal</h2>
        <div class="space-y-6">
            <div class="flex flex-col md:flex-row gap-6">
                <div class="w-full md:w-1/3">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Tipo de Recurso</label>
                    <select wire:model.live="resource_type_id" id="resource-type-select" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" data-slug="{{ $type->slug }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Nombre del Recurso</label>
                    <input type="text" id="resource-title" wire:model="title" value="{{ $resource->title }}" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">URL personalizada</label>
                <div class="flex items-center rounded-lg border border-dark-border bg-dark-input focus-within:border-gold-400 transition-colors overflow-hidden">
                    <span class="px-4 py-3 text-sm text-gray-500 border-r border-dark-border whitespace-nowrap">{{ url('/recurso') }}/</span>
                    <input
                        type="text"
                        id="resource-slug"
                        wire:model.live.debounce.500ms="slug"

                        class="w-full bg-transparent px-4 py-3 text-white focus:outline-none {{ $resourceSlugLocked ? 'cursor-not-allowed opacity-60' : '' }}"
                        placeholder="mi-recurso-premium"
                        autocomplete="off"
                        spellcheck="false"
                        {{ $resourceSlugLocked ? 'disabled' : '' }}
                    >
                </div>
                <p class="text-xs text-gray-500 mt-2">
                    @if($resourceSlugLocked)
                        La URL quedó bloqueada porque este recurso ya fue publicado. Aunque cambies el título, el enlace se mantendrá igual para cuidar el SEO.
                    @else
                        Puedes personalizar la URL antes de publicar. Si la dejas vacía, se generará automáticamente desde el título.
                    @endif
                </p>
                @if(!$resourceSlugLocked)
                    <div class="mt-2 items-center gap-2 text-xs flex">
                        <span wire:loading wire:target="slug" class="w-2 h-2 rounded-full bg-yellow-400"></span>
                        <span wire:loading.remove wire:target="slug" class="w-2 h-2 rounded-full bg-green-500"></span>
                        
                        <span wire:loading wire:target="slug" class="text-yellow-400">Comprobando disponibilidad...</span>
                        <span wire:loading.remove wire:target="slug" class="text-green-400">URL disponible</span>
                    </div>
                @endif
            </div>
            <div id="dynamic-fields-container" class="bg-dark-bg/50 p-4 rounded-xl border border-dark-border border-dashed">
                @foreach($types as $type)
                <div id="fields-type-{{ $type->id }}" class="grid grid-cols-1 md:grid-cols-2 gap-6 dynamic-specs {{ $resource_type_id == $type->id ? '' : 'hidden' }}">
                    @foreach($type->specs as $spec)
                        <div class="{{ $spec->type == 'url' || $spec->type == 'text_link' ? 'md:col-span-2' : '' }}">
                            <label class="block text-sm font-medium text-gray-400 mb-2">{{ $spec->label }}</label>
                            @if($spec->type == 'text')
                                <input type="text" wire:model="specs[{{ $spec->id }}]" value="{{ $resource->getSpecValueById($spec->id) }}" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                            @elseif($spec->type == 'url')
                                <input type="url" wire:model="specs[{{ $spec->id }}]" value="{{ $resource->getSpecValueById($spec->id) }}" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="https://...">
                            @elseif($spec->type == 'number')
                                <input type="text" wire:model="specs[{{ $spec->id }}]" value="{{ $resource->getSpecValueById($spec->id) }}" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="0.00 o Version 1.0">
                            @elseif($spec->type == 'date')
                                <input type="date" wire:model="specs[{{ $spec->id }}]" value="{{ $resource->getSpecValueById($spec->id) }}" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                            @elseif($spec->type == 'boolean')
                                <select wire:model="specs[{{ $spec->id }}]" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                    <option value="0" {{ $resource->getSpecValueById($spec->id) == '0' ? 'selected' : '' }}>No</option>
                                    <option value="1" {{ $resource->getSpecValueById($spec->id) == '1' ? 'selected' : '' }}>Sí</option>
                                </select>
                            @elseif($spec->type == 'text_link')
                                <div class="flex flex-col md:flex-row gap-4">
                                    <input type="text" wire:model="specs[{{ $spec->id }}]" value="{{ $resource->getSpecValueById($spec->id) }}" placeholder="Texto / Nombre" class="w-full md:w-1/3 bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                    <input type="url" wire:model="specs_url[{{ $spec->id }}]" value="{{ $resource->getSpecUrlValueById($spec->id) }}" placeholder="URL (https://...)" class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                </div>
                            @elseif($spec->type == 'textarea')
                                <textarea wire:model="specs[{{ $spec->id }}]" rows="3" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">{{ $resource->getSpecValueById($spec->id) }}</textarea>
                            @else
                                <input type="text" wire:model="specs[{{ $spec->id }}]" value="{{ $resource->getSpecValueById($spec->id) }}" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                            @endif
                        </div>
                    @endforeach
                    @if($type->specs->isEmpty())
                        <div class="md:col-span-2">
                            <p class="text-sm text-gray-500 italic text-center py-2">No hay campos adicionales requeridos para este tipo de recurso.</p>
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-sm font-medium text-gray-400">Descripción Corta (Meta Description)</label>
                    <div class="flex gap-2">
                        <button type="button" wire:click="generateAIContent('short_description')" class="flex items-center gap-2 text-xs px-3 py-1.5 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white rounded-lg transition-all duration-200 font-medium">
                            <span wire:loading.remove wire:target="generateAIContent('short_description')"><ion-icon wire:ignore name="sparkles" class="text-sm"></ion-icon> Generar con IA</span>
                            <span wire:loading wire:target="generateAIContent('short_description')"><ion-icon wire:ignore name="hourglass" class="text-sm animate-spin"></ion-icon> Generando...</span>
                        </button>
                        <button type="button" wire:click="generateAIContent('both')" class="flex items-center gap-2 text-xs px-3 py-1.5 bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-700 hover:to-purple-700 text-white rounded-lg transition-all duration-200 font-medium" title="Generar descripción y etiquetas">
                            <span wire:loading.remove wire:target="generateAIContent('both')"><ion-icon wire:ignore name="flash" class="text-sm"></ion-icon> Todo</span>
                            <span wire:loading wire:target="generateAIContent('both')"><ion-icon wire:ignore name="hourglass" class="text-sm animate-spin"></ion-icon> Generando...</span>
                        </button>
                    </div>
                </div>
                <textarea wire:model="short_description" id="short-description" rows="2" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors resize-none">{{ $resource->short_description }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Máximo 160 caracteres para mejor SEO</p>
            </div>
            <div>
                 <label class="block text-sm font-medium text-gray-400 mb-2">Descripción Completa</label>
                 
                <div x-data="{
                    formatDoc(cmd, val) {
                        document.execCommand(cmd, false, val);
                        this.$refs.editor.focus();
                    },
                    addLink() {
                        const url = prompt('Ingresa la URL del enlace:');
                        if (url) this.formatDoc('createLink', url);
                    },
                    updateDescription() {
                        @this.set('description', this.$refs.editor.innerHTML);
                    }
                }" class="bg-dark-input border border-dark-border rounded-lg overflow-hidden flex flex-col">
                    <div class="bg-dark-hover/30 p-2 border-b border-dark-border flex flex-wrap gap-1 text-gray-400 text-sm">
                        <button type="button" @click="formatDoc('bold')" class="hover:text-white hover:bg-dark-hover w-8 h-8 rounded flex items-center justify-center font-bold" title="Negrita">B</button>
                        <button type="button" @click="formatDoc('italic')" class="hover:text-white hover:bg-dark-hover w-8 h-8 rounded flex items-center justify-center italic font-serif" title="Itálica">I</button>
                        <div class="w-px h-5 bg-dark-border mx-1 my-auto"></div>
                        <button type="button" @click="formatDoc('formatBlock', 'h2')" class="hover:text-white hover:bg-dark-hover w-8 h-8 rounded flex items-center justify-center font-bold" title="Título">H2</button>
                        <button type="button" @click="formatDoc('insertUnorderedList')" class="hover:text-white hover:bg-dark-hover w-8 h-8 rounded flex items-center justify-center" title="Lista">•</button>
                        <div class="w-px h-5 bg-dark-border mx-1 my-auto"></div>
                        <button type="button" @click="addLink()" class="hover:text-white hover:bg-dark-hover w-8 h-8 rounded flex items-center justify-center" title="Insertar Link">🔗</button>
                    </div>
                    <div wire:ignore x-ref="editor" @input.debounce.500ms="updateDescription" class="rich-editor-content w-full bg-transparent p-4 text-white focus:outline-none overflow-y-auto" contenteditable="true">
                        {!! $description ?? '<p class="text-gray-500">Escribe aquí la descripción detallada...</p>' !!}
                    </div>
                </div>
            </div>
            <div id="changelog-section">
                <div class="flex items-center justify-between mb-2" x-data="{ showImportModal: false }">
                    <label class="block text-sm font-medium text-gray-400">Nuevo Registro de Cambios</label>
                    <button type="button" @click="showImportModal = true" class="flex items-center gap-2 text-xs px-3 py-1.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-lg transition-all duration-200 font-medium">
                        <ion-icon wire:ignore name="cloud-upload" class="text-sm"></ion-icon>
                        Importar MD
                    </button>
                    
                    <div class="fixed inset-0 z-[9999]" x-show="showImportModal" style="display: none;">
                        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showImportModal = false"></div>
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-2xl bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-xl font-bold text-white">Importar Changelog desde Markdown</h3>
                                <button type="button" @click="showImportModal = false" class="text-gray-400 hover:text-white">
                                    <ion-icon wire:ignore name="close" class="text-2xl"></ion-icon>
                                </button>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-400 mb-2">Seleccionar archivo .md</label>
                                <input type="file" x-ref="changelogFile" accept=".md,.txt" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gold-400 file:text-black hover:file:bg-gold-500">
                            </div>
                            <div class="flex gap-3">
                                <button type="button" @click="showImportModal = false" class="flex-1 px-4 py-2.5 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">
                                    Cancelar
                                </button>
                                <button type="button" @click="
                                    const file = $refs.changelogFile.files[0];
                                    if(file) {
                                        const reader = new FileReader();
                                        reader.onload = (e) => {
                                            @this.set('changelog_content', e.target.result);
                                            showImportModal = false;
                                        };
                                        reader.readAsText(file);
                                    }
                                " class="flex-1 px-4 py-2.5 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors">
                                    Importar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <input type="text" wire:model="changelog_version" id="changelog-version" value="{{ session('changelog_draft_' . $resource->id . '_version') }}" placeholder="Versión (ej: 1.0.0)" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-2 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors">
                    <p class="text-xs text-gray-500 mt-1">Opcional: se extraerá automáticamente del contenido si no la especificas</p>
                </div>
                <textarea wire:model="changelog_content" id="changelog-textarea" rows="8" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white font-mono text-xs focus:outline-none focus:border-gold-400 transition-colors resize-y" placeholder="## Versión 1.0.0 (2024-01-15)
- Feature: Nueva funcionalidad añadida
- Fix: Corrección de errores críticos
- Update: Mejoras en el rendimiento">{{ session('changelog_draft_' . $resource->id . '_content') }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Escribe los cambios de esta actualización. Al publicar, se agregará al historial automáticamente.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Imagen de Portada (Banner)</label>
                <p class="text-xs text-gray-500 mb-4">Sube una imagen de 1280x720 px (16:9)</p>
                <div class="mb-2">
                    <label id="image-label" class="border-2 border-dashed border-dark-border rounded-xl aspect-video bg-dark-bg flex flex-col items-center justify-center text-gray-500 hover:border-gold-400 hover:text-gold-400 cursor-pointer transition-colors relative overflow-hidden group">
                        
                        @if($image)
                            <img src="{{ $image->temporaryUrl() }}" class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:opacity-20 transition-all">
                        @elseif($resource->image_path)
                            <img src="{{ $resource->image_url }}" class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:opacity-20 transition-all">
                        @endif

                        <div id="image-upload-content" class="z-10 flex flex-col items-center">
                            <span wire:loading.remove wire:target="image" class="flex flex-col items-center">
                                 <ion-icon wire:ignore name="cloud-upload" class="text-3xl mb-2"></ion-icon>
                                 <span class="text-sm font-bold">{{ $resource->image_path || $image ? 'Cambiar Banner' : 'Subir Banner (1280x720)' }}</span>
                            </span>
                            <span wire:loading wire:target="image" class="flex flex-col items-center">
                                 <ion-icon wire:ignore name="sync" class="text-3xl mb-2 animate-spin text-gold-400"></ion-icon>
                                 <span class="text-sm font-bold text-gold-400">Subiendo...</span>
                            </span>
                        </div>
                        <input type="file" wire:model="image" class="hidden" accept="image/*">
                    </label>
                </div>
                @error('image') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>
</div>

