@extends('layouts.admin')

@section('content')
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #ffc800; }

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
        .toggle-checkbox:checked {
            right: 0;
            border-color: #ffc800;
        }
        .toggle-checkbox:checked + .toggle-label {
            background-color: #ffc800;
        }
    </style>


    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white font-display">Roles y Permisos</h1>
            <p class="text-sm text-gray-500">Gestiona los roles del sistema y sus permisos asociados</p>
        </div>
        <button onclick="openRoleModal()" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2.5 px-4 rounded-lg flex items-center gap-2 transition-all shadow-lg shadow-gold-400/20">
            <ion-icon name="shield-outline" class="text-lg"></ion-icon>
            <span>Nuevo Rol</span>
        </button>
    </div>


    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex items-center gap-4">
            <div class="p-3 bg-purple-500/10 rounded-lg">
                <ion-icon name="shield" class="text-2xl text-purple-400"></ion-icon>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase">Total Roles</p>
                <h3 class="text-xl font-bold text-white">{{ $roles->count() }}</h3>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex items-center gap-4">
            <div class="p-3 bg-blue-500/10 rounded-lg">
                <ion-icon name="key" class="text-2xl text-blue-400"></ion-icon>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase">Total Permisos</p>
                <h3 class="text-xl font-bold text-white">{{ $permissions->flatten()->count() }}</h3>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex items-center gap-4">
            <div class="p-3 bg-green-500/10 rounded-lg">
                <ion-icon name="people" class="text-2xl text-green-400"></ion-icon>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase">Usuarios con Roles</p>
                <h3 class="text-xl font-bold text-white">{{ $roles->sum('users_count') }}</h3>
            </div>
        </div>
    </div>


    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                        <th class="p-4 font-medium border-b border-dark-border">Rol</th>
                        <th class="p-4 font-medium border-b border-dark-border">Permisos</th>
                        <th class="p-4 font-medium border-b border-dark-border">Usuarios</th>
                        <th class="p-4 font-medium border-b border-dark-border">Guard</th>
                        <th class="p-4 font-medium border-b border-dark-border text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-dark-border">
                    @forelse($roles as $role)
                    <tr class="hover:bg-dark-hover/50 transition-colors group">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center text-purple-400">
                                    <ion-icon name="shield" class="text-lg"></ion-icon>
                                </div>
                                <div>
                                    <p class="text-white font-bold flex items-center gap-2">
                                        {{ ucfirst(str_replace('-', ' ', $role->name)) }}
                                        @if(in_array($role->name, ['super-admin', 'admin']))
                                            <span class="px-2 py-0.5 rounded text-[10px] bg-gold-400/20 text-gold-400 font-bold uppercase border border-gold-400/30">Protegido</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-500">{{ $role->name }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                <ion-icon name="key-outline"></ion-icon> {{ $role->permissions_count }}
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-xs font-medium bg-green-500/10 text-green-400 border border-green-500/20">
                                <ion-icon name="people-outline"></ion-icon> {{ $role->users_count }}
                            </span>
                        </td>
                        <td class="p-4 text-gray-400">{{ $role->guard_name }}</td>
                        <td class="p-4">
                            <div class="flex justify-center gap-2">
                                <button onclick="editRole({{ $role->id }})" class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Editar Rol">
                                    <ion-icon name="create-outline"></ion-icon>
                                </button>
                                @if(!in_array($role->name, ['super-admin', 'admin']))
                                <button onclick="deleteRole({{ $role->id }}, '{{ $role->name }}')" class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Eliminar">
                                    <ion-icon name="trash-outline"></ion-icon>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">No hay roles definidos.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    <div id="role-modal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 text-left">
        <form id="role-form" class="modal-content w-full max-w-3xl bg-dark-card border border-dark-border rounded-xl shadow-2xl flex flex-col max-h-[90vh]">
            @csrf
            <input type="hidden" id="role-id" name="id">

            <div class="flex items-center justify-between p-6 border-b border-dark-border">
                <h2 id="modal-title" class="text-xl font-bold text-white flex items-center gap-2">
                    <ion-icon name="shield-outline" class="text-gold-400"></ion-icon>
                    Crear Rol
                </h2>
                <button type="button" onclick="closeRoleModal()" class="text-gray-500 hover:text-white transition-colors">
                    <ion-icon name="close" class="text-2xl"></ion-icon>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-6 space-y-6">

                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Nombre del Rol</label>
                    <input type="text" id="role-name" name="name" placeholder="Ej: editor, moderator, vip-user" required
                        class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none">
                    <p class="text-xs text-gray-500 mt-1">Se convertirá a minúsculas y guiones automáticamente</p>
                </div>


                <div>
                    <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                        <ion-icon name="key-outline" class="text-gold-400"></ion-icon>
                        Permisos Asignados
                    </h3>

                    @if($permissions->count() > 0)
                    <div class="space-y-4 max-h-80 overflow-y-auto pr-2">
                        @foreach($permissions as $group => $groupPermissions)
                        <div class="bg-dark-bg border border-dark-border rounded-lg p-4">
                            <h4 class="text-xs font-bold text-gray-400 uppercase mb-3 border-b border-dark-border pb-2">{{ ucfirst($group) }}</h4>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                @foreach($groupPermissions as $permission)
                                <label class="flex items-center gap-2 cursor-pointer p-2 rounded hover:bg-dark-hover transition-colors">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                        class="permission-checkbox accent-gold-400 rounded">
                                    <span class="text-sm text-gray-300">{{ $permission->name }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="bg-dark-bg border border-dark-border rounded-lg p-6 text-center">
                        <ion-icon name="information-circle-outline" class="text-3xl text-gray-500 mb-2"></ion-icon>
                        <p class="text-sm text-gray-500">No hay permisos definidos en el sistema.</p>
                        <p class="text-xs text-gray-600 mt-1">Puedes crearlos usando: <code class="bg-dark-hover px-2 py-0.5 rounded">php artisan permission:create-permission nombre-permiso</code></p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="p-6 border-t border-dark-border flex justify-end gap-3 bg-dark-card rounded-b-xl">
                <button type="button" onclick="closeRoleModal()" class="px-5 py-2.5 text-sm font-bold text-gray-400 hover:text-white transition-colors">Cancelar</button>
                <button type="submit" class="px-5 py-2.5 text-sm font-bold bg-gold-400 text-black rounded-lg hover:bg-gold-500 shadow-lg shadow-gold-400/20 transition-all">Guardar Rol</button>
            </div>
        </form>
    </div>

    <script>
        let currentRoleId = null;

        function openRoleModal(isEdit = false) {
            const modal = document.getElementById('role-modal');
            const form = document.getElementById('role-form');
            const title = document.getElementById('modal-title');

            if(!isEdit) {
                form.reset();
                document.getElementById('role-id').value = '';
                document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);
                title.innerHTML = '<ion-icon name="shield-outline" class="text-gold-400"></ion-icon> Crear Rol';
            }

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.add('active');
            }, 10);
        }

        function editRole(id) {
            fetch(`/admin/roles/${id}`)
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        document.getElementById('role-id').value = data.role.id;
                        document.getElementById('role-name').value = data.role.name;
                        document.getElementById('modal-title').innerHTML = '<ion-icon name="shield-outline" class="text-gold-400"></ion-icon> Editar Rol';

                        // Reset and set permissions
                        document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);
                        data.permission_ids.forEach(permId => {
                            const cb = document.querySelector(`.permission-checkbox[value="${permId}"]`);
                            if(cb) cb.checked = true;
                        });

                        openRoleModal(true);
                    }
                });
        }

        function closeRoleModal() {
            const modal = document.getElementById('role-modal');
            modal.classList.remove('active');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        document.getElementById('role-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('role-id').value;
            const url = id ? `/admin/roles/${id}` : "{{ route('admin.roles.store') }}";
            const method = id ? 'PUT' : 'POST';

            const formData = new FormData(this);
            const data = {
                name: formData.get('name'),
                permissions: Array.from(document.querySelectorAll('.permission-checkbox:checked')).map(cb => cb.value)
            };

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

        function deleteRole(id, name) {
            if(!confirm(`¿Estás seguro de eliminar el rol "${name}"? Esta acción no se puede deshacer.`)) return;

            fetch(`/admin/roles/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(err => alert('Error al eliminar'));
        }
    </script>
@endsection
