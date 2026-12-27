<div class="flex gap-2 overflow-x-auto category-scroll pb-3 mb-8 border-b border-gray-800">
    <button wire:click="selectCategory(null)" class="px-4 py-2 {{ is_null($selectedCategory) ? 'bg-gold-400 text-black' : 'bg-dark-card border border-gray-700 text-gray-400 hover:text-white hover:border-gray-600' }} font-bold text-sm whitespace-nowrap transition-colors rounded-full flex items-center gap-2">
        <ion-icon wire:ignore name="time-outline"></ion-icon>
        Recientes
    </button>
    @foreach($this->mainCategories as $category)
    <button wire:key="main-cat-{{ $category->id }}" wire:click="selectCategory({{ $category->id }})" class="px-4 py-2 {{ $selectedCategory == $category->id ? 'bg-gold-400 text-black' : 'bg-dark-card border border-gray-700 text-gray-400 hover:text-white hover:border-gray-600' }} font-medium text-sm whitespace-nowrap transition-colors rounded-full">
        {{ $category->name }}
    </button>
    @endforeach
</div>
