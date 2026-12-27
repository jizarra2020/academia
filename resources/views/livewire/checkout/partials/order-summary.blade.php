@php
    use App\Support\CurrencyManager;
@endphp
{{-- Resumen del pedido (sidebar) --}}
<div class="sticky top-24 bg-dark-card border border-dark-border rounded-2xl p-6 shadow-xl">
    <h3 class="text-lg font-bold text-white mb-6 pb-4 border-b border-dark-border">Resumen del Pedido</h3>
    @if(count($items) > 0)
        <div class="space-y-4 mb-6 relative">
            @foreach($items as $cartItem)
            @php
                $item = $cartItem['item'];
                $type = $cartItem['type'];
                $displayTitle = $item->title ?? $item->name ?? 'Sin título';
                $displaySubtitle = match($type) {
                    'course' => 'Curso',
                    'service' => 'Servicio',
                    'service_package' => 'Paquete de Servicio',
                    'resource' => 'Recurso',
                    'prompt' => 'Prompt',
                    'plan' => 'Suscripción',
                    default => ucfirst(str_replace('_', ' ', $type)),
                };
                if ($type === 'service_package' && isset($item->service)) {
                    $displayTitle = $item->service->title;
                    $displaySubtitle = 'Paquete: ' . $item->name . ' · ' . $item->billing_period_label;
                }
                $defaultImage = asset('assets/images/products/default.png');
                $image = match($type) {
                    'course' => $item->thumbnail_url ?? null,
                    'service' => $item->image_url ?? null,
                    'service_package' => $item->service->image_url ?? null,
                    'resource' => $item->image_url ?? null,
                    'prompt' => $item->image_path ? asset('storage/' . $item->image_path) : ($item->image_url ?? null),
                    'plan' => null,
                    default => $item->thumbnail_url ?? $item->image_path ?? $item->image_url ?? null,
                };
                $imageUrl = $image ?: $defaultImage;
            @endphp
            <div class="flex gap-4">
                @if($imageUrl)
                    <div class="w-16 h-16 rounded-lg bg-gray-800 bg-cover bg-center flex-shrink-0" style="background-image: url('{{ $imageUrl }}');"></div>
                @else
                    <div class="w-16 h-16 rounded-lg bg-gray-800 flex items-center justify-center text-white flex-shrink-0">
                        <ion-icon name="image-outline"></ion-icon>
                    </div>
                @endif
                <div class="flex-1">
                    <h4 class="text-sm font-bold text-white leading-tight mb-1">{{ $displayTitle }}</h4>
                    <p class="text-xs text-gray-500 line-clamp-1">
                        {{ $displaySubtitle }}
                        @if(isset($item->selected_plan_name))
                            - {{ $item->selected_plan_name }}
                        @endif
                    </p>
                </div>
                <div class="text-right">
                    @if($cartItem['price'] > 0)
                        @if(!empty($cartItem['original_price']))
                            <p class="text-xs text-gray-500 line-through">{{ CurrencyManager::formatConverted($cartItem['original_price']) }}</p>
                            <p class="text-sm font-bold text-gold-400">{{ CurrencyManager::formatConverted($cartItem['price']) }}</p>
                            <span class="inline-block mt-0.5 text-[10px] font-bold text-red-400 bg-red-500/10 border border-red-500/30 rounded px-1.5 py-0.5">
                                -{{ round((($cartItem['original_price'] - $cartItem['price']) / $cartItem['original_price']) * 100) }}%
                            </span>
                        @else
                            <p class="text-sm font-bold text-gold-400">{{ CurrencyManager::formatConverted($cartItem['price']) }}</p>
                        @endif
                    @else
                        <p class="text-sm font-bold text-green-400">Gratis</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="mb-6 text-center text-gray-500">
            <p>Tu carrito está vacío</p>
        </div>
    @endif
    @php $hasSavings = ($originalTotal ?? 0) > $total; @endphp
    <div class="space-y-3 pt-6 border-t border-dark-border text-sm">
        <div class="flex justify-between text-gray-400">
            <span>Subtotal</span>
            @if($hasSavings)
                <span class="line-through text-gray-500">{{ CurrencyManager::formatConverted($originalTotal) }}</span>
            @elseif($total > 0)
                <span>{{ CurrencyManager::formatConverted($total) }}</span>
            @else
                <span class="text-green-400">Gratis</span>
            @endif
        </div>
        @if($hasSavings)
        <div class="flex justify-between text-red-400 font-semibold">
            <span>Descuento</span>
            <span>-{{ CurrencyManager::formatConverted($originalTotal - $total) }}</span>
        </div>
        <div class="flex justify-between text-green-400 text-xs">
            <span>¡Estás ahorrando un {{ round((($originalTotal - $total) / $originalTotal) * 100) }}%!</span>
        </div>
        @endif
        <div class="flex justify-between text-white font-bold text-xl pt-4 border-t border-dark-border">
            <span>Total a Pagar</span>
            @if($total > 0)
                <span class="text-gold-400">{{ CurrencyManager::formatConverted($total) }}</span>
            @else
                <span class="text-green-400">{{ CurrencyManager::formatConverted(0) }}</span>
            @endif
        </div>
    </div>
</div>
