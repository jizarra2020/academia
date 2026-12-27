@php
    use App\Support\CurrencyManager;
@endphp

<div class="relative" x-data="{ open: false }" @click.away="open = false">

    <button @click="open = !open" class="relative p-2 text-gray-400 hover:text-white transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        @if(count($items) > 0)
            <span class="absolute -top-0.5 -right-0.5 w-5 h-5 bg-gold-400 text-black text-xs font-bold rounded-full flex items-center justify-center">
                {{ count($items) }}
            </span>
        @endif
    </button>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="fixed sm:absolute top-20 sm:top-full left-4 right-4 sm:left-auto sm:right-0 sm:mt-2 sm:w-80 bg-dark-card border border-gray-700 rounded-xl shadow-2xl z-[100]">

        <div class="p-4 border-b border-gray-700 flex justify-between items-center">
            <h4 class="text-sm font-bold text-white">Carrito de Compras</h4>
            @if(count($items) > 0)
                <span class="text-xs text-gray-400">{{ count($items) }} item(s)</span>
            @endif
        </div>

        <div class="max-h-72 overflow-y-auto">
            @if(count($items) > 0)
                @foreach($items as $cartItem)
                    <div class="p-3 border-b border-gray-700/50 hover:bg-dark-hover/30 transition-colors group">
                        <div class="flex gap-3">

                            @if($cartItem['image'])
                                <div class="w-12 h-12 rounded-lg bg-gray-800 bg-cover bg-center flex-shrink-0"
                                     style="background-image: url('{{ $cartItem['image'] }}');"></div>
                            @else
                                <div class="w-12 h-12 rounded-lg bg-gray-800 flex items-center justify-center text-gray-500 flex-shrink-0">
                                    <ion-icon wire:ignore name="image-outline" class="text-xl"></ion-icon>
                                </div>
                            @endif

                            <div class="flex-1 min-w-0">
                                <h5 class="text-sm font-medium text-white truncate">{{ $cartItem['title'] }}</h5>
                                <p class="text-xs text-gray-500">{{ $cartItem['subtitle'] }}</p>
                                <p class="text-sm font-bold mt-1">
                                    @if($cartItem['has_discount'] && $cartItem['original_price'])
                                        <span class="text-gray-500 line-through text-xs mr-1">{{ CurrencyManager::formatConverted($cartItem['original_price']) }}</span>
                                        <span class="text-gold-400">{{ CurrencyManager::formatConverted($cartItem['price']) }}</span>
                                    @else
                                        <span class="text-gold-400">{{ CurrencyManager::formatConverted($cartItem['price']) }}</span>
                                    @endif
                                </p>
                            </div>

                            <button wire:click="removeItem('{{ $cartItem['key'] }}')"
                                    class="opacity-0 group-hover:opacity-100 p-1 text-gray-500 hover:text-red-400 transition-all"
                                    title="Eliminar">
                                <ion-icon wire:ignore name="close-circle" class="text-lg"></ion-icon>
                            </button>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="p-6 text-center">
                    <ion-icon wire:ignore name="cart-outline" class="text-4xl text-gray-600 mb-2"></ion-icon>
                    <p class="text-sm text-gray-400">Tu carrito está vacío</p>
                </div>
            @endif
        </div>

        @if(count($items) > 0)
            <div class="p-4 border-t border-gray-700 space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-400">Total:</span>
                    <span class="text-lg font-bold text-gold-400">{{ CurrencyManager::formatConverted($total) }}</span>
                </div>
                <a href="{{ route('checkout') }}"
                   class="block w-full text-center bg-gold-400 hover:bg-gold-500 text-black font-bold py-2.5 px-4 rounded-lg text-sm transition-colors" wire:navigate>
                    Finalizar Compra
                </a>
            </div>
        @else
            <div class="p-3 border-t border-gray-700 grid grid-cols-2 gap-2">
                <a href="{{ route('courses.index') }}"
                   class="flex items-center justify-center gap-1.5 bg-gray-800 hover:bg-gold-400/10 hover:text-gold-400 text-gray-300 font-medium py-2 px-3 rounded-lg text-xs transition-colors" wire:navigate>
                    <ion-icon wire:ignore name="play-circle-outline" class="text-base"></ion-icon>
                    Cursos
                </a>
                <a href="{{ route('recursos.index') }}"
                   class="flex items-center justify-center gap-1.5 bg-gray-800 hover:bg-gold-400/10 hover:text-gold-400 text-gray-300 font-medium py-2 px-3 rounded-lg text-xs transition-colors" wire:navigate>
                    <ion-icon wire:ignore name="library-outline" class="text-base"></ion-icon>
                    Recursos
                </a>
                <a href="{{ route('services.index') }}"
                   class="flex items-center justify-center gap-1.5 bg-gray-800 hover:bg-gold-400/10 hover:text-gold-400 text-gray-300 font-medium py-2 px-3 rounded-lg text-xs transition-colors" wire:navigate>
                    <ion-icon wire:ignore name="briefcase-outline" class="text-base"></ion-icon>
                    Servicios
                </a>
                <a href="{{ route('pricing') }}"
                   class="flex items-center justify-center gap-1.5 bg-gray-800 hover:bg-gold-400/10 hover:text-gold-400 text-gray-300 font-medium py-2 px-3 rounded-lg text-xs transition-colors" wire:navigate>
                    <ion-icon wire:ignore name="pricetags-outline" class="text-base"></ion-icon>
                    Precios
                </a>
            </div>
        @endif
    </div>
</div>
