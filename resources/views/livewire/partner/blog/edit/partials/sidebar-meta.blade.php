<div class="bg-dark-card border border-dark-border rounded-xl p-6 space-y-6">
    <div>
        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Categoría</label>
        <select wire:model="category_id" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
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
        @error('category_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Etiquetas (Separadas por comas)</label>
        <input type="text" wire:model="tags" placeholder="Ej: IA, Tecnología, Futuro, Marketing" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors">
        <p class="text-xs text-gray-500 mt-1">Las etiquetas mejoran la visibilidad de tu artículo</p>
        @error('tags') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
    </div>
</div>
