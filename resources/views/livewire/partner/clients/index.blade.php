<div>
    @section('title', 'Mis Clientes')

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Mis Clientes</h1>
            <p class="text-gray-400 text-sm">Administra tu base de estudiantes y clientes directos.</p>
        </div>
        <button wire:click="openModal('create')" class="flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-black px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-gold-400/20 hover:-translate-y-1">
            <ion-icon wire:ignore name="person-add"></ion-icon>
            Añadir Cliente Manual
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-dark-card border border-dark-border rounded-xl p-5 group hover:border-gold-400/50 transition-colors">
            <div class="flex justify-between items-start mb-2">
                <p class="text-xs text-gray-400 uppercase font-bold">Total Clientes</p>
                <div class="p-2 bg-blue-500/10 rounded-lg text-blue-400">
                    <ion-icon wire:ignore name="people"></ion-icon>
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white mb-1">{{ $totalClients }}</h3>
            <div class="flex items-center gap-1 text-xs text-green-400 mt-2">
                <ion-icon wire:ignore name="trending-up"></ion-icon> Compradores únicos
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5 group hover:border-gold-400/50 transition-colors">
            <div class="flex justify-between items-start mb-2">
                <p class="text-xs text-gray-400 uppercase font-bold">Activos (30d)</p>
                <div class="p-2 bg-green-500/10 rounded-lg text-green-400">
                    <ion-icon wire:ignore name="pulse"></ion-icon>
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white mb-1">{{ $activeNow }}</h3>
            <p class="text-xs text-gray-500 mt-2">Compras recientes</p>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5 group hover:border-gold-400/50 transition-colors">
            <div class="flex justify-between items-start mb-2">
                <p class="text-xs text-gray-400 uppercase font-bold">Ingresos (LTV)</p>
                <div class="p-2 bg-gold-400/10 rounded-lg text-gold-400">
                    <ion-icon wire:ignore name="cash"></ion-icon>
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white mb-1">${{ number_format($totalRevenue, 2) }}</h3>
            <p class="text-xs text-gray-500 mt-2">Total histórico</p>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5 group hover:border-gold-400/50 transition-colors">
            <div class="flex justify-between items-start mb-2">
                <p class="text-xs text-gray-400 uppercase font-bold">Tasa Retención</p>
                <div class="p-2 bg-purple-500/10 rounded-lg text-purple-400">
                    <ion-icon wire:ignore name="heart"></ion-icon>
                </div>
            </div>
            <h3 class="text-3xl font-bold text-white mb-1">{{ number_format($retentionRate, 1) }}%</h3>
            <p class="text-xs text-gray-500 mt-2">Clientes recurrentes</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <div class="lg:col-span-2 bg-dark-card border border-dark-border rounded-xl overflow-hidden shadow-lg">
            <div class="p-6 border-b border-dark-border flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <h3 class="font-bold text-white text-lg">Cartera de Clientes</h3>
                <div class="flex flex-wrap gap-2 w-full sm:w-auto">
                    <div class="relative w-full sm:w-auto">
                        <ion-icon wire:ignore name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm"></ion-icon>
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar cliente..." class="pl-9 pr-4 py-2 bg-dark-bg border border-dark-border rounded-lg text-sm text-white focus:outline-none focus:border-gold-400 w-full sm:w-auto transition-colors">
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto relative" wire:loading.class="opacity-50">
                <table class="w-full text-left text-sm text-gray-400">
                    <thead class="bg-dark-bg text-xs uppercase font-medium text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Cliente</th>
                            <th class="px-6 py-4">Productos</th>
                            <th class="px-6 py-4 text-center">Estado</th>
                            <th class="px-6 py-4 text-right">Total Gastado</th>
                            <th class="px-6 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-dark-border">
                        @forelse($clients as $client)
                        <tr class="hover:bg-dark-hover/50 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="relative">
                                        <img src="{{ $client->profile_photo_url }}" class="w-9 h-9 rounded-full object-cover border border-dark-border group-hover:border-gold-400 transition-colors">
                                        @if($client->client_status == 'Activo')
                                        <div class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-green-500 rounded-full border-2 border-dark-card" title="Activo"></div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-white font-medium">{{ $client->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $client->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-1">
                                    @foreach($client->purchased_summary as $item)
                                    <span class="text-xs bg-blue-500/10 text-blue-400 px-2 py-0.5 rounded w-fit">{{ $item }}</span>
                                    @endforeach
                                    @if($client->products_count > 2)
                                    <span class="text-xs text-gray-500">+{{ $client->products_count - 2 }} más</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($client->client_status == 'Activo')
                                    <span class="bg-green-500/10 text-green-400 px-2 py-1 rounded-full text-xs font-bold">Activo</span>
                                @else
                                    <span class="bg-gray-500/10 text-gray-400 px-2 py-1 rounded-full text-xs font-bold">Inactivo</span>
                                @endif
                                <p class="text-[10px] mt-1">{{ $client->last_activity ? $client->last_activity->diffForHumans() : 'Sin fecha' }}</p>
                            </td>
                            <td class="px-6 py-4 text-right text-white font-bold">${{ number_format($client->total_spent, 2) }}</td>
                            <td class="px-6 py-4 text-center">
                                <button wire:click="openModal('edit')" class="text-gray-400 hover:text-gold-400 p-1 transition-colors" title="Editar / Ver"><ion-icon wire:ignore name="eye-outline" class="text-lg"></ion-icon></button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                <ion-icon wire:ignore name="cart-outline" class="text-4xl mb-2"></ion-icon>
                                <p>No se encontraron clientes.</p>
                                @if(!$search)
                                <p class="text-xs mt-1">Tus clientes aparecerán aquí cuando compren tus productos.</p>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($clients->hasPages())
            <div class="p-4 border-t border-dark-border bg-dark-bg/30">
                {{ $clients->links() }}
            </div>
            @endif
        </div>

        <div class="flex flex-col gap-6">
            <div class="bg-dark-card border border-dark-border rounded-xl p-6">
                <h3 class="font-bold text-white mb-4 text-sm uppercase tracking-wide">Top Clientes del Mes</h3>
                <div class="space-y-4">
                    @forelse($topClients as $index => $topClient)
                    <div class="flex items-center gap-3">
                        @php
                            $rankColor = match($index) {
                                0 => 'text-gold-400',
                                1 => 'text-gray-400',
                                2 => 'text-orange-700',
                                default => 'text-gray-500'
                            };
                        @endphp
                        <span class="{{ $rankColor }} font-bold text-lg w-4 text-center">{{ $index + 1 }}</span>
                        <img src="{{ $topClient->user->profile_photo_url }}" class="w-10 h-10 rounded-full border border-dark-border">
                        <div class="flex-1">
                            <p class="text-sm font-bold text-white">{{ $topClient->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $topClient->items_count }} compras este mes</p>
                        </div>
                        <span class="text-xs font-bold text-green-400">+${{ number_format($topClient->month_earnings, 2) }}</span>
                    </div>
                    @empty
                    <div class="text-center py-4 text-gray-500">
                        <p class="text-xs">No hay ventas este mes.</p>
                    </div>
                    @endforelse
                </div>
                <button class="w-full mt-6 py-2 text-xs font-bold text-gray-400 border border-dark-border rounded-lg hover:bg-dark-hover hover:text-white transition-colors">
                    Ver Ranking Completo
                </button>
            </div>

            <div class="gradient-border p-6 shadow-2xl">
                <div class="flex items-start gap-4">
                    <div class="p-3 bg-gold-400/20 rounded-xl text-gold-400">
                        <ion-icon wire:ignore name="flash" class="text-xl"></ion-icon>
                    </div>
                    <div>
                        <h4 class="font-bold text-white mb-1">Potencia tus Ventas</h4>
                        <p class="text-xs text-gray-400 mb-3">Envía un mensaje masivo a tus clientes inactivos con una oferta especial.</p>
                        <button class="text-xs font-bold text-gold-400 hover:text-white transition-colors">Crear Campaña &rarr;</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" wire:click="closeModal"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-2xl bg-dark-card border border-dark-border text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                    <div class="px-6 py-4 border-b border-dark-border flex justify-between items-center bg-dark-bg/50">
                        <h3 class="text-lg font-bold text-white">{{ $modalMode === 'edit' ? 'Editar Cliente' : 'Añadir Nuevo Cliente' }}</h3>
                        <button wire:click="closeModal" class="text-gray-400 hover:text-white transition-colors">
                            <ion-icon wire:ignore name="close" class="text-2xl"></ion-icon>
                        </button>
                    </div>
                    
                    <form wire:submit="saveClient">
                        <div class="px-6 py-6 space-y-4">
                            <div class="flex items-center gap-4 mb-2">
                                <div class="w-16 h-16 rounded-full bg-dark-bg border border-dark-border flex items-center justify-center text-3xl text-gray-500 overflow-hidden relative group cursor-pointer">
                                    <ion-icon wire:ignore name="camera"></ion-icon>
                                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="text-xs text-white font-bold">Cambiar</span>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-white">Foto de Perfil</p>
                                    <p class="text-xs text-gray-500">JPG, PNG max 2MB</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-400 mb-1">Nombre Completo</label>
                                    <input type="text" wire:model="clientName" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors" placeholder="Ej. Juan Pérez">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-400 mb-1">Correo Electrónico</label>
                                    <input type="email" wire:model="clientEmail" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors" placeholder="juan@ejemplo.com">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1">Estado</label>
                                <select wire:model="clientStatus" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors appearance-none">
                                    <option value="active">🟢 Activo</option>
                                    <option value="inactive">⚫ Inactivo</option>
                                    <option value="pending">🟡 Pendiente</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1">Notas / Productos</label>
                                <textarea wire:model="clientNotes" rows="3" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-gold-400 transition-colors resize-none" placeholder="Detalles sobre productos adquiridos o notas internas..."></textarea>
                            </div>
                        </div>
                        <div class="px-6 py-4 bg-dark-bg/50 border-t border-dark-border flex justify-end gap-3">
                            <button type="button" wire:click="closeModal" class="px-4 py-2 rounded-lg text-xs font-bold text-gray-400 hover:text-white hover:bg-dark-hover transition-colors">Cancelar</button>
                            <button type="submit" class="px-4 py-2 rounded-lg text-xs font-bold text-black bg-gold-400 hover:bg-gold-500 transition-colors shadow-lg shadow-gold-400/10 flex items-center gap-2">
                                <span wire:loading.remove wire:target="saveClient">Guardar Cliente</span>
                                <span wire:loading wire:target="saveClient">Guardando...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <div id="toast" class="fixed bottom-6 right-6 bg-dark-card border border-gold-400 text-white px-6 py-3 rounded-lg shadow-2xl transform translate-y-20 opacity-0 transition-all duration-300 flex items-center gap-3 z-50">
        <ion-icon id="toast-icon" name="checkmark-circle" class="text-gold-400 text-xl"></ion-icon>
        <span id="toast-message" class="font-bold text-sm">Cliente guardado</span>
    </div>

    <style>
        .gradient-border {
            position: relative;
            background: #1e293b;
            border-radius: 0.75rem;
        }
        .gradient-border::before {
            content: "";
            position: absolute;
            inset: -2px;
            border-radius: 0.85rem;
            background: linear-gradient(45deg, #ffc800, #3b82f6, #a855f7);
            z-index: -1;
            opacity: 0.5;
        }
    </style>

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('show-toast', (event) => {
                const toast = document.getElementById('toast');
                const messageEl = document.getElementById('toast-message');
                const icon = document.getElementById('toast-icon');
                
                messageEl.innerText = event.message || 'Operación exitosa';
                
                toast.classList.remove('border-red-500');
                toast.classList.add('border-gold-400');
                icon.setAttribute('name', 'checkmark-circle');
                icon.classList.remove('text-red-500');
                icon.classList.add('text-gold-400');
                
                toast.classList.remove('translate-y-20', 'opacity-0');
                setTimeout(() => {
                    toast.classList.add('translate-y-20', 'opacity-0');
                }, 3000);
            });
        });
    </script>
</div>
