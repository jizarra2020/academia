<div class="flex items-center justify-between mb-8">
    <div class="flex items-center gap-4">
        <a href="{{ route('partner.blog.index') }}" class="text-gray-400 hover:text-white transition-colors">
            <ion-icon wire:ignore name="arrow-back" class="text-2xl"></ion-icon>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-white">{{ $title }}</h1>
            <p class="text-sm text-gray-500">Editando artículo</p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        @php
            $statusBadges = [
                'published' => ['bg' => 'bg-green-500', 'text' => 'Publicado'],
                'pending' => ['bg' => 'bg-yellow-500', 'text' => 'En Revisión'],
                'draft' => ['bg' => 'bg-gray-500', 'text' => 'Borrador'],
                'rejected' => ['bg' => 'bg-red-500', 'text' => 'Rechazado'],
            ];
            $badge = $statusBadges[$post->status] ?? $statusBadges['draft'];
        @endphp
        <span class="{{ $badge['bg'] }} text-white text-xs font-bold px-3 py-1 rounded-full">{{ $badge['text'] }}</span>
        <button type="submit" class="flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-black px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-gold-400/20" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="save"><ion-icon wire:ignore name="save"></ion-icon> Guardar</span>
            <span wire:loading wire:target="save"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon> Guardando...</span>
        </button>
    </div>
</div>
