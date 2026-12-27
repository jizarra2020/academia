<div>
    @php
        if (!isset($getFlagUrl)) {
            $getFlagUrl = function($countryCode) {
                $countryCode = strtoupper($countryCode);
                if (strlen($countryCode) !== 2) return '';
                $char1 = ord($countryCode[0]) - 65 + 0x1F1E6;
                $char2 = ord($countryCode[1]) - 65 + 0x1F1E6;
                return "https://cdnjs.cloudflare.com/ajax/libs/twemoji/14.0.2/svg/".dechex($char1)."-".dechex($char2).".svg";
            };
        }
    @endphp
    <div class="mb-8 animate-fade-in-up">
        <h1 class="text-3xl font-bold text-white mb-2">Configuración de la Cuenta</h1>
        <p class="text-gray-400">Administra tu información personal, seguridad y preferencias.</p>
    </div>

    <div x-data="{ show: false, message: '' }"
         x-on:saved.window="show = true; message = 'Cambios guardados correctamente.'; setTimeout(() => show = false, 3000)"
         x-show="show"
         x-transition
         class="fixed top-20 right-5 bg-green-500 text-white px-6 py-3 rounded-lg shadow-xl z-50 flex items-center gap-2" style="display: none;">
        <ion-icon wire:ignore name="checkmark-circle"></ion-icon>
        <span x-text="message"></span>
    </div>

    <div class="space-y-6 animate-fade-in-up">
        
        <!-- Información Personal Unificada -->
        <div class="bg-dark-card border border-dark-border rounded-xl shadow-lg p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-6 border-b border-dark-border">
                <div class="flex items-center gap-3">
                    <div class="bg-gold-400/10 p-2 rounded-lg shrink-0">
                        <ion-icon wire:ignore name="person-outline" class="text-gold-400 text-2xl"></ion-icon>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Información Personal</h3>
                        <p class="text-sm text-gray-400">Actualiza tu perfil y datos de contacto.</p>
                    </div>
                </div>
            </div>
            
            <form wire:submit.prevent="updateProfileInformation">
                <div class="flex flex-col xl:flex-row gap-8">
                    <!-- Columna Izquierda: Foto y Nombres -->
                    <div class="xl:w-1/2 space-y-6">
                        <!-- Foto -->
                        <div class="flex items-center gap-6">
                            <div class="relative group shrink-0">
                                <img src="{{ $this->profile_photo_url }}" class="w-20 h-20 rounded-full object-cover border-2 border-dark-border transition-opacity group-hover:opacity-75">
                                <label class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                    <span class="bg-black/60 text-white rounded-full p-2 backdrop-blur-sm">
                                        <ion-icon wire:ignore name="camera" class="text-xl"></ion-icon>
                                    </span>
                                    <input type="file" wire:model="photo" class="hidden" accept="image/*">
                                </label>
                                <div wire:loading wire:target="photo" class="absolute inset-0 bg-black/60 flex items-center justify-center rounded-full">
                                    <ion-icon wire:ignore name="sync" class="animate-spin text-gold-400 text-2xl"></ion-icon>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-white mb-1">Foto de Perfil</h4>
                                <p class="text-xs text-gray-400 mb-2">Formato: JPG, PNG. Máx 2MB.</p>
                                @error('photo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Nombres -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Nombre</label>
                                <input wire:model="name" type="text" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none transition-colors text-sm">
                                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Apellido</label>
                                <input wire:model="surname" type="text" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none transition-colors text-sm">
                                @error('surname') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Columna Derecha: Contacto -->
                    <div class="xl:w-1/2 space-y-6">
                        <!-- Email -->
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Correo Electrónico</label>
                            <div class="flex gap-2">
                                <input type="email" value="{{ auth()->user()->email }}" disabled class="flex-1 w-full bg-dark-bg/50 border border-dark-border rounded-lg px-4 py-2.5 text-gray-500 cursor-not-allowed text-sm">
                                <button type="button" class="bg-dark-hover border border-dark-border text-gray-400 px-3 py-2 rounded-lg cursor-not-allowed text-xs shrink-0" title="Contacta soporte para cambiar email">
                                    <ion-icon wire:ignore name="lock-closed" class="text-sm"></ion-icon>
                                </button>
                            </div>
                        </div>

                        <!-- WhatsApp -->
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Número de WhatsApp <span class="text-red-500">*</span></label>
                            <div class="flex relative rounded-lg border border-dark-border bg-dark-bg focus-within:border-gold-400 transition-colors @error('phone') border-red-500 @enderror @error('country') border-red-500 @enderror">
                                
                                <div x-data="{ open: false }" @click.away="open = false" class="relative flex items-center justify-center px-3 bg-dark-hover border-r border-dark-border cursor-pointer rounded-l-lg shrink-0">
                                    <div @click="open = !open" class="flex items-center gap-2">
                                        @if($country && isset($countries[$country]))
                                            <img src="{{ $getFlagUrl($country) }}" alt="{{ $country }}" class="w-5 h-auto rounded-[2px]">
                                        @else
                                            <div class="w-5 h-3 bg-gray-600 rounded-[2px]"></div>
                                        @endif
                                        <ion-icon wire:ignore name="caret-down-outline" class="text-[10px] text-gray-500"></ion-icon>
                                    </div>
                                    
                                    <div x-show="open" x-transition.opacity style="display: none;" 
                                         class="absolute top-full left-0 mt-2 w-72 max-h-60 overflow-y-auto bg-dark-card border border-dark-border rounded-xl shadow-2xl z-50 text-left py-2 scrollbar-thin scrollbar-thumb-gray-700 scrollbar-track-transparent">
                                        @foreach($countries as $code => $c)
                                            <div wire:click="$set('country', '{{ $code }}')" @click="open = false" 
                                                 class="flex items-center gap-3 px-4 py-2 hover:bg-white/5 cursor-pointer transition-colors text-sm">
                                                <img src="{{ $getFlagUrl($code) }}" alt="{{ $code }}" class="w-5 h-auto rounded-[2px] shrink-0">
                                                <span class="text-white truncate">{{ $c['name'] }}</span>
                                                <span class="text-gray-400 text-xs ml-auto shrink-0">+{{ ltrim($c['phone_code'], '+') }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="flex items-center pl-3 pr-1 text-gray-400 font-medium shrink-0 text-sm">
                                    @if($country && isset($countries[$country]))
                                        +{{ ltrim($countries[$country]['phone_code'], '+') }}
                                    @else
                                        +00
                                    @endif
                                </div>

                                <input wire:model="phone" type="tel" placeholder="987654321" class="w-full bg-transparent outline-none pr-4 py-2.5 text-white placeholder-gray-600 rounded-r-lg text-sm">
                            </div>
                            @error('country') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            @error('phone') <span class="text-red-500 text-xs block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="flex justify-end mt-6 pt-6 border-t border-dark-border">
                    <button type="submit" wire:loading.attr="disabled" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2.5 px-8 rounded-lg transition-transform hover:scale-105 shadow-lg shadow-gold-400/20 disabled:opacity-50 text-sm">
                        <span wire:loading.remove wire:target="updateProfileInformation">Guardar Cambios</span>
                        <span wire:loading wire:target="updateProfileInformation">Guardando...</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Grid para Seguridad y Notificaciones -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            
            <!-- Seguridad -->
            <div class="bg-dark-card border border-dark-border rounded-xl shadow-lg p-6 sm:p-8 flex flex-col">
                <div class="flex items-center gap-3 mb-6 pb-6 border-b border-dark-border">
                    <div class="bg-gold-400/10 p-2 rounded-lg shrink-0">
                        <ion-icon wire:ignore name="shield-checkmark-outline" class="text-gold-400 text-2xl"></ion-icon>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Seguridad</h3>
                        <p class="text-sm text-gray-400">Actualiza tu contraseña.</p>
                    </div>
                </div>

                <form wire:submit.prevent="updatePassword" class="flex flex-col flex-1">
                    <div class="flex flex-col gap-4 flex-1">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Contraseña Actual</label>
                            <input wire:model="current_password" type="password" placeholder="••••••••" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none transition-colors text-sm">
                            @error('current_password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Nueva Contraseña</label>
                            <input wire:model="new_password" type="password" placeholder="••••••••" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none transition-colors text-sm">
                            @error('new_password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Confirmar Contraseña</label>
                            <input wire:model="new_password_confirmation" type="password" placeholder="••••••••" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:border-gold-400 focus:outline-none transition-colors text-sm">
                        </div>
                    </div>
                    
                    <div class="flex justify-start mt-6 pt-6 border-t border-dark-border">
                        <button type="submit" wire:loading.attr="disabled" class="bg-dark-hover border border-dark-border hover:border-gold-400 text-white font-bold py-2.5 px-6 rounded-lg transition-colors disabled:opacity-50 text-sm">
                            <span wire:loading.remove wire:target="updatePassword">Actualizar Contraseña</span>
                            <span wire:loading wire:target="updatePassword">Procesando...</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Preferencias de Notificación -->
            <div class="bg-dark-card border border-dark-border rounded-xl shadow-lg p-6 sm:p-8 flex flex-col">
                <div class="flex items-center gap-3 mb-6 pb-6 border-b border-dark-border">
                    <div class="bg-gold-400/10 p-2 rounded-lg shrink-0">
                        <ion-icon wire:ignore name="notifications-outline" class="text-gold-400 text-2xl"></ion-icon>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Notificaciones</h3>
                        <p class="text-sm text-gray-400">Personaliza tus alertas.</p>
                    </div>
                </div>

                <div class="space-y-4 flex-1">
                    <div class="flex items-center justify-between bg-dark-bg/50 p-4 rounded-lg border border-dark-border hover:border-dark-border/80 transition-colors">
                        <div>
                            <h4 class="text-sm font-bold text-white">Nuevos cursos</h4>
                            <p class="text-xs text-gray-400 mt-1">Alertas sobre contenido de tu interés.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0 ml-4">
                            <input wire:model.live="notifications.new_content" type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-dark-bg peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gold-400 border border-dark-border"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between bg-dark-bg/50 p-4 rounded-lg border border-dark-border hover:border-dark-border/80 transition-colors">
                        <div>
                            <h4 class="text-sm font-bold text-white">Progreso</h4>
                            <p class="text-xs text-gray-400 mt-1">Recordatorios de metas de estudio.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0 ml-4">
                            <input wire:model.live="notifications.progress_reminders" type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-dark-bg peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gold-400 border border-dark-border"></div>
                        </label>
                    </div>
                    <div class="flex items-center justify-between bg-dark-bg/50 p-4 rounded-lg border border-dark-border hover:border-dark-border/80 transition-colors">
                        <div>
                            <h4 class="text-sm font-bold text-white">Promociones</h4>
                            <p class="text-xs text-gray-400 mt-1">Ofertas y descuentos VIP.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0 ml-4">
                            <input wire:model.live="notifications.partner_promos" type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-dark-bg peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gold-400 border border-dark-border"></div>
                        </label>
                    </div>
                </div>
            </div>

        </div>

        <!-- Zona de Peligro -->
        <div class="bg-red-500/5 border border-red-500/20 rounded-xl shadow-lg p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
                <div class="flex items-start sm:items-center gap-4">
                    <div class="bg-red-500/10 p-2 rounded-lg shrink-0 mt-1 sm:mt-0">
                        <ion-icon wire:ignore name="warning-outline" class="text-red-500 text-2xl"></ion-icon>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white">Eliminar cuenta permanentemente</h4>
                        <p class="text-xs text-red-500/70 mt-1">Una vez que elimines tu cuenta, perderás el acceso a todos tus cursos y progresos. Esta acción no se puede deshacer.</p>
                    </div>
                </div>
                <button type="button" onclick="confirm('¿Estás seguro que deseas eliminar tu cuenta? Esta acción no se puede deshacer.') || event.stopImmediatePropagation()" wire:click="deleteAccount" class="shrink-0 border border-red-500/50 text-red-500 hover:bg-red-500 hover:text-white font-bold py-2.5 px-6 rounded-lg transition-colors text-sm w-full sm:w-auto">
                    Eliminar Cuenta
                </button>
            </div>
        </div>

    </div>
</div>

