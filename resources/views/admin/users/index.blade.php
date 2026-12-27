@extends('layouts.admin')
@section('content')
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #ffc800; }
        /* Modal Transitions */
        .modal {
            transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
            opacity: 0;
            visibility: hidden;
        }
        .modal.active {
            opacity: 1;
            visibility: visible;
        }
        .modal-content {
            transform: scale(0.95);
            transition: transform 0.3s ease-in-out;
        }
        .modal.active .modal-content {
            transform: scale(1);
        }
        /* Toggle Switch */
        .toggle-checkbox:checked {
            right: 0;
            border-color: #ffc800;
        }
        .toggle-checkbox:checked + .toggle-label {
            background-color: #ffc800;
        }
        /* Custom Scroll para listas internas */
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-track { background: #1e293b; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
    </style>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white font-display">Gestión de Usuarios</h1>
            <p class="text-sm text-gray-500">Administra todos los usuarios registrados en la plataforma</p>
        </div>
        <button onclick="openUserModal()" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2.5 px-4 rounded-lg flex items-center gap-2 transition-all shadow-lg shadow-gold-400/20">
            <ion-icon name="person-add-outline" class="text-lg"></ion-icon>
            <span>Nuevo Usuario</span>
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex items-center gap-4">
            <div class="p-3 bg-blue-500/10 rounded-lg">
                <ion-icon name="people" class="text-2xl text-blue-400"></ion-icon>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase">Total Usuarios</p>
                <h3 class="text-xl font-bold text-white">{{ $stats['total'] }}</h3>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex items-center gap-4">
            <div class="p-3 bg-green-500/10 rounded-lg">
                <ion-icon name="shield-checkmark" class="text-2xl text-green-400"></ion-icon>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase">Activos</p>
                <h3 class="text-xl font-bold text-white">{{ $stats['active'] }}</h3>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex items-center gap-4">
            <div class="p-3 bg-purple-500/10 rounded-lg">
                <ion-icon name="star" class="text-2xl text-purple-400"></ion-icon>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase">Partners</p>
                <h3 class="text-xl font-bold text-white">{{ $stats['partners'] }}</h3>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex items-center gap-4">
            <div class="p-3 bg-red-500/10 rounded-lg">
                <ion-icon name="ban" class="text-2xl text-red-500"></ion-icon>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase">Suspendidos</p>
                <h3 class="text-xl font-bold text-white">{{ $stats['suspended'] }}</h3>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex items-center gap-4 cursor-pointer hover:border-orange-400/50 transition-colors" onclick="window.location.href='?verification=pending'">
            <div class="p-3 bg-orange-500/10 rounded-lg">
                <ion-icon name="document-text" class="text-2xl text-orange-400"></ion-icon>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase">Solicitudes</p>
                <h3 class="text-xl font-bold text-white">{{ $stats['pending_verifications'] ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.users.index') }}" method="GET" class="bg-dark-card border border-dark-border rounded-xl p-4 flex flex-col md:flex-row gap-4 items-center justify-between mb-8">
         <div class="relative w-full md:w-96">
            <ion-icon name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre, correo o ID..." class="w-full bg-dark-bg border border-dark-border rounded-lg pl-10 pr-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors">
        </div>
        <div class="flex gap-3 w-full md:w-auto">
            <select name="role" onchange="this.form.submit()" class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors w-full md:w-auto cursor-pointer">
                <option value="">Todos los Roles</option>
                <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Usuario</option>
                <option value="partner" {{ request('role') == 'partner' ? 'selected' : '' }}>Partner</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            <button type="button" class="bg-dark-bg border border-dark-border hover:border-gold-400 text-gray-300 hover:text-white rounded-lg px-4 py-2.5 flex items-center gap-2 text-sm font-medium transition-all">
                <ion-icon name="filter"></ion-icon> <span class="hidden sm:inline">Filtros</span>
            </button>
            @if(request('verification') == 'pending')
            <a href="{{ route('admin.users.index') }}" class="bg-orange-500/10 border border-orange-500/30 text-orange-400 hover:bg-orange-500/20 rounded-lg px-4 py-2.5 flex items-center gap-2 text-sm font-bold transition-all">
                <ion-icon name="close-circle"></ion-icon> Solicitudes Pendientes
            </a>
            @endif
            <a href="{{ route('admin.users.index') }}" class="bg-dark-bg border border-dark-border hover:border-gold-400 text-gray-300 hover:text-white rounded-lg px-4 py-2.5 flex items-center gap-2 text-sm font-medium transition-all">
                <ion-icon name="refresh"></ion-icon> <span class="hidden sm:inline">Reset</span>
            </a>
        </div>
    </form>

    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                        <th class="p-4 font-medium border-b border-dark-border">Usuario</th>
                        <th class="p-4 font-medium border-b border-dark-border">Rol</th>
                        <th class="p-4 font-medium border-b border-dark-border">Estado</th>
                        <th class="p-4 font-medium border-b border-dark-border">Fecha Registro</th>
                        <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-dark-border">
                    @forelse($users as $user)
                    <tr class="hover:bg-dark-hover/50 transition-colors group">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center text-gold-400 font-bold overflow-hidden">
                                     @if($user->profile_photo_path)
                                        <img src="{{ $user->profile_photo_url }}" class="w-full h-full object-cover">
                                    @else
                                        {{ $user->initials() ?? substr($user->name, 0, 2) }}
                                    @endif
                                </div>
                                <div>
                                    <p class="text-white font-medium flex items-center gap-2">
                                        {{ $user->name }} {{ $user->surname }}
                                        @if($user->partnerProfile && $user->partnerProfile->verification_status == 'pending')
                                            <span class="inline-flex w-2 h-2 rounded-full bg-orange-500 animate-pulse" title="Solicitud Pendiente"></span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            @php
                                $roleLabel = 'Usuario';
                                $roleColor = 'blue';
                                if($user->hasRole('admin')) { $roleLabel = 'Admin'; $roleColor = 'gold'; }
                                elseif($user->hasRole('partner')) { $roleLabel = 'Partner'; $roleColor = 'purple'; }
                                elseif($user->hasRole('instructor')) { $roleLabel = 'Instructor'; $roleColor = 'indigo'; }
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-xs font-medium bg-{{ $roleColor }}-500/10 text-{{ $roleColor }}-400 border border-{{ $roleColor }}-500/20">
                                <ion-icon name="person"></ion-icon> {{ $roleLabel }}
                            </span>
                        </td>
                        <td class="p-4">
                            @if($user->status === 'active')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/10 text-green-500 border border-green-500/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Activo
                                </span>
                            @elseif($user->status === 'suspended')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-500/10 text-yellow-500 border border-yellow-500/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Suspendido
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/10 text-red-500 border border-red-500/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Bloqueado
                                </span>
                            @endif
                        </td>
                        <td class="p-4 text-gray-400">{{ $user->created_at->format('d M, Y') }}</td>
                        <td class="p-4">
                            <div class="flex justify-center gap-2">
                                @if($user->partnerProfile && $user->partnerProfile->verification_status == 'pending')
                                <button onclick="openVerificationModal({{ $user->id }})" class="p-2 bg-orange-500/10 hover:bg-orange-500/20 border border-orange-500/30 text-orange-400 hover:text-orange-300 rounded-lg transition-colors" title="Revisar Verificación">
                                    <ion-icon name="document-text-outline"></ion-icon>
                                </button>
                                @endif
                                <button onclick="editUser({{ $user->id }})" class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Gestionar Usuario">
                                    <ion-icon name="create-outline"></ion-icon>
                                </button>

                                @if(auth()->user()->hasRole('super-admin'))
                                <a href="{{ route('admin.users.impersonate', $user->id) }}" target="_blank" class="p-2 bg-dark-bg hover:bg-blue-500/20 text-gray-400 hover:text-blue-400 rounded-lg transition-colors" title="Iniciar como este usuario">
                                    <ion-icon name="log-in-outline"></ion-icon>
                                </a>
                                <button onclick="deleteUser({{ $user->id }})" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Eliminar">
                                    <ion-icon name="trash-outline"></ion-icon>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">No se econtraron usuarios.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-dark-border">
            {{ $users->links() }}
        </div>
    </div>

    <div id="user-modal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 text-left">
        <form id="user-form" class="modal-content w-full max-w-4xl bg-dark-card border border-dark-border rounded-xl shadow-2xl flex flex-col max-h-[90vh]">
            @csrf
            <input type="hidden" id="user-id" name="id">
            <div class="flex items-center justify-between p-6 border-b border-dark-border">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <ion-icon name="settings-outline" class="text-gold-400"></ion-icon>
                    Gestión de Usuario
                </h2>
                <button type="button" onclick="closeUserModal()" class="text-gray-500 hover:text-white transition-colors">
                    <ion-icon name="close" class="text-2xl"></ion-icon>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto p-6 space-y-8">

                <div class="space-y-6">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2 border-b border-dark-border pb-2">
                        <ion-icon name="person-circle-outline" class="text-lg text-gold-400"></ion-icon> Información del Perfil
                    </h3>
                    <div class="flex flex-col sm:flex-row gap-6">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-24 h-24 rounded-full bg-dark-bg border-2 border-dashed border-gray-600 flex items-center justify-center text-gray-500 hover:border-gold-400 hover:text-gold-400 cursor-pointer transition-colors relative overflow-hidden group">
                                <ion-icon name="camera" class="text-3xl"></ion-icon>
                                <img id="user-avatar-preview" src="" class="absolute inset-0 w-full h-full object-cover hidden">
                            </div>
                            <button type="button" class="text-xs text-gold-400 font-bold hover:underline">Cambiar Foto</button>
                        </div>
                        <div class="flex-1 space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Nombre Completo</label>
                                    <input type="text" id="name" name="name" placeholder="Ej: Juan Perez" required class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Correo Electrónico</label>
                                    <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" required class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none">
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Teléfono</label>
                                    <div class="flex gap-2">
                                        <div class="w-28 shrink-0">
                                            <div class="relative">
                                                <select name="country" id="country" onchange="updatePhoneCode(this)" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 transition-all appearance-none cursor-pointer text-sm">
                                                    @php
                                                        $countries = config('countries.countries');
                                                    @endphp
                                                    @foreach($countries as $code => $c)
                                                        <option value="{{ $code }}" data-phone="{{ $c['phone_code'] }}">{{ $c['flag'] }} {{ $c['phone_code'] }}</option>
                                                    @endforeach
                                                </select>
                                                <ion-icon name="chevron-down-outline" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none text-xs"></ion-icon>
                                            </div>
                                        </div>
                                        <input type="tel" id="phone" name="phone" placeholder="999 999 999" class="flex-1 bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-400 mb-1.5">País / Ubicación</label>
                                    <div class="relative">
                                        <select name="location" id="location" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 transition-all appearance-none cursor-pointer">
                                            @foreach($countries as $code => $c)
                                                <option value="{{ $code }}">{{ $c['flag'] }} {{ $c['name'] }}</option>
                                            @endforeach
                                        </select>
                                        <ion-icon name="chevron-down-outline" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none"></ion-icon>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2 border-b border-dark-border pb-2">
                        <ion-icon name="shield-outline" class="text-lg text-gold-400"></ion-icon> Roles y Permisos
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div class="flex items-center justify-between p-4 bg-dark-bg rounded-lg border border-dark-border">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-blue-500/10 rounded-lg text-blue-400">
                                    <ion-icon name="checkmark-circle" class="text-xl"></ion-icon>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-white">Usuario Verificado</h4>
                                    <p class="text-xs text-gray-500">Insignia oficial de verificación.</p>
                                </div>
                            </div>
                            <div class="relative inline-block w-10 mr-2 align-middle select-none">
                                <input type="checkbox" name="is_verified" value="1" id="toggle-verified" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer transition-all duration-300 left-0 border-gray-600"/>
                                <label for="toggle-verified" class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-700 cursor-pointer"></label>
                            </div>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-dark-bg rounded-lg border border-dark-border border-l-4 border-l-green-500">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-green-500/10 rounded-lg text-green-400">
                                    <ion-icon name="flash" class="text-xl"></ion-icon>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-white">Auto-Publicación</h4>
                                    <p class="text-xs text-gray-500">Publicar sin revisión admin.</p>
                                </div>
                            </div>
                            <div class="relative inline-block w-10 mr-2 align-middle select-none">
                                <input type="checkbox" name="auto_publish" value="1" id="toggle-auto-publish" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer transition-all duration-300 left-0 border-gray-600"/>
                                <label for="toggle-auto-publish" class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-700 cursor-pointer"></label>
                            </div>
                        </div>

                        @if(auth()->user()->hasRole('super-admin'))
                        <div class="flex items-center justify-between p-4 bg-dark-bg rounded-lg border border-dark-border border-l-4 border-l-gold-400">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-gold-400/10 rounded-lg text-gold-400">
                                    <ion-icon name="key" class="text-xl"></ion-icon>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-white">Administrador</h4>
                                    <p class="text-xs text-gray-500">Acceso al panel de admin.</p>
                                </div>
                            </div>
                            <div class="relative inline-block w-10 mr-2 align-middle select-none">
                                <input type="checkbox" name="role_admin" value="1" id="toggle-admin" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer transition-all duration-300 left-0 border-gray-600"/>
                                <label for="toggle-admin" class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-700 cursor-pointer"></label>
                            </div>
                        </div>
                        @endif

                        <div class="flex items-center justify-between p-4 bg-dark-bg rounded-lg border border-dark-border border-l-4 border-l-purple-400">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-purple-500/10 rounded-lg text-purple-400">
                                    <ion-icon name="star" class="text-xl"></ion-icon>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-white">Socio Partner</h4>
                                    <p class="text-xs text-gray-500">Puede crear y vender contenido.</p>
                                </div>
                            </div>
                            <div class="relative inline-block w-10 mr-2 align-middle select-none">
                                <input type="checkbox" name="role_partner" value="1" id="toggle-partner" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer transition-all duration-300 left-0 border-gray-600"/>
                                <label for="toggle-partner" class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-700 cursor-pointer"></label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2 border-b border-dark-border pb-2">
                        <ion-icon name="diamond-outline" class="text-lg text-gold-400"></ion-icon> Membresía y Accesos
                    </h3>
                    <div class="bg-dark-bg p-4 rounded-lg border border-dark-border">
                        <h4 class="text-xs font-bold text-gray-400 mb-3 uppercase">Membresía Principal</h4>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach($plans as $plan)
                            <label class="cursor-pointer">
                                <input type="radio" name="plan_id" value="{{ $plan->id }}" class="peer sr-only">
                                <div class="p-3 rounded-lg border border-dark-border bg-dark-card peer-checked:border-gold-400 peer-checked:bg-gold-400/10 transition-all text-center">
                                    <span class="block text-sm font-bold text-white">{{ $plan->name }}</span>
                                    <span class="text-xs text-gray-500">{{ $plan->type }}</span>
                                </div>
                            </label>
                            @endforeach
                            <label class="cursor-pointer">
                                <input type="radio" name="plan_id" value="" class="peer sr-only">
                                <div class="p-3 rounded-lg border border-dark-border bg-dark-card peer-checked:border-gold-400 peer-checked:bg-gold-400/10 transition-all text-center">
                                    <span class="block text-sm font-bold text-white">Ninguno</span>
                                    <span class="text-xs text-gray-500">Sin Membresía</span>
                                </div>
                            </label>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-gray-400 mb-3 uppercase">Cursos Individuales</h4>
                        <div class="space-y-2 max-h-32 overflow-y-auto pr-2 custom-scroll bg-dark-bg p-3 rounded-lg border border-dark-border">
                            @foreach($courses as $course)
                            <label class="flex items-center justify-between p-2 rounded hover:bg-dark-hover transition-colors cursor-pointer">
                                <span class="text-sm text-gray-300">{{ $course->title }}</span>
                                <input type="checkbox" name="courses[]" value="{{ $course->id }}" class="course-checkbox accent-gold-400 rounded">
                            </label>
                            @endforeach
                            @if($courses->isEmpty())
                                <p class="text-xs text-gray-500 italic text-center py-2">No hay cursos publicados disponibles.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2 border-b border-dark-border pb-2">
                        <ion-icon name="settings-outline" class="text-lg text-gold-400"></ion-icon> Estado de Cuenta
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1.5">Estado de la Cuenta</label>
                            <select name="status" id="status" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none">
                                <option value="active">🟢 Activo</option>
                                <option value="suspended">🟡 Suspendido Temporalmente</option>
                                <option value="banned">🔴 Bloqueado Permanentemente</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1.5">Estado de Afiliado</label>
                            <select name="affiliate_status" id="affiliate-status" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none">
                                <option value="">Sin solicitud</option>
                                <option value="pending">⏳ Pendiente</option>
                                <option value="approved">✅ Aprobado</option>
                                <option value="rejected">❌ Rechazado</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2 border-b border-dark-border pb-2">
                        <ion-icon name="lock-closed-outline" class="text-lg text-gold-400"></ion-icon> Seguridad
                    </h3>
                    <div class="bg-yellow-500/10 border border-yellow-500/20 rounded-lg p-3 flex items-start gap-2">
                        <ion-icon name="warning" class="text-yellow-500 text-lg mt-0.5 flex-shrink-0"></ion-icon>
                        <p class="text-xs text-yellow-200/70">Cambiar la contraseña afectará inmediatamente el acceso del usuario.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1.5">Nueva Contraseña</label>
                            <input type="password" name="password" id="password" placeholder="••••••••" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1.5">Confirmar Contraseña</label>
                            <input type="password" name="password_confirmation" placeholder="••••••••" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-6 border-t border-dark-border flex justify-end gap-3 bg-dark-card rounded-b-xl">
                <button type="button" onclick="closeUserModal()" class="px-5 py-2.5 text-sm font-bold text-gray-400 hover:text-white transition-colors">Cancelar</button>
                <button type="submit" class="px-5 py-2.5 text-sm font-bold bg-gold-400 text-black rounded-lg hover:bg-gold-500 shadow-lg shadow-gold-400/20 transition-all">Guardar Cambios</button>
            </div>
        </form>
    </div>

    <div id="verification-modal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 text-left hidden">
        <div class="modal-content w-full max-w-3xl bg-dark-card border border-dark-border rounded-xl shadow-2xl flex flex-col max-h-[90vh]">
            <div class="flex items-center justify-between p-6 border-b border-dark-border">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <ion-icon name="shield-checkmark" class="text-orange-400"></ion-icon>
                    Revisión de Verificación
                </h2>
                <button type="button" onclick="closeVerificationModal()" class="text-gray-500 hover:text-white transition-colors">
                    <ion-icon name="close" class="text-2xl"></ion-icon>
                </button>
            </div>
            <div class="p-6 overflow-y-auto space-y-6">
                <div class="flex items-center gap-4 p-4 bg-dark-bg rounded-lg border border-dark-border">
                    <img id="v-user-avatar" src="" class="w-12 h-12 rounded-full object-cover bg-gray-700">
                    <div>
                        <h3 id="v-user-name" class="font-bold text-white text-lg"></h3>
                        <p id="v-user-email" class="text-gray-400 text-sm"></p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <p class="text-xs font-bold text-gray-500 uppercase">Documento (Anverso)</p>
                        <div class="aspect-video bg-black/50 rounded-lg border border-dark-border overflow-hidden relative group">
                            <img id="v-doc-front" src="" class="w-full h-full object-contain cursor-pointer" onclick="window.open(this.src, '_blank')">
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                                <span class="text-white text-xs font-bold"><ion-icon name="expand"></ion-icon> Click para ampliar</span>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <p class="text-xs font-bold text-gray-500 uppercase">Documento (Reverso)</p>
                        <div class="aspect-video bg-black/50 rounded-lg border border-dark-border overflow-hidden relative group">
                            <img id="v-doc-back" src="" class="w-full h-full object-contain cursor-pointer" onclick="window.open(this.src, '_blank')">
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                                <span class="text-white text-xs font-bold"><ion-icon name="expand"></ion-icon> Click para ampliar</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="rejection-reason-container" class="hidden space-y-2 animate-fade-in">
                    <label class="block text-sm font-bold text-red-400">Motivo del Rechazo</label>
                    <textarea id="rejection-comment" rows="3" class="w-full bg-dark-bg border border-red-500/30 rounded-lg p-3 text-white focus:outline-none focus:border-red-500" placeholder="Explica por qué se rechaza la solicitud..."></textarea>
                </div>
            </div>
            <div class="p-6 border-t border-dark-border flex justify-end gap-3 bg-dark-card rounded-b-xl">
                <div id="verification-actions" class="flex gap-3">
                    <button type="button" onclick="rejectVerification()" class="px-5 py-2.5 text-sm font-bold bg-dark-bg border border-dark-border text-red-500 hover:bg-red-500/10 hover:border-red-500 rounded-lg transition-all">
                        Rechazar Solicitud
                    </button>
                    <button type="button" onclick="approveVerification()" class="px-5 py-2.5 text-sm font-bold bg-green-500 text-black rounded-lg hover:bg-green-600 shadow-lg shadow-green-500/20 transition-all">
                        Aprobar Verificación
                    </button>
                </div>
                <div id="rejection-actions" class="hidden flex gap-3">
                    <button type="button" onclick="cancelRejection()" class="px-5 py-2.5 text-sm font-bold text-gray-400 hover:text-white transition-colors">
                        Cancelar
                    </button>
                    <button type="button" onclick="confirmRejection()" class="px-5 py-2.5 text-sm font-bold bg-red-500 text-white rounded-lg hover:bg-red-600 shadow-lg shadow-red-500/20 transition-all">
                        Confirmar Rechazo
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        let currentVerificationUserId = null;
        const bunnyActive = {{ \App\Models\Setting::get('bunny_active') ? 'true' : 'false' }};
        const bunnyPullZone = '{{ rtrim(\App\Models\Setting::get('bunny_pull_zone', ''), '/') }}';
        function getAssetUrl(path) {
            if (!path) return '';
            if (path.startsWith('http')) return path;
            if (bunnyActive && bunnyPullZone) {
                return bunnyPullZone + '/' + path.replace(/^\//, '');
            }
            return `/storage/${path.replace(/^\//, '')}`;
        }
        function openVerificationModal(userId) {
            currentVerificationUserId = userId;
            const modal = document.getElementById('verification-modal');
            document.getElementById('v-doc-front').src = '';
            document.getElementById('v-doc-back').src = '';
            fetch(`/admin/usuarios/${userId}`)
                .then(res => res.json())
                .then(user => {
                    document.getElementById('v-user-name').textContent = user.name + (user.surname ? ' ' + user.surname : '');
                    document.getElementById('v-user-email').textContent = user.email;
                    document.getElementById('v-user-avatar').src = user.profile_photo_url || `https://ui-avatars.com/api/?name=${user.name}&background=334155&color=fff`;
                    if (user.partner_profile) {
                         document.getElementById('v-doc-front').src = getAssetUrl(user.partner_profile.verification_doc_front);
                         document.getElementById('v-doc-back').src = getAssetUrl(user.partner_profile.verification_doc_back);
                    }
                    // FIX: Remove hidden AND add active class with timeout for animation
                    modal.classList.remove('hidden');
                    setTimeout(() => {
                        modal.classList.add('active');
                    }, 10);

                    document.getElementById('rejection-reason-container').classList.add('hidden');
                    document.getElementById('verification-actions').classList.remove('hidden');
                    document.getElementById('rejection-actions').classList.add('hidden');
                    document.getElementById('rejection-comment').value = '';
                });
        }
        function closeVerificationModal() {
            const modal = document.getElementById('verification-modal');
            // FIX: Remove active class first, then hidden after timeout
            modal.classList.remove('active');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
            currentVerificationUserId = null;
        }
        function approveVerification() {
            if(!confirm('¿Estás seguro de aprobar la verificación de este usuario?')) return;
            submitVerificationStatus('verified');
        }
        function rejectVerification() {
            document.getElementById('verification-actions').classList.add('hidden');
            document.getElementById('rejection-actions').classList.remove('hidden');
            document.getElementById('rejection-reason-container').classList.remove('hidden');
        }
        function cancelRejection() {
            document.getElementById('verification-actions').classList.remove('hidden');
            document.getElementById('rejection-actions').classList.add('hidden');
            document.getElementById('rejection-reason-container').classList.add('hidden');
        }
        function confirmRejection() {
            const comment = document.getElementById('rejection-comment').value;
            if(!comment.trim()) {
                alert('Por favor indica un motivo para el rechazo.');
                return;
            }
            submitVerificationStatus('rejected', comment);
        }
        function submitVerificationStatus(status, comment = null) {
            if(!currentVerificationUserId) return;
            fetch(`/admin/usuarios/${currentVerificationUserId}/verificar`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({ status, comment })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    alert('Acción realizada correctamente');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(err => alert('Ocurrió un error al procesar la solicitud'));
        }
        function openUserModal(isEdit = false) {
            const modal = document.getElementById('user-modal');
            const form = document.getElementById('user-form');
            if(!isEdit) {
                form.reset();
                document.getElementById('user-id').value = '';
                document.querySelectorAll('.toggle-checkbox').forEach(el => el.checked = false);
            }
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.add('active');
            }, 10);
        }
        function editUser(id) {
            fetch(`/admin/usuarios/${id}`)
                .then(res => res.json())
                .then(user => {
                    document.getElementById('user-id').value = user.id;
                    document.getElementById('name').value = user.name;
                    document.getElementById('email').value = user.email;
                    document.getElementById('phone').value = user.phone || '';
                    document.getElementById('status').value = user.status || 'active';
                    if(user.location) document.getElementById('location').value = user.location;
                    const planRadios = document.getElementsByName('plan_id');
                    planRadios.forEach(radio => {
                        if(user.plan_id && radio.value == user.plan_id) {
                            radio.checked = true;
                        } else if (!user.plan_id && radio.value === "") {
                            radio.checked = true;
                        } else {
                            radio.checked = false;
                        }
                    });
                    document.querySelectorAll('.course-checkbox').forEach(cb => cb.checked = false);
                    if (user.enrolled_courses_ids && Array.isArray(user.enrolled_courses_ids)) {
                        user.enrolled_courses_ids.forEach(courseId => {
                            const cb = document.querySelector(`.course-checkbox[value="${courseId}"]`);
                            if(cb) cb.checked = true;
                        });
                    }
                    const roles = user.roles_list || [];
                    const toggleAdmin = document.getElementById('toggle-admin');
                    if(toggleAdmin) toggleAdmin.checked = roles.includes('admin');
                    document.getElementById('toggle-partner').checked = roles.includes('partner');
                    document.getElementById('affiliate-status').value = user.affiliate_status || '';
                    document.getElementById('toggle-verified').checked = !!user.email_verified_at;
                    document.getElementById('toggle-auto-publish').checked = !!user.auto_publish;
                    if(user.country) {
                        document.getElementById('country').value = user.country;
                        document.getElementById('location').value = user.country;
                    }
                    if(user.profile_photo_url) {
                        const img = document.getElementById('user-avatar-preview');
                        img.src = user.profile_photo_url;
                        img.classList.remove('hidden');
                    } else {
                         document.getElementById('user-avatar-preview').classList.add('hidden');
                    }
                    openUserModal(true);
                });
        }
        function closeUserModal() {
            const modal = document.getElementById('user-modal');
            modal.classList.remove('active');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }
        function updatePhoneCode(select) {
            const locationSelect = document.getElementById('location');
            if(locationSelect) {
                locationSelect.value = select.value;
            }
        }
        document.getElementById('user-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('user-id').value;
            const url = id ? `/admin/usuarios/${id}` : "{{ route('admin.users.store') }}";
            const method = id ? 'PUT' : 'POST';
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            const toggleAdmin = document.getElementById('toggle-admin');
            data.role_admin = toggleAdmin ? (toggleAdmin.checked ? 1 : 0) : 0;
            data.role_partner = document.getElementById('toggle-partner').checked ? 1 : 0;
            data.affiliate_status = document.getElementById('affiliate-status').value;
            data.is_verified = document.getElementById('toggle-verified').checked ? 1 : 0;
            data.auto_publish = document.getElementById('toggle-auto-publish').checked ? 1 : 0;
            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Validation failed'));
                }
            })
            .catch(err => alert('Error al guardar'));
        });
        function deleteUser(id) {
            if(!confirm('¿Eliminar usuario?')) return;
            fetch(`/admin/usuarios/${id}`, {
                method: 'DELETE',
                headers: {'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value}
            }).then(res => res.json()).then(data => location.reload());
        }
    </script>
@endsection
