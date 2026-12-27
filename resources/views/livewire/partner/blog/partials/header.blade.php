<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Mis Blogs</h1>
        <p class="text-gray-400 text-sm">Gestiona tus artículos y noticias.</p>
    </div>
    <button wire:click="openModal" class="flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-black px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-gold-400/20 hover:-translate-y-1">
        <ion-icon wire:ignore name="add-circle"></ion-icon>
        Crear Nuevo Blog
    </button>
</div>
