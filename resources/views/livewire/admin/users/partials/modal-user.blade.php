{{-- ─── User Create / Edit Modal ─────────────────────────────────────── --}}
@if($showUserModal)
<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 text-left"
     x-data x-show="true" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
    <div class="w-full max-w-4xl bg-dark-card border border-dark-border rounded-xl shadow-2xl flex flex-col max-h-[90vh]"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="scale-95 opacity-0"
         x-transition:enter-end="scale-100 opacity-100">

        <div class="flex items-center justify-between p-6 border-b border-dark-border">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <ion-icon wire:ignore name="settings-outline" class="text-gold-400"></ion-icon>
                {{ $editingUserId ? 'Gestión de Usuario' : 'Nuevo Usuario' }}
            </h2>
            <button wire:click="closeUserModal" type="button" class="text-gray-500 hover:text-white transition-colors">
                <ion-icon wire:ignore name="close" class="text-2xl"></ion-icon>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-6 space-y-8">

            {{-- Validation Errors --}}
            @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 rounded-lg p-4 text-sm text-red-400 space-y-1">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
            @endif

            {{-- Profile Info --}}
            <div class="space-y-6">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2 border-b border-dark-border pb-2">
                    <ion-icon wire:ignore name="person-circle-outline" class="text-lg text-gold-400"></ion-icon> Información del Perfil
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Nombre Completo</label>
                        <input wire:model="name" type="text" placeholder="Ej: Juan Perez" required
                            class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none @error('name') border-red-500 @enderror">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Correo Electrónico</label>
                        <input wire:model="email" type="email" placeholder="correo@ejemplo.com" required
                            class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none @error('email') border-red-500 @enderror">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Teléfono</label>
                        <input wire:model="phone" type="tel" placeholder="999 999 999"
                            class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">País / Ubicación</label>
                        <div class="relative">
                            <select wire:model="country"
                                class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:outline-none focus:border-gold-400 transition-all appearance-none cursor-pointer">
                                <option value="">-- Selecciona país --</option>
                                @foreach(config('countries.countries') as $code => $c)
                                    <option value="{{ $code }}">{{ $c['flag'] }} {{ $c['name'] }}</option>
                                @endforeach
                            </select>
                            <ion-icon wire:ignore name="chevron-down-outline" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none"></ion-icon>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Roles y Permisos --}}
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2 border-b border-dark-border pb-2">
                    <ion-icon wire:ignore name="shield-outline" class="text-lg text-gold-400"></ion-icon> Roles y Permisos
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center justify-between p-4 bg-dark-bg rounded-lg border border-dark-border">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-blue-500/10 rounded-lg text-blue-400">
                                <ion-icon wire:ignore name="checkmark-circle" class="text-xl"></ion-icon>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-white">Usuario Verificado</h4>
                                <p class="text-xs text-gray-500">Insignia oficial de verificación.</p>
                            </div>
                        </div>
                        <div class="relative inline-block w-10 mr-2 align-middle select-none">
                            <input wire:model="isVerified" type="checkbox" id="toggle-verified" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer transition-all duration-300 left-0 border-gray-600"/>
                            <label for="toggle-verified" class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-700 cursor-pointer"></label>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-dark-bg rounded-lg border border-dark-border border-l-4 border-l-green-500">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-green-500/10 rounded-lg text-green-400">
                                <ion-icon wire:ignore name="flash" class="text-xl"></ion-icon>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-white">Auto-Publicación</h4>
                                <p class="text-xs text-gray-500">Publicar sin revisión admin.</p>
                            </div>
                        </div>
                        <div class="relative inline-block w-10 mr-2 align-middle select-none">
                            <input wire:model="autoPublish" type="checkbox" id="toggle-auto-publish" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer transition-all duration-300 left-0 border-gray-600"/>
                            <label for="toggle-auto-publish" class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-700 cursor-pointer"></label>
                        </div>
                    </div>

                    @if(auth()->user()->hasRole('super-admin'))
                    <div class="flex items-center justify-between p-4 bg-dark-bg rounded-lg border border-dark-border border-l-4 border-l-gold-400">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-gold-400/10 rounded-lg text-gold-400">
                                <ion-icon wire:ignore name="key" class="text-xl"></ion-icon>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-white">Administrador</h4>
                                <p class="text-xs text-gray-500">Acceso al panel de admin.</p>
                            </div>
                        </div>
                        <div class="relative inline-block w-10 mr-2 align-middle select-none">
                            <input wire:model="roleAdmin" type="checkbox" id="toggle-admin" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer transition-all duration-300 left-0 border-gray-600"/>
                            <label for="toggle-admin" class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-700 cursor-pointer"></label>
                        </div>
                    </div>
                    @endif

                    <div class="flex items-center justify-between p-4 bg-dark-bg rounded-lg border border-dark-border border-l-4 border-l-purple-400">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-purple-500/10 rounded-lg text-purple-400">
                                <ion-icon wire:ignore name="star" class="text-xl"></ion-icon>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-white">Socio Partner</h4>
                                <p class="text-xs text-gray-500">Puede crear y vender contenido.</p>
                            </div>
                        </div>
                        <div class="relative inline-block w-10 mr-2 align-middle select-none">
                            <input wire:model="rolePartner" type="checkbox" id="toggle-partner" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer transition-all duration-300 left-0 border-gray-600"/>
                            <label for="toggle-partner" class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-700 cursor-pointer"></label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Membresía y Accesos --}}
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2 border-b border-dark-border pb-2">
                    <ion-icon wire:ignore name="diamond-outline" class="text-lg text-gold-400"></ion-icon> Membresía y Accesos
                </h3>
                <div class="bg-dark-bg p-4 rounded-lg border border-dark-border">
                    <h4 class="text-xs font-bold text-gray-400 mb-3 uppercase">Membresía Principal</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($this->plans as $plan)
                        <label class="cursor-pointer">
                            <input wire:model="planId" type="radio" value="{{ $plan->id }}" class="peer sr-only">
                            <div class="p-3 rounded-lg border border-dark-border bg-dark-card peer-checked:border-gold-400 peer-checked:bg-gold-400/10 transition-all text-center">
                                <span class="block text-sm font-bold text-white">{{ $plan->name }}</span>
                                <span class="text-xs text-gray-500">{{ $plan->type }}</span>
                            </div>
                        </label>
                        @endforeach
                        <label class="cursor-pointer">
                            <input wire:model="planId" type="radio" value="" class="peer sr-only">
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
                        @forelse($this->courses as $course)
                        <label class="flex items-center justify-between p-2 rounded hover:bg-dark-hover transition-colors cursor-pointer">
                            <span class="text-sm text-gray-300">{{ $course->title }}</span>
                            <input wire:model="selectedCourses" type="checkbox" value="{{ $course->id }}" class="accent-gold-400 rounded">
                        </label>
                        @empty
                            <p class="text-xs text-gray-500 italic text-center py-2">No hay cursos publicados disponibles.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Estado de Cuenta --}}
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2 border-b border-dark-border pb-2">
                    <ion-icon wire:ignore name="settings-outline" class="text-lg text-gold-400"></ion-icon> Estado de Cuenta
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Estado de la Cuenta</label>
                        <select wire:model="status" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none">
                            <option value="active">🟢 Activo</option>
                            <option value="suspended">🟡 Suspendido Temporalmente</option>
                            <option value="banned">🔴 Bloqueado Permanentemente</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Estado de Afiliado</label>
                        <select wire:model="affiliateStatus" class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none">
                            <option value="">Sin solicitud</option>
                            <option value="pending">⏳ Pendiente</option>
                            <option value="approved">✅ Aprobado</option>
                            <option value="rejected">❌ Rechazado</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Seguridad --}}
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider flex items-center gap-2 border-b border-dark-border pb-2">
                    <ion-icon wire:ignore name="lock-closed-outline" class="text-lg text-gold-400"></ion-icon> Seguridad
                </h3>
                <div class="bg-yellow-500/10 border border-yellow-500/20 rounded-lg p-3 flex items-start gap-2">
                    <ion-icon wire:ignore name="warning" class="text-yellow-500 text-lg mt-0.5 flex-shrink-0"></ion-icon>
                    <p class="text-xs text-yellow-200/70">Cambiar la contraseña afectará inmediatamente el acceso del usuario.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Nueva Contraseña</label>
                        <input wire:model="password" type="password" placeholder="••••••••"
                            class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none @error('password') border-red-500 @enderror">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-400 mb-1.5">Confirmar Contraseña</label>
                        <input wire:model="passwordConfirmation" type="password" placeholder="••••••••"
                            class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-white focus:border-gold-400 focus:outline-none">
                    </div>
                </div>
            </div>

        </div>

        <div class="p-6 border-t border-dark-border flex justify-end gap-3 bg-dark-card rounded-b-xl">
            <button wire:click="closeUserModal" type="button" class="px-5 py-2.5 text-sm font-bold text-gray-400 hover:text-white transition-colors">Cancelar</button>
            <button wire:click="saveUser" wire:loading.attr="disabled" type="button"
                class="px-5 py-2.5 text-sm font-bold bg-gold-400 text-black rounded-lg hover:bg-gold-500 shadow-lg shadow-gold-400/20 transition-all disabled:opacity-60">
                <span wire:loading.remove wire:target="saveUser">Guardar Cambios</span>
                <span wire:loading wire:target="saveUser">Guardando...</span>
            </button>
        </div>
    </div>
</div>
@endif
