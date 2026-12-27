@extends('layouts.admin')

@section('title', 'Gestión de Afiliados')

@section('content')
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #ffc800; }
        .glass-effect {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
        }
        /* Custom Tab Styles */
        .tab-active {
            border-bottom: 2px solid #ffc800;
            color: #ffc800;
        }
        .tab-inactive {
            color: #9ca3af;
            border-bottom: 2px solid transparent;
        }
        .tab-inactive:hover {
            color: #d1d5db;
        }
    </style>


    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white font-display">Programa de Afiliados</h1>
            <p class="text-gray-400 text-sm">Gestiona afiliados, solicitudes y configuraciones de niveles.</p>
        </div>
        <div class="flex gap-2">
            <button class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors text-sm font-bold flex items-center gap-2">
                <ion-icon name="download-outline"></ion-icon> Exportar CSV
            </button>
        </div>
    </div>


    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        
        <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden">
            <div class="absolute right-0 top-0 p-4 opacity-10">
                <ion-icon name="people" class="text-6xl text-gold-400"></ion-icon>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Afiliados Activos</p>
                <h3 class="text-2xl font-bold text-white mb-2">{{ $stats['total_partners'] }}</h3>
                <p class="text-xs text-green-400 flex items-center gap-1">
                    <ion-icon name="checkmark-circle"></ion-icon> Aprobados
                </p>
            </div>
        </div>

        <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden">
            <div class="absolute right-0 top-0 p-4 opacity-10">
                <ion-icon name="mail-unread" class="text-6xl text-blue-400"></ion-icon>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Solicitudes Pendientes</p>
                <h3 class="text-2xl font-bold text-white mb-2">{{ $stats['total_requests'] }}</h3>
                <p class="text-xs text-gray-400">Requieren acción</p>
            </div>
        </div>

        <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden">
            <div class="absolute right-0 top-0 p-4 opacity-10">
                <ion-icon name="git-network" class="text-6xl text-purple-400"></ion-icon>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Total Referidos</p>
                <h3 class="text-2xl font-bold text-white mb-2">{{ $stats['total_referrals'] }}</h3>
                <p class="text-xs text-gray-400">Usuarios con patrocinador</p>
            </div>
        </div>

        <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden">
            <div class="absolute right-0 top-0 p-4 opacity-10">
                <ion-icon name="cash" class="text-6xl text-green-400"></ion-icon>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Comisiones (Este Mes)</p>
                <h3 class="text-2xl font-bold text-white mb-2">${{ number_format($stats['paid_this_month']) }}</h3>
                <p class="text-xs text-gray-400">Total pagado</p>
            </div>
        </div>
    </div>


    <div class="border-b border-dark-border mb-6">
        <nav class="flex gap-6" aria-label="Tabs">
            <button onclick="switchTab('partners')" id="tab-partners" class="tab-active py-3 px-1 text-sm font-bold flex items-center gap-2 transition-all">
                <ion-icon name="people-outline"></ion-icon> Lista de Afiliados
            </button>
            <button onclick="switchTab('requests')" id="tab-requests" class="tab-inactive py-3 px-1 text-sm font-bold flex items-center gap-2 transition-all">
                <ion-icon name="document-text-outline"></ion-icon> Solicitudes
                @if($stats['total_requests'] > 0)
                <span class="bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full">{{ $stats['total_requests'] }}</span>
                @endif
            </button>
            <button onclick="switchTab('settings')" id="tab-settings" class="tab-inactive py-3 px-1 text-sm font-bold flex items-center gap-2 transition-all">
                <ion-icon name="settings-outline"></ion-icon> Configuración
            </button>
        </nav>
    </div>




    <div id="content-partners" class="tab-content">
        <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
            <div class="p-4 border-b border-dark-border flex flex-col md:flex-row justify-between gap-4">
                <input type="text" placeholder="Buscar afiliado..." class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-sm text-white focus:outline-none focus:border-gold-400 w-full md:w-64">
                <div class="flex gap-2">
                    <select class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-sm text-white focus:outline-none">
                        <option>Todos los Niveles</option>
                        @foreach($levels as $level)
                        <option value="{{ $level->id }}">{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                            <th class="p-4 font-bold border-b border-dark-border">Afiliado</th>
                            <th class="p-4 font-bold border-b border-dark-border">Código</th>
                            <th class="p-4 font-bold border-b border-dark-border">Nivel</th>
                            <th class="p-4 font-bold border-b border-dark-border text-center">Referidos</th>
                            <th class="p-4 font-bold border-b border-dark-border">Ventas</th>
                            <th class="p-4 font-bold border-b border-dark-border">Ganancias</th>
                            <th class="p-4 font-bold border-b border-dark-border text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-dark-border">
                        @forelse($activePartners as $partner)
                        <tr class="hover:bg-dark-hover/50 transition-colors group">
                            <td class="p-4 flex items-center gap-3">
                                <img src="{{ $partner->profile_photo_url }}" alt="{{ $partner->name }}" class="w-10 h-10 rounded-full object-cover border border-dark-border">
                                <div>
                                    <p class="font-bold text-white">{{ $partner->name }} {{ $partner->surname }}</p>
                                    <p class="text-xs text-gray-500">{{ $partner->email }}</p>
                                </div>
                            </td>
                            <td class="p-4">
                                <div class="flex items-center gap-2">
                                    <code class="bg-dark-bg px-2 py-1 rounded text-gold-400 text-xs font-mono">{{ $partner->referral_code }}</code>
                                    <button onclick="copyCode('{{ $partner->referral_code }}')" class="text-gray-500 hover:text-gold-400" title="Copiar">
                                        <ion-icon name="copy-outline" class="text-sm"></ion-icon>
                                    </button>
                                </div>
                            </td>
                            <td class="p-4">
                                @if($partner->affiliateLevel)
                                <span class="bg-{{ $partner->affiliateLevel->color ?? 'blue' }}-500/10 text-{{ $partner->affiliateLevel->color ?? 'blue' }}-400 px-2 py-1 rounded text-xs font-bold border border-{{ $partner->affiliateLevel->color ?? 'blue' }}-500/20 flex items-center gap-1 w-fit">
                                    <ion-icon name="{{ $partner->affiliateLevel->icon ?? 'star' }}"></ion-icon> {{ $partner->affiliateLevel->name }}
                                </span>
                                @else
                                <span class="text-gray-500 text-xs">Sin Nivel</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                <span class="bg-purple-500/10 text-purple-400 px-2 py-1 rounded text-xs font-bold">{{ $partner->referrals_count }}</span>
                            </td>
                            <td class="p-4 text-white font-bold">${{ number_format($partner->total_sales ?? 0, 2) }}</td>
                            <td class="p-4 text-green-400 font-bold">${{ number_format($partner->commission_earned ?? 0, 2) }}</td>
                            <td class="p-4 text-center">
                                <a href="{{ route('admin.users.index', ['search' => $partner->email]) }}" class="text-gray-400 hover:text-gold-400 p-1" title="Ver usuario">
                                    <ion-icon name="eye-outline"></ion-icon>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-gray-500">
                                <ion-icon name="people-outline" class="text-4xl mb-2"></ion-icon>
                                <p>No hay afiliados activos.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-dark-border">

            </div>
        </div>
    </div>


    <div id="content-requests" class="tab-content hidden">
        <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden p-6 max-w-4xl mx-auto">
            <h3 class="text-lg font-bold text-white mb-6">Solicitudes de Afiliado ({{ count($pendingRequests) }})</h3>

            <div class="space-y-4">
                @forelse($pendingRequests as $req)

                <div class="bg-dark-bg border border-dark-border rounded-lg p-4 animate-fade-in-up">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ $req->profile_photo_url }}" alt="{{ $req->name }}" class="w-12 h-12 rounded-full object-cover border border-dark-border">
                            <div>
                                <h4 class="font-bold text-white">{{ $req->name }} {{ $req->surname }}</h4>
                                <p class="text-xs text-gray-500">{{ $req->email }}</p>
                                <p class="text-xs text-gray-400 mt-1">Solicitado: {{ $req->created_at->format('d M, Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="flex gap-3 w-full md:w-auto">
                            <button onclick="approveRequest({{ $req->id }})" class="flex-1 md:flex-none px-4 py-2 bg-green-500/10 text-green-400 border border-green-500/20 rounded-lg hover:bg-green-500/20 transition-colors text-sm font-bold flex items-center justify-center gap-1">
                                <ion-icon name="checkmark-outline"></ion-icon> Aprobar
                            </button>
                            <button onclick="rejectRequest({{ $req->id }})" class="flex-1 md:flex-none px-4 py-2 bg-red-500/10 text-red-400 border border-red-500/20 rounded-lg hover:bg-red-500/20 transition-colors text-sm font-bold flex items-center justify-center gap-1">
                                <ion-icon name="close-outline"></ion-icon> Rechazar
                            </button>
                        </div>
                    </div>


                    <div class="mt-4 pt-4 border-t border-dark-border grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                        <div>
                            <span class="text-gray-500">Patrocinador:</span>
                            @if($req->sponsor)
                            <span class="text-white ml-1">{{ $req->sponsor->name }}</span>
                            <code class="bg-dark-card px-1 rounded text-gold-400 ml-1">{{ $req->sponsor->referral_code }}</code>
                            @else
                            <span class="text-gray-400 ml-1">Directo (sin referido)</span>
                            @endif
                        </div>
                        <div>
                            <span class="text-gray-500">Estrategia:</span>
                            <span class="text-gray-300 ml-1">{{ Str::limit($req->affiliate_request_strategy ?? 'No especificada', 40) }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Redes:</span>
                            @if($req->affiliate_request_socials)
                            <a href="#" class="text-blue-400 hover:underline ml-1">Ver redes sociales</a>
                            @else
                            <span class="text-gray-400 ml-1">No proporcionadas</span>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-10">
                    <ion-icon name="checkmark-circle-outline" class="text-6xl text-green-500/30 mb-4"></ion-icon>
                    <p class="text-gray-500">¡Todo al día! No hay solicitudes pendientes.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>


    <div id="content-settings" class="tab-content hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <div class="bg-dark-card border border-dark-border rounded-xl p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-white">Niveles de Comisión</h3>
                    <button class="text-gold-400 text-xs font-bold hover:underline">Guardar Cambios</button>
                </div>

                <div class="space-y-6">
                    @foreach($levels as $level)

                    <div class="relative pl-8 border-l-2 border-{{ $level->color ?? 'gray' }}-500/30 pb-6 last:pb-0 group">
                        <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-dark-card border-2 border-{{ $level->color ?? 'gray' }}-500 group-hover:bg-{{ $level->color ?? 'gray' }}-500 transition-colors"></div>
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-bold text-white flex items-center gap-2">
                                <ion-icon name="{{ $level->icon ?? 'star' }}" class="text-{{ $level->color ?? 'gray' }}-400"></ion-icon> {{ $level->name }}
                            </h4>
                            <span class="text-xs bg-dark-bg px-2 py-1 rounded text-gray-400">ID: {{ $level->id }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Comisión (%)</label>
                                <div class="flex items-center bg-dark-bg border border-dark-border rounded px-3 py-2">
                                    <input type="number" id="commission-{{ $level->id }}" value="{{ $level->commission_percentage }}" class="bg-transparent w-full text-white text-sm focus:outline-none placeholder-gray-600">
                                    <span class="text-gray-500 text-xs">%</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Ventas Requeridas ($)</label>
                                <div class="flex items-center bg-dark-bg border border-dark-border rounded px-3 py-2">
                                     <span class="text-gray-500 text-xs mr-1">$</span>
                                    <input type="number" id="sales-{{ $level->id }}" value="{{ (int)$level->sales_requirement }}" class="bg-transparent w-full text-white text-sm focus:outline-none placeholder-gray-600">
                                </div>
                            </div>
                        </div>
                        <button onclick="updateLevel({{ $level->id }})" class="mt-2 text-xs text-blue-400 hover:text-blue-300">Actualizar</button>
                    </div>
                    @endforeach
                </div>
            </div>


            <div class="bg-dark-card border border-dark-border rounded-xl p-6 h-fit">
                <h3 class="text-lg font-bold text-white mb-6">Ajustes Generales</h3>
                <div class="space-y-4">
                     <div class="flex items-center justify-between p-3 bg-dark-bg rounded-lg border border-dark-border">
                        <div>
                            <p class="text-sm font-bold text-white">Registro Abierto</p>
                            <p class="text-xs text-gray-400">Permitir que usuarios soliciten ser socios</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" checked class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-gold-400"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-dark-bg rounded-lg border border-dark-border">
                        <div>
                            <p class="text-sm font-bold text-white">Auto-aprobación</p>
                            <p class="text-xs text-gray-400">Aprobar automáticamente si cumplen requisitos</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-9 h-5 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-gold-400"></div>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        function switchTab(tabName) {
            // Hide all content
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            // Remove active class from buttons
            document.querySelectorAll('nav button').forEach(el => {
                el.classList.remove('tab-active', 'text-gold-400');
                el.classList.add('tab-inactive', 'text-gray-400');
            });

            // Show selected
            document.getElementById('content-' + tabName).classList.remove('hidden');
            // Activate button
            const btn = document.getElementById('tab-' + tabName);
            btn.classList.remove('tab-inactive', 'text-gray-400');
            btn.classList.add('tab-active', 'text-gold-400');
        }

        function copyCode(code) {
            navigator.clipboard.writeText(code).then(() => {
                // Feedback visual opcional
                alert('Código copiado: ' + code);
            }).catch(err => {
                console.error('Error al copiar:', err);
            });
        }

        function updateLevel(id) {
            const commission = document.getElementById('commission-' + id).value;
            const sales = document.getElementById('sales-' + id).value;

            fetch(`/admin/afiliados/nivel/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({ commission_percentage: commission, sales_requirement: sales })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) alert('Nivel actualizado');
            });
        }

        function approveRequest(id) {
            if(!confirm('¿Aprobar solicitud?')) return;
            fetch(`/admin/afiliados/aprobar/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            }).then(res => res.json()).then(data => { if(data.success) location.reload(); });
        }

        function rejectRequest(id) {
            if(!confirm('¿Rechazar solicitud?')) return;
             fetch(`/admin/afiliados/rechazar/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            }).then(res => res.json()).then(data => { if(data.success) location.reload(); });
        }
    </script>
@endsection
