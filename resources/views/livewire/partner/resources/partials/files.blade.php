<div x-show="activeTab === 'files'" id="view-files" class="max-w-4xl mx-auto space-y-6 pt-2" style="display: none;">

    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
        <h2 class="text-xl font-bold text-white mb-2">Archivos y Entregables</h2>
        <p class="text-sm text-gray-400 mb-6">Aquí puedes gestionar los archivos que los usuarios descargarán tras la compra o suscripción.</p>


        <div class="space-y-3 mb-6">
            @forelse($resource->files as $file)
            <div wire:key="file-{{ $file->id }}" class="flex items-center justify-between p-4 bg-dark-bg border border-dark-border rounded-lg">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-lg bg-blue-500/10 text-blue-500 flex items-center justify-center text-xl">
                        <ion-icon wire:ignore name="archive"></ion-icon>
                    </div>
                    <div>
                        <h4 class="font-bold text-white text-sm">{{ $file->file_name }}</h4>
                        <p class="text-xs text-gray-500">{{ $file->file_size }} • Subido {{ $file->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ asset('storage/' . $file->file_path) }}" download class="p-2 text-gray-400 hover:text-white bg-dark-hover rounded-lg transition-colors"><ion-icon wire:ignore name="cloud-download"></ion-icon></a>
                    <button type="button" wire:click="deleteFile({{ $file->id }})" wire:confirm="¿Estás seguro de eliminar este archivo?" class="p-2 text-gray-400 hover:text-red-500 bg-dark-hover rounded-lg transition-colors">
                        <span wire:loading.remove wire:target="deleteFile({{ $file->id }})"><ion-icon wire:ignore name="trash"></ion-icon></span>
                        <span wire:loading wire:target="deleteFile({{ $file->id }})"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon></span>
                    </button>
                </div>
            </div>
            @empty
            <div class="text-center py-4 text-gray-500 text-sm">
                <ion-icon wire:ignore name="folder-open-outline" class="text-2xl mb-2"></ion-icon>
                <p>No hay archivos subidos aún</p>
            </div>
            @endforelse
        </div>


        <div x-data="{
            files: [],
            validateFiles(event) {
                this.files = Array.from(event.target.files).map(file => {
                    const ext = file.name.split('.').pop().toLowerCase();
                    const isValidExt = ['zip', 'rar'].includes(ext);
                    const isValidSize = file.size <= 50 * 1024 * 1024;
                    return {
                        name: file.name,
                        size: (file.size / (1024 * 1024)).toFixed(2),
                        isValidExt,
                        isValidSize,
                        errorMsg: !isValidExt ? ' (Formato no válido)' : (!isValidSize ? ' (Excede 50MB)' : '')
                    };
                });
            }
        }">
            <div onclick="document.getElementById('files-upload').click()" class="border-2 border-dashed border-dark-border rounded-xl p-8 flex flex-col items-center justify-center text-gray-500 hover:border-gold-400 hover:text-gold-400 cursor-pointer transition-colors bg-dark-input relative">
                <div wire:loading wire:target="resource_files" class="absolute inset-0 bg-dark-bg/80 flex flex-col items-center justify-center z-10 rounded-xl">
                    <ion-icon wire:ignore name="sync" class="text-3xl text-gold-400 animate-spin mb-2"></ion-icon>
                    <span class="text-gold-400 font-bold text-sm">Subiendo archivos...</span>
                </div>
                <ion-icon wire:ignore name="cloud-upload" class="text-4xl mb-3"></ion-icon>
                <span class="text-sm font-bold text-white">Subir archivos comprimidos</span>
                <span class="text-xs mt-1 text-gold-400 font-medium">Solo .zip o .rar (Máx 50MB)</span>
                <input type="file" wire:model="resource_files" id="files-upload" class="hidden" multiple accept=".zip,.rar" @change="validateFiles">
            </div>
            
            <template x-if="files.length > 0">
                <div class="mt-3 space-y-1 text-xs">
                    <template x-for="file in files">
                        <div class="flex items-center gap-2" :class="file.isValidExt && file.isValidSize ? 'text-green-400' : 'text-red-400'">
                            <ion-icon wire:ignore :name="file.isValidExt && file.isValidSize ? 'checkmark-circle' : 'close-circle'"></ion-icon>
                            <span x-text="`${file.name} (${file.size} MB)${file.errorMsg}`"></span>
                        </div>
                    </template>
                    <p x-show="files.some(f => !f.isValidExt || !f.isValidSize)" class="text-red-400 mt-2">⚠️ Corrige los errores antes de guardar.</p>
                </div>
            </template>
        </div>


        <div class="mt-4 p-4 bg-yellow-500/10 border border-yellow-500/20 rounded-lg">
            <div class="flex items-start gap-3">
                <ion-icon wire:ignore name="alert-circle" class="text-yellow-500 text-xl flex-shrink-0 mt-0.5"></ion-icon>
                <div class="text-sm">
                    <p class="text-yellow-500 font-bold mb-1">Importante:</p>
                    <ul class="text-gray-400 space-y-1 list-disc list-inside text-xs">
                        <li>Comprime tus archivos en formato <strong class="text-white">.zip</strong> o <strong class="text-white">.rar</strong> antes de subir</li>
                        <li>El tamaño máximo por archivo es de <strong class="text-white">50MB</strong></li>
                        <li>Si tu archivo es más grande, usa un enlace externo (ver sección abajo)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>


    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
        <h3 class="font-bold text-white mb-2 flex items-center gap-2">
            <ion-icon wire:ignore name="link" class="text-gold-400"></ion-icon>
            Enlaces Externos (Alternativa)
        </h3>
        <p class="text-sm text-gray-400 mb-4">Si tu archivo supera los 50MB, puedes alojar tus archivos en servicios de nube como:</p>

        <div class="flex flex-wrap gap-2 mb-4">
            <span class="px-3 py-1.5 bg-dark-bg border border-dark-border rounded-lg text-xs text-gray-300">Google Drive</span>
            <span class="px-3 py-1.5 bg-dark-bg border border-dark-border rounded-lg text-xs text-gray-300">Mega</span>
            <span class="px-3 py-1.5 bg-dark-bg border border-dark-border rounded-lg text-xs text-gray-300">Dropbox</span>
            <span class="px-3 py-1.5 bg-dark-bg border border-dark-border rounded-lg text-xs text-gray-300">MediaFire</span>
            <span class="px-3 py-1.5 bg-dark-bg border border-dark-border rounded-lg text-xs text-gray-300">OneDrive</span>
        </div>


        <div class="space-y-3 mb-6">
            @foreach($resource->files as $link)
                @if($link->is_external)
                <div wire:key="link-{{ $link->id }}" class="flex items-center justify-between p-4 bg-dark-bg border border-dark-border rounded-lg">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg bg-purple-500/10 text-purple-500 flex items-center justify-center text-xl">
                            <ion-icon wire:ignore name="link"></ion-icon>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-sm">{{ $link->file_name }}</h4>
                            <a href="{{ $link->external_url }}" target="_blank" class="text-xs text-gold-400 hover:underline truncate max-w-[200px] block">{{ $link->external_url }}</a>
                        </div>
                    </div>
                    <button type="button" wire:click="deleteFile({{ $link->id }})" wire:confirm="¿Estás seguro de eliminar este enlace?" class="p-2 text-gray-400 hover:text-red-500 bg-dark-hover rounded-lg transition-colors">
                        <span wire:loading.remove wire:target="deleteFile({{ $link->id }})"><ion-icon wire:ignore name="trash"></ion-icon></span>
                        <span wire:loading wire:target="deleteFile({{ $link->id }})"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon></span>
                    </button>
                </div>
                @endif
            @endforeach
        </div>

        <div class="flex flex-col sm:flex-row gap-2 mb-4">
            <input type="url" wire:model="new_link_url" placeholder="https://mega.nz/..." class="flex-1 bg-dark-input border border-dark-border rounded-lg px-4 py-2.5 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors">
            <input type="text" wire:model="new_link_name" placeholder="Nombre (ej. Mega)" class="w-full sm:w-40 bg-dark-input border border-dark-border rounded-lg px-4 py-2.5 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors">
            <button type="button" wire:click="addExternalLink()" class="px-5 py-2.5 bg-gold-400 text-black font-bold rounded-lg text-sm hover:bg-gold-500 transition-colors whitespace-nowrap flex items-center justify-center gap-2">
                <span wire:loading.remove wire:target="addExternalLink">Añadir</span>
                <span wire:loading wire:target="addExternalLink"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon></span>
            </button>
        </div>
        @error('new_link_url') <span class="text-xs text-red-500 mb-2 block">{{ $message }}</span> @enderror
        @error('new_link_name') <span class="text-xs text-red-500 mb-2 block">{{ $message }}</span> @enderror


        <div class="p-4 bg-gradient-to-r from-green-500/10 to-emerald-500/10 border border-green-500/20 rounded-lg">
            <div class="flex items-start gap-3">
                <ion-icon wire:ignore name="cash" class="text-green-500 text-xl flex-shrink-0 mt-0.5"></ion-icon>
                <div class="text-sm">
                    <p class="text-green-400 font-bold mb-1">💡 ¡Monetiza tus enlaces!</p>
                    <p class="text-gray-400 text-xs mb-2">
                        ¿Quieres ganar dinero extra por cada descarga? Usa nuestro acortador
                        <a href="https://moneclic.com" target="_blank" class="text-gold-400 hover:underline font-bold">moneclic.com</a>
                        para monetizar tus enlaces y ganar por cada clic y vista.
                    </p>
                    <a href="https://moneclic.com" target="_blank" class="inline-flex items-center gap-1 text-xs text-green-400 hover:text-green-300 font-medium">
                        <ion-icon wire:ignore name="open-outline"></ion-icon>
                        Ir a moneclic.com
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


