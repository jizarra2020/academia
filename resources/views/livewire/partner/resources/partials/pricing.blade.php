<div x-show="activeTab === 'pricing'" x-data="{ isFree: {{ $resource->price == 0 ? 'true' : 'false' }} }" x-init="$watch('isFree', val => { if(val) { $wire.set('price', 0); $wire.set('regular_price', 0); } })" id="view-pricing" class="max-w-4xl mx-auto space-y-8" style="display: none;">
    <div class="bg-dark-card border border-dark-border rounded-xl p-6 relative overflow-hidden flex flex-col md:flex-row gap-6 justify-between items-start md:items-center">
    <div>
        <h2 class="text-lg font-bold text-white flex items-center gap-2">
            <ion-icon wire:ignore name="gift" class="text-green-400"></ion-icon>
            Recurso Gratuito (Free)
        </h2>
        <p class="text-sm text-gray-400 mt-1">
            Habilitar descarga gratuita para cualquier usuario registrado.
        </p>
    </div>
    <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
        <input type="checkbox" x-model="isFree" id="toggle-free" value="1" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer transition-all duration-300 left-0 border-gray-600"/>
        <label for="toggle-free" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-600 cursor-pointer"></label>
    </div>
    </div>
    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8 relative">
        <div x-show="isFree" class="absolute inset-0 bg-dark-bg/80 z-10 flex items-center justify-center backdrop-blur-sm rounded-xl">
            <div class="bg-dark-card border border-gold-400 p-4 rounded-lg text-center shadow-xl">
                <ion-icon wire:ignore name="gift" class="text-4xl text-gold-400 mb-2"></ion-icon>
                <h3 class="font-bold text-white">Este recurso es GRATIS</h3>
                <p class="text-xs text-gray-400">Los campos de precio están deshabilitados.</p>
            </div>
        </div>
        <h2 class="text-xl font-bold text-white mb-6">Precios de Venta Individual</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-400 mb-2">Precio Regular ($)</label>
            <input type="number" wire:model="regular_price" id="price-regular" step="0.01" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors font-bold text-lg">
            <p class="text-xs text-gray-500 mt-1">Precio tachado (referencia)</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-400 mb-2">Precio de Venta ($)</label>
                <input type="number" wire:model="price" id="price-sale" step="0.01" class="w-full bg-dark-input border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors font-bold text-lg">
                <p class="text-[10px] text-green-400 mt-1">Precio final para el usuario</p>
        </div>
    </div>
    </div>
</div>
