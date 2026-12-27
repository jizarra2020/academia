<div class="bg-dark-card border border-dark-border rounded-xl p-6">
    <h2 class="text-lg font-bold text-white mb-4">Estado de Publicación</h2>
    <div class="flex flex-col gap-3">
        <label class="cursor-pointer">
            <input type="radio" wire:model="status" value="draft" class="peer hidden">
            <div class="p-3 rounded-xl border border-dark-border bg-dark-bg peer-checked:border-gold-400 peer-checked:bg-gold-400/10 transition-all flex items-center gap-3">
                <ion-icon wire:ignore name="document-outline" class="text-xl"></ion-icon>
                <div>
                    <span class="block font-bold text-white text-sm">Borrador</span>
                    <span class="text-xs text-gray-500">Solo tú puedes verlo</span>
                </div>
            </div>
        </label>
        
        @if(auth()->user()->auto_publish)
        <label class="cursor-pointer">
            <input type="radio" wire:model="status" value="published" class="peer hidden">
            <div class="p-3 rounded-xl border border-dark-border bg-dark-bg peer-checked:border-gold-400 peer-checked:bg-gold-400/10 transition-all flex items-center gap-3">
                <ion-icon wire:ignore name="checkmark-circle-outline" class="text-xl"></ion-icon>
                <div>
                    <span class="block font-bold text-white text-sm">Publicar</span>
                    <span class="text-xs text-gray-500">Visible para todos</span>
                </div>
            </div>
        </label>
        @else
        <label class="cursor-pointer">
            <input type="radio" wire:model="status" value="pending" class="peer hidden">
            <div class="p-3 rounded-xl border border-dark-border bg-dark-bg peer-checked:border-gold-400 peer-checked:bg-gold-400/10 transition-all flex items-center gap-3">
                <ion-icon wire:ignore name="time-outline" class="text-xl"></ion-icon>
                <div>
                    <span class="block font-bold text-white text-sm">Enviar a Revisión</span>
                    <span class="text-xs text-gray-500">Pendiente de aprobación</span>
                </div>
            </div>
        </label>
        
        @if($post->status === 'published')
        <label class="cursor-pointer">
            <input type="radio" wire:model="status" value="published" class="peer hidden">
            <div class="p-3 rounded-xl border border-dark-border bg-dark-bg peer-checked:border-gold-400 peer-checked:bg-gold-400/10 transition-all flex items-center gap-3">
                <ion-icon wire:ignore name="checkmark-circle-outline" class="text-xl"></ion-icon>
                <div>
                    <span class="block font-bold text-white text-sm">Publicado</span>
                    <span class="text-xs text-gray-500">Visible para todos</span>
                </div>
            </div>
        </label>
        @endif
        @endif
    </div>
    @error('status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
</div>
