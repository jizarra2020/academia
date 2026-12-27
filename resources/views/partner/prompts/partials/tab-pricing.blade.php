
<div id="view-pricing" class="max-w-4xl mx-auto space-y-8 hidden animate-fade-in">
     <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8">
        <h2 class="text-xl font-bold text-white mb-6">Precio de Venta Individual</h2>
        <div class="flex flex-col sm:flex-row gap-4 mb-8">
             <label class="flex-1 cursor-pointer">
                <input type="radio" name="price_type" value="free" class="peer hidden" {{ ($prompt->price ?? 0) <= 0 ? 'checked' : '' }} onclick="togglePricing('free')">
                <div class="h-full p-4 rounded-xl border border-dark-border bg-dark-bg peer-checked:border-gold-400 peer-checked:bg-gold-400/10 transition-all text-center flex flex-col items-center justify-center gap-2">
                    <ion-icon name="gift" class="text-2xl mb-1"></ion-icon>
                    <div>
                        <span class="block font-bold text-white">Gratis</span>
                        <span class="text-xs text-gray-500">Para ganar seguidores</span>
                    </div>
                </div>
            </label>
            <label class="flex-1 cursor-pointer">
                <input type="radio" name="price_type" value="paid" class="peer hidden" {{ ($prompt->price ?? 0) > 0 ? 'checked' : '' }} onclick="togglePricing('paid')">
                <div class="h-full p-4 rounded-xl border border-dark-border bg-dark-bg peer-checked:border-gold-400 peer-checked:bg-gold-400/10 transition-all text-center flex flex-col items-center justify-center gap-2">
                    <ion-icon name="pricetag" class="text-2xl mb-1"></ion-icon>
                    <div>
                        <span class="block font-bold text-white">De Pago</span>
                        <span class="text-xs text-gray-500">Venta única</span>
                    </div>
                </div>
            </label>
        </div>
        <div id="pricing-paid" class="{{ ($prompt->price ?? 0) > 0 ? '' : 'hidden' }} animate-fade-in">
             <label class="block text-sm font-medium text-gray-400 mb-2">Precio ($ USD)</label>
             <div class="relative">
                 <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold">$</span>
                 <input type="number" id="prompt-price" value="{{ $prompt->price ?? '2.99' }}" step="0.01" min="0" class="w-full bg-dark-input border border-dark-border rounded-lg pl-8 pr-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors font-bold text-lg">
             </div>
             <p class="text-[10px] text-gray-500 mt-2">Plataforma cobra 10% de comisión por venta.</p>
        </div>
    </div>
</div>
