@php
    use App\Support\CurrencyManager;
@endphp
{{-- Paso 1: Selección de método de pago --}}
<div x-show="step === 1">
    <h2 class="text-xl font-bold text-white flex items-center gap-2 mb-6">
        <span class="w-8 h-8 rounded-full bg-gold-400 text-black flex items-center justify-center text-sm font-bold">2</span>
        Selecciona tu Método de Pago
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        @if($izipayAvailable)
        <label class="block relative cursor-pointer group h-full">
            <input type="radio" name="payment_method" value="izipay" class="radio-card sr-only" x-model="method">
            <div class="flex flex-col items-center justify-center p-6 border border-dark-border rounded-xl hover:border-red-500 transition-all bg-dark-bg/50 h-full text-center relative">
                <div class="w-full flex justify-end absolute top-3 right-3">
                    <div class="w-5 h-5 rounded-full border-2 border-gray-600 flex items-center justify-center check-icon opacity-0 transform scale-50 transition-all duration-300">
                        <div class="w-2.5 h-2.5 rounded-full bg-gold-400"></div>
                    </div>
                </div>
                <div class="w-24 h-12 rounded-lg bg-red-900/10 flex items-center justify-center overflow-hidden border border-dark-border mb-4">
                    <img src="{{ asset('assets/images/icons/payments/pago-con-tarjetas.jpg') }}" alt="EasyPay" class="h-full object-contain p-1">
                </div>
                <div>
                    <p class="font-bold text-white mb-1">Tarjeta de Crédito / Débito</p>
                    <p class="text-xs text-gray-500">Procesado seguro vía EasyPay</p>
                </div>
            </div>
        </label>
        @endif

        @if($paypalAvailable)
        <label class="block relative cursor-pointer group h-full">
            <input type="radio" name="payment_method" value="paypal" class="radio-card sr-only" x-model="method">
            <div class="flex flex-col items-center justify-center p-6 border border-dark-border rounded-xl hover:border-blue-500 transition-all bg-dark-bg/50 h-full text-center relative">
                <div class="w-full flex justify-end absolute top-3 right-3">
                    <div class="w-5 h-5 rounded-full border-2 border-gray-600 flex items-center justify-center check-icon opacity-0 transform scale-50 transition-all duration-300">
                        <div class="w-2.5 h-2.5 rounded-full bg-gold-400"></div>
                    </div>
                </div>
                <div class="w-24 h-12 rounded-lg bg-blue-900/10 flex items-center justify-center overflow-hidden border border-dark-border mb-4">
                    <img src="{{ asset('assets/images/icons/payments/paypal.webp') }}" alt="PayPal" class="h-full object-contain p-1">
                </div>
                <div>
                    <p class="font-bold text-white mb-1">PayPal</p>
                    <p class="text-xs text-gray-500">Paga rápido con tu cuenta PayPal</p>
                    @if($paypalCommissionLabel)
                        <p class="text-[10px] text-amber-400 mt-1">{{ $paypalCommissionLabel }}</p>
                    @endif
                </div>
            </div>
        </label>
        @endif

        @if($mercadopagoAvailable)
        <label class="block relative cursor-pointer group h-full">
            <input type="radio" name="payment_method" value="mercadopago" class="radio-card sr-only" x-model="method">
            <div class="flex flex-col items-center justify-center p-6 border border-dark-border rounded-xl hover:border-sky-500 transition-all bg-dark-bg/50 h-full text-center relative">
                <div class="w-full flex justify-end absolute top-3 right-3">
                    <div class="w-5 h-5 rounded-full border-2 border-gray-600 flex items-center justify-center check-icon opacity-0 transform scale-50 transition-all duration-300">
                        <div class="w-2.5 h-2.5 rounded-full bg-gold-400"></div>
                    </div>
                </div>
                <div class="w-24 h-12 rounded-lg bg-sky-900/10 flex items-center justify-center overflow-hidden border border-dark-border mb-4">
                    <img src="https://placehold.co/100x40/1a1b26/00b1ea?text=Mercado+Pago" alt="Mercado Pago" class="h-full object-contain p-1">
                </div>
                <div>
                    <p class="font-bold text-white mb-1">Mercado Pago</p>
                    <p class="text-xs text-gray-500">Yape, tarjetas y más vía Mercado Pago</p>
                </div>
            </div>
        </label>
        @endif

        @foreach($manualMethods as $method)
        <label class="block relative cursor-pointer group h-full">
            <input type="radio" name="payment_method" value="manual_{{ $method->id }}" class="radio-card sr-only" x-model="method">
            <div class="flex flex-col items-center justify-center p-6 border border-dark-border rounded-xl hover:border-gold-400 transition-all bg-dark-bg/50 h-full text-center relative">
                <div class="w-full flex justify-end absolute top-3 right-3">
                    <div class="w-5 h-5 rounded-full border-2 border-gray-600 flex items-center justify-center check-icon opacity-0 transform scale-50 transition-all duration-300">
                        <div class="w-2.5 h-2.5 rounded-full bg-gold-400"></div>
                    </div>
                </div>
                <div class="w-24 h-12 rounded-lg bg-dark-card flex items-center justify-center overflow-hidden border border-dark-border mb-4">
                    @if($method->logo_url)
                        <img src="{{ $method->logo_url }}" alt="{{ $method->name }}" class="h-full object-contain p-1">
                    @else
                        <img src="https://placehold.co/100x40/1a1b26/ffffff?text=Logo+{{ urlencode($method->name) }}" alt="{{ $method->name }}" class="h-full object-contain p-1">
                    @endif
                </div>
                <div>
                    <p class="font-bold text-white mb-1">{{ $method->name }}</p>
                    <p class="text-xs text-gray-500">
                        @if($method->commission_type !== 'none')
                            Comisión: {{ $method->commission_type === 'fixed' ? CurrencyManager::formatConverted($method->commission_value) : number_format($method->commission_value, 2) . '%' }}
                        @else
                            Sin comisión extra
                        @endif
                    </p>
                </div>
            </div>
        </label>
        @endforeach

        @if(! $izipayAvailable && ! $paypalAvailable && ! $mercadopagoAvailable && $manualMethods->isEmpty())
        <div class="rounded-xl border border-amber-500/20 bg-amber-500/10 p-4">
            <p class="text-sm font-semibold text-amber-300">No hay pasarelas disponibles para {{ $activeCurrency }}.</p>
            <p class="text-xs text-amber-100/70 mt-1">Revisa en ajustes qué monedas acepta cada pasarela o cambia la moneda activa antes de continuar.</p>
        </div>
        @endif
    </div>

    @if($izipayAvailable || $paypalAvailable || $mercadopagoAvailable || $manualMethods->isNotEmpty())
    <button type="button"
            @click="if (method) { step = 2; $nextTick(() => window.checkoutInitGateway(method)) }"
            class="w-full bg-gradient-to-r from-gold-400 to-gold-600 hover:from-gold-500 hover:to-gold-700 text-black font-bold py-4 rounded-xl shadow-lg shadow-gold-400/20 transform hover:-translate-y-1 transition-all flex items-center justify-center gap-2">
        Continuar con el pago
        <ion-icon name="arrow-forward-outline" class="text-xl"></ion-icon>
    </button>
    @endif
</div>
