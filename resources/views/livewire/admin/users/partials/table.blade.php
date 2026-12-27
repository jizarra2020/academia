{{-- ─── Users Table ──────────────────────────────────────────────────── --}}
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
                @forelse($this->users as $user)
                <tr wire:key="user-{{ $user->id }}" class="hover:bg-dark-hover/50 transition-colors group">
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
                            <ion-icon wire:ignore name="person"></ion-icon> {{ $roleLabel }}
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
                            <button wire:click="openVerificationModal({{ $user->id }})"
                                class="p-2 bg-orange-500/10 hover:bg-orange-500/20 border border-orange-500/30 text-orange-400 hover:text-orange-300 rounded-lg transition-colors" title="Revisar Verificación">
                                <ion-icon wire:ignore name="document-text-outline"></ion-icon>
                            </button>
                            @endif
                            <button wire:click="editUser({{ $user->id }})"
                                class="p-2 bg-dark-bg hover:bg-gold-400/20 text-gray-400 hover:text-gold-400 rounded-lg transition-colors" title="Gestionar Usuario">
                                <ion-icon wire:ignore name="create-outline"></ion-icon>
                            </button>
                            @if(auth()->user()->hasRole('super-admin'))
                            <a href="{{ route('admin.users.impersonate', $user->id) }}" target="_blank"
                                class="p-2 bg-dark-bg hover:bg-blue-500/20 text-gray-400 hover:text-blue-400 rounded-lg transition-colors" title="Iniciar como este usuario">
                                <ion-icon wire:ignore name="log-in-outline"></ion-icon>
                            </a>
                            <button wire:click="deleteUser({{ $user->id }})"
                                wire:confirm="¿Estás seguro de que deseas eliminar a este usuario? Esta acción no se puede deshacer."
                                class="p-2 bg-dark-bg hover:bg-red-500/20 text-gray-400 hover:text-red-500 rounded-lg transition-colors" title="Eliminar">
                                <ion-icon wire:ignore name="trash-outline"></ion-icon>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-500">No se encontraron usuarios.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-dark-border">
        {{ $this->users->links() }}
    </div>
</div>
