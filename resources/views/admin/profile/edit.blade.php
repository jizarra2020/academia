@extends('layouts.admin')
@section('content')
    @php
        // Helper function to resolve asset URLs (Local vs Bunny)
        if (!function_exists('getAssetUrl')) {
            function getAssetUrl($path) {
                if (!$path) return null;
                $bunnyActive = \App\Models\Setting::get('bunny_active');
                if ($bunnyActive) {
                    $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
                    if (empty($pullZone)) return \Illuminate\Support\Facades\Storage::disk('bunny')->url($path);
                    // Ensure we don't double slash if path has it, but usually path is 'uploads/file.png'
                    return $pullZone . '/' . ltrim($path, '/');
                }
                return \Illuminate\Support\Facades\Storage::url($path);
            }
        }
    @endphp
    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white font-display">Editar Perfil</h1>
                <p class="text-sm text-gray-500">Administra tu información personal y credenciales de acceso</p>
            </div>
            <button type="submit" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-6 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20">
                <ion-icon name="save-outline" class="text-lg"></ion-icon> Guardar Cambios
            </button>
        </div>
        @if(session('success'))
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-lg mt-6 flex items-center gap-2 animate-fade-in">
                <ion-icon name="checkmark-circle" class="text-xl"></ion-icon>
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-lg mt-6 animate-fade-in">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8">
            <div class="space-y-6">

                <div class="bg-dark-card border border-dark-border p-6 rounded-xl flex flex-col items-center text-center space-y-4">
                    <div class="relative group">
                        <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-dark-bg shadow-xl">
                            <img src="{{ $user->profile_photo_path ? getAssetUrl($user->profile_photo_path) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=ffc800&color=000' }}" alt="Profile" class="w-full h-full object-cover" id="profile-preview">
                        </div>
                        <label for="profile-upload" class="absolute bottom-0 right-0 bg-gold-400 text-black p-2 rounded-full cursor-pointer hover:bg-gold-500 transition-colors shadow-lg">
                            <ion-icon name="camera" class="text-lg"></ion-icon>
                        </label>
                        <input type="file" name="photo" id="profile-upload" class="hidden" accept="image/*" onchange="previewImage(event)">
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">{{ $user->name }} {{ $user->surname }}</h2>
                        <p class="text-sm text-gray-400">{{ $user->getRoleNames()->first() ?? 'Administrador' }}</p>
                    </div>
                </div>

                <div class="bg-dark-card border border-dark-border p-6 rounded-xl space-y-4">
                    <h3 class="font-bold text-white border-b border-dark-border pb-2">Información de Contacto</h3>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 text-sm">
                            <div class="w-8 h-8 rounded-lg bg-dark-bg flex items-center justify-center text-gray-400">
                                <ion-icon name="mail-outline"></ion-icon>
                            </div>
                            <div>
                                <p class="text-gray-500 text-xs">Correo Electrónico</p>
                                <p class="text-gray-300 truncate max-w-[200px]">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <div class="w-8 h-8 rounded-lg bg-dark-bg flex items-center justify-center text-gray-400">
                                <ion-icon name="call-outline"></ion-icon>
                            </div>
                            <div>
                                <p class="text-gray-500 text-xs">Teléfono</p>
                                <p class="text-gray-300">{{ $user->phone ?? 'No especificado' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <div class="w-8 h-8 rounded-lg bg-dark-bg flex items-center justify-center text-gray-400">
                                <ion-icon name="location-outline"></ion-icon>
                            </div>
                            <div>
                                <p class="text-gray-500 text-xs">Ubicación</p>
                                <p class="text-gray-300">{{ $user->location ?? 'No especificada' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-2 space-y-6">

                <div class="bg-dark-card border border-dark-border p-6 rounded-xl space-y-6">
                    <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <ion-icon name="person-outline" class="text-gold-400"></ion-icon> Datos Personales
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Nombre</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-gold-400 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Apellidos</label>
                            <input type="text" name="surname" value="{{ old('surname', $user->surname) }}" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-gold-400 transition-colors">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Teléfono</label>
                            <div class="flex gap-2">
                                <div class="w-28 shrink-0">
                                    <div class="relative">
                                        <select name="phone_country" id="phone_country" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2.5 text-white focus:outline-none focus:border-gold-400 transition-all appearance-none cursor-pointer text-sm">
                                            @foreach($countries as $code => $c)
                                                <option value="{{ $code }}" {{ old('phone_country', $user->country ?? 'PE') == $code ? 'selected' : '' }}>{{ $c['flag'] }} {{ $c['phone_code'] }}</option>
                                            @endforeach
                                        </select>
                                        <ion-icon name="chevron-down-outline" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none text-xs"></ion-icon>
                                    </div>
                                </div>
                                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="999 999 999"
                                       class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-gold-400 transition-colors placeholder-gray-600">
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">País / Ubicación</label>
                            <div class="relative">
                                <select name="country" id="country" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-gold-400 transition-all appearance-none cursor-pointer">
                                    @foreach($countries as $code => $c)
                                        <option value="{{ $code }}" {{ old('country', $user->country ?? 'PE') == $code ? 'selected' : '' }}>{{ $c['flag'] }} {{ $c['name'] }}</option>
                                    @endforeach
                                </select>
                                <ion-icon name="chevron-down-outline" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none"></ion-icon>
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Biografía</label>
                            <textarea name="bio" rows="3" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-gold-400 transition-colors">{{ old('bio', $user->bio) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-dark-card border border-dark-border p-6 rounded-xl space-y-6">
                    <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <ion-icon name="lock-closed-outline" class="text-gold-400"></ion-icon> Seguridad y Contraseña
                    </h3>
                    <div class="space-y-4">
                         <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Correo Electrónico (Login)</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-gold-400 transition-colors">
                        </div>
                        <div class="pt-4 border-t border-dark-border grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <h4 class="text-sm font-bold text-white mb-1">Cambiar Contraseña</h4>
                                <p class="text-xs text-gray-500 mb-4">Deja los campos en blanco si no deseas cambiar tu contraseña.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Contraseña Actual</label>
                                <div class="relative">
                                    <input type="password" name="current_password" id="current_password" placeholder="••••••••" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 pr-10 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                    <button type="button" onclick="togglePassword('current_password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gold-400 transition-colors">
                                        <ion-icon name="eye-outline" id="current_password_icon" class="text-lg"></ion-icon>
                                    </button>
                                </div>
                            </div>
                            <div></div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Nueva Contraseña</label>
                                <div class="relative">
                                    <input type="password" name="password" id="password" placeholder="Nueva contraseña" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 pr-10 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                    <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gold-400 transition-colors">
                                        <ion-icon name="eye-outline" id="password_icon" class="text-lg"></ion-icon>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Confirmar Contraseña</label>
                                <div class="relative">
                                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Repite la nueva contraseña" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 pr-10 text-white focus:outline-none focus:border-gold-400 transition-colors">
                                    <button type="button" onclick="togglePassword('password_confirmation')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gold-400 transition-colors">
                                        <ion-icon name="eye-outline" id="password_confirmation_icon" class="text-lg"></ion-icon>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <script>
        function previewImage(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profile-preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + '_icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('name', 'eye-off-outline');
            } else {
                input.type = 'password';
                icon.setAttribute('name', 'eye-outline');
            }
        }
        // Sync country and phone_country selectors
        document.getElementById('country').addEventListener('change', function() {
            document.getElementById('phone_country').value = this.value;
        });
        document.getElementById('phone_country').addEventListener('change', function() {
            document.getElementById('country').value = this.value;
        });
    </script>
@endsection
