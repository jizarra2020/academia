{{-- Confirmación de pedido gratuito --}}
<section class="bg-dark-card border border-dark-border rounded-2xl p-6 lg:p-8 shadow-xl">
    <h2 class="text-xl font-bold text-white flex items-center gap-2 mb-6">
        <span class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center text-sm font-bold">2</span>
        Confirmación
    </h2>
    <div class="bg-green-900/20 border border-green-700/50 rounded-xl p-6 text-center">
        <div class="w-16 h-16 mx-auto mb-4 bg-green-500/20 rounded-full flex items-center justify-center">
            <ion-icon name="gift-outline" class="text-3xl text-green-400"></ion-icon>
        </div>
        <h3 class="text-lg font-bold text-green-400 mb-2">¡Este contenido es gratis!</h3>
        <p class="text-gray-400 text-sm mb-6">Confirma tu pedido para obtener acceso inmediato.</p>
        <form action="{{ route('orders.free') }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 rounded-xl shadow-lg transform hover:-translate-y-1 transition-all flex items-center justify-center gap-2">
                <ion-icon name="checkmark-circle-outline" class="text-xl"></ion-icon>
                Realizar Pedido Gratis
            </button>
        </form>
    </div>
</section>
