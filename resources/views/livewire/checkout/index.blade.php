<div class="animate-fadeIn">
    <style>
        [x-cloak] { display: none !important; }
        .radio-card:checked + div {
            border-color: #ffc800;
            background-color: rgba(255, 200, 0, 0.05);
        }
        .radio-card:checked + div .check-icon {
            opacity: 1;
            transform: scale(1);
        }
        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 max-w-7xl mx-auto py-12 px-4">
        <div class="flex-1 space-y-8 fade-in">
            <nav class="flex items-center text-sm text-gray-500 mb-4">
                @if($breadcrumb)
                    <a href="{{ $breadcrumb['url'] }}" class="hover:text-gold-400 transition-colors">{{ $breadcrumb['label'] }}</a>
                    <ion-icon name="chevron-forward-outline" class="mx-2"></ion-icon>
                @endif
                <span class="text-white font-medium">Finalizar Compra</span>
            </nav>
            <h1 class="text-3xl font-display font-bold text-white">Finalizar Compra</h1>
            <livewire:checkout.checkout-auth />

            @auth
                @if($requiresProfile)
                    <section class="bg-dark-card/50 border border-dark-border/50 rounded-2xl p-6 lg:p-8">
                        <div class="flex items-center gap-4 text-gray-500">
                            <div class="w-8 h-8 rounded-full bg-gray-700 text-gray-500 flex items-center justify-center text-sm font-bold flex-shrink-0">2</div>
                            <div>
                                <h2 class="text-lg font-bold text-gray-500">Método de Pago</h2>
                                <p class="text-xs text-gray-600">Completa tu teléfono y país en la información de contacto para ver los métodos de pago disponibles en tu región</p>
                            </div>
                        </div>
                    </section>
                @elseif(count($items) > 0 && $total > 0)
                    <section class="bg-dark-card border border-dark-border rounded-2xl p-6 lg:p-8 shadow-xl"
                             id="payment-section-container"
                             x-data="{ step: 1, method: @js($defaultMethod) }">
                        @include('livewire.checkout.partials.payment-methods')
                        @include('livewire.checkout.partials.payment-gateway')
                    </section>
                @elseif(count($items) > 0 && $total == 0)
                    @include('livewire.checkout.partials.free-order')
                @endif
            @else
                <section class="bg-dark-card/50 border border-dark-border/50 rounded-2xl p-6 lg:p-8">
                    <div class="flex items-center gap-4 text-gray-500">
                        <div class="w-8 h-8 rounded-full bg-gray-700 text-gray-500 flex items-center justify-center text-sm font-bold">2</div>
                        <div>
                            <h2 class="text-lg font-bold text-gray-500">Método de Pago</h2>
                            <p class="text-xs text-gray-600">Completa tu información de contacto para continuar</p>
                        </div>
                    </div>
                </section>
            @endauth
        </div>

        <div class="w-full lg:w-[380px] flex-shrink-0 fade-in" style="animation-delay: 0.1s;">
            @include('livewire.checkout.partials.order-summary')
        </div>
    </div>

    @auth
        @if(! $requiresProfile && count($items) > 0 && $total > 0)
            @include('livewire.checkout.partials.payment-scripts')
        @endif
    @endauth
</div>
