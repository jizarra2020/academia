<div class="bg-dark-card border border-dark-border rounded-xl p-6">
    <h2 class="text-lg font-bold text-white mb-4">Imagen de Portada</h2>
    <div class="flex flex-col gap-4">
        <div class="w-full aspect-video rounded-xl overflow-hidden border border-dark-border bg-dark-bg flex items-center justify-center relative" wire:loading.class="opacity-50" wire:target="newImage">
            <div wire:loading wire:target="newImage" class="absolute inset-0 z-10 flex items-center justify-center bg-black/50">
                <ion-icon wire:ignore name="sync" class="text-white text-2xl animate-spin"></ion-icon>
            </div>
            @if($newImage)
                <img src="{{ $newImage->temporaryUrl() }}" class="w-full h-full object-cover">
            @elseif($post->image_path)
                <img src="{{ $post->image_url ?? asset('storage/' . $post->image_path) }}" class="w-full h-full object-cover">
            @else
                <div class="text-center">
                    <ion-icon wire:ignore name="image-outline" class="text-3xl text-gray-600"></ion-icon>
                    <p class="text-xs text-gray-500 mt-1">Sin imagen</p>
                </div>
            @endif
        </div>
        <div>
            <p class="text-xs text-gray-400 mb-3 text-center">Sube una imagen atractiva. Recomendado: 1200x630px</p>
            <input type="file" wire:model.live="newImage" id="image-input" accept="image/*" class="hidden">
            <button type="button" onclick="document.getElementById('image-input').click()" class="w-full px-4 py-2 bg-dark-hover text-white rounded-lg text-sm font-bold hover:bg-dark-border transition-colors flex items-center justify-center gap-2">
                <ion-icon wire:ignore name="cloud-upload"></ion-icon> Subir Imagen
            </button>
            @error('newImage') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
