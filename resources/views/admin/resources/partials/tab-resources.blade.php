<div id="tab-resources" class="space-y-6 animate-fade-in">
    <div id="alert-container"></div>
    <form action="{{ route('admin.resources.index') }}" method="GET" class="bg-dark-card border border-dark-border rounded-xl p-4 flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:w-96">
            <ion-icon name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar recurso..." class="w-full bg-dark-bg border border-dark-border rounded-lg pl-10 pr-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors">
        </div>
        <div class="flex gap-3 w-full md:w-auto">
            <select name="type" onchange="this.form.submit()" class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors w-full md:w-auto cursor-pointer">
                <option value="">Todos los Tipos</option>
                @foreach($types as $type)
                    <option value="{{ $type->id }}" {{ request('type') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                @endforeach
            </select>
            <select name="status" onchange="this.form.submit()" class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors w-full md:w-auto cursor-pointer">
                <option value="">Estado</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Activo</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendiente</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rechazado</option>
            </select>
        </div>
    </form>
    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                        <th class="p-4 font-medium border-b border-dark-border">Recurso</th>
                        <th class="p-4 font-medium border-b border-dark-border">Autor</th>
                        <th class="p-4 font-medium border-b border-dark-border">Tipo</th>
                        <th class="p-4 font-medium border-b border-dark-border">Cat/Uso</th>
                        <th class="p-4 font-medium border-b border-dark-border">Precio</th>
                        <th class="p-4 font-medium border-b border-dark-border">Estado</th>
                        <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-dark-border">
                    @forelse($resources as $resource)
                    <tr class="hover:bg-dark-hover/50 transition-colors group">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-cover bg-center bg-dark-bg border border-dark-border"
                                    style="background-image: url('{{ $resource->image_url ?? 'https://ui-avatars.com/api/?name='.urlencode($resource->title).'&background=random' }}');">
                                </div>
                                <div>
                                    <p class="text-white font-medium group-hover:text-gold-400 transition-colors">{{ $resource->title }}</p>
                                    <p class="text-xs text-gray-500">ID: #{{ $resource->resource_code ?? $resource->id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-[10px] font-bold">
                                    {{ substr($resource->user->name ?? 'A', 0, 2) }}
                                </div>
                                <span class="text-gray-300">{{ $resource->user->name ?? 'Admin' }}</span>
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                <ion-icon name="{{ $resource->type->icon ?? 'cube' }}"></ion-icon> {{ $resource->type->name }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="flex flex-col">
                                <span class="text-xs text-gray-300">{{ $resource->category->name }}</span>
                                <span class="text-[10px] text-gray-500">{{ $resource->usage->name ?? 'General' }}</span>
                            </div>
                        </td>
                        <td class="p-4 font-bold text-white">{{ $resource->price > 0 ? '$'.number_format($resource->price, 2) : 'Gratis' }}</td>
                        <td class="p-4">
                            @php
                                $hasPendingUpdate = $resource->draft && $resource->draft->status === 'pending';
                                $hasDraftUpdate = $resource->draft && $resource->draft->status === 'draft';
                            @endphp
                            @if($hasPendingUpdate)
                                <div class="flex flex-col gap-1">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-500/10 text-orange-400 border border-orange-500/20">
                                        <ion-icon name="refresh-outline"></ion-icon> Solicitud de Actualización
                                    </span>
                                    <span class="text-[10px] text-gray-500">Recurso activo con cambios pendientes</span>
                                </div>
                            @elseif($resource->status === 'active')
                                @if($hasDraftUpdate)
                                    <div class="flex flex-col gap-1">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/10 text-green-500 border border-green-500/20">Activo</span>
                                        <span class="text-[10px] text-blue-400">+ Borrador en edición</span>
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/10 text-green-500 border border-green-500/20">Activo</span>
                                @endif
                            @elseif($resource->status === 'pending')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">Nuevo - Pendiente</span>
                            @elseif($resource->status === 'draft')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-500/10 text-gray-400 border border-gray-500/20">Borrador</span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-500 border border-red-500/20">Rechazado</span>
                            @endif
                        </td>
                        <td class="p-4">
                            @php
                                // Determine which ID to use for actions (draft if pending update, otherwise resource)
                                $actionId = ($hasPendingUpdate) ? $resource->draft->id : $resource->id;
                                $showApprove = $hasPendingUpdate || $resource->status !== 'active';
                                $showReject = $hasPendingUpdate || $resource->status !== 'rejected';
                            @endphp
                            <div class="flex justify-center gap-1">
                                <a href="{{ route('resources.show', $resource->slug) }}" target="_blank" class="p-2 bg-dark-bg hover:bg-blue-500/20 text-gray-400 hover:text-blue-400 rounded-lg transition-colors" title="Ver Recurso">
                                    <ion-icon name="eye-outline"></ion-icon>
                                </a>
                                <button onclick="openEditModal({{ $resource->id }}, '{{ addslashes($resource->title) }}', {{ $resource->price }}, '{{ addslashes($resource->slug) }}', {{ $resource->resource_type_id }}, {{ $resource->resource_category_id }})" class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Editar Detalles">
                                    <ion-icon name="create-outline"></ion-icon>
                                </button>
                                @if($hasPendingUpdate && $resource->draft->partner_notes)
                                <button onclick="viewNotes({{ $resource->draft->id }}, '{{ addslashes($resource->draft->partner_notes) }}')" class="p-2 bg-dark-bg hover:bg-purple-500/20 text-gray-400 hover:text-purple-400 rounded-lg transition-colors" title="Ver Notas del Partner">
                                    <ion-icon name="chatbubble-outline"></ion-icon>
                                </button>
                                @elseif($resource->partner_notes)
                                <button onclick="viewNotes({{ $resource->id }}, '{{ addslashes($resource->partner_notes) }}')" class="p-2 bg-dark-bg hover:bg-purple-500/20 text-gray-400 hover:text-purple-400 rounded-lg transition-colors" title="Ver Notas del Partner">
                                    <ion-icon name="chatbubble-outline"></ion-icon>
                                </button>
                                @endif
                                @if($showApprove)
                                <button onclick="openStatusModal({{ $actionId }}, 'active')" class="p-2 bg-dark-bg hover:bg-green-500/20 text-gray-400 hover:text-green-500 rounded-lg transition-colors" title="{{ $hasPendingUpdate ? 'Aprobar Actualización' : 'Aprobar' }}">
                                    <ion-icon name="checkmark-circle-outline"></ion-icon>
                                </button>
                                @endif
                                @if($showReject)
                                <button onclick="openStatusModal({{ $actionId }}, 'rejected')" class="p-2 bg-dark-bg hover:bg-orange-500/20 text-gray-400 hover:text-orange-500 rounded-lg transition-colors" title="{{ $hasPendingUpdate ? 'Rechazar Actualización' : 'Rechazar' }}">
                                    <ion-icon name="close-circle-outline"></ion-icon>
                                </button>
                                @endif
                                @if($resource->status === 'active' && !$hasPendingUpdate)
                                <button onclick="openStatusModal({{ $resource->id }}, 'hidden')" class="p-2 bg-dark-bg hover:bg-yellow-500/20 text-gray-400 hover:text-yellow-500 rounded-lg transition-colors" title="Ocultar">
                                    <ion-icon name="eye-off-outline"></ion-icon>
                                </button>
                                @endif
                                <button onclick="deleteResource({{ $resource->id }})" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Eliminar">
                                    <ion-icon name="trash-outline"></ion-icon>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <ion-icon name="folder-open-outline" class="text-4xl"></ion-icon>
                                <p>No hay recursos encontrados.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($resources->hasPages())
        <div class="p-4 border-t border-dark-border">
            {{ $resources->links() }}
        </div>
        @endif
    </div>
</div>
