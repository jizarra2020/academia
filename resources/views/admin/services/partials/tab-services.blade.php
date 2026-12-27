<div id="tab-services" class="space-y-6 animate-fade-in mt-6">
    <div id="alert-container"></div>

    <form method="GET" action="{{ route('services.index') }}" class="bg-dark-card border border-dark-border rounded-xl p-4 flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:w-96">
            <ion-icon name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar servicio o profesional..." class="w-full bg-dark-bg border border-dark-border rounded-lg pl-10 pr-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors">
        </div>
        <div class="flex gap-3 w-full md:w-auto">
            <select name="category" onchange="this.form.submit()" class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors w-full md:w-auto cursor-pointer">
                <option value="">Todas las Categorías</option>
                @foreach($categories as $cat)
                    @if(!$cat->parent_id)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endif
                @endforeach
            </select>
            <select name="status" onchange="this.form.submit()" class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors w-full md:w-auto cursor-pointer">
                <option value="">Estado</option>
                <option value="public" {{ request('status') == 'public' ? 'selected' : '' }}>Publicado</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendiente</option>
                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspendido</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rechazado</option>
            </select>
        </div>
    </form>

    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                        <th class="p-4 font-medium border-b border-dark-border">Servicio</th>
                        <th class="p-4 font-medium border-b border-dark-border">Profesional</th>
                        <th class="p-4 font-medium border-b border-dark-border">Precio Base</th>
                        <th class="p-4 font-medium border-b border-dark-border">Entrega</th>
                        <th class="p-4 font-medium border-b border-dark-border">Estado</th>
                        <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-dark-border">
                    @forelse($services as $service)
                    <tr class="hover:bg-dark-hover/50 transition-colors group">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-cover bg-center" style="background-image: url('{{ $service->image_path ? resolveAssetUrl($service->image_path) : 'https://placehold.co/200x200/1e293b/white?text=No+Image' }}');"></div>
                                <div>
                                    <p class="text-white font-medium group-hover:text-gold-400 transition-colors">{{ $service->title }}</p>
                                    <p class="text-xs text-gray-500">Categoría: {{ $service->category->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-[10px] font-bold">{{ $service->user->initials() }}</div>
                                <span class="text-gray-300">{{ $service->user->name }}</span>
                            </div>
                        </td>
                        <td class="p-4 font-bold text-white">${{ number_format($service->price, 2) }}</td>
                        <td class="p-4 text-gray-400">{{ $service->delivery_time ?? 'N/A' }}</td>
                        <td class="p-4">
                            @if($service->status === 'public')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/10 text-green-500 border border-green-500/20">Publicado</span>
                            @elseif($service->status === 'pending')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">Pendiente</span>
                            @elseif($service->status === 'hidden')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">Oculto</span>
                            @elseif($service->status === 'suspended')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-500/10 text-orange-500 border border-orange-500/20">Suspendido</span>
                            @elseif($service->status === 'rejected')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-500 border border-red-500/20">Rechazado</span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-500/10 text-gray-500 border border-gray-500/20">Borrador</span>
                            @endif
                        </td>
                        <td class="p-4">
                            <div class="flex justify-center gap-2">
                                <button class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Ver Servicio">
                                    <ion-icon name="eye-outline"></ion-icon>
                                </button>
                                <button onclick='editService(@json($service))' class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Editar Servicio">
                                    <ion-icon name="create-outline"></ion-icon>
                                </button>
                                @if($service->status !== 'public')
                                <button onclick="updateServiceStatus({{ $service->id }}, 'public')" class="p-2 bg-dark-bg hover:bg-green-500/20 text-gray-400 hover:text-green-500 rounded-lg transition-colors" title="Aprobar / Publicar">
                                    <ion-icon name="checkmark-circle-outline"></ion-icon>
                                </button>
                                @endif
                                @if($service->status !== 'suspended')
                                <button onclick="updateServiceStatus({{ $service->id }}, 'suspended')" class="p-2 bg-dark-bg hover:bg-orange-500/20 text-gray-400 hover:text-orange-500 rounded-lg transition-colors" title="Suspender">
                                    <ion-icon name="ban-outline"></ion-icon>
                                </button>
                                @endif
                                <button onclick="deleteService({{ $service->id }})" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Eliminar">
                                    <ion-icon name="trash-outline"></ion-icon>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-gray-500">No hay servicios registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-dark-border">
            {{ $services->withQueryString()->links() }}
        </div>
    </div>
</div>
