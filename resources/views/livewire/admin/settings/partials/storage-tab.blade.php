<div class="space-y-6 animate-fade-in max-w-4xl">
    <div class="bg-dark-card border border-dark-border p-6 rounded-xl space-y-6">
        <div class="flex items-center gap-3 border-b border-gray-700 pb-4 mb-4 justify-between">
            <div class="flex items-center gap-3">
                <ion-icon name="cloud-upload" class="text-blue-400 text-2xl"></ion-icon>
                <div>
                    <h3 class="text-lg font-bold text-white">Bunny CDN</h3>
                    <p class="text-xs text-gray-500">Configuración para entrega rápida de archivos estáticos</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-gray-400 uppercase mr-2">{{ $bunny_active ? 'Activado' : 'Desactivado' }}</span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="bunny_active" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>
        </div>

        <div class="space-y-6 transition-opacity duration-300 {{ $bunny_active ? 'opacity-100' : 'opacity-50 pointer-events-none' }}">
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">API Key (Storage)</label>
                    <input type="password" wire:model="bunny_api_key" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 mb-2">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Hostname</label>
                        <input type="text" wire:model="bunny_hostname" placeholder="storage.bunnycdn.com" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Ruta Remota Base (Folder)</label>
                        <input type="text" wire:model="bunny_base_path" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Pull Zone Name</label>
                        <input type="text" wire:model="bunny_pull_zone" placeholder="https://cdn.elitmaster.com" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Storage Zone Name (Username)</label>
                        <input type="text" wire:model="bunny_storage_zone" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-dark-card border border-dark-border p-6 rounded-xl space-y-6">
        <div class="flex items-center gap-3 border-b border-gray-700 pb-4 mb-4">
            <ion-icon name="videocam" class="text-purple-400 text-2xl"></ion-icon>
            <div>
                <h3 class="text-lg font-bold text-white">Bunny Stream</h3>
                <p class="text-xs text-gray-500">Configuración para streaming de video seguro</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Stream Library ID</label>
                <input type="text" wire:model="bunny_stream_library_id" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Stream API Key</label>
                <input type="password" wire:model="bunny_stream_api_key" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Public Stream CDN Hostname</label>
                <input type="text" wire:model="bunny_stream_hostname" placeholder="video.example.com" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                <p class="text-[10px] text-gray-500 mt-1">Hostname personalizado para entregar el contenido de video (opcional).</p>
            </div>
        </div>
    </div>

    <div class="bg-dark-card border border-dark-border p-6 rounded-xl space-y-6">
        <div class="flex items-center gap-3 border-b border-gray-700 pb-4 mb-4 justify-between">
            <div class="flex items-center gap-3">
                <ion-icon name="image" class="text-green-400 text-2xl"></ion-icon>
                <div>
                    <h3 class="text-lg font-bold text-white">Optimización de Imágenes (AVIF)</h3>
                    <p class="text-xs text-gray-500">Comprime automáticamente las imágenes subidas para ahorrar espacio y ancho de banda</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-gray-400 uppercase mr-2">{{ $image_optimization_enabled ? 'Activado' : 'Desactivado' }}</span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="image_optimization_enabled" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                </label>
            </div>
        </div>

        <div class="space-y-4 transition-opacity duration-300 {{ $image_optimization_enabled ? 'opacity-100' : 'opacity-50 pointer-events-none' }}">
            <div class="bg-green-500/10 border border-green-500/20 p-4 rounded-lg">
                <div class="flex items-start gap-3">
                    <ion-icon name="flash" class="text-green-400 text-xl shrink-0 mt-0.5"></ion-icon>
                    <div>
                        <p class="text-sm text-green-400 font-medium">Ahorro significativo de ancho de banda</p>
                        <p class="text-xs text-gray-400 mt-1">Las imágenes PNG/JPG se convertirán automáticamente a formato AVIF, reduciendo su tamaño hasta un 90% sin pérdida visible de calidad.</p>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Calidad de Compresión ({{ $image_optimization_quality }}%)</label>
                <input type="range" wire:model.live="image_optimization_quality" min="40" max="90" step="5" class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer accent-green-500">
                <div class="flex justify-between text-xs text-gray-500 mt-1">
                    <span>40% (Máxima compresión)</span>
                    <span>90% (Máxima calidad)</span>
                </div>
                <p class="text-[10px] text-gray-500 mt-2">Recomendado: 60-75% para un buen balance entre calidad y tamaño.</p>
            </div>
        </div>
    </div>
</div>
