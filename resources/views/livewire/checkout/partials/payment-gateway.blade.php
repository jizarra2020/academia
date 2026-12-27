{{-- Paso 2: Pasarela seleccionada --}}
<div x-show="step === 2" x-cloak>
    <button type="button" @click="step = 1" class="mb-4 text-gray-400 hover:text-white flex items-center gap-2 text-sm transition-colors">
        <ion-icon name="arrow-back-outline"></ion-icon> Volver a métodos de pago
    </button>

    @if($izipayAvailable)
    <div x-show="method === 'izipay'" x-cloak>
        <h3 class="text-lg font-bold text-white mb-4">Pago con Tarjeta</h3>
        <p class="mb-4 text-sm text-gray-400">Ingresa los datos de tu tarjeta en el formulario seguro:</p>
        <div id="micuentawebstd_rest_wrapper" wire:ignore class="rounded-lg p-4 min-h-[300px] flex items-center justify-center relative border border-dark-border bg-dark-bg/50">
            <style>
                /* Dark Theme Overrides for Izipay */
                .kr-embedded .kr-payment-button {
                    background-color: #fbbf24 !important; /* gold-400 */
                    color: #000000 !important;
                    font-weight: bold !important;
                    border-radius: 0.5rem !important;
                    transition: all 0.3s ease !important;
                }
                .kr-embedded .kr-payment-button:hover {
                    background-color: #f59e0b !important; /* gold-500 */
                }
                .kr-embedded .kr-field-element {
                    background-color: #1a1b26 !important; /* dark-bg usually */
                    border: 1px solid #374151 !important; /* gray-700 */
                    color: #ffffff !important;
                    border-radius: 0.5rem !important;
                }
                .kr-embedded .kr-field-element:focus-within {
                    border-color: #fbbf24 !important; /* gold */
                    box-shadow: 0 0 0 1px #fbbf24 !important;
                }
                .kr-embedded .kr-pan-cursor {
                    color: #ffffff !important;
                }
                .kr-embedded .kr-form-error {
                    color: #ef4444 !important; /* red-500 */
                }
                .kr-embedded .kr-placeholder-color {
                    color: #9ca3af !important; /* gray-400 */
                }
            </style>

            <div id="izipay-loader" class="hidden flex-col items-center">
                <ion-icon name="sync" class="text-3xl text-gold-400 animate-spin mb-2"></ion-icon>
                <span class="text-gray-400 text-sm">Cargando pasarela segura...</span>
            </div>
            <div id="izipay-form-container" class="w-full"></div>
        </div>
    </div>
    @endif

    @if($paypalAvailable)
    <div x-show="method === 'paypal'" x-cloak>
        <h3 class="text-lg font-bold text-white mb-4">Pago con PayPal</h3>
        <p class="mb-2 text-sm text-gray-400">Completa tu pago de forma rápida y segura con tu cuenta PayPal.</p>
        @if($paypalCommissionLabel)
            <p class="mb-6 text-xs text-amber-400">Este método aplica una comisión extra ({{ str_replace('Comisión: ', '', $paypalCommissionLabel) }}) que se suma al total.</p>
        @else
            <div class="mb-4"></div>
        @endif
        <div id="paypal-button-container" wire:ignore class="max-w-md mx-auto"></div>
    </div>
    @endif

    @if($mercadopagoAvailable)
    <div x-show="method === 'mercadopago'" x-cloak>
        <h3 class="text-lg font-bold text-white mb-4">Pago con Mercado Pago</h3>
        <p class="mb-6 text-sm text-gray-400">Serás redirigido a Mercado Pago para completar tu pago de forma segura con Yape, tarjeta u otros medios disponibles. Al finalizar volverás automáticamente a la tienda.</p>
        <div id="mercadopago-error" class="hidden mb-4 p-3 bg-red-500/10 border border-red-500/20 text-red-400 text-sm rounded-lg"></div>
        <button type="button" id="mercadopago-pay-btn" onclick="checkoutPayWithMercadoPago(this)"
                class="w-full max-w-md mx-auto bg-[#00b1ea] hover:bg-[#009ee3] text-white font-bold py-4 rounded-xl shadow-lg transform hover:-translate-y-1 transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
            <ion-icon name="wallet-outline" class="text-xl"></ion-icon>
            Continuar a Mercado Pago
        </button>
    </div>
    @endif

    @foreach($manualMethods as $method)
    <div x-show="method === 'manual_{{ $method->id }}'" x-cloak>
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-8 bg-dark-bg rounded border border-dark-border p-1 flex items-center justify-center">
                @if($method->logo_url)
                    <img src="{{ $method->logo_url }}" alt="{{ $method->name }}" class="h-full object-contain">
                @endif
            </div>
            <h3 class="text-lg font-bold text-white">Pago vía {{ $method->name }}</h3>
        </div>

        <div class="p-5 bg-dark-bg/50 border border-dark-border rounded-lg mb-6">

            @if($method->qr_url)
            <div class="mb-6 text-center">
                <p class="text-xs text-gray-400 mb-3 font-bold uppercase tracking-wider">
                    {{ $method->beneficiary ? $method->beneficiary : 'Código QR para Pago' }}
                </p>
                <div class="inline-block p-2 bg-white rounded-xl shadow-xl">
                    <img src="{{ $method->qr_url }}" alt="QR Code" class="w-48 h-48 object-cover rounded-lg">
                </div>
            </div>
            @elseif($method->beneficiary)
            <div class="mb-6 p-3 bg-dark-card rounded-lg border border-dark-border flex items-center gap-3">
                <div class="bg-gold-400/10 p-2 rounded text-gold-400">
                    <ion-icon name="person"></ion-icon>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Beneficiario</p>
                    <p class="text-white text-sm font-bold">{{ $method->beneficiary }}</p>
                </div>
            </div>
            @endif

            <div class="{{ ($method->qr_url || $method->beneficiary) ? 'mt-4 pt-4 border-t border-dark-border/50' : '' }}">
                <h5 class="text-white font-bold mb-3 text-sm">Instrucciones:</h5>
                <p class="text-gray-300 whitespace-pre-wrap text-sm leading-relaxed">{{ $method->instructions }}</p>
            </div>
        </div>

        @if(count($items) > 0)
            <livewire:checkout.manual-payment-form :methodId="$method->id" :itemType="$items[0]['type']" :itemId="$items[0]['id']" :planIndex="$items[0]['plan_index'] ?? null" :wire:key="'manual-payment-'.$method->id" />
        @endif
    </div>
    @endforeach
</div>
