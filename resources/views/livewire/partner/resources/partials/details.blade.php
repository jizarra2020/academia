<div x-show="activeTab === 'details'" id="view-details" class="max-w-4xl mx-auto space-y-8" style="display: none;">
    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
        <h2 class="text-xl font-bold text-white mb-6">Detalles y Clasificación</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Categoría</label>
                <select wire:model="resource_category_id" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                    <option value="">Seleccionar Categoría</option>
                    @foreach($categories as $category)
                        @if($category->parent_id === null)
                            @php
                                $hasChildren = $category->children->count() > 0;
                            @endphp
                            @if($hasChildren)
                                <option value="" disabled class="font-bold text-gray-400">── {{ $category->name }} ──</option>
                                @foreach($category->children as $child)
                                    <option value="{{ $child->id }}" {{ $resource->resource_category_id == $child->id ? 'selected' : '' }}>
                                        &nbsp;&nbsp;&nbsp;&nbsp;↳ {{ $child->name }}
                                    </option>
                                @endforeach
                            @else
                                <option value="{{ $category->id }}" {{ $resource->resource_category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endif
                        @endif
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Tipo de Uso</label>
                <select wire:model="resource_usage_id" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                    <option value="">Seleccionar Uso</option>
                    @foreach($usages as $usage)
                        <option value="{{ $usage->id }}" {{ $resource->resource_usage_id == $usage->id ? 'selected' : '' }}>{{ $usage->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Licencia</label>
                <select wire:model="resource_license_id" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                    <option value="">Seleccionar Licencia</option>
                    @foreach($licenses as $license)
                        <option value="{{ $license->id }}" {{ $resource->resource_license_id == $license->id ? 'selected' : '' }}>{{ $license->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Compatibilidad / Requisitos</label>
                <input type="text" wire:model="requirements" value="{{ $resource->requirements }}" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="WordPress 6.0+, PHP 7.4+">
            </div>
        </div>
        <div class="mt-8 pt-6 border-t border-dark-border">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-white">Etiquetas (Tags)</h3>
                <button type="button" wire:click="generateAIContent('tags')" class="flex items-center gap-2 text-xs px-3 py-1.5 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white rounded-lg transition-all duration-200 font-medium">
                    <span wire:loading.remove wire:target="generateAIContent"><ion-icon wire:ignore name="sparkles" class="text-sm"></ion-icon> Generar con IA</span>
                    <span wire:loading wire:target="generateAIContent"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon> Generando...</span>
                </button>
            </div>
            <p class="text-xs text-gray-400 mb-2">Separa las etiquetas con comas (plataformas, tecnologías, etc)</p>
            <input type="text" wire:model="tags" id="tags-input" value="{{ $resource->tags }}" placeholder="video, player, wordpress, plugin" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors">
        </div>


        <div class="mt-8 pt-6 border-t border-dark-border" id="passwords-section">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-white flex items-center gap-2">
                        <ion-icon wire:ignore name="key-outline" class="text-gold-400"></ion-icon>
                        Contraseñas de Archivos
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Si tus archivos están protegidos con contraseña, agrégalas aquí para que los usuarios puedan acceder.</p>
                </div>
                <button type="button" wire:click="addPassword" class="px-4 py-2 bg-gold-400 hover:bg-gold-500 text-black text-sm font-bold rounded-lg transition-colors flex items-center gap-2">
                    <span wire:loading.remove wire:target="addPassword"><ion-icon wire:ignore name="add-circle-outline"></ion-icon> Añadir</span>
                    <span wire:loading wire:target="addPassword"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon></span>
                </button>
            </div>

            <div id="passwords-container" class="space-y-3">
                @foreach($passwords as $index => $password)
                <div class="flex gap-3 items-start password-row bg-dark-bg/50 p-3 rounded-lg border border-dark-border animate-fade-in" wire:key="password-{{ $index }}">
                    <div class="flex-1">
                        <label class="block text-xs text-gray-500 mb-1">Nombre/Descripción</label>
                        <input type="text" wire:model="passwords.{{ $index }}.label" placeholder="Ej: Archivo ZIP principal" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs text-gray-500 mb-1">Contraseña</label>
                        <input type="text" wire:model="passwords.{{ $index }}.password" placeholder="Ej: 12345" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors font-mono">
                    </div>
                    <button type="button" wire:click="removePassword('{{ $index }}')" class="mt-5 p-2 text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded-lg transition-colors" title="Eliminar">
                        <ion-icon wire:ignore name="trash-outline" class="text-lg"></ion-icon>
                    </button>
                </div>
                @endforeach
            </div>

            @if(empty($passwords))
            <div id="no-passwords-message" class="text-center py-6 text-gray-500 text-sm border border-dashed border-dark-border rounded-lg mt-3">
                <ion-icon wire:ignore name="lock-open-outline" class="text-2xl mb-2 block mx-auto"></ion-icon>
                No has añadido contraseñas. Haz clic en "Añadir" si tus archivos tienen contraseña.
            </div>
            @endif
        </div>


        <div class="mt-8 pt-6 border-t border-dark-border" id="videos-section">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-white flex items-center gap-2">
                        <ion-icon wire:ignore name="videocam-outline" class="text-gold-400"></ion-icon>
                        Videos / Tutoriales
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Añade enlaces de videos (YouTube, Vimeo, Google Drive, MP4) o sube directamente a nuestro servidor.</p>
                </div>
                <div class="flex gap-2">
                    <button type="button" wire:click="addVideo" class="px-4 py-2 bg-gold-400 hover:bg-gold-500 text-black text-sm font-bold rounded-lg transition-colors flex items-center gap-2">
                        <span wire:loading.remove wire:target="addVideo"><ion-icon wire:ignore name="add-circle-outline"></ion-icon> Añadir</span>
                        <span wire:loading wire:target="addVideo"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon></span>
                    </button>
                    <button type="button" onclick="openVideoUploadModal()" class="px-3 py-2 bg-dark-hover hover:bg-dark-border text-white text-sm font-bold rounded-lg transition-colors flex items-center gap-2" title="Subir video directamente">
                        <ion-icon wire:ignore name="cloud-upload-outline"></ion-icon>
                    </button>
                </div>
            </div>

            <div id="videos-container" class="space-y-3">
                @foreach($videos as $index => $video)
                <div class="flex gap-3 items-start video-row bg-dark-bg/50 p-3 rounded-lg border border-dark-border animate-fade-in" wire:key="video-{{ $index }}">
                    <div class="flex-1">
                        <label class="block text-xs text-gray-500 mb-1">Título del Video</label>
                        <input type="text" wire:model="videos.{{ $index }}.title" placeholder="Ej: Cómo instalar el plugin" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors">
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs text-gray-500 mb-1">URL del Video</label>
                        <input type="text" wire:model="videos.{{ $index }}.url" placeholder="https://youtube.com/watch?v=..." class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors" {{ !empty($video['video_id']) ? 'disabled' : '' }}>
                        @if(!empty($video['video_id']))
                        <p class="text-xs text-green-400 mt-1 flex items-center gap-1">
                            <ion-icon wire:ignore name="checkmark-circle"></ion-icon>
                            Video subido (BunnyNet)
                        </p>
                        @endif
                    </div>
                    <button type="button" wire:click="removeVideo('{{ $index }}')" class="mt-5 p-2 text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded-lg transition-colors" title="Eliminar">
                        <ion-icon wire:ignore name="trash-outline" class="text-lg"></ion-icon>
                    </button>
                </div>
                @endforeach
            </div>

            @if(empty($videos))
            <div id="no-videos-message" class="text-center py-6 text-gray-500 text-sm border border-dashed border-dark-border rounded-lg mt-3">
                <ion-icon wire:ignore name="film-outline" class="text-2xl mb-2 block mx-auto"></ion-icon>
                No has añadido videos. Haz clic en "Añadir" para agregar enlaces o usa el botón de subir.
            </div>
            @endif
        </div>
    </div>
</div>


<div id="video-upload-modal" class="fixed inset-0 z-[70] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeVideoUploadModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-white flex items-center gap-2">
                <ion-icon wire:ignore name="cloud-upload" class="text-gold-400"></ion-icon>
                Subir Video Directamente
            </h3>
            <button onclick="closeVideoUploadModal()" class="text-gray-400 hover:text-white">
                <ion-icon wire:ignore name="close" class="text-2xl"></ion-icon>
            </button>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Nombre del Tutorial</label>
                <input type="text" id="video-upload-title" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="Ej: Cómo instalar el plugin">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Archivo de Video</label>
                <input type="file" id="video-upload-file" accept="video/mp4,video/*" class="w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gold-400 file:text-black hover:file:bg-gold-500 cursor-pointer">
                <p class="text-xs text-gray-500 mt-1">Formatos: MP4, MOV, AVI. Máx: 500MB</p>
            </div>

            <div id="video-upload-progress" class="hidden">
                <div class="flex justify-between mb-1">
                    <span class="text-sm font-medium text-gold-400">Subiendo...</span>
                    <span class="text-sm font-medium text-gold-400" id="video-upload-progress-text">0%</span>
                </div>
                <div class="w-full bg-dark-border rounded-full h-2.5">
                    <div class="bg-gold-400 h-2.5 rounded-full transition-all" id="video-upload-progress-bar" style="width: 0%"></div>
                </div>
            </div>

            <div id="video-upload-error" class="hidden bg-red-500/10 border border-red-500/30 rounded-lg p-3 text-red-400 text-sm"></div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeVideoUploadModal()" class="flex-1 px-4 py-2.5 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">
                    Cancelar
                </button>
                <button type="button" id="video-upload-btn" onclick="startVideoUpload()" class="flex-1 px-4 py-2.5 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors flex items-center justify-center gap-2">
                    <ion-icon wire:ignore name="cloud-upload"></ion-icon>
                    Subir Video
                </button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/tus-js-client@latest/dist/tus.min.js"></script>

<script>

function openVideoUploadModal() {
    document.getElementById('video-upload-modal').classList.remove('hidden');
    document.getElementById('video-upload-title').value = '';
    document.getElementById('video-upload-file').value = '';
    document.getElementById('video-upload-progress').classList.add('hidden');
    document.getElementById('video-upload-error').classList.add('hidden');
}

function closeVideoUploadModal() {
    document.getElementById('video-upload-modal').classList.add('hidden');
}

async function startVideoUpload() {
    const titleInput = document.getElementById('video-upload-title');
    const fileInput = document.getElementById('video-upload-file');
    const progressContainer = document.getElementById('video-upload-progress');
    const progressBar = document.getElementById('video-upload-progress-bar');
    const progressText = document.getElementById('video-upload-progress-text');
    const errorContainer = document.getElementById('video-upload-error');
    const uploadBtn = document.getElementById('video-upload-btn');

    const title = titleInput.value.trim();
    const file = fileInput.files[0];

    if (!title) {
        showVideoError('Por favor, ingresa un nombre para el tutorial.');
        return;
    }
    if (!file) {
        showVideoError('Por favor, selecciona un archivo de video.');
        return;
    }

    errorContainer.classList.add('hidden');
    progressContainer.classList.remove('hidden');
    uploadBtn.disabled = true;
    uploadBtn.classList.add('opacity-50', 'cursor-not-allowed');

    try {
        const response = await fetch(''#'', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ title: title })
        });

        if (!response.ok) throw new Error('Error al iniciar la subida');

        const data = await response.json();
        const { video_id, authorization_signature, expiration_time, library_id } = data;

        const upload = new tus.Upload(file, {
            endpoint: 'https://video.bunnycdn.com/tusupload',
            retryDelays: [0, 3000, 5000, 10000, 20000],
            headers: {
                'AuthorizationSignature': authorization_signature,
                'AuthorizationExpire': expiration_time,
                'VideoId': video_id,
                'LibraryId': '' + library_id,
            },
            metadata: {
                filetype: file.type,
                title: title,
                collection: ''
            },
            onError: function(error) {
                console.error("Upload failed: " + error);
                showVideoError('Error en la subida: ' + error.message);
                resetUploadButton();
            },
            onProgress: function(bytesUploaded, bytesTotal) {
                const percentage = ((bytesUploaded / bytesTotal) * 100).toFixed(0);
                progressBar.style.width = percentage + "%";
                progressText.innerText = percentage + "%";
            },
            onSuccess: function() {
                @this.call('addUploadedVideo', title, video_id, library_id);
                closeVideoUploadModal();
                resetUploadButton();
            }
        });

        upload.findPreviousUploads().then(function (previousUploads) {
            if (previousUploads.length) {
                upload.resumeFromPreviousUpload(previousUploads[0]);
            }
            upload.start();
        });

    } catch (error) {
        console.error(error);
        showVideoError(error.message);
        resetUploadButton();
    }
}

function showVideoError(message) {
    const errorContainer = document.getElementById('video-upload-error');
    errorContainer.textContent = message;
    errorContainer.classList.remove('hidden');
}

function resetUploadButton() {
    const uploadBtn = document.getElementById('video-upload-btn');
    uploadBtn.disabled = false;
    uploadBtn.classList.remove('opacity-50', 'cursor-not-allowed');
}
</script>
