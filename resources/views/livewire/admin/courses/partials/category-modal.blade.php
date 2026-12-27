@if($showCategoryModal)
    <div class="fixed inset-0 z-[60] flex items-center justify-center">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="$set('showCategoryModal', false)"></div>
        <div class="relative w-full max-w-md bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
            <h3 class="text-xl font-bold text-white mb-4">{{ $isEditMode ? 'Editar Categoría' : 'Nueva Categoría de Curso' }}</h3>
            
            <form wire:submit="saveCategory" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre</label>
                    <input type="text" wire:model="categoryName" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: Negocios">
                    @error('categoryName') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Categoría Padre (Opcional)</label>
                    <select wire:model="categoryParentId" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 cursor-pointer">
                        <option value="">Ninguna (Categoría Principal)</option>
                        @foreach($parentCategories as $cat)
                            {{-- Prevent assigning a category to itself --}}
                            @if(!$isEditMode || $cat->id !== $categoryId)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endif
                        @endforeach
                    </select>
                    <p class="text-[10px] text-gray-500 mt-1">Selecciona una padre para crear una subcategoría.</p>
                    @error('categoryParentId') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Imagen (Opcional)</label>
                    <input type="file" wire:model="categoryImage" accept=".jpg,.jpeg,.png,.webp,.svg,.gif,.avif" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-gray-300 focus:outline-none focus:border-gold-400 text-xs file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-400 file:text-black hover:file:bg-gold-500">
                    
                    <div wire:loading wire:target="categoryImage" class="text-gold-400 text-xs mt-2 font-medium">
                        Subiendo imagen...
                    </div>

                    @if ($categoryImage)
                        <div class="mt-2 relative inline-block">
                            <img src="{{ $categoryImage->temporaryUrl() }}" class="h-16 w-16 object-cover rounded border border-dark-border">
                        </div>
                    @endif
                    
                    <p class="text-[10px] text-gray-500 mt-1">Formatos permitidos: jpg, jpeg, png, webp. Máx. {{ round((\App\Models\Setting::get('max_image_size') ?? 10240) / 1024) }}MB</p>
                    @error('categoryImage') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div class="pt-2 flex gap-3">
                    <button type="button" wire:click="$set('showCategoryModal', false)" class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                    <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-gold-400 text-black font-bold hover:bg-gold-500 transition-colors flex items-center justify-center gap-2">
                        <span wire:loading.remove wire:target="saveCategory">Guardar</span>
                        <span wire:loading wire:target="saveCategory">Guardando...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
