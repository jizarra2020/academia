<div>
    <form wire:submit.prevent="processPayment" class="mt-4 bg-dark-bg/30 p-4 border border-dark-border rounded-xl shadow-inner">
        <label class="block text-sm font-bold text-white mb-2">Comprobante de Pago</label>
        <p class="text-xs text-gray-400 mb-4">Sube la captura de pantalla o foto del comprobante de transferencia.</p>
        
        <div class="relative">
            <input type="file" wire:model="receipt" id="receipt-{{ $methodId }}" accept="image/*" class="hidden">
            <label for="receipt-{{ $methodId }}" class="cursor-pointer flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-600 rounded-lg hover:border-gold-400 transition-colors bg-dark-bg group">
                
                <div wire:loading wire:target="receipt" class="absolute inset-0 bg-dark-bg/80 flex flex-col items-center justify-center rounded-lg z-10">
                    <ion-icon name="sync" class="text-3xl text-gold-400 animate-spin mb-2"></ion-icon>
                    <span class="text-xs text-gray-300">Cargando imagen...</span>
                </div>

                @if ($receipt)
                    <img src="{{ $receipt->temporaryUrl() }}" class="w-full h-full object-cover rounded-lg opacity-80 group-hover:opacity-100 transition-opacity">
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/50 rounded-lg">
                        <span class="bg-dark-card text-white px-3 py-1 text-xs rounded-full shadow-lg">Cambiar imagen</span>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center pt-5 pb-6 text-gray-400 group-hover:text-gold-400 transition-colors">
                        <ion-icon name="cloud-upload-outline" class="text-3xl mb-2"></ion-icon>
                        <p class="text-sm">Haz clic para subir imagen</p>
                        <p class="text-xs mt-1">PNG, JPG, GIF (Max. 5MB)</p>
                    </div>
                @endif
            </label>
        </div>

        @error('receipt') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
        
        @if (session()->has('error'))
            <div class="mt-4 p-3 bg-red-500/10 border border-red-500/20 text-red-400 text-sm rounded-lg flex items-center gap-2">
                <ion-icon name="alert-circle-outline"></ion-icon>
                {{ session('error') }}
            </div>
        @endif

        <div class="mt-6">
            <button type="submit" class="w-full bg-gradient-to-r from-gold-400 to-gold-600 hover:from-gold-500 hover:to-gold-700 text-black font-bold py-3 rounded-xl shadow-lg shadow-gold-400/20 transform hover:-translate-y-1 transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="processPayment">Reportar Pago y Finalizar Compra</span>
                <span wire:loading wire:target="processPayment" class="flex items-center gap-2">
                    <ion-icon name="sync" class="animate-spin"></ion-icon> Procesando...
                </span>
                <ion-icon name="arrow-forward-outline" wire:loading.remove wire:target="processPayment"></ion-icon>
            </button>
        </div>
    </form>
</div>
