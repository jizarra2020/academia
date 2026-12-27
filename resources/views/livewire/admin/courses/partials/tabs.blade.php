<div class="border-b border-dark-border">
    <nav class="flex gap-6">
        <button wire:click="switchTab('courses')" class="py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 border-b-2 {{ $activeTab === 'courses' ? 'border-gold-400 text-gold-400' : 'border-transparent text-gray-500 hover:text-white' }}">
            <ion-icon wire:ignore name="school-outline" class="text-lg"></ion-icon> Listado de Cursos
        </button>
        <button wire:click="switchTab('categories')" class="py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 border-b-2 {{ $activeTab === 'categories' ? 'border-gold-400 text-gold-400' : 'border-transparent text-gray-500 hover:text-white' }}">
            <ion-icon wire:ignore name="grid-outline" class="text-lg"></ion-icon> Categorías
        </button>
    </nav>
</div>
