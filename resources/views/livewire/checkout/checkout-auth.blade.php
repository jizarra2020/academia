<div>
    @php
        $getFlagUrl = function($countryCode) {
            $countryCode = strtoupper($countryCode);
            if (strlen($countryCode) !== 2) return '';
            $char1 = ord($countryCode[0]) - 65 + 0x1F1E6;
            $char2 = ord($countryCode[1]) - 65 + 0x1F1E6;
            return "https://cdnjs.cloudflare.com/ajax/libs/twemoji/14.0.2/svg/".dechex($char1)."-".dechex($char2).".svg";
        };
    @endphp
    <section class="bg-dark-card border border-dark-border rounded-2xl p-6 lg:p-8 shadow-xl mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <span class="w-8 h-8 rounded-full bg-gold-400 text-black flex items-center justify-center text-sm font-bold">1</span>
                Información de Contacto
            </h2>
            @if($isAuthenticated)
                 <span class="text-sm text-green-400 font-medium flex items-center gap-1">
                     <ion-icon wire:ignore name="checkmark-circle-outline" class="text-lg"></ion-icon>
                     Verificado
                 </span>
            @endif
        </div>

        @if($isAuthenticated)

            <div class="space-y-4">
                <div class="bg-dark-bg/50 border border-dark-border rounded-xl p-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Nombre</p>
                            <p class="text-white font-medium">{{ Auth::user()->name }}</p>
                        </div>


                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Correo Electrónico</p>
                            <p class="text-white font-medium">{{ Auth::user()->email }}</p>
                        </div>

                        @if(!$profileIncomplete)
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Teléfono</p>
                            <p class="text-white font-medium">
                                {{ Auth::user()->phone_code ?? '' }} {{ Auth::user()->phone }}
                            </p>
                        </div>


                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">País</p>
                            <p class="text-white font-medium">
                                @php
                                    $userCountry = Auth::user()->country;
                                    $countryData = $countries[$userCountry] ?? null;
                                @endphp
                                @if($countryData)
                                    {{ $countryData['flag'] }} {{ $countryData['name'] }}
                                @else
                                    {{ $userCountry }}
                                @endif
                            </p>
                        </div>
                        @endif
                    </div>
                </div>

                @if($profileIncomplete)
                    <div class="animate-fadeIn p-4 bg-yellow-900/20 border border-yellow-700/50 rounded-xl">
                        <p class="text-yellow-500 text-sm flex items-start gap-2">
                            <ion-icon wire:ignore name="alert-circle-outline" class="text-lg flex-shrink-0 mt-0.5"></ion-icon>
                            <span>Completa tu teléfono y país para continuar con la compra. Tu país determina la moneda y los métodos de pago disponibles.</span>
                        </p>
                    </div>

                    <div class="animate-fadeIn space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-white mb-1">WhatsApp <span class="text-red-500">*</span></label>
                            <div class="flex relative rounded-xl border border-dark-border bg-dark-bg focus-within:border-gold-400 focus-within:ring-1 focus-within:ring-gold-400 transition-all @error('phone') border-red-500 focus-within:border-red-500 focus-within:ring-red-500 @enderror @error('country') border-red-500 @enderror">
                                
                                <!-- Custom Alpine Dropdown -->
                                <div x-data="{ open: false }" @click.away="open = false" class="relative flex items-center justify-center px-4 bg-dark-hover border-r border-dark-border cursor-pointer rounded-l-xl shrink-0">
                                    <div @click="open = !open" class="flex items-center gap-2">
                                        @if($country && isset($countries[$country]))
                                            <img src="{{ $getFlagUrl($country) }}" alt="{{ $country }}" class="w-5 h-auto rounded-[2px]">
                                        @else
                                            <div class="w-5 h-3 bg-gray-600 rounded-[2px]"></div>
                                        @endif
                                        <ion-icon name="caret-down-outline" class="text-xs text-gray-500"></ion-icon>
                                    </div>
                                    
                                    <!-- Dropdown Menu -->
                                    <div x-show="open" x-transition.opacity.duration.200ms style="display: none;" 
                                         class="absolute top-full left-0 mt-2 w-72 max-h-64 overflow-y-auto bg-dark-card border border-dark-border rounded-xl shadow-2xl z-50 text-left py-2 scrollbar-thin scrollbar-thumb-gray-700 scrollbar-track-transparent">
                                        @foreach($countries as $code => $c)
                                            <div wire:click="$set('country', '{{ $code }}')" @click="open = false" 
                                                 class="flex items-center gap-3 px-4 py-2 hover:bg-white/5 cursor-pointer transition-colors text-sm">
                                                <img src="{{ $getFlagUrl($code) }}" alt="{{ $code }}" class="w-5 h-auto rounded-[2px] shrink-0">
                                                <span class="text-white truncate">{{ $c['name'] }}</span>
                                                <span class="text-gray-400 text-xs ml-auto shrink-0">+{{ $c['phone_code'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Phone Code Prefix -->
                                <div class="flex items-center pl-4 pr-2 text-gray-400 font-medium shrink-0">
                                    @if($country && isset($countries[$country]))
                                        +{{ $countries[$country]['phone_code'] }}
                                    @else
                                        +00
                                    @endif
                                </div>

                                <input wire:model="phone" type="tel" placeholder="987654321"
                                       class="w-full bg-transparent outline-none pr-4 py-3 text-white placeholder-gray-600 rounded-r-xl">
                            </div>
                            @error('country') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            
                            @if($detectedCountry && $detectedCountry['detected'] && !Auth::user()->country)
                            <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                                <ion-icon wire:ignore name="location-outline"></ion-icon>
                                País detectado automáticamente
                            </p>
                            @endif
                        </div>

                        <button wire:click="updateProfile" wire:loading.attr="disabled" class="w-full bg-gold-400 hover:bg-gold-500 text-black font-bold py-3 rounded-xl transition-all flex items-center justify-center gap-2">
                            <span wire:loading.remove wire:target="updateProfile">Guardar y Continuar</span>
                            <span wire:loading wire:target="updateProfile"><ion-icon wire:ignore name="refresh-outline" class="animate-spin"></ion-icon> Guardando...</span>
                        </button>
                    </div>
                @endif

                <p class="text-xs text-gray-500 text-center">
                    <ion-icon wire:ignore name="lock-closed-outline" class="align-middle"></ion-icon>
                    Tu información está protegida y no será compartida
                </p>
            </div>
        @else

            <div class="space-y-4">

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-400 mb-1">Correo Electrónico</label>
                    <input wire:model.live.debounce.500ms="email" type="email" id="email" placeholder="ejemplo@correo.com"
                           class="w-full bg-dark-bg border border-dark-border rounded-xl px-4 py-3 text-white focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400 transition-all placeholder-gray-600 @error('email') border-red-500 @enderror">
                    @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                @if($isRegistered)

                    <div class="animate-fadeIn p-4 bg-yellow-900/20 border border-yellow-700/50 rounded-xl mb-4">
                        <p class="text-yellow-500 text-sm flex items-center gap-2">
                            <ion-icon wire:ignore name="alert-circle-outline" class="text-lg"></ion-icon>
                            Este correo ya está registrado. Por favor inicia sesión.
                        </p>
                    </div>
                    <div class="animate-fadeIn">
                        <label for="password" class="block text-sm font-medium text-gray-400 mb-1">Contraseña</label>
                        <input wire:model="password" type="password" id="password" placeholder="••••••••"
                               class="w-full bg-dark-bg border border-dark-border rounded-xl px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-all placeholder-gray-600 @error('password') border-red-500 @enderror">
                        @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        <button wire:click="login" wire:loading.attr="disabled" class="mt-4 w-full bg-gold-400 hover:bg-gold-500 text-black font-bold py-3 rounded-xl transition-all flex items-center justify-center gap-2">
                            <span wire:loading.remove wire:target="login">Iniciar Sesión y Continuar</span>
                            <span wire:loading wire:target="login"><ion-icon wire:ignore name="refresh-outline" class="animate-spin"></ion-icon> Verificando...</span>
                        </button>
                    </div>
                @elseif($readyToRegister && $email && !$errors->has('email'))

                    <div class="animate-fadeIn space-y-4">

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-400 mb-1">Nombre Completo</label>
                            <input wire:model="name" type="text" id="name" placeholder="Tu nombre"
                                   class="w-full bg-dark-bg border border-dark-border rounded-xl px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-all placeholder-gray-600 @error('name') border-red-500 @enderror">
                            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>


                        <div>
                            <label class="block text-sm font-medium text-white mb-1">WhatsApp <span class="text-red-500">*</span></label>
                            <div class="flex relative rounded-xl border border-dark-border bg-dark-bg focus-within:border-gold-400 focus-within:ring-1 focus-within:ring-gold-400 transition-all @error('phone') border-red-500 focus-within:border-red-500 focus-within:ring-red-500 @enderror @error('country') border-red-500 @enderror">
                                
                                <!-- Custom Alpine Dropdown -->
                                <div x-data="{ open: false }" @click.away="open = false" class="relative flex items-center justify-center px-4 bg-dark-hover border-r border-dark-border cursor-pointer rounded-l-xl shrink-0">
                                    <div @click="open = !open" class="flex items-center gap-2">
                                        @if($country && isset($countries[$country]))
                                            <img src="{{ $getFlagUrl($country) }}" alt="{{ $country }}" class="w-5 h-auto rounded-[2px]">
                                        @else
                                            <div class="w-5 h-3 bg-gray-600 rounded-[2px]"></div>
                                        @endif
                                        <ion-icon name="caret-down-outline" class="text-xs text-gray-500"></ion-icon>
                                    </div>
                                    
                                    <!-- Dropdown Menu -->
                                    <div x-show="open" x-transition.opacity.duration.200ms style="display: none;" 
                                         class="absolute top-full left-0 mt-2 w-72 max-h-64 overflow-y-auto bg-dark-card border border-dark-border rounded-xl shadow-2xl z-50 text-left py-2 scrollbar-thin scrollbar-thumb-gray-700 scrollbar-track-transparent">
                                        @foreach($countries as $code => $c)
                                            <div wire:click="$set('country', '{{ $code }}')" @click="open = false" 
                                                 class="flex items-center gap-3 px-4 py-2 hover:bg-white/5 cursor-pointer transition-colors text-sm">
                                                <img src="{{ $getFlagUrl($code) }}" alt="{{ $code }}" class="w-5 h-auto rounded-[2px] shrink-0">
                                                <span class="text-white truncate">{{ $c['name'] }}</span>
                                                <span class="text-gray-400 text-xs ml-auto shrink-0">+{{ $c['phone_code'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Phone Code Prefix -->
                                <div class="flex items-center pl-4 pr-2 text-gray-400 font-medium shrink-0">
                                    @if($country && isset($countries[$country]))
                                        +{{ $countries[$country]['phone_code'] }}
                                    @else
                                        +00
                                    @endif
                                </div>

                                <input wire:model="phone" type="tel" placeholder="987654321"
                                       class="w-full bg-transparent outline-none pr-4 py-3 text-white placeholder-gray-600 rounded-r-xl">
                            </div>
                            @error('country') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            
                            @if($detectedCountry && $detectedCountry['detected'])
                            <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                                <ion-icon wire:ignore name="location-outline"></ion-icon>
                                País detectado automáticamente
                            </p>
                            @endif
                        </div>

                        <div class="p-4 bg-blue-900/20 border border-blue-700/50 rounded-xl">
                            <p class="text-blue-400 text-xs flex items-start gap-2">
                                <ion-icon wire:ignore name="information-circle-outline" class="text-lg flex-shrink-0 mt-0.5"></ion-icon>
                                <span>
                                    Al continuar, crearemos tu cuenta y te enviaremos un enlace para establecer tu contraseña.
                                </span>
                            </p>
                        </div>
                        <button wire:click="registerAndContinue" wire:loading.attr="disabled" class="w-full bg-gold-400 hover:bg-gold-500 text-black font-bold py-3 rounded-xl transition-all flex items-center justify-center gap-2">
                            <span wire:loading.remove wire:target="registerAndContinue">Crear Cuenta y Continuar</span>
                            <span wire:loading wire:target="registerAndContinue"><ion-icon wire:ignore name="refresh-outline" class="animate-spin"></ion-icon> Procesando...</span>
                        </button>
                    </div>
                @else

                    <div class="p-4 bg-dark-bg/50 border border-dark-border rounded-xl text-center">
                        <p class="text-gray-400 text-sm">
                            <ion-icon wire:ignore name="mail-outline" class="align-middle text-lg mr-1"></ion-icon>
                            Ingresa tu correo electrónico para continuar
                        </p>
                    </div>
                @endif
            </div>
        @endif
    </section>
</div>
