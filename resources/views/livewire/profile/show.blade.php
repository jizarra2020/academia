<div>
    <style>
        .profile-cover {
            background: linear-gradient(to bottom, transparent, #0f172a), url('{{ $this->bannerUrl }}');
            background-size: cover;
            background-position: center;
        }
        .tab-btn.active {
            border-bottom-color: #ffc800;
            color: #ffc800;
        }
    </style>
    <div class="pb-20">
        <div class="relative">
            <div class="h-64 md:h-80 profile-cover w-full rounded-2xl"></div>
            <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 relative -mt-32">
                <div class="bg-dark-card border border-dark-border rounded-2xl p-6 md:p-8 shadow-2xl backdrop-blur-sm bg-dark-card/95">
                    <div class="flex flex-col md:flex-row gap-8 items-start">
                        <div class="relative flex-shrink-0 mx-auto md:mx-0">
                            <div class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-dark-bg overflow-hidden shadow-xl">
                                <img src="{{ $this->avatarUrl }}" class="w-full h-full object-cover" alt="{{ $user->name }}">
                            </div>
                            <div class="absolute bottom-2 right-2 bg-green-500 w-5 h-5 rounded-full border-4 border-dark-card" title="En línea"></div>
                            @if($user->hasRole('partner') || $user->id == 1)
                            <div class="absolute -bottom-3 left-1/2 -translate-x-1/2 bg-gold-400 text-black text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider border border-white whitespace-nowrap">
                                Socio VIP
                            </div>
                            @endif
                        </div>
                        <div class="flex-1 text-center md:text-left">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                                <div>
                                    <h1 class="text-3xl font-bold text-white font-display flex items-center justify-center md:justify-start gap-2">
                                        {{ $user->name }} {{ $user->surname }}
                                        @if($profile && $profile->verification_status === 'verified')
                                            <ion-icon wire:ignore name="checkmark-circle" class="text-blue-400 text-xl" title="Verificado"></ion-icon>
                                        @endif
                                    </h1>
                                    <p class="text-lg text-gold-400 font-medium">{{ $profile->professional_title ?? 'Estudiante' }}</p>
                                </div>
                                <div class="flex items-center justify-center md:justify-end gap-3">
                                    @if(auth()->id() !== $user->id)
                                        <button wire:click="toggleFollow" class="px-6 py-2.5 {{ $isFollowing ? 'bg-dark-hover text-white border border-dark-border' : 'bg-gold-400 text-black hover:bg-gold-500 shadow-lg shadow-gold-400/10' }} font-bold rounded-xl transition-all flex items-center gap-2">
                                            <ion-icon wire:ignore name="{{ $isFollowing ? 'person-remove' : 'person-add' }}"></ion-icon>
                                            {{ $isFollowing ? 'Siguiendo' : 'Seguir' }}
                                        </button>
                                        <button wire:click="openMessageModal" class="px-4 py-2.5 bg-dark-bg border border-dark-border hover:bg-dark-hover text-white rounded-xl transition-colors" title="Enviar Mensaje">
                                            <ion-icon wire:ignore name="chatbubble-ellipses-outline" class="text-xl"></ion-icon>
                                        </button>
                                    @endif
                                    <button onclick="shareProfile()" class="px-4 py-2.5 bg-dark-bg border border-dark-border hover:bg-dark-hover text-white rounded-xl transition-colors" title="Compartir Perfil">
                                        <ion-icon wire:ignore name="share-social-outline" class="text-xl"></ion-icon>
                                    </button>
                                </div>
                            </div>
                            <p class="text-gray-400 mb-6 max-w-2xl mx-auto md:mx-0 leading-relaxed">
                                {{ $user->bio ?? 'Sin biografía.' }}
                            </p>
                            <div class="flex flex-wrap justify-center md:justify-start gap-4 text-sm text-gray-400 mb-6">
                                @if($user->location)
                                    <span class="flex items-center gap-1"><ion-icon wire:ignore name="location-outline"></ion-icon> {{ $user->location }}</span>
                                @endif
                                @if($profile && $profile->website)
                                    <span class="flex items-center gap-1"><ion-icon wire:ignore name="globe-outline"></ion-icon> <a href="{{ $profile->website }}" target="_blank" class="hover:text-gold-400 transition-colors">{{ parse_url($profile->website, PHP_URL_HOST) }}</a></span>
                                @endif
                                <span class="flex items-center gap-1"><ion-icon wire:ignore name="calendar-outline"></ion-icon> Se unió en {{ $user->created_at->isoFormat('MMMM YYYY') }}</span>
                            </div>
                            <div class="flex justify-center md:justify-start gap-3">
                                @if($profile && $profile->social_links)
                                    @foreach($profile->social_links as $network => $url)
                                        @if($url)
                                            @php
                                                // Mapeo de nombres de red social a archivos de iconos
                                                $iconMap = [
                                                    'facebook' => 'facebook.svg',
                                                    'instagram' => 'Instagram.svg',
                                                    'twitter' => 'x.svg',
                                                    'x' => 'x.svg',
                                                    'linkedin' => 'LinkedIn.svg',
                                                    'youtube' => 'youtube.svg',
                                                    'tiktok' => 'tiktok.svg',
                                                    'github' => 'github.svg',
                                                    'discord' => 'Discord.svg',
                                                    'telegram' => 'telegram.svg',
                                                    'whatsapp' => 'Whatsapp.svg',
                                                    'threads' => 'threads.svg',
                                                    'google' => 'google.svg',
                                                    'website' => 'Web.svg',
                                                ];

                                                $networkLower = strtolower($network);
                                                $iconFile = $iconMap[$networkLower] ?? 'Web.svg';
                                                $iconPath = asset('assets/images/icons/r-social/' . $iconFile);
                                            @endphp
                                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-lg bg-dark-hover flex items-center justify-center hover:bg-dark-border hover:scale-110 transition-all group" title="{{ ucfirst($network) }}">
                                                <img src="{{ $iconPath }}" alt="{{ ucfirst($network) }}" class="w-6 h-6 opacity-80 group-hover:opacity-100 transition-opacity">
                                            </a>
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8 pt-8 border-t border-dark-border">
                        <div class="text-center p-3 rounded-lg hover:bg-dark-bg/50 transition-colors">
                            <span class="block text-2xl font-bold text-white">{{ $user->followers()->count() }}</span>
                            <span class="text-xs text-gray-500 uppercase font-medium">Seguidores</span>
                        </div>
                        <div class="text-center p-3 rounded-lg hover:bg-dark-bg/50 transition-colors">
                            <span class="block text-2xl font-bold text-white">{{ $user->courses()->count() }}</span>
                            <span class="text-xs text-gray-500 uppercase font-medium">Cursos</span>
                        </div>
                        <div class="text-center p-3 rounded-lg hover:bg-dark-bg/50 transition-colors group relative cursor-help">
                            <span class="block text-2xl font-bold text-gold-400">0</span>
                            <span class="text-xs text-gray-500 uppercase font-medium">Ventas Totales</span>
                        </div>
                        <div class="text-center p-3 rounded-lg hover:bg-dark-bg/50 transition-colors group relative cursor-help">
                            <span class="block text-2xl font-bold text-green-400">$0</span>
                            <span class="text-xs text-gray-500 uppercase font-medium">Ingresos Generados</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 mt-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="space-y-8">
                    @if($profile && !empty($profile->skills))
                    <div class="bg-dark-card border border-dark-border rounded-xl p-6">
                        <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                            <ion-icon wire:ignore name="code-slash-outline" class="text-gold-400"></ion-icon> Habilidades
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($profile->skills as $skill)
                                <span class="px-2.5 py-1 bg-dark-bg border border-dark-border rounded-lg text-xs font-medium text-gray-300 hover:text-white hover:border-gold-400 transition-colors cursor-default">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($profile && !empty($profile->achievements))
                    <div class="bg-dark-card border border-dark-border rounded-xl p-6">
                        <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                            <ion-icon wire:ignore name="ribbon-outline" class="text-purple-400"></ion-icon> Logros Personales
                        </h3>
                        <div class="space-y-4">
                            @foreach($profile->achievements as $achievement)
                            <div class="relative pl-4 border-l-2 border-dark-border hover:border-purple-500/50 transition-colors group">
                                <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-dark-card border-2 border-purple-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <div class="w-1.5 h-1.5 rounded-full bg-purple-500"></div>
                                </div>
                                <h4 class="text-sm font-bold text-white mb-1 group-hover:text-purple-400 transition-colors">
                                    {{ is_array($achievement) ? ($achievement['title'] ?? $achievement) : $achievement }}
                                </h4>
                                @if(is_array($achievement) && isset($achievement['description']))
                                    <p class="text-xs text-gray-400 leading-relaxed">
                                        {{ $achievement['description'] }}
                                    </p>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($platformAchievements && $platformAchievements->count() > 0)
                    <div class="bg-dark-card border border-dark-border rounded-xl p-6">
                        <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                            <ion-icon wire:ignore name="trophy-outline" class="text-gold-400"></ion-icon> Medallas Obtenidas
                        </h3>
                        <div class="grid grid-cols-4 gap-4">
                            @foreach($platformAchievements as $achievement)
                                @php
                                    $color = $achievement->color ?? 'gold';
                                @endphp
                                <div class="group relative flex flex-col items-center">
                                    <div class="w-12 h-12 rounded-full bg-{{ $color }}-400/10 border border-{{ $color }}-400/20 flex items-center justify-center text-{{ $color }}-400 text-xl group-hover:scale-110 transition-transform cursor-help">
                                        <span class="text-lg">{{ $achievement->icon }}</span>
                                    </div>

                                    <div class="absolute bottom-full mb-2 w-max max-w-[150px] px-2 py-1 bg-black text-xs text-white text-center rounded opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-10">
                                        <span class="font-bold">{{ $achievement->name }}</span>
                                        @if($achievement->pivot->awarded_at)
                                            <span class="block text-gray-400 text-[10px]">{{ \Carbon\Carbon::parse($achievement->pivot->awarded_at)->diffForHumans() }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @if($profile && !empty($profile->experiences))
                    <div class="bg-dark-card border border-dark-border rounded-xl p-6">
                        <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                            <ion-icon wire:ignore name="briefcase-outline" class="text-blue-400"></ion-icon> Experiencia y Trayectoria
                        </h3>
                        <div class="space-y-6">
                            @foreach($profile->experiences as $exp)
                            <div class="relative pl-4 border-l-2 border-dark-border hover:border-blue-500/50 transition-colors group">
                                <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-dark-card border-2 border-blue-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <div class="w-1.5 h-1.5 rounded-full bg-blue-500"></div>
                                </div>
                                <h4 class="text-sm font-bold text-white mb-1 group-hover:text-blue-400 transition-colors">{{ $exp['title'] ?? 'Experiencia' }}</h4>
                                <p class="text-xs text-gray-400 leading-relaxed">
                                    {{ $exp['description'] ?? '' }}
                                </p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                <div class="lg:col-span-2">
                    <div class="flex border-b border-dark-border mb-6 overflow-x-auto hide-scroll">
                        <button wire:click="setActiveTab('cursos')" class="tab-btn px-6 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap {{ $activeTab === 'cursos' ? 'active' : 'border-transparent text-gray-400 hover:text-white' }}">
                            Cursos ({{ $courses->count() }})
                        </button>
                        <button wire:click="setActiveTab('servicios')" class="tab-btn px-6 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap {{ $activeTab === 'servicios' ? 'active' : 'border-transparent text-gray-400 hover:text-white' }}">
                            Servicios ({{ $services->count() }})
                        </button>
                        <button wire:click="setActiveTab('recursos')" class="tab-btn px-6 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap {{ $activeTab === 'recursos' ? 'active' : 'border-transparent text-gray-400 hover:text-white' }}">
                            Recursos ({{ $resources->count() }})
                        </button>
                        <button wire:click="setActiveTab('prompts')" class="tab-btn px-6 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap {{ $activeTab === 'prompts' ? 'active' : 'border-transparent text-gray-400 hover:text-white' }}">
                            Prompts ({{ $prompts->count() }})
                        </button>
                        <button wire:click="setActiveTab('blog')" class="tab-btn px-6 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap {{ $activeTab === 'blog' ? 'active' : 'border-transparent text-gray-400 hover:text-white' }}">
                            Blog ({{ $posts->count() }})
                        </button>
                    </div>
                    @if($activeTab === 'cursos')
                    <div class="space-y-6 animate-fade-in">
                        @forelse($courses as $course)
                        <a href="{{ route('courses.show', $course->slug) }}" class="block bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-colors group flex flex-col md:flex-row">
                            <div class="md:w-48 h-48 md:h-auto relative overflow-hidden">
                                <img src="{{ $course->thumbnail_url }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                            </div>
                            <div class="p-5 flex flex-col justify-between flex-1">
                                <div>
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-bold text-white text-lg group-hover:text-gold-400 transition-colors line-clamp-1">{{ $course->title }}</h3>
                                        <span class="font-bold text-gold-400">{{ $course->formatted_price }}</span>
                                    </div>
                                    <p class="text-sm text-gray-400 mb-4 line-clamp-2">{{ $course->short_description }}</p>
                                    <div class="flex items-center gap-4 text-xs text-gray-500 mb-4">
                                        <span class="flex items-center gap-1"><ion-icon wire:ignore name="people-outline"></ion-icon> {{ $course->students_count ?? 0 }} alumnos</span>
                                        <span class="flex items-center gap-1 text-yellow-500"><ion-icon wire:ignore name="star"></ion-icon> {{ $course->rating ?? 5.0 }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-end mt-auto">
                                    <span class="text-sm font-bold text-white hover:text-gold-400 transition-colors flex items-center gap-1">
                                        Ver Curso <ion-icon wire:ignore name="arrow-forward"></ion-icon>
                                    </span>
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="text-center py-12 text-gray-400">
                            <ion-icon wire:ignore name="school-outline" class="text-4xl mb-2 opacity-50"></ion-icon>
                            <p>No hay cursos publicados aún.</p>
                        </div>
                        @endforelse
                    </div>
                    @endif
                    @if($activeTab === 'servicios')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 animate-fade-in">
                        @forelse($services as $service)
                        <a href="{{ route('services.show', $service) }}" class="block bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-colors group">
                            <div class="aspect-video relative overflow-hidden">
                                <img src="{{ $service->image_url ?? 'https://via.placeholder.com/400x225' }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute top-2 right-2 bg-black/80 text-gold-400 text-xs font-bold px-2 py-1 rounded">
                                    {{ $service->category->name ?? 'Servicio' }}
                                </div>
                            </div>
                            <div class="p-5">
                                <h3 class="font-bold text-white text-lg mb-2 group-hover:text-gold-400 transition-colors line-clamp-1">{{ $service->title }}</h3>
                                <p class="text-sm text-gray-400 mb-4 line-clamp-2">{{ Str::limit(strip_tags($service->description), 100) }}</p>
                                <div class="flex justify-between items-center bg-dark-bg/50 p-3 rounded-lg">
                                    <div class="text-xs text-gray-500">Desde</div>
                                    @php($minPackage = $service->packages->sortBy('price')->first())
                                    <div class="text-lg font-bold text-white">{{ $minPackage ? $minPackage->formatted_price : \App\Support\CurrencyManager::formatConverted(0) }}</div>
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="col-span-1 md:col-span-2 text-center py-12 text-gray-400">
                            <ion-icon wire:ignore name="briefcase-outline" class="text-4xl mb-2 opacity-50"></ion-icon>
                            <p>No hay servicios publicados aún.</p>
                        </div>
                        @endforelse
                    </div>
                    @endif
                    @if($activeTab === 'recursos')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 animate-fade-in">
                        @forelse($resources as $resource)
                        <a href="{{ route('resources.show', $resource->slug) }}" class="block bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-colors group">
                            <div class="aspect-video relative overflow-hidden">
                                <img src="{{ $resource->image_url ?? 'https://via.placeholder.com/400x225' }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute top-2 right-2 bg-black/80 text-white text-xs font-bold px-2 py-1 rounded border border-gray-700">
                                    {{ $resource->type->name ?? 'Recurso' }}
                                </div>
                            </div>
                            <div class="p-5">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="font-bold text-white text-lg group-hover:text-gold-400 transition-colors line-clamp-1">{{ $resource->title }}</h3>
                                </div>
                                <p class="text-sm text-gray-400 mb-4 line-clamp-2">{{ Str::limit(strip_tags($resource->description), 100) }}</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-gray-500 flex items-center gap-1"><ion-icon wire:ignore name="download-outline"></ion-icon> {{ $resource->downloads ?? 0 }}</span>
                                    <span class="font-bold text-gold-400">{{ $resource->formatted_price }}</span>
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="col-span-1 md:col-span-2 text-center py-12 text-gray-400">
                            <ion-icon wire:ignore name="cube-outline" class="text-4xl mb-2 opacity-50"></ion-icon>
                            <p>No hay recursos publicados aún.</p>
                        </div>
                        @endforelse
                    </div>
                    @endif
                    @if($activeTab === 'prompts')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 animate-fade-in">
                        @forelse($prompts as $prompt)
                        <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-all group flex flex-col h-full hover:shadow-lg hover:shadow-gold-400/5">
                            <div class="h-48 bg-gray-800 relative overflow-hidden group-hover:bg-gray-700 transition-colors flex items-center justify-center">
                                @if($prompt->image_path)
                                    <img src="{{ $prompt->image_url }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" alt="{{ $prompt->title }}">
                                @else
                                    <div class="text-6xl text-gray-500 opacity-50 group-hover:opacity-100 group-hover:scale-110 transition-all">
                                        @if(Str::contains($prompt->aiModel->slug ?? '', 'chatgpt')) <ion-icon wire:ignore name="chatbubbles"></ion-icon>
                                        @elseif(Str::contains($prompt->aiModel->slug ?? '', 'code')) <ion-icon wire:ignore name="code-slash"></ion-icon>
                                        @elseif(Str::contains($prompt->aiModel->slug ?? '', 'image')) <ion-icon wire:ignore name="image"></ion-icon>
                                        @else <ion-icon wire:ignore name="sparkles"></ion-icon> @endif
                                    </div>
                                @endif
                                <div class="absolute top-3 left-3 flex gap-2">
                                    <span class="bg-black/50 backdrop-blur-sm text-white text-[10px] font-bold px-2 py-1 rounded shadow-lg uppercase tracking-wide border border-white/10">
                                        {{ $prompt->aiModel->name ?? 'AI' }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-5 flex-1 flex flex-col">
                                <div class="mb-2">
                                    <span class="text-[10px] font-medium text-purple-400 bg-purple-400/10 px-2 py-0.5 rounded">{{ $prompt->category->name ?? 'General' }}</span>
                                </div>
                                <h3 class="text-lg font-bold text-white mb-2 line-clamp-1 group-hover:text-gold-400 transition-colors">{{ $prompt->title }}</h3>
                                <p class="text-sm text-gray-400 line-clamp-3 mb-4 flex-1 {{ Str::contains($prompt->aiModel->type ?? '', 'image') ? 'italic font-serif' : '' }}">
                                    "{{ Str::limit($prompt->prompt_text, 100) }}"
                                </p>
                                <div class="flex items-center justify-between pt-4 border-t border-dark-border mt-auto">
                                    <div class="flex items-center gap-3 text-xs text-gray-500">
                                        <span class="flex items-center gap-1"><ion-icon wire:ignore name="copy-outline"></ion-icon> {{ $prompt->usage_count }}</span>
                                        <span class="flex items-center gap-1"><ion-icon wire:ignore name="heart-outline"></ion-icon> {{ rand(10, 500) }}</span>
                                    </div>
                                    <a href="{{ route('prompts.show', ['slug' => $prompt->slug]) }}" class="px-4 py-1.5 bg-dark-hover hover:bg-gold-400 hover:text-black text-white text-xs font-bold rounded-lg transition-all border border-gray-600 hover:border-gold-400">
                                        Ver Prompt
                                    </a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-1 md:col-span-2 text-center py-12 text-gray-400">
                            <ion-icon wire:ignore name="terminal-outline" class="text-4xl mb-2 opacity-50"></ion-icon>
                            <p>No hay prompts publicados aún.</p>
                        </div>
                        @endforelse
                    </div>
                    @endif
                    @if($activeTab === 'blog')
                    <div class="space-y-6 animate-fade-in">
                        @forelse($posts as $post)
                        <a href="{{ route('blog.show', $post->slug) }}" class="block bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-colors group flex flex-col md:flex-row">
                            <div class="md:w-64 h-48 md:h-auto relative overflow-hidden">
                                <img src="{{ $post->image_url ?? 'https://via.placeholder.com/400x225' }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                            </div>
                            <div class="p-5 flex flex-col justify-between flex-1">
                                <div>
                                    <div class="flex items-center gap-2 mb-2 text-xs text-gray-400">
                                        <span class="text-gold-400 font-bold uppercase">{{ $post->category->name ?? 'Artículo' }}</span>
                                        <span>•</span>
                                        <span>{{ $post->published_at ? $post->published_at->format('d M, Y') : 'Reciente' }}</span>
                                    </div>
                                    <h3 class="font-bold text-white text-xl mb-3 group-hover:text-gold-400 transition-colors line-clamp-2">{{ $post->title }}</h3>
                                    <p class="text-sm text-gray-400 mb-4 line-clamp-2">{{ $post->excerpt }}</p>
                                </div>
                                <div class="flex items-center justify-between mt-auto">
                                    <div class="flex items-center gap-4 text-xs text-gray-500">
                                        <span class="flex items-center gap-1"><ion-icon wire:ignore name="eye-outline"></ion-icon> {{ $post->views ?? 0 }}</span>
                                        <span class="flex items-center gap-1"><ion-icon wire:ignore name="chatbubble-outline"></ion-icon> {{ $post->comments_count ?? 0 }}</span>
                                    </div>
                                    <span class="text-sm font-bold text-white hover:text-gold-400 transition-colors flex items-center gap-1">
                                        Leer más <ion-icon wire:ignore name="arrow-forward"></ion-icon>
                                    </span>
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="text-center py-12 text-gray-400">
                            <ion-icon wire:ignore name="newspaper-outline" class="text-4xl mb-2 opacity-50"></ion-icon>
                            <p>No hay artículos publicados aún.</p>
                        </div>
                        @endforelse
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @if($showMsgModal)
    <div class="fixed inset-0 z-[1000] flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm animate-fade-in">
        <div class="bg-dark-card border border-dark-border w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden" onclick="event.stopPropagation()">
            <div class="p-6 border-b border-dark-border flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ $this->avatarUrl }}" class="w-10 h-10 rounded-full object-cover">
                    <h3 class="text-lg font-bold text-white">Mensaje a {{ $user->name }}</h3>
                </div>
                <button wire:click="closeMessageModal" class="text-gray-400 hover:text-white transition-colors">
                    <ion-icon wire:ignore name="close" class="text-2xl"></ion-icon>
                </button>
            </div>
            <div class="p-6">
                @if($successMessage)
                    <div class="bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-xl mb-4 flex items-center gap-3">
                        <ion-icon wire:ignore name="checkmark-circle" class="text-xl"></ion-icon>
                        <p class="text-sm font-medium">{{ $successMessage }}</p>
                    </div>
                @else
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-400 mb-2">Escribe tu mensaje</label>
                        <textarea wire:model="messageText" class="w-full bg-dark-bg border border-dark-border rounded-xl p-4 text-white focus:ring-1 focus:ring-gold-400 focus:border-gold-400 outline-none transition-all resize-none" rows="5" placeholder="Hola {{ $user->name }}, me interesa tu trabajo..."></textarea>
                        @error('messageText') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <button wire:click="sendMessage" wire:loading.attr="disabled" class="w-full py-3 bg-gold-400 hover:bg-gold-500 text-black font-bold rounded-xl transition-all flex items-center justify-center gap-2 group shadow-lg shadow-gold-400/10">
                        <span wire:loading.remove>Enviar Mensaje</span>
                        <span wire:loading>Enviando...</span>
                        <ion-icon wire:ignore name="paper-plane-outline" wire:loading.remove class="group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></ion-icon>
                    </button>
                @endif
            </div>
        </div>
    </div>
    @endif
    <script>
        function shareProfile() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                alert('¡Enlace copiado al portapapeles!');
            }).catch(err => {
                console.error('Error al copiar: ', err);
            });
        }
        window.addEventListener('close-msg-modal', () => {
            setTimeout(() => {
                @this.closeMessageModal();
            }, 2000);
        });
    </script>
</div>
