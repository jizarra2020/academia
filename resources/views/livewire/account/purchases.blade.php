<div>
    <div class="mb-8 animate-fade-in-up">
        <h1 class="text-3xl font-bold text-white mb-2">Mis Compras y Suscripciones</h1>
        <p class="text-gray-400">Gestiona tus planes activos y revisa tu historial completo de transacciones.</p>
    </div>

    @if($activePlan)
    <div class="mb-10">
        <h2 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
            <ion-icon wire:ignore name="diamond-outline" class="text-gold-400"></ion-icon> Suscripción Activa
        </h2>
        <div class="bg-gradient-to-r from-dark-card to-dark-bg border border-dark-border rounded-xl p-6 sm:p-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-gold-400/5 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative z-10">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl bg-gold-400/10 flex items-center justify-center text-gold-400 text-3xl border border-gold-400/20 shadow-[0_0_15px_rgba(255,200,0,0.1)]">
                        <ion-icon wire:ignore name="ribbon"></ion-icon>
                    </div>
                    <div>
                        <div class="flex items-center gap-3 mb-1">
                            <h3 class="text-2xl font-bold text-white">{{ $activePlan->name }}</h3>
                            <span class="bg-green-500/10 text-green-500 text-[10px] font-bold uppercase px-2 py-0.5 rounded border border-green-500/20">Activo</span>

                        </div>
                        <p class="text-gray-400 text-sm">Facturación: <span class="text-white font-semibold">{{ ucfirst($activePlan->billing_cycle) }}</span></p>

                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                    <a href="{{ route('pricing') }}" class="px-5 py-2.5 rounded-lg border border-dark-border hover:border-white/20 hover:bg-white/5 text-sm font-medium transition-colors text-white text-center">
                        Cambiar Plan
                    </a>

                    {{-- <button class="px-5 py-2.5 rounded-lg bg-dark-card border border-dark-border hover:border-red-500/50 hover:text-red-400 text-gray-400 text-sm font-medium transition-colors">
                        Cancelar
                    </button> --}}
                </div>
            </div>
        </div>
    </div>
    @endif

    <div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <ion-icon wire:ignore name="receipt-outline" class="text-gold-400"></ion-icon> Historial de Pedidos
            </h2>
            <div class="flex gap-2">
                <div class="relative">
                    <ion-icon wire:ignore name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar pedido..." class="bg-dark-card border border-dark-border rounded-lg pl-9 pr-4 py-2 text-sm text-white focus:outline-none focus:border-gold-400/50 w-full sm:w-64">
                </div>
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="p-2 border border-dark-border rounded-lg text-gray-400 hover:text-white hover:border-gold-400/50 transition-colors">
                        <ion-icon wire:ignore name="filter"></ion-icon>
                    </button>

                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-dark-card border border-dark-border rounded-lg shadow-xl z-50 py-1">
                        <button wire:click="$set('filterType', 'all')" @click="open = false" class="block w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-dark-hover hover:text-white">Todos</button>
                        <button wire:click="$set('filterType', 'course')" @click="open = false" class="block w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-dark-hover hover:text-white">Cursos</button>
                        <button wire:click="$set('filterType', 'plan')" @click="open = false" class="block w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-dark-hover hover:text-white">Planes</button>
                        <button wire:click="$set('filterType', 'prompt')" @click="open = false" class="block w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-dark-hover hover:text-white">Prompts</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden shadow-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-dark-bg/50 border-b border-dark-border text-xs uppercase text-gray-400 tracking-wider">
                            <th class="p-4 font-semibold">ID Pedido</th>
                            <th class="p-4 font-semibold">Producto / Servicio</th>
                            <th class="p-4 font-semibold">Fecha</th>
                            <th class="p-4 font-semibold">Total</th>
                            <th class="p-4 font-semibold">Estado</th>

                        </tr>
                    </thead>
                    <tbody class="divide-y divide-dark-border text-sm">
                        @forelse($transactions as $transaction)
                        <tr class="group hover:bg-dark-hover/20 transition-colors">
                            <td class="p-4 font-mono text-gray-500 text-xs text-nowrap">#{{ $transaction->id }}</td>
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded shrink-0 flex items-center justify-center text-xl
                                        @if($transaction->simple_item_type == 'plan') bg-purple-500/10 text-purple-400
                                        @elseif($transaction->simple_item_type == 'course') bg-blue-500/10 text-blue-400
                                        @elseif($transaction->simple_item_type == 'prompt') bg-pink-500/10 text-pink-400
                                        @else bg-gray-500/10 text-gray-400 @endif">

                                        @if($transaction->simple_item_type == 'plan') <ion-icon wire:ignore name="diamond"></ion-icon>
                                        @elseif($transaction->simple_item_type == 'course') <ion-icon wire:ignore name="book"></ion-icon>
                                        @elseif($transaction->simple_item_type == 'prompt') <ion-icon wire:ignore name="extension-puzzle"></ion-icon>
                                        @else <ion-icon wire:ignore name="cube"></ion-icon> @endif
                                    </div>
                                    <span class="font-bold text-white group-hover:text-gold-400 transition-colors line-clamp-1">
                                        {{ $transaction->item_name }}
                                    </span>
                                </div>
                            </td>
                            <td class="p-4 text-gray-400 text-nowrap">{{ $transaction->created_at->format('d M, Y') }}</td>
                            <td class="p-4 font-bold text-white text-nowrap">${{ number_format($transaction->amount, 2) }}</td>
                            <td class="p-4">
                                @if($transaction->status == 'completed' || $transaction->status == 'paid')
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-green-500/10 text-green-500 border border-green-500/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Completado
                                </div>
                                @elseif($transaction->status == 'pending')
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Pendiente
                                </div>
                                @else
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-500/10 text-red-500 border border-red-500/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> {{ ucfirst($transaction->status) }}
                                </div>
                                @endif
                            </td>
                            {{-- <td class="p-4 text-right">
                                <button class="text-gray-400 hover:text-white px-3 py-1.5 rounded-lg hover:bg-dark-hover transition-colors" title="Descargar Factura">
                                    <ion-icon wire:ignore name="download-outline" class="text-lg"></ion-icon>
                                </button>
                            </td> --}}
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500">
                                No se encontraron transacciones.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-dark-border">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</div>
