@php
    use App\Support\CurrencyManager;
@endphp
<div class="min-h-screen bg-dark-bg flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="bg-dark-card border border-dark-border rounded-2xl p-8 text-center">

            <div class="w-20 h-20 bg-green-500/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <ion-icon name="checkmark-circle" class="text-6xl text-green-400"></ion-icon>
            </div>


            <h1 class="text-2xl font-bold text-white mb-2">¡Pago Completado!</h1>
            <p class="text-gray-400 mb-6">Tu compra se ha procesado exitosamente</p>


            <div class="bg-dark-bg border border-dark-border rounded-lg p-4 mb-6 text-left">
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-500">ID de Transacción:</span>
                    <span class="text-white font-mono">#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-500">Monto:</span>
                    <span class="text-white font-bold">{{ CurrencyManager::formatRaw($transaction->amount, $transaction->currency) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Método:</span>
                    <span class="text-white">{{ ucfirst($transaction->payment_method ?? 'PayPal') }}</span>
                </div>
            </div>


            <div class="space-y-3">
                @if($transaction->simple_item_type === 'course' && $transaction->item && $transaction->item->slug)
                <a href="{{ route('courses.learn', $transaction->item->slug) }}" class="block w-full bg-gold-400 hover:bg-gold-500 text-black font-bold py-3 rounded-xl transition-all">
                    Ir al Curso
                </a>
                @endif

                <a href="{{ route('account.purchases') }}" class="block w-full bg-dark-bg border border-dark-border hover:bg-dark-hover text-white font-bold py-3 rounded-xl transition-all">
                    Ver Mis Compras
                </a>

                <a href="{{ route('home') }}" class="block text-gray-400 hover:text-white transition-colors text-sm">
                    Volver al Inicio
                </a>
            </div>
        </div>
    </div>
</div>
