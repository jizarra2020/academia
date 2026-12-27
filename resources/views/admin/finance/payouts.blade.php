@extends('layouts.admin')

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white font-display">Solicitudes de Retiro Partner</h1>
            <p class="text-sm text-gray-500">Gestiona los pagos a socios y afiliados</p>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-4 mt-6">
        
        <div class="flex-1 bg-dark-card border border-dark-border rounded-xl p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-400 text-2xl">
                <ion-icon name="time-outline"></ion-icon>
            </div>
            <div>
                <p class="text-sm text-gray-500">Pendiente de Pago</p>
                <h3 class="text-2xl font-bold text-white">${{ number_format($pendingAmount, 2) }}</h3>
            </div>
        </div>
        <div class="flex-1 bg-dark-card border border-dark-border rounded-xl p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-green-500/10 flex items-center justify-center text-green-400 text-2xl">
                <ion-icon name="checkmark-circle-outline"></ion-icon>
            </div>
            <div>
                <p class="text-sm text-gray-500">Pagado este Mes</p>
                <h3 class="text-2xl font-bold text-white">${{ number_format($paidThisMonth, 2) }}</h3>
            </div>
        </div>
        <div class="flex-1 bg-dark-card border border-dark-border rounded-xl p-5 flex items-center gap-4">
             <div class="w-12 h-12 rounded-lg bg-purple-500/10 flex items-center justify-center text-purple-400 text-2xl">
                <ion-icon name="people-outline"></ion-icon>
            </div>
            <div>
                <p class="text-sm text-gray-500">Partners Pagados</p>
                <h3 class="text-2xl font-bold text-white">{{ $partnersPaid }}</h3>
            </div>
        </div>
    </div>

    <div class="mt-6 space-y-6">
        <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="relative w-full md:w-96">
                <ion-icon name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
                <input type="text" placeholder="Buscar partner (nombre, email)..." class="w-full bg-dark-bg border border-dark-border rounded-lg pl-10 pr-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors">
            </div>
            <div class="flex gap-3 w-full md:w-auto">
                <select class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors w-full md:w-auto cursor-pointer">
                    <option value="">Todos los Estados</option>
                    <option value="pending">Pendiente</option>
                    <option value="processing">Procesando</option>
                    <option value="completed">Pagado</option>
                    <option value="rejected">Rechazado</option>
                </select>
                <button class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-4 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20 whitespace-nowrap">
                   <ion-icon name="download-outline"></ion-icon> Exportar CSV
                </button>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                            <th class="p-4 font-medium border-b border-dark-border">ID Solicitud</th>
                            <th class="p-4 font-medium border-b border-dark-border">Partner</th>
                            <th class="p-4 font-medium border-b border-dark-border">Monto</th>
                            <th class="p-4 font-medium border-b border-dark-border">Método</th>
                            <th class="p-4 font-medium border-b border-dark-border">Fecha Solicitud</th>
                            <th class="p-4 font-medium border-b border-dark-border">Estado</th>
                            <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-dark-border" id="payouts-tbody">
                    @forelse($payouts as $payout)
                    <tr class="hover:bg-dark-hover/50 transition-colors group" id="payout-row-{{ $payout->id }}">
                        <td class="p-4 text-gray-400 font-mono">#P-{{ $payout->id }}</td>
                        <td class="p-4">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-xs font-bold">{{ substr($payout->user->name, 0, 2) }}</div>
                                <div>
                                    <p class="text-white font-medium">{{ $payout->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $payout->user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 font-bold text-white">${{ number_format($payout->amount, 2) }}</td>
                        <td class="p-4 text-gray-300">{{ ucfirst($payout->method) }}</td>
                        <td class="p-4 text-gray-400">{{ $payout->requested_at->format('d M Y') }}</td>
                        <td class="p-4">
                            @if($payout->status === 'pending')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">Pendiente</span>
                            @elseif($payout->status === 'processing')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-500/10 text-blue-500 border border-blue-500/20">Procesando</span>
                            @elseif($payout->status === 'completed')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/10 text-green-500 border border-green-500/20">Pagado</span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-500 border border-red-500/20">Rechazado</span>
                            @endif
                        </td>
                        <td class="p-4">
                            <div class="flex justify-center gap-2">
                                @if($payout->status === 'pending')
                                <button onclick="openPaymentModal({{ $payout->id }}, '{{ $payout->user->name }}', {{ $payout->amount }}, '{{ $payout->method }}', '{{ $payout->user->email }}')" class="p-2 bg-dark-bg hover:bg-green-500/20 text-gray-400 hover:text-green-500 rounded-lg transition-colors" title="Procesar Pago">
                                    <ion-icon name="card-outline"></ion-icon>
                                </button>
                                <button onclick="rejectPayout({{ $payout->id }})" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Rechazar">
                                    <ion-icon name="close-circle-outline"></ion-icon>
                                </button>
                                @else
                                <button class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Ver Detalles">
                                    <ion-icon name="eye-outline"></ion-icon>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-500">No hay solicitudes de pago.</td>
                    </tr>
                    @endforelse
                </tbody>
                </table>
            </div>

            <div class="flex items-center justify-between p-4 border-t border-dark-border">
                <span class="text-sm text-gray-500">Mostrando {{ $payouts->count() }} de {{ $payouts->total() }} solicitudes</span>
                {{ $payouts->links() }}
            </div>
        </div>
    </div>


    <div id="modal-payout" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="togglePayoutModal()"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg bg-dark-card border border-dark-border rounded-xl p-6 shadow-2xl animate-fade-in-up">
            <h3 class="text-xl font-bold text-white mb-4">Procesar Pago</h3>
            <div class="bg-dark-bg border border-dark-border rounded-lg p-4 mb-4">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">ID Solicitud</p>
                        <p class="text-white font-mono" id="payout-id">...</p>
                    </div>
                     <div>
                        <p class="text-gray-500">Partner</p>
                        <p class="text-white" id="payout-user">...</p>
                    </div>
                     <div>
                        <p class="text-gray-500">Monto a Pagar</p>
                        <p class="text-gold-400 font-bold text-lg" id="payout-amount">...</p>
                    </div>
                     <div>
                        <p class="text-gray-500">Método</p>
                        <p class="text-white" id="payout-method">...</p>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-dark-border">
                    <p class="text-xs text-gray-500 mb-1">Detalles de Pago:</p>
                    <p class="text-sm text-white font-mono" id="payout-details">...</p>
                </div>
            </div>

            <form class="space-y-4" onsubmit="event.preventDefault(); processPayout();">
                 <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Referencia / ID de Transacción</label>
                    <input type="text" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400" placeholder="Ej: PAYID-123456789">
                </div>
                 <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Notas (Opcional)</label>
                    <textarea class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 resize-none h-20" placeholder="Nota para el partner..."></textarea>
                </div>

                <div class="bg-yellow-500/10 border border-yellow-500/20 rounded-lg p-3 flex gap-2 items-start">
                    <ion-icon name="warning-outline" class="text-yellow-500 text-lg shrink-0 mt-0.5"></ion-icon>
                    <p class="text-xs text-yellow-500">Esta acción marcará la solicitud como "COMPLETADA" y enviará una notificación al usuario. Asegúrate de haber realizado la transferencia real antes de confirmar.</p>
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="button" onclick="togglePayoutModal()" class="flex-1 px-4 py-2 rounded-lg border border-dark-border text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                    <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-green-500 text-white font-bold hover:bg-green-600 transition-colors">Confirmar Pago</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePayoutModal() {
            const modal = document.getElementById('modal-payout');
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
            } else {
                modal.classList.add('hidden');
            }
        }

        let currentPayoutId = null;

        function openPaymentModal(id, user, amount, method, details) {
            currentPayoutId = id;
            document.getElementById('payout-id').textContent = '#P-' + id;
            document.getElementById('payout-user').textContent = user;
            document.getElementById('payout-amount').textContent = '$' + amount.toFixed(2);
            document.getElementById('payout-method').textContent = method;
            document.getElementById('payout-details').textContent = details;
            togglePayoutModal();
        }

        function processPayout() {
            event.preventDefault();

            const reference = document.querySelector('#modal-payout input[type="text"]').value;
            const notes = document.querySelector('#modal-payout textarea').value;

            if (!reference) {
                alert('Por favor ingresa una referencia de transacción');
                return;
            }

            fetch(`{{ url('/admin/finanzas-pagos') }}/${currentPayoutId}/process`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    transaction_reference: reference,
                    notes: notes
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    togglePayoutModal();
                    location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error al procesar el pago');
            });
        }

        function rejectPayout(id) {
            const reason = prompt('¿Por qué rechazas esta solicitud?');
            if (!reason) return;

            fetch(`{{ url('/admin/finanzas-pagos') }}/${id}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ reason })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error al rechazar la solicitud');
            });
        }
    </script>
@endsection
