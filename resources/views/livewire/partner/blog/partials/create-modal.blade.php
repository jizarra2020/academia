@if($showModal)
<div class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm"></div>
    <div class="bg-dark-card border border-dark-border rounded-2xl w-full max-w-lg shadow-2xl relative z-10">
        <div class="flex items-center justify-between p-6 border-b border-dark-border bg-dark-bg/50 rounded-t-2xl">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <ion-icon wire:ignore name="document-text" class="text-gold-400"></ion-icon>
                <span>Crear Nuevo Artículo</span>
            </h2>
            <button wire:click="closeModal" class="text-gray-400 hover:text-white transition-colors"><ion-icon name="close" class="text-2xl"></ion-icon></button>
        </div>
        <form wire:submit="createPost" class="p-6 space-y-5">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Título del Artículo *</label>
                <input type="text" wire:model="newTitle" required placeholder="Ej. El futuro de la IA" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                @error('newTitle') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Categoría *</label>
                <select wire:model="newCategoryId" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
                    <option value="">Seleccionar...</option>
                    @foreach($categories ?? [] as $category)
                        @if($category->children->count() > 0)
                            <optgroup label="{{ $category->name }}">
                                @foreach($category->children as $child)
                                <option value="{{ $child->id }}">{{ $child->name }}</option>
                                @endforeach
                            </optgroup>
                        @else
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endif
                    @endforeach
                </select>
                @error('newCategoryId') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Imagen de Portada</label>
                <div class="border-2 border-dashed border-dark-border rounded-xl p-6 text-center cursor-pointer hover:border-gold-400 transition-colors bg-dark-bg/50" onclick="document.getElementById('blog-image-input').click()">
                    @if ($newImage)
                        <img src="{{ $newImage->temporaryUrl() }}" class="max-h-32 mx-auto rounded-lg">
                    @else
                        <div>
                            <ion-icon wire:ignore name="image-outline" class="text-4xl text-gray-500 mb-2"></ion-icon>
                            <p class="text-sm text-gray-400">Click para subir imagen</p>
                            <p class="text-xs text-gray-500 mt-1">Recomendado: 1200x630px</p>
                        </div>
                    @endif
                </div>
                <input type="file" wire:model="newImage" id="blog-image-input" accept="image/*" class="hidden">
                @error('newImage') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <p class="text-xs text-gray-500 italic">Después de crear, serás redirigido al editor para agregar el contenido completo.</p>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" wire:click="closeModal" class="px-5 py-2.5 rounded-xl border border-dark-border text-gray-400 font-bold hover:bg-dark-bg hover:text-white transition-all">Cancelar</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gold-400 text-black font-bold hover:bg-gold-500 transition-all shadow-lg shadow-gold-400/20 flex items-center gap-2" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="createPost"><ion-icon wire:ignore name="add-circle"></ion-icon> Crear y Editar</span>
                    <span wire:loading wire:target="createPost"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon> Creando...</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endif
