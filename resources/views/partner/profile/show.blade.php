@extends('layouts.partner')
@section('title', 'Mi Perfil')
@section('content')
    @php
        if (!function_exists('getAssetUrl')) {
            function getAssetUrl($path) {
                if (!$path) return null;
                $bunnyActive = \App\Models\Setting::get('bunny_active');
                if ($bunnyActive) {
                    $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
                    if (empty($pullZone)) return \Illuminate\Support\Facades\Storage::disk('bunny')->url($path);
                    return $pullZone . '/' . ltrim($path, '/');
                }
                return asset('storage/' . $path);
            }
        }
    @endphp
    <style>
        .toggle-checkbox:checked {
            right: 0;
            border-color: #ffc800;
        }
        .toggle-checkbox:checked + .toggle-label {
            background-color: #ffc800;
        }
        #verificationModal {
            transition: opacity 0.3s ease-in-out;
        }
        #verificationModal.hidden {
            opacity: 0;
            pointer-events: none;
        }
        #verificationModal:not(.hidden) {
            opacity: 1;
            pointer-events: auto;
        }
    </style>
    <form action="{{ route('partner.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
        @csrf
        <div class="max-w-full mx-auto relative">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-white mb-1 font-display">Mi Perfil Profesional</h1>
                    <p class="text-gray-400 text-sm">Gestiona tu información pública y cómo te ven los estudiantes.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ auth()->user()->profile_url }}" target="_blank" class="px-4 py-2 bg-dark-hover text-white rounded-lg border border-dark-border hover:bg-dark-border transition-colors flex items-center gap-2 text-sm font-medium">
                        <ion-icon name="eye-outline"></ion-icon>
                        Ver Perfil Público
                    </a>
                    <button type="submit" class="px-4 py-2 bg-gold-400 text-black rounded-lg hover:bg-gold-500 transition-colors flex items-center gap-2 text-sm font-bold shadow-lg shadow-gold-400/20">
                        <ion-icon name="save-outline"></ion-icon>
                        Guardar Cambios
                    </button>
                </div>
            </div>
            @if(session('success'))
                <div class="bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-lg mb-6 flex items-center gap-2 animate-fade-in">
                    <ion-icon name="checkmark-circle" class="text-xl"></ion-icon>
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-lg mb-6 animate-fade-in">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden relative group">
                    <div class="h-32 bg-gray-700 relative bg-cover bg-center" style="background-image: url('{{ $profile->banner_path ? getAssetUrl($profile->banner_path) : '' }}'); background-color: #334155;">
                        <input type="file" name="banner" id="bannerUpload" class="hidden" accept="image/*" onchange="previewBanner(this)">
                        <label for="bannerUpload" class="absolute top-4 right-4 bg-black/50 hover:bg-black/70 text-white p-2 rounded-lg backdrop-blur-sm transition-colors border border-white/10 cursor-pointer">
                            <ion-icon name="camera-outline"></ion-icon>
                        </label>
                    </div>
                    <div class="px-6 relative">
                        <div class="w-24 h-24 rounded-full border-4 border-dark-card bg-gray-700 -mt-12 overflow-hidden relative group-avatar cursor-pointer">
                            <img src="{{ $user->profile_photo_path ? getAssetUrl($user->profile_photo_path) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=334155&color=fff' }}" id="profilePreview" alt="Profile" class="w-full h-full object-cover">
                            <input type="file" name="photo" id="photoUpload" class="hidden" accept="image/*" onchange="previewPhoto(this)">
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-avatar-hover:opacity-100 transition-opacity" onclick="document.getElementById('photoUpload').click()">
                                <ion-icon name="camera" class="text-white text-xl"></ion-icon>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 pt-4 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-400">Nombre Completo</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400 transition-colors" placeholder="Tu nombre">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-400">Título Profesional</label>
                                <input type="text" name="professional_title" value="{{ old('professional_title', $profile->professional_title) }}" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400 transition-colors" placeholder="Ej. Diseñador UX/UI">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-400 flex items-center gap-2">
                                Nombre de Usuario (URL del Perfil)
                                @if($user->username_changed)
                                    <span class="text-xs bg-gold-400/10 text-gold-400 px-2 py-0.5 rounded border border-gold-400/20">Configurado</span>
                                @else
                                    <span class="text-xs bg-blue-500/10 text-blue-400 px-2 py-0.5 rounded border border-blue-500/20">Puedes cambiarlo una vez</span>
                                @endif
                            </label>
                            <div class="flex items-center gap-2">
                                <span class="text-gray-500 text-sm">{{ url('/perfil') }}/</span>
                                <input
                                    type="text"
                                    name="username"
                                    value="{{ old('username', $user->username) }}"
                                    @if($user->username_changed) readonly @endif
                                    class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400 transition-colors {{ $user->username_changed ? 'cursor-not-allowed opacity-60' : '' }}"
                                    placeholder="tu-nombre-usuario"
                                    pattern="[a-z0-9_-]+"
                                    minlength="3"
                                    maxlength="30"
                                    oninput="this.value = this.value.toLowerCase().replace(/[^a-z0-9_-]/g, '')"
                                >
                            </div>
                            <p class="text-xs text-gray-500">
                                @if($user->username_changed)
                                    ⚠️ El nombre de usuario solo se puede cambiar una vez y ya fue configurado.
                                @else
                                    Solo letras minúsculas, números, guiones y guión bajo. Min 3, máx 30 caracteres. ⚠️ Solo puedes cambiarlo una vez.
                                @endif
                            </p>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-400">Biografía (Sobre mí)</label>
                            <textarea name="bio" rows="4" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-white focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400 transition-colors resize-none" placeholder="Cuenta un poco sobre ti, tu experiencia y lo que ofreces...">{{ old('bio', $user->bio) }}</textarea>
                            <p class="text-xs text-gray-500 text-right">0 / 500 caracteres</p>
                        </div>
                        <div class="space-y-4 border-t border-dark-border pt-4 mt-2">
                            <div class="flex items-center justify-between">
                                <label class="text-sm font-medium text-gray-400">Logros y Experiencias</label>
                                <div class="flex gap-2">
                                    <button type="button" onclick="addAchievement()" class="text-xs bg-gold-400/10 text-gold-400 border border-gold-400/20 px-3 py-1.5 rounded hover:bg-gold-400/20 transition-colors flex items-center gap-1.5 font-medium">
                                        <ion-icon name="trophy-outline"></ion-icon> + Logro
                                    </button>
                                    <button type="button" onclick="addExperience()" class="text-xs bg-blue-500/10 text-blue-400 border border-blue-500/20 px-3 py-1.5 rounded hover:bg-blue-500/20 transition-colors flex items-center gap-1.5 font-medium">
                                        <ion-icon name="briefcase-outline"></ion-icon> + Exp.
                                    </button>
                                </div>
                            </div>
                            <div id="experiences-container" class="space-y-4 mb-4">
                                @forelse($profile->experiences ?? [] as $index => $exp)
                                    <div class="bg-dark-bg border border-dark-border rounded-lg p-4 group relative">
                                        <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-gray-500 hover:text-red-500 transition-colors">
                                            <ion-icon name="trash-outline"></ion-icon>
                                        </button>
                                        <div class="flex gap-4">
                                            <div class="w-12 h-12 rounded-lg bg-blue-500/10 border border-blue-500/20 flex items-center justify-center shrink-0">
                                                <ion-icon name="briefcase" class="text-blue-400 text-xl"></ion-icon>
                                            </div>
                                            <div class="flex-1 space-y-2">
                                                <input type="text" name="experiences[{{$index}}][title]" value="{{ $exp['title'] ?? '' }}" class="w-full bg-transparent border-none p-0 text-white font-bold focus:outline-none focus:ring-0 placeholder-gray-500" placeholder="Título / Empresa">
                                                <textarea name="experiences[{{$index}}][description]" rows="2" class="w-full bg-transparent border-none p-0 text-sm text-gray-400 focus:outline-none focus:ring-0 resize-none placeholder-gray-600" placeholder="Descripción breve...">{{ $exp['description'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                @endforelse
                            </div>
                            <div id="achievements-container" class="space-y-3">
                                @forelse($profile->achievements ?? [] as $achievement)
                                    <div class="flex gap-2 group">
                                        <div class="w-10 h-10 rounded-lg bg-gold-400/10 border border-gold-400/20 flex items-center justify-center shrink-0">
                                            <ion-icon name="trophy" class="text-gold-400"></ion-icon>
                                        </div>
                                        @if(is_array($achievement))
                                            <input type="text" name="achievements[]" value="{{ $achievement['title'] ?? '' }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="Título del logro">
                                        @else
                                            <input type="text" name="achievements[]" value="{{ $achievement }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="Título del logro">
                                        @endif
                                        <button type="button" onclick="this.parentElement.remove()" class="w-10 h-10 rounded-lg border border-transparent hover:border-red-500/30 hover:bg-red-500/10 text-gray-500 hover:text-red-500 flex items-center justify-center transition-all">
                                            <ion-icon name="trash-outline"></ion-icon>
                                        </button>
                                    </div>
                                @empty
                                @endforelse
                            </div>
                        </div>
                        <div class="space-y-2 pt-2">
                            <label class="text-sm font-medium text-gray-400">Habilidades / Etiquetas</label>
                            <div class="flex flex-wrap gap-2 p-2 bg-dark-bg border border-dark-border rounded-lg min-h-[46px]" id="skills-container">
                                @forelse($profile->skills ?? [] as $skill)
                                    <span class="px-2 py-1 bg-blue-500/10 text-blue-400 text-xs font-medium rounded border border-blue-500/20 flex items-center gap-1">
                                        {{ $skill }}
                                        <input type="hidden" name="skills[]" value="{{ $skill }}">
                                        <button type="button" onclick="this.parentElement.remove()" class="hover:text-white"><ion-icon name="close"></ion-icon></button>
                                    </span>
                                @empty
                                @endforelse
                                <input type="text" id="skill-input" class="bg-transparent border-none text-sm text-white focus:outline-none flex-1 min-w-[100px]" placeholder="Escribe y presiona Enter" onkeydown="addSkill(event)">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-dark-card border border-dark-border rounded-xl p-6">
                    <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                        <ion-icon name="share-social-outline" class="text-gold-400"></ion-icon>
                        Redes y Contacto
                    </h3>
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-400">Email Público</label>
                                <div class="relative">
                                    <ion-icon name="mail-outline" class="absolute left-3 top-3 text-gray-500"></ion-icon>
                                    <input type="email" name="public_email" value="{{ old('public_email', $profile->public_email) }}" class="w-full bg-dark-bg border border-dark-border rounded-lg pl-10 pr-4 py-2.5 text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="contacto@ejemplo.com">
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-400">Sitio Web</label>
                                <div class="relative">
                                    <ion-icon name="globe-outline" class="absolute left-3 top-3 text-gray-500"></ion-icon>
                                    <input type="url" name="website" value="{{ old('website', $profile->website) }}" class="w-full bg-dark-bg border border-dark-border rounded-lg pl-10 pr-4 py-2.5 text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="https://tuweb.com">
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-400">Numero de telefono con codigo de pais</label>
                                <div class="relative">
                                    <ion-icon name="call-outline" class="absolute left-3 top-3 text-gray-500"></ion-icon>
                                    <input type="tel" name="public_phone" value="{{ old('public_phone', $profile->public_phone) }}" class="w-full bg-dark-bg border border-dark-border rounded-lg pl-10 pr-4 py-2.5 text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="+591 123 456 78">
                                </div>
                            </div>
                        </div>
                        <div class="border-t border-dark-border pt-5">
                            <p class="text-xs text-gray-500 mb-4 uppercase font-bold">Redes Sociales</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded bg-[#1877F2] flex items-center justify-center text-white"><ion-icon name="logo-facebook"></ion-icon></div>
                                    <input type="text" name="social_links[facebook]" value="{{ old('social_links.facebook', $profile->social_links['facebook'] ?? '') }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="Facebook URL">
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded bg-gradient-to-tr from-[#f9ce34] via-[#ee2a7b] to-[#6228d7] flex items-center justify-center text-white"><ion-icon name="logo-instagram"></ion-icon></div>
                                    <input type="text" name="social_links[instagram]" value="{{ old('social_links.instagram', $profile->social_links['instagram'] ?? '') }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="Instagram URL">
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded bg-[#000000] border border-gray-700 flex items-center justify-center text-white"><ion-icon name="logo-tiktok"></ion-icon></div>
                                    <input type="text" name="social_links[tiktok]" value="{{ old('social_links.tiktok', $profile->social_links['tiktok'] ?? '') }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="TikTok URL">
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded bg-[#FF0000] flex items-center justify-center text-white"><ion-icon name="logo-youtube"></ion-icon></div>
                                    <input type="text" name="social_links[youtube]" value="{{ old('social_links.youtube', $profile->social_links['youtube'] ?? '') }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="YouTube URL">
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded bg-[#1DA1F2] flex items-center justify-center text-white"><ion-icon name="logo-twitter"></ion-icon></div>
                                    <input type="text" name="social_links[twitter]" value="{{ old('social_links.twitter', $profile->social_links['twitter'] ?? '') }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="Twitter URL">
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded bg-[#0077b5] flex items-center justify-center text-white"><ion-icon name="logo-linkedin"></ion-icon></div>
                                    <input type="text" name="social_links[linkedin]" value="{{ old('social_links.linkedin', $profile->social_links['linkedin'] ?? '') }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="LinkedIn URL">
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded bg-[#333] flex items-center justify-center text-white"><ion-icon name="logo-github"></ion-icon></div>
                                    <input type="text" name="social_links[github]" value="{{ old('social_links.github', $profile->social_links['github'] ?? '') }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="GitHub URL">
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded bg-[#25D366] flex items-center justify-center text-white"><ion-icon name="logo-whatsapp"></ion-icon></div>
                                    <input type="text" name="social_links[whatsapp]" value="{{ old('social_links.whatsapp', $profile->social_links['whatsapp'] ?? '') }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="WhatsApp Number">
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded bg-[#0088cc] flex items-center justify-center text-white"><ion-icon name="paper-plane"></ion-icon></div>
                                    <input type="text" name="social_links[telegram]" value="{{ old('social_links.telegram', $profile->social_links['telegram'] ?? '') }}" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="Telegram User">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="space-y-8">
                <div class="bg-dark-card border border-dark-border rounded-xl p-6">
                    <h3 class="text-lg font-bold text-white mb-4">Visibilidad</h3>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm font-medium text-gray-300">Mostrar perfil públicamente</span>
                        <div class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in">
                            <input type="checkbox" name="is_public" id="is_public" value="1" {{ $profile->is_public ? 'checked' : '' }} class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer border-gray-300 transition-all duration-300"/>
                            <label for="is_public" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-700 cursor-pointer"></label>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mb-4">
                        Al activar esta opción, tu perfil será visible para todos los estudiantes y visitantes en Elitmaster Academy.
                    </p>
                    <div class="bg-blue-500/10 border border-blue-500/20 rounded-lg p-3">
                        <p class="text-xs text-blue-400 flex items-start gap-2">
                            <ion-icon name="information-circle" class="text-lg shrink-0"></ion-icon>
                            Un perfil completo aumenta tus posibilidades de venta en un 40%.
                        </p>
                    </div>
                </div>
                <div class="bg-dark-card border border-dark-border rounded-xl p-6">
                    @php
                        $hasPhoto = !empty($user->profile_photo_path);
                        $hasBasicInfo = !empty($user->name) && (!empty($user->bio) || !empty($profile->professional_title));
                        $hasSocials = !empty($profile->social_links) && count(array_filter($profile->social_links ?? [])) > 0;
                        $verificationStatus = $profile->verification_status ?? 'unverified';
                        $isVerified = $verificationStatus === 'verified';
                        $completedItems = 0;
                        if ($hasPhoto) $completedItems++;
                        if ($hasBasicInfo) $completedItems++;
                        if ($hasSocials) $completedItems++;
                        if ($isVerified) $completedItems++;
                        $percentage = $completedItems * 25;
                        $strokeDashoffset = 351.86 - (351.86 * $percentage / 100);
                    @endphp
                    <h3 class="text-sm font-bold text-white mb-4 uppercase tracking-wider">Estado del Perfil</h3>
                    <div class="relative w-32 h-32 mx-auto mb-4">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="8" fill="transparent" class="text-dark-bg" />
                            <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="8" fill="transparent" stroke-dasharray="351.86" stroke-dashoffset="{{ $strokeDashoffset }}" class="text-gold-400 transition-all duration-500" />
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center flex-col">
                            <span class="text-2xl font-bold text-white">{{ $percentage }}%</span>
                            <span class="text-[10px] uppercase text-gray-500 font-bold">Completado</span>
                        </div>
                    </div>
                    <div class="space-y-2 mb-6">

                        <div class="flex items-center gap-2 text-xs {{ $hasPhoto ? 'text-green-400' : 'text-gray-500' }}">
                            <ion-icon name="{{ $hasPhoto ? 'checkmark-circle' : 'ellipse-outline' }}"></ion-icon>
                            <span>Foto de perfil</span>
                        </div>

                        <div class="flex items-center gap-2 text-xs {{ $hasBasicInfo ? 'text-green-400' : 'text-gray-500' }}">
                            <ion-icon name="{{ $hasBasicInfo ? 'checkmark-circle' : 'ellipse-outline' }}"></ion-icon>
                            <span>Información básica</span>
                        </div>

                        <div class="flex items-center gap-2 text-xs {{ $hasSocials ? 'text-green-400' : 'text-gray-500' }}">
                            <ion-icon name="{{ $hasSocials ? 'checkmark-circle' : 'ellipse-outline' }}"></ion-icon>
                            <span>Redes sociales</span>
                        </div>

                        @if($verificationStatus === 'verified')
                            <div class="flex items-center gap-2 text-xs text-green-400">
                                <ion-icon name="checkmark-circle"></ion-icon>
                                <span>Identidad verificada</span>
                            </div>
                        @elseif($verificationStatus === 'pending')
                            <div class="flex items-center gap-2 text-xs text-yellow-400">
                                <ion-icon name="time-outline"></ion-icon>
                                <span>Verificación en revisión</span>
                            </div>
                        @elseif($verificationStatus === 'rejected')
                            <div class="flex items-center gap-2 text-xs text-red-400">
                                <ion-icon name="close-circle"></ion-icon>
                                <span>Verificación rechazada</span>
                            </div>
                        @else
                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                <ion-icon name="ellipse-outline"></ion-icon>
                                <span>Verificar identidad</span>
                            </div>
                        @endif
                    </div>

                    @if($verificationStatus === 'verified')
                        <div class="w-full py-2.5 bg-green-600/10 border border-green-600/50 text-green-400 rounded-lg text-xs font-bold uppercase tracking-wide flex items-center justify-center gap-2">
                            <ion-icon name="shield-checkmark" class="text-lg"></ion-icon>
                            Perfil Verificado
                        </div>
                    @elseif($verificationStatus === 'pending')
                        <div class="w-full py-2.5 bg-yellow-600/10 border border-yellow-600/50 text-yellow-400 rounded-lg text-xs font-bold uppercase tracking-wide flex items-center justify-center gap-2">
                            <ion-icon name="hourglass-outline" class="text-lg"></ion-icon>
                            Solicitud en Revisión
                        </div>
                    @elseif($verificationStatus === 'rejected')
                        <div class="space-y-2">
                            @if($profile->rejection_reason)
                                <div class="bg-red-500/10 border border-red-500/20 rounded-lg p-2 text-xs text-red-300">
                                    <strong>Motivo:</strong> {{ $profile->rejection_reason }}
                                </div>
                            @endif
                            <button type="button" onclick="toggleVerificationModal()" class="w-full py-2.5 bg-blue-600/10 border border-blue-600/50 hover:bg-blue-600 hover:text-white text-blue-400 rounded-lg text-xs font-bold uppercase tracking-wide transition-all flex items-center justify-center gap-2">
                                <ion-icon name="refresh-outline" class="text-lg"></ion-icon>
                                Reintentar Verificación
                            </button>
                        </div>
                    @else
                        <button type="button" onclick="toggleVerificationModal()" class="w-full py-2.5 bg-blue-600/10 border border-blue-600/50 hover:bg-blue-600 hover:text-white text-blue-400 rounded-lg text-xs font-bold uppercase tracking-wide transition-all flex items-center justify-center gap-2">
                            <ion-icon name="shield-checkmark-outline" class="text-lg"></ion-icon>
                            Solicitar Verificación
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    </form>
    <div id="verificationModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="toggleVerificationModal()"></div>
        <div class="bg-dark-card border border-dark-border w-full max-w-md mx-4 rounded-xl shadow-2xl relative z-10 transform transition-all scale-100">
            <div class="p-6 border-b border-dark-border flex justify-between items-center">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <ion-icon name="id-card-outline" class="text-gold-400"></ion-icon>
                    Solicitar Insignia de Verificado
                </h3>
                <button onclick="toggleVerificationModal()" class="text-gray-400 hover:text-white transition-colors">
                    <ion-icon name="close" class="text-2xl"></ion-icon>
                </button>
            </div>
            <div class="p-6 space-y-6">
                <div class="bg-blue-500/10 border border-blue-500/20 rounded-lg p-3">
                    <p class="text-xs text-blue-300 leading-relaxed">
                        Para obtener la insignia de verificado, necesitamos validar tu identidad. Por favor sube una foto clara de tu documento (DNI, Pasaporte) por ambos lados.
                    </p>
                </div>
                <form id="verificationForm" onsubmit="event.preventDefault(); submitVerification();">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Documento de Identidad (Anverso)</label>
                            <div class="relative group">
                                <input type="file" id="docFront" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="updateFileName(this, 'fileNameFront')">
                                <div class="bg-dark-bg border border-dashed border-gray-600 group-hover:border-gold-400 rounded-lg p-4 flex flex-col items-center justify-center transition-colors">
                                    <ion-icon name="cloud-upload-outline" class="text-2xl text-gray-500 group-hover:text-gold-400 mb-1"></ion-icon>
                                    <span id="fileNameFront" class="text-xs text-gray-400 text-center">Click para subir foto frontal</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Documento de Identidad (Reverso)</label>
                            <div class="relative group">
                                <input type="file" id="docBack" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="updateFileName(this, 'fileNameBack')">
                                <div class="bg-dark-bg border border-dashed border-gray-600 group-hover:border-gold-400 rounded-lg p-4 flex flex-col items-center justify-center transition-colors">
                                    <ion-icon name="cloud-upload-outline" class="text-2xl text-gray-500 group-hover:text-gold-400 mb-1"></ion-icon>
                                    <span id="fileNameBack" class="text-xs text-gray-400 text-center">Click para subir foto trasera</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 flex gap-3">
                        <button type="button" onclick="toggleVerificationModal()" class="flex-1 px-4 py-2 bg-transparent border border-gray-600 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition-colors text-sm font-medium">
                            Cancelar
                        </button>
                        <button type="button" id="btn-submit-verification" onclick="submitVerification()" class="flex-1 px-4 py-2 bg-gold-400 text-black rounded-lg hover:bg-gold-500 transition-colors text-sm font-bold shadow-lg shadow-gold-400/20 flex items-center justify-center gap-2">
                            Enviar Solicitud
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        function previewImage(input, targetId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(targetId).src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        function previewBanner(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    input.closest('.bg-cover').style.backgroundImage = `url('${e.target.result}')`;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        function previewPhoto(input) {
            previewImage(input, 'profilePreview');
            const navImg = document.getElementById('nav-profile-img');
            if (navImg && input.files && input.files[0]) {
                 const reader = new FileReader();
                 reader.onload = function(e) { navImg.src = e.target.result; }
                 reader.readAsDataURL(input.files[0]);
            }
        }
        function toggleVerificationModal() {
            const modal = document.getElementById('verificationModal');
            modal.classList.toggle('hidden');
        }
        function updateFileName(input, spanId) {
            const span = document.getElementById(spanId);
            if (input.files && input.files[0]) {
                span.textContent = input.files[0].name;
                span.classList.add('text-white');
            } else {
                span.textContent = 'Click para subir foto';
                span.classList.remove('text-white');
            }
        }
        function submitVerification() {
            const form = document.getElementById('verificationForm');
            const formData = new FormData();
            const docFront = document.getElementById('docFront').files[0];
            const docBack = document.getElementById('docBack').files[0];
            if (!docFront || !docBack) {
                alert('Debes subir ambas fotos del documento.');
                return;
            }
            formData.append('doc_front', docFront);
            formData.append('doc_back', docBack);
            const btn = document.getElementById('btn-submit-verification');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<ion-icon name="refresh-circle" class="animate-spin text-lg"></ion-icon> Enviando...';
            btn.disabled = true;
            fetch('{{ route("partner.profile.verify") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                }
            })
            .then(async response => {
                const isJson = response.headers.get('content-type')?.includes('application/json');
                const data = isJson ? await response.json() : null;
                if (!response.ok) {
                    if (response.status === 422 && data && data.errors) {
                        const messages = Object.values(data.errors).flat().join('\n');
                        throw new Error(messages || 'Error de validación');
                    }
                    throw new Error((data && data.message) || response.statusText);
                }
                return data;
            })
            .then(data => {
                if (data.success) {
                    btn.innerHTML = '<ion-icon name="checkmark-circle"></ion-icon> Enviado';
                    btn.classList.remove('bg-gold-400', 'text-black');
                    btn.classList.add('bg-green-500', 'text-white');
                    setTimeout(() => {
                        toggleVerificationModal();
                        form.reset();
                        document.getElementById('fileNameFront').textContent = 'Click para subir foto frontal';
                        document.getElementById('fileNameBack').textContent = 'Click para subir foto trasera';
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                        btn.classList.add('bg-gold-400', 'text-black');
                        btn.classList.remove('bg-green-500', 'text-white');
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.message || 'Error desconocido');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error: ' + error.message);
                btn.disabled = false;
                btn.innerHTML = originalText;
            });
        }
        function addAchievement() {
            const container = document.getElementById('achievements-container');
            const div = document.createElement('div');
            div.className = 'flex gap-2 group animate-fade-in-up';
            div.innerHTML = `
                <div class="w-10 h-10 rounded-lg bg-gold-400/10 border border-gold-400/20 flex items-center justify-center shrink-0">
                    <ion-icon name="trophy" class="text-gold-400"></ion-icon>
                </div>
                <input type="text" name="achievements[]" class="flex-1 bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-sm text-white focus:outline-none focus:border-gold-400 transition-colors" placeholder="Escribe tu logro aquí...">
                <button type="button" onclick="this.parentElement.remove()" class="w-10 h-10 rounded-lg border border-transparent hover:border-red-500/30 hover:bg-red-500/10 text-gray-500 hover:text-red-500 flex items-center justify-center transition-all">
                    <ion-icon name="trash-outline"></ion-icon>
                </button>
            `;
            container.appendChild(div);
        }
        function addExperience() {
            const container = document.getElementById('experiences-container');
            const timestamp = Date.now();
            const div = document.createElement('div');
            div.className = 'bg-dark-bg border border-dark-border rounded-lg p-4 group relative animate-fade-in-up';
            div.innerHTML = `
                <button type="button" onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-gray-500 hover:text-red-500 transition-colors">
                    <ion-icon name="trash-outline"></ion-icon>
                </button>
                <div class="flex gap-4">
                    <div class="w-12 h-12 rounded-lg bg-blue-500/10 border border-blue-500/20 flex items-center justify-center shrink-0">
                        <ion-icon name="briefcase" class="text-blue-400 text-xl"></ion-icon>
                    </div>
                    <div class="flex-1 space-y-2">
                        <input type="text" name="experiences[${timestamp}][title]" class="w-full bg-transparent border-none p-0 text-white font-bold focus:outline-none focus:ring-0 placeholder-gray-500" placeholder="Título / Empresa">
                        <textarea name="experiences[${timestamp}][description]" rows="2" class="w-full bg-transparent border-none p-0 text-sm text-gray-400 focus:outline-none focus:ring-0 resize-none placeholder-gray-600" placeholder="Cuenta qué lograste en esta experiencia..."></textarea>
                    </div>
                </div>
            `;
            container.appendChild(div);
        }
        function addSkill(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                const input = event.target;
                const value = input.value.trim();
                if (value) {
                    const container = document.getElementById('skills-container');
                    const span = document.createElement('span');
                    span.className = 'px-2 py-1 bg-blue-500/10 text-blue-400 text-xs font-medium rounded border border-blue-500/20 flex items-center gap-1 animate-scale-in';
                    span.innerHTML = `
                        ${value}
                        <input type="hidden" name="skills[]" value="${value}">
                        <button type="button" onclick="this.parentElement.remove()" class="hover:text-white"><ion-icon name="close"></ion-icon></button>
                    `;
                    container.insertBefore(span, input);
                    input.value = '';
                }
            }
        }
    </script>
@endsection
