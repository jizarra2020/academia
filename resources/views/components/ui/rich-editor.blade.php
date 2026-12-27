@props([
    'model' => 'content', 
    'imageModel' => 'editorImage', 
    'uploadMethod' => 'uploadEditorImage', 
    'label' => 'Contenido del Artículo',
    'imageHelpText' => 'JPG, PNG, WEBP'
])

<div class="bg-dark-card border border-dark-border rounded-xl p-6" x-data="contentEditor('{{ $model }}')" @editor-image-uploaded.window="handleImageUpload($event)">
    <h2 class="text-lg font-bold text-white mb-4">{{ $label }}</h2>
    <div class="bg-dark-bg border border-dark-border rounded-xl overflow-hidden">
        <div class="bg-dark-hover/30 p-3 border-b border-dark-border flex flex-wrap gap-2 text-gray-400 items-center">
            <!-- Undo / Redo -->
            <button type="button" @click="saveSelection(); document.execCommand('undo', false, null); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded" title="Deshacer"><ion-icon wire:ignore name="arrow-undo"></ion-icon></button>
            <button type="button" @click="saveSelection(); document.execCommand('redo', false, null); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded" title="Rehacer"><ion-icon wire:ignore name="arrow-redo"></ion-icon></button>
            
            <div class="w-px h-6 bg-dark-border mx-1"></div>

            <!-- Headers & Code -->
            <button type="button" @click="saveSelection(); document.execCommand('formatBlock', false, 'H2'); restoreSelection()" class="hover:text-white hover:bg-dark-hover px-2 py-1 rounded font-bold text-sm" title="Título H2">H2</button>
            <button type="button" @click="saveSelection(); document.execCommand('formatBlock', false, 'H3'); restoreSelection()" class="hover:text-white hover:bg-dark-hover px-2 py-1 rounded font-bold text-sm" title="Subtítulo H3">H3</button>
            <button type="button" @click="saveSelection(); $dispatch('open-code-modal')" class="hover:text-white hover:bg-dark-hover p-1.5 rounded" title="Bloque de Código"><ion-icon wire:ignore name="code-slash"></ion-icon></button>
            
            <div class="w-px h-6 bg-dark-border mx-1"></div>

            <!-- Formatting -->
            <button type="button" @click="saveSelection(); document.execCommand('bold', false, null); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded font-bold" title="Negrita">B</button>
            <button type="button" @click="saveSelection(); document.execCommand('italic', false, null); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded italic font-serif" title="Itálica">I</button>
            <button type="button" @click="saveSelection(); document.execCommand('underline', false, null); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded underline" title="Subrayado">U</button>
            <button type="button" @click="saveSelection(); document.execCommand('strikeThrough', false, null); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded line-through" title="Tachado">S</button>
            
            <!-- Color -->
            <div class="relative flex items-center hover:bg-dark-hover rounded p-1 cursor-pointer" title="Color de Texto">
                <input type="color" @input="saveSelection(); document.execCommand('foreColor', false, $event.target.value); restoreSelection()" class="w-6 h-6 p-0 border-0 bg-transparent rounded cursor-pointer">
            </div>

            <div class="w-px h-6 bg-dark-border mx-1"></div>

            <!-- Alignment -->
            <button type="button" @click="saveSelection(); document.execCommand('justifyLeft', false, null); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded flex items-center" title="Alinear Izquierda">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="21" y1="6" x2="3" y2="6"></line><line x1="15" y1="12" x2="3" y2="12"></line><line x1="17" y1="18" x2="3" y2="18"></line></svg>
            </button>
            <button type="button" @click="saveSelection(); document.execCommand('justifyCenter', false, null); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded flex items-center" title="Centrar">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="21" y1="6" x2="3" y2="6"></line><line x1="19" y1="12" x2="5" y2="12"></line><line x1="21" y1="18" x2="3" y2="18"></line></svg>
            </button>
            <button type="button" @click="saveSelection(); document.execCommand('justifyRight', false, null); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded flex items-center" title="Alinear Derecha">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="21" y1="6" x2="3" y2="6"></line><line x1="21" y1="12" x2="9" y2="12"></line><line x1="21" y1="18" x2="7" y2="18"></line></svg>
            </button>
            <button type="button" @click="saveSelection(); document.execCommand('justifyFull', false, null); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded flex items-center" title="Justificar">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="21" y1="6" x2="3" y2="6"></line><line x1="21" y1="12" x2="3" y2="12"></line><line x1="21" y1="18" x2="3" y2="18"></line></svg>
            </button>

            <div class="w-px h-6 bg-dark-border mx-1"></div>

            <!-- Lists -->
            <button type="button" @click="saveSelection(); document.execCommand('insertUnorderedList', false, null); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded flex items-center" title="Lista"><ion-icon wire:ignore name="list"></ion-icon></button>
            <button type="button" @click="saveSelection(); document.execCommand('insertOrderedList', false, null); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded flex items-center" title="Lista Numerada"><ion-icon wire:ignore name="list-circle"></ion-icon></button>
            
            <div class="w-px h-6 bg-dark-border mx-1"></div>

            <!-- Insertions -->
            <button type="button" @click="saveSelection(); const url = prompt('Ingresa la URL del enlace:'); if(url) document.execCommand('createLink', false, url); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded flex items-center" title="Enlace"><ion-icon wire:ignore name="link"></ion-icon></button>
            <button type="button" @click="saveSelection(); imageModalOpen = true" class="hover:text-white hover:bg-dark-hover p-1.5 rounded text-gold-400 flex items-center" title="Insertar Imagen"><ion-icon wire:ignore name="image"></ion-icon></button>
            <button type="button" @click="saveSelection(); document.execCommand('formatBlock', false, 'BLOCKQUOTE'); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded flex items-center" title="Cita"><ion-icon wire:ignore name="chatbox"></ion-icon></button>

            <div class="w-px h-6 bg-dark-border mx-1"></div>

            <!-- Clear Format -->
            <button type="button" @click="saveSelection(); document.execCommand('removeFormat', false, null); restoreSelection()" class="hover:text-white hover:bg-dark-hover p-1.5 rounded text-red-400 flex items-center" title="Eliminar Formato"><ion-icon wire:ignore name="close-circle-outline"></ion-icon></button>
        </div>
        
        <div 
            id="post-content" 
            x-ref="editor"
            @input="updateContent()" 
            @blur="saveSelection(); updateContent()"
            @mouseup="saveSelection()"
            @keyup="saveSelection()"
            class="rich-editor-content w-full p-6 text-gray-300 focus:outline-none min-h-[400px]" 
            contenteditable="true">{!! $this->$model ?? '' !!}</div>
    </div>
    @error($model) <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror

    <!-- Image Modal -->
    <div x-show="imageModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
        <div class="bg-dark-card rounded-xl border border-dark-border w-full max-w-md shadow-2xl overflow-hidden" x-transition @click.away="imageModalOpen = false">
            <div class="p-5 border-b border-dark-border flex justify-between items-center bg-dark-bg/50">
                <h3 class="font-bold text-white flex items-center gap-2"><ion-icon wire:ignore name="image" class="text-gold-400"></ion-icon> Insertar Imagen</h3>
                <button type="button" @click="imageModalOpen = false" class="text-gray-400 hover:text-white transition-colors">
                    <ion-icon wire:ignore name="close-outline" class="text-2xl"></ion-icon>
                </button>
            </div>
            
            <div class="p-5">
                <!-- Tabs -->
                <div class="flex gap-2 mb-6 bg-dark-bg p-1.5 rounded-lg">
                    <button type="button" @click="imageSource = 'upload'" :class="imageSource === 'upload' ? 'bg-dark-card text-white shadow border border-dark-border' : 'text-gray-400 hover:text-white'" class="flex-1 py-2 text-xs font-bold rounded-md transition-all">
                        Subir Archivo
                    </button>
                    <button type="button" @click="imageSource = 'url'" :class="imageSource === 'url' ? 'bg-dark-card text-white shadow border border-dark-border' : 'text-gray-400 hover:text-white'" class="flex-1 py-2 text-xs font-bold rounded-md transition-all">
                        Desde URL
                    </button>
                </div>

                <!-- Tab: Upload -->
                <div x-show="imageSource === 'upload'">
                    <div class="border-2 border-dashed border-dark-border rounded-xl p-8 text-center hover:border-gold-400 transition-colors cursor-pointer relative bg-dark-bg/50">
                        <input type="file" wire:model.live="{{ $imageModel }}" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                        
                        <div wire:loading wire:target="{{ $imageModel }}" class="text-gold-400">
                            <ion-icon wire:ignore name="sync" class="text-4xl animate-spin"></ion-icon>
                            <p class="text-sm mt-3 font-bold">Subiendo archivo...</p>
                        </div>
                        
                        <div wire:loading.remove wire:target="{{ $imageModel }}">
                            @if($this->$imageModel)
                                <ion-icon wire:ignore name="checkmark-circle" class="text-4xl text-green-500 mb-3"></ion-icon>
                                <p class="text-sm text-white font-bold">Imagen seleccionada lista</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $this->$imageModel->getClientOriginalName() }}</p>
                            @else
                                <ion-icon wire:ignore name="cloud-upload-outline" class="text-4xl text-gray-500 mb-3"></ion-icon>
                                <p class="text-sm text-gray-300 font-bold">Haz clic para buscar</p>
                                <p class="text-xs text-gray-500 mt-2">{{ $imageHelpText }}</p>
                            @endif
                        </div>
                    </div>
                    @error($imageModel) <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror

                    <!-- Dimensiones -->
                    <div class="grid grid-cols-2 gap-4 mt-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Ancho (px)</label>
                            <input type="number" x-model="imageWidth" placeholder="Ej: 800" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Alto (px)</label>
                            <input type="number" x-model="imageHeight" placeholder="Opcional" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 text-sm">
                        </div>
                    </div>

                    <button type="button" wire:click="{{ $uploadMethod }}" wire:loading.attr="disabled" :disabled="!$wire.{{ $imageModel }}" class="w-full mt-6 bg-gold-400 hover:bg-gold-500 text-black text-sm font-bold py-3 rounded-xl transition-all shadow-lg shadow-gold-400/20 disabled:opacity-50 disabled:shadow-none flex justify-center items-center gap-2">
                        <span wire:loading.remove wire:target="{{ $uploadMethod }}"><ion-icon wire:ignore name="add-circle-outline"></ion-icon> Insertar en el Artículo</span>
                        <span wire:loading wire:target="{{ $uploadMethod }}"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon> Procesando y optimizando...</span>
                    </button>
                </div>

                <!-- Tab: URL -->
                <div x-show="imageSource === 'url'" x-cloak>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">URL de la Imagen</label>
                        <input type="url" x-model="imageUrl" placeholder="https://ejemplo.com/imagen.jpg" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 text-sm">
                    </div>

                    <!-- Dimensiones -->
                    <div class="grid grid-cols-2 gap-4 mt-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Ancho (px)</label>
                            <input type="number" x-model="imageWidth" placeholder="Ej: 800" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Alto (px)</label>
                            <input type="number" x-model="imageHeight" placeholder="Opcional" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 text-sm">
                        </div>
                    </div>

                    <button type="button" @click="if(imageUrl) insertImageHTML(imageUrl)" :disabled="!imageUrl" class="w-full mt-6 bg-gold-400 hover:bg-gold-500 text-black text-sm font-bold py-3 rounded-xl transition-all shadow-lg shadow-gold-400/20 disabled:opacity-50 disabled:shadow-none flex justify-center items-center gap-2">
                        <ion-icon wire:ignore name="add-circle-outline"></ion-icon> Insertar en el Artículo
                    </button>
                </div>
            </div>
        </div>
    </div>

    <x-ui.code-modal />
</div>
