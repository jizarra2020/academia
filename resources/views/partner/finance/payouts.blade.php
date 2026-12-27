@extends('layouts.partner')

@section('title', 'Historial de Retiros')

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Historial de Retiros</h1>
            <p class="text-gray-400 text-sm">Registro de todas tus solicitudes y pagos de retiro.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('partner.finance.wallet') }}" class="flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-black px-4 py-2 rounded-xl text-sm font-bold transition-all shadow-lg shadow-gold-400/20">
                <ion-icon name="wallet-outline"></ion-icon>
                Ir a Billetera
            </a>
            <button class="flex items-center gap-2 bg-dark-card border border-dark-border hover:bg-dark-hover text-white px-4 py-2 rounded-xl text-sm font-bold transition-all">
                <ion-icon name="cloud-download-outline"></ion-icon>
                Exportar
            </button>
        </div>
    </div>


    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-dark-card border border-dark-border rounded-xl p-5">
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">Total Retirado</p>
            <h3 class="text-2xl font-bold text-white">${{ number_format($totalWithdrawn, 2) }}</h3>
            <p class="text-xs text-gray-500 mt-2">Histórico completo</p>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5">
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">Retiros Completados</p>
            <h3 class="text-2xl font-bold text-green-400">{{ $completedWithdrawals }}</h3>
            <p class="text-xs text-gray-500 mt-2">Pagados exitosamente</p>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5">
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">En Proceso</p>
            <h3 class="text-2xl font-bold text-yellow-400">{{ $pendingWithdrawals }}</h3>
            <p class="text-xs text-gray-500 mt-2">Solicitudes pendientes</p>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5">
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">Promedio por Retiro</p>
            <h3 class="text-2xl font-bold text-white">${{ number_format($avgWithdrawal, 2) }}</h3>
            <p class="text-xs text-gray-500 mt-2">Monto promedio</p>
        </div>
    </div>


    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden mb-8">
        <div class="p-6 border-b border-dark-border flex flex-col xl:flex-row justify-between items-start xl:items-center gap-4">
            <h3 class="font-bold text-white text-lg">Solicitudes de Retiro</h3>
            <form method="GET" action="{{ route('partner.finance.payouts') }}" class="flex flex-wrap gap-2 w-full xl:w-auto justify-end">
                <div class="flex items-center gap-2 bg-dark-bg border border-dark-border rounded-lg px-3 py-2">
                     <span class="text-gray-500 text-xs font-bold">FECHA:</span>
                     <input type="date" name="date_from" value="{{ request('date_from') }}" class="bg-transparent border-none text-gray-300 text-xs focus:ring-0 p-0">
                     <span class="text-gray-600">-</span>
                     <input type="date" name="date_to" value="{{ request('date_to') }}" class="bg-transparent border-none text-gray-300 text-xs focus:ring-0 p-0">
                </div>
                 <select name="status" onchange="this.form.submit()" class="px-3 py-2 text-sm bg-dark-bg text-gray-300 border border-dark-border rounded-lg focus:outline-none focus:border-gold-400">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Todos los Estados</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completado</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendiente</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rechazado</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Procesando</option>
                </select>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-400">
                <thead class="bg-dark-bg text-xs uppercase font-medium text-gray-500">
                    <tr>
                        <th class="px-6 py-4">ID Retiro</th>
                        <th class="px-6 py-4">Fecha Solicitud</th>
                        <th class="px-6 py-4">Método de Pago</th>
                        <th class="px-6 py-4 text-center">Estado</th>
                        <th class="px-6 py-4 text-right">Monto</th>
                        <th class="px-6 py-4 text-center">Comprobante</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                    @forelse($withdrawals as $withdrawal)
                    <tr class="hover:bg-dark-hover/50 transition-colors">
                        <td class="px-6 py-4 font-mono text-xs text-gray-500">#WD-{{ str_pad($withdrawal->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4 text-white">
                            {{ $withdrawal->requested_at->format('d M, Y') }}
                            <span class="text-xs text-gray-500 block">{{ $withdrawal->requested_at->format('H:i') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                @php
                                    $method = $withdrawal->method;
                                    $methodIcons = [
                                        'paypal' => ['logo-paypal', 'PayPal'],
                                        'bank' => ['business-outline', 'Transferencia Bancaria'],
                                        'crypto' => ['logo-bitcoin', 'USDT (TRC20)'],
                                    ];
                                @endphp
                                <ion-icon name="{{ $methodIcons[$method][0] ?? 'wallet-outline' }}" class="text-lg"></ion-icon>
                                <span class="text-xs">{{ $methodIcons[$method][1] ?? ucfirst($method) }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $status = $withdrawal->status;
                                $statusClasses = [
                                    'completed' => 'bg-green-500/10 text-green-400 border-green-500/20',
                                    'pending' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20',
                                    'rejected' => 'bg-red-500/10 text-red-400 border-red-500/20',
                                    'processing' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                ];
                                $statusLabels = [
                                    'completed' => 'Completado',
                                    'pending' => 'Pendiente',
                                    'rejected' => 'Rechazado',
                                    'processing' => 'Procesando',
                                ];
                            @endphp
                            <span class="{{ $statusClasses[$status] }} px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wide border">
                                {{ $statusLabels[$status] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-white font-bold">${{ number_format($withdrawal->amount, 2) }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($withdrawal->status === 'completed' && $withdrawal->transaction_reference)
                            <button onclick="showReceipt('{{ $withdrawal->transaction_reference }}', '{{ $withdrawal->notes }}')" class="text-gray-400 hover:text-gold-400 transition-colors" title="Ver Comprobante">
                                <ion-icon name="document-text-outline" class="text-lg"></ion-icon>
                            </button>
                            @else
                            <span class="text-gray-600">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-dark-bg rounded-full flex items-center justify-center">
                                    <ion-icon name="receipt-outline" class="text-3xl text-gray-600"></ion-icon>
                                </div>
                                <div>
                                    <h4 class="text-white font-bold mb-1">No hay retiros registrados</h4>
                                    <p class="text-gray-500 text-sm">Cuando solicites un retiro, aparecerá aquí.</p>
                                </div>
                                <a href="{{ route('partner.finance.wallet') }}" class="mt-2 text-gold-400 hover:text-gold-300 text-sm font-bold transition-colors">
                                    Ir a Billetera →
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-dark-border bg-dark-bg/30 flex justify-between items-center">
            <span class="text-xs text-gray-500">Mostrando {{ $withdrawals->count() }} de {{ $withdrawals->total() }} retiros</span>
            @if($withdrawals->hasPages())
            <div class="flex gap-2">
                @if($withdrawals->onFirstPage())
                <button class="px-3 py-1 text-xs font-medium text-gray-400 bg-dark-card border border-dark-border rounded hover:text-white hover:border-gray-500 transition-colors disabled:opacity-50" disabled>Anterior</button>
                @else
                <a href="{{ $withdrawals->previousPageUrl() }}" class="px-3 py-1 text-xs font-medium text-gray-400 bg-dark-card border border-dark-border rounded hover:text-white hover:border-gray-500 transition-colors">Anterior</a>
                @endif

                <span class="px-3 py-1 text-xs font-medium text-black bg-gold-400 border border-gold-400 rounded">{{ $withdrawals->currentPage() }}</span>

                @if($withdrawals->hasMorePages())
                <a href="{{ $withdrawals->nextPageUrl() }}" class="px-3 py-1 text-xs font-medium text-gray-400 bg-dark-card border border-dark-border rounded hover:text-white hover:border-gray-500 transition-colors">Siguiente</a>
                @else
                <button class="px-3 py-1 text-xs font-medium text-gray-400 bg-dark-card border border-dark-border rounded hover:text-white hover:border-gray-500 transition-colors disabled:opacity-50" disabled>Siguiente</button>
                @endif
            </div>
            @endif
        </div>
    </div>


    <div class="bg-dark-card border border-dark-border rounded-xl p-5 flex items-start gap-3 max-w-3xl">
        <ion-icon name="information-circle" class="text-2xl text-blue-400 mt-1 flex-shrink-0"></ion-icon>
        <div>
            <h5 class="text-sm font-bold text-white">Sobre los Retiros</h5>
            <p class="text-xs text-gray-400 leading-relaxed mt-1">
                Los retiros se procesan en un plazo de 1-3 días hábiles según el método de pago seleccionado.
                PayPal suele ser el más rápido (24h), mientras que las transferencias bancarias pueden tomar hasta 3 días.
            </p>
        </div>
    </div>


    <div id="receipt-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" onclick="document.getElementById('receipt-modal').classList.add('hidden')"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-dark-card border border-dark-border rounded-2xl p-8 w-full max-w-md shadow-2xl relative animate-[fadeInUp_0.3s_ease-out]">
                <button onclick="document.getElementById('receipt-modal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-white"><ion-icon name="close" class="text-xl"></ion-icon></button>
                <div class="w-12 h-12 bg-green-500/10 rounded-full flex items-center justify-center text-green-500 mb-4 mx-auto">
                    <ion-icon name="checkmark-circle" class="text-2xl"></ion-icon>
                </div>
                <h2 class="text-2xl font-bold text-white mb-2 text-center">Comprobante de Pago</h2>
                <div class="space-y-3 mt-6">
                    <div class="bg-dark-bg border border-dark-border rounded-lg p-4">
                        <p class="text-xs text-gray-500 mb-1">Referencia de Transacción</p>
                        <p id="receipt-reference" class="text-white font-mono text-sm"></p>
                    </div>
                    <div class="bg-dark-bg border border-dark-border rounded-lg p-4">
                        <p class="text-xs text-gray-500 mb-1">Notas</p>
                        <p id="receipt-notes" class="text-gray-300 text-sm"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showReceipt(reference, notes) {
            document.getElementById('receipt-reference').textContent = reference || 'N/A';
            document.getElementById('receipt-notes').textContent = notes || 'Sin notas adicionales';
            document.getElementById('receipt-modal').classList.remove('hidden');
        }
    </script>
@endsection
