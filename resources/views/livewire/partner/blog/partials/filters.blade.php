<div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8 bg-dark-card border border-dark-border p-4 rounded-xl">
    <div class="relative w-full sm:w-auto">
        <ion-icon wire:ignore name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar artículo..." class="w-full sm:w-64 pl-10 pr-4 py-2 bg-dark-bg border border-dark-border rounded-lg text-sm text-white focus:outline-none focus:border-gold-400 transition-colors">
    </div>
    <select wire:model.live="categoryId" class="w-full sm:w-auto bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-sm text-white focus:outline-none focus:border-gold-400">
        <option value="">Todas las Categorías</option>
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
</div>
