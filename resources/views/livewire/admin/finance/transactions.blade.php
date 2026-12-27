<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 animate-fade-in">
        <div>
            <h1 class="text-2xl font-bold text-white font-display">Historial de Transacciones</h1>
            <p class="text-sm text-gray-500">Supervisa todos los movimientos financieros de la plataforma, incluyendo pagos manuales.</p>
        </div>
        <button class="bg-dark-card border border-dark-border text-white px-4 py-2 rounded-lg hover:border-gold-400 transition-colors flex items-center gap-2 text-sm">
            <ion-icon wire:ignore name="download-outline" class="text-lg"></ion-icon> Exportar Reporte
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 animate-fade-in-up mt-8">
        <div class="bg-dark-card border border-dark-border p-6 rounded-xl">
            <div class="flex justify-between items-start mb-4">
                <div class="bg-green-500/10 p-3 rounded-lg text-green-400">
                    <ion-icon wire:ignore name="cash-outline" class="text-2xl"></ion-icon>
                </div>
                <span class="text-xs font-bold text-green-400 bg-green-500/10 px-2 py-1 rounded">Mes</span>
            </div>
            <p class="text-gray-400 text-sm">Ingresos Totales (Mes)</p>
            <h3 class="text-2xl font-bold text-white mt-1">${{ number_format($totalIncome, 2) }}</h3>
        </div>
        <div class="bg-dark-card border border-dark-border p-6 rounded-xl">
            <div class="flex justify-between items-start mb-4">
                <div class="bg-blue-500/10 p-3 rounded-lg text-blue-400">
                    <ion-icon wire:ignore name="wallet-outline" class="text-2xl"></ion-icon>
                </div>
                <span class="text-xs font-bold text-gray-400 bg-dark-bg px-2 py-1 rounded">Pendiente</span>
            </div>
            <p class="text-gray-400 text-sm">Pagos Partner Pendientes</p>
            <h3 class="text-2xl font-bold text-white mt-1">${{ number_format($pendingPayouts, 2) }}</h3>
        </div>
        <div class="bg-dark-card border border-dark-border p-6 rounded-xl">
            <div class="flex justify-between items-start mb-4">
                <div class="bg-gold-400/10 p-3 rounded-lg text-gold-400">
                    <ion-icon wire:ignore name="card-outline" class="text-2xl"></ion-icon>
                </div>
                <span class="text-xs font-bold text-gold-400 bg-gold-400/10 px-2 py-1 rounded">Total</span>
            </div>
            <p class="text-gray-400 text-sm">Ventas Totales</p>
            <h3 class="text-2xl font-bold text-white mt-1">{{ number_format($totalSales) }}</h3>
        </div>
        <div class="bg-dark-card border border-dark-border p-6 rounded-xl">
                <div class="flex justify-between items-start mb-4">
                <div class="bg-red-500/10 p-3 rounded-lg text-red-500">
                    <ion-icon wire:ignore name="arrow-undo-outline" class="text-2xl"></ion-icon>
                </div>
                    <span class="text-xs font-bold text-red-400 bg-red-500/10 px-2 py-1 rounded">Mes</span>
            </div>
            <p class="text-gray-400 text-sm">Reembolsos</p>
            <h3 class="text-2xl font-bold text-white mt-1">${{ number_format($refunds, 2) }}</h3>
        </div>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex flex-col md:flex-row gap-4 items-center justify-between animate-fade-in mt-8">
        <div class="relative w-full md:w-96">
            <ion-icon wire:ignore name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar por ID, usuario o referencia..." class="w-full bg-dark-bg border border-dark-border rounded-lg pl-10 pr-4 py-2 text-white focus:outline-none focus:border-gold-400 transition-colors">
        </div>
        <div class="flex gap-4 w-full md:w-auto">
            <select wire:model.live="statusFilter" class="bg-dark-bg border border-dark-border text-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-gold-400">
                <option value="">Todos los Estados</option>
                <option value="completed">Completado</option>
                <option value="pending">Pendiente</option>
                <option value="failed">Fallido</option>
                <option value="refunded">Reembolsado</option>
            </select>
            <select wire:model.live="typeFilter" class="bg-dark-bg border border-dark-border text-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-gold-400">
                <option value="">Tipo</option>
                <option value="subscription">Suscripción</option>
                <option value="course">Compra Curso</option>
                <option value="payout">Pago a Partner</option>
            </select>
            <input type="date" wire:model.live="dateFilter" class="bg-dark-bg border border-dark-border text-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-gold-400">
        </div>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden animate-fade-in-up mt-6">
        <div class="overflow-x-auto relative">
            <div wire:loading class="absolute inset-0 bg-dark-bg/50 z-10 flex items-center justify-center">
                <ion-icon wire:ignore name="sync" class="text-3xl text-gold-400 animate-spin"></ion-icon>
            </div>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                        <th class="p-4 font-medium border-b border-dark-border">ID Transacción</th>
                        <th class="p-4 font-medium border-b border-dark-border">Usuario</th>
                        <th class="p-4 font-medium border-b border-dark-border">Detalle / Tipo</th>
                        <th class="p-4 font-medium border-b border-dark-border">Monto</th>
                        <th class="p-4 font-medium border-b border-dark-border">Fecha</th>
                        <th class="p-4 font-medium border-b border-dark-border">Estado</th>
                        <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-dark-border">
                    @forelse($transactions as $transaction)
                    <tr class="hover:bg-dark-hover/50 transition-colors">
                        <td class="p-4"><span class="font-mono text-gray-400">#TRX-{{ $transaction->id }}</span></td>
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gold-400/20 text-gold-400 flex items-center justify-center font-bold">{{ substr($transaction->user->name ?? 'U', 0, 2) }}</div>
                                <div>
                                    <div class="font-bold text-white">{{ $transaction->user->name ?? 'Usuario Eliminado' }}</div>
                                    <div class="text-xs text-gray-500">{{ $transaction->user->email ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            <div class="font-medium text-white">{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</div>
                            <div class="text-xs text-gray-500">{{ $transaction->payment_method ?? 'N/A' }}</div>
                        </td>
                        <td class="p-4 font-bold {{ $transaction->status === 'completed' ? 'text-green-400' : ($transaction->status === 'refunded' ? 'text-gray-500' : 'text-yellow-400') }}">
                            {{ $transaction->status === 'refunded' ? '-' : '+' }}${{ number_format($transaction->amount, 2) }}
                        </td>
                        <td class="p-4 text-gray-400">{{ $transaction->created_at->format('d M, Y') }}<br><span class="text-xs text-gray-600">{{ $transaction->created_at->format('h:i A') }}</span></td>
                        <td class="p-4">
                            @if($transaction->status === 'completed')
                                <span class="bg-green-500/10 text-green-400 px-2.5 py-1 rounded-full text-xs font-bold border border-green-500/20">Completado</span>
                            @elseif($transaction->status === 'pending')
                                <span class="bg-yellow-500/10 text-yellow-400 px-2.5 py-1 rounded-full text-xs font-bold border border-yellow-500/20">Pendiente</span>
                            @elseif($transaction->status === 'failed' || $transaction->status === 'rejected')
                                <span class="bg-red-500/10 text-red-400 px-2.5 py-1 rounded-full text-xs font-bold border border-red-500/20">Fallido</span>
                            @else
                                <span class="bg-gray-500/10 text-gray-400 px-2.5 py-1 rounded-full text-xs font-bold border border-gray-500/20">Reembolsado</span>
                            @endif
                        </td>
                        <td class="p-4 flex justify-center gap-2">
                            <button wire:click="viewDetails({{ $transaction->id }})" class="p-1.5 text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg transition-colors" title="Ver Detalles">
                                <ion-icon wire:ignore name="eye-outline" class="text-lg"></ion-icon>
                            </button>

                            @if($transaction->status === 'pending' && str_starts_with($transaction->payment_method, 'manual_'))
                                <button wire:click="approve({{ $transaction->id }})" wire:confirm="¿Estás seguro de aprobar este pago manual? Esto le dará acceso inmediato al usuario." class="p-1.5 text-green-400 hover:text-green-300 hover:bg-dark-hover rounded-lg transition-colors" title="Aprobar Pago">
                                    <ion-icon wire:ignore name="checkmark-circle-outline" class="text-lg"></ion-icon>
                                </button>
                                <button wire:click="reject({{ $transaction->id }})" wire:confirm="¿Estás seguro de rechazar este pago?" class="p-1.5 text-red-400 hover:text-red-300 hover:bg-dark-hover rounded-lg transition-colors" title="Rechazar Pago">
                                    <ion-icon wire:ignore name="close-circle-outline" class="text-lg"></ion-icon>
                                </button>
                            @endif

                            @if($transaction->status === 'completed')
                                <button onclick="refundTransaction({{ $transaction->id }})" class="p-1.5 text-gray-400 hover:text-red-400 hover:bg-dark-hover rounded-lg transition-colors" title="Reembolsar">
                                    <ion-icon wire:ignore name="reload-outline" class="text-lg"></ion-icon>
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-500">No hay transacciones registradas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-dark-border flex justify-between items-center">
            <span class="text-sm text-gray-500">Mostrando {{ $transactions->count() }} de {{ $transactions->total() }} transacciones</span>
            {{ $transactions->links() }}
        </div>
    </div>

    
    @if($showDetailsModal && $transactionDetails)
        <div id="modal-transaction" class="fixed inset-0 z-[60] flex items-center justify-center animate-fade-in">
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="closeDetailsModal"></div>
            <div class="relative w-full max-w-lg bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-white">Detalles de Transacción #TRX-{{ $transactionDetails->id }}</h3>
                    @if($transactionDetails->status === 'completed')
                        <span class="bg-green-500/10 text-green-400 px-2.5 py-1 rounded-full text-xs font-bold border border-green-500/20">Completado</span>
                    @elseif($transactionDetails->status === 'pending')
                        <span class="bg-yellow-500/10 text-yellow-400 px-2.5 py-1 rounded-full text-xs font-bold border border-yellow-500/20">Pendiente</span>
                    @elseif($transactionDetails->status === 'failed' || $transactionDetails->status === 'rejected')
                        <span class="bg-red-500/10 text-red-400 px-2.5 py-1 rounded-full text-xs font-bold border border-red-500/20">Fallido</span>
                    @else
                        <span class="bg-gray-500/10 text-gray-400 px-2.5 py-1 rounded-full text-xs font-bold border border-gray-500/20">Reembolsado</span>
                    @endif
                </div>
                <div class="space-y-6">
                    <div class="flex items-center gap-4 p-4 bg-dark-bg rounded-xl border border-dark-border">
                        <div class="w-12 h-12 rounded-full bg-gold-400/20 text-gold-400 flex items-center justify-center font-bold text-xl">
                            {{ strtoupper(substr($transactionDetails->user->name ?? 'U', 0, 2)) }}
                        </div>
                        <div>
                            <h4 class="font-bold text-white">{{ $transactionDetails->user->name ?? 'Usuario Eliminado' }}</h4>
                            <p class="text-sm text-gray-500">{{ $transactionDetails->user->email ?? 'N/A' }} | ID: {{ $transactionDetails->user_id }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500 uppercase mb-1">Método de Pago</p>
                            <div class="flex items-center gap-2 text-white">
                                <ion-icon wire:ignore name="card-outline"></ion-icon> {{ str_replace('manual_', 'Manual ', $transactionDetails->payment_method ?? 'N/A') }}
                            </div>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase mb-1">Fecha de pago</p>
                            <div class="text-white">{{ $transactionDetails->created_at->format('d M, Y - h:i A') }}</div>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase mb-1">Referencia Pasarela</p>
                            <div class="text-white text-sm font-mono break-all">{{ $transactionDetails->payment_reference ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase mb-1">Concepto</p>
                            <div class="text-white">{{ ucfirst(str_replace('_', ' ', $transactionDetails->type)) }}</div>
                        </div>
                    </div>
                    <div class="border-t border-dark-border pt-4">
                        <div class="flex justify-between mb-2 text-sm text-gray-400">
                            <span>Subtotal</span>
                            <span>${{ number_format($transactionDetails->amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between mb-2 text-sm text-gray-400">
                            <span>Impuestos (0%)</span>
                            <span>$0.00</span>
                        </div>
                        <div class="flex justify-between mt-2 pt-2 border-t border-gray-700 text-lg font-bold text-white">
                            <span>Total Pagado</span>
                            <span class="text-gold-400">${{ number_format($transactionDetails->amount, 2) }}</span>
                        </div>
                    </div>

                    @if($transactionDetails->receipt_path)
                    <div class="border-t border-dark-border pt-4">
                        <p class="text-xs text-gray-500 uppercase mb-2">Comprobante de Pago</p>
                        <div class="rounded-lg overflow-hidden border border-dark-border">
                            <img src="{{ $this->getAssetUrl($transactionDetails->receipt_path) }}" alt="Comprobante" class="w-full h-auto max-h-64 object-contain bg-dark-bg/50">
                        </div>
                    </div>
                    @endif

                    <div class="flex gap-3 pt-2">
                        <button class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-300 hover:text-white hover:bg-dark-hover transition-colors flex items-center justify-center gap-2">
                            <ion-icon wire:ignore name="mail-outline"></ion-icon> Reenviar Recibo
                        </button>
                        @if($transactionDetails->status === 'completed')
                        <button onclick="refundTransaction({{ $transactionDetails->id }})" class="px-4 py-2 rounded-lg border border-red-500/30 text-red-400 hover:bg-red-500/10 transition-colors flex items-center gap-2">
                            <ion-icon wire:ignore name="reload-outline"></ion-icon> Reembolsar
                        </button>
                        @endif
                    </div>
                </div>
                <button wire:click="closeDetailsModal" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                    <ion-icon wire:ignore name="close-outline" class="text-2xl"></ion-icon>
                </button>
            </div>
        </div>
    @endif
</div>
