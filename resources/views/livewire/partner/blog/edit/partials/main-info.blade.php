<div class="bg-dark-card border border-dark-border rounded-xl p-6">
    <div class="space-y-6">
        <div>
            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Título del Artículo</label>
            <input type="text" wire:model="title" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors text-lg font-bold">
            @error('title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Descripción Corta (SEO)</label>
            <textarea wire:model="excerpt" rows="3" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white resize-none focus:outline-none focus:border-gold-400 transition-colors"></textarea>
            @error('excerpt') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
