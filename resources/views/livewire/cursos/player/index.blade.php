<div class="flex flex-row-reverse h-full w-full" x-data="{ sidebarOpen: true }">
    
    
    <style>
        
        :root {
            --plyr-color-main: #FFC800;
            --plyr-video-control-color-hover: #1e293b;
        }
        .plyr--video .plyr__control.plyr__tab-focus, 
        .plyr--video .plyr__control:hover, 
        .plyr--video .plyr__control[aria-expanded=true] {
            background: var(--plyr-color-main);
            color: var(--plyr-video-control-color-hover);
        }
        
        .plyr--youtube .plyr__video-wrapper {
            position: relative !important;
            overflow: hidden !important;
        }
        
        
        .plyr--youtube iframe {
            position: absolute !important;
            top: -50% !important;
            left: 0 !important;
            width: 100% !important;
            height: 200% !important;
            pointer-events: none !important; 
        }
    </style>

        @include('livewire.cursos.player.partials.sidebar')

        @include('livewire.cursos.player.partials.mobile-overlay')

        <main class="flex-1 flex flex-col h-full relative overflow-hidden bg-dark-bg">

            @include('livewire.cursos.player.partials.header')


            <div class="flex-1 overflow-y-auto">
                @if($currentLesson && $currentLesson->type === 'download')
                    @include('livewire.cursos.player.partials.download-player')
                @elseif($currentLesson && $currentLesson->type === 'text')
                    @include('livewire.cursos.player.partials.text-player')
                @else
                    @include('livewire.cursos.player.partials.video-player')
                @endif


                <div class="w-full max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

                    @include('livewire.cursos.player.partials.tabs-nav')

                    <div class="grid lg:grid-cols-3 gap-8">
                        <!-- Contenido de las pestañas -->
                        <div class="lg:col-span-2 space-y-6">
                            @include('livewire.cursos.player.partials.tab-overview')
                            @include('livewire.cursos.player.partials.tab-resources')
                            @include('livewire.cursos.player.partials.tab-notes')
                            @include('livewire.cursos.player.partials.tab-announcements')
                        </div>

                        <!-- Bloque de Instructor Fijo -->
                        <div class="space-y-4">
                            <div class="bg-dark-surface p-5 rounded-xl border border-dark-border">
                                <h4 class="text-xs uppercase tracking-wide text-slate-500 font-bold mb-4">Instructor</h4>
                                
                                <div class="flex items-center gap-4 mb-4">
                                    <a href="{{ route('profile.show', $course->user) }}" target="_blank" class="shrink-0">
                                        <img src="{{ $course->user->profile_photo_url }}" class="w-14 h-14 rounded-full ring-2 ring-transparent hover:ring-gold-400 transition-all object-cover">
                                    </a>
                                    <div>
                                        <a href="{{ route('profile.show', $course->user) }}" target="_blank" class="text-white font-bold text-base hover:text-gold-400 transition-colors line-clamp-1">
                                            {{ $course->user->name }} {{ $course->user->surname }}
                                        </a>
                                        <div class="text-gold-400 text-sm">
                                            {{ $course->user->partnerProfile->professional_title ?? 'Instructor' }}
                                        </div>
                                        @if($course->user->partnerProfile && $course->user->partnerProfile->website)
                                            <a href="{{ str_starts_with($course->user->partnerProfile->website, 'http') ? $course->user->partnerProfile->website : 'https://' . $course->user->partnerProfile->website }}" target="_blank" class="text-slate-400 text-xs hover:text-white flex items-center gap-1 mt-1 transition-colors">
                                                <ion-icon name="globe-outline"></ion-icon> {{ str_replace(['http://', 'https://'], '', $course->user->partnerProfile->website) }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4 py-3 border-y border-dark-border mb-4">
                                    <div class="text-center">
                                        <div class="text-white font-bold text-lg">{{ $course->user->courses()->count() }}</div>
                                        <div class="text-slate-500 text-xs uppercase tracking-wider">Cursos</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-white font-bold text-lg">{{ $course->user->followers()->count() }}</div>
                                        <div class="text-slate-500 text-xs uppercase tracking-wider">Seguidores</div>
                                    </div>
                                </div>

                                @if($course->user->bio)
                                    <div class="text-slate-400 text-sm mb-4 line-clamp-3">
                                        {{ $course->user->bio }}
                                    </div>
                                @endif

                                <div class="flex flex-col gap-2 text-sm text-slate-400 mb-5">
                                    @if($course->user->location)
                                        <div class="flex items-center gap-2">
                                            <ion-icon name="location-outline" class="text-lg"></ion-icon>
                                            <span>{{ $course->user->location }}</span>
                                        </div>
                                    @endif
                                    <div class="flex items-center gap-2">
                                        <ion-icon name="calendar-outline" class="text-lg"></ion-icon>
                                        <span>Se unió en {{ $course->user->created_at->translatedFormat('M Y') }}</span>
                                    </div>
                                </div>

                                @if($course->user->partnerProfile && $course->user->partnerProfile->social_links)
                                    @php
                                        $socialIconMap = [
                                            'facebook' => 'facebook.svg',
                                            'twitter' => 'x.svg',
                                            'x' => 'x.svg',
                                            'instagram' => 'Instagram.svg',
                                            'linkedin' => 'LinkedIn.svg',
                                            'youtube' => 'youtube.svg',
                                            'tiktok' => 'tiktok.svg',
                                            'whatsapp' => 'Whatsapp.svg',
                                            'telegram' => 'telegram.svg',
                                            'github' => 'github.svg',
                                            'discord' => 'Discord.svg',
                                            'threads' => 'threads.svg',
                                        ];
                                    @endphp
                                    <div class="flex flex-wrap items-center gap-3 mb-5">
                                        @foreach($course->user->partnerProfile->social_links as $network => $link)
                                            @if($link && isset($socialIconMap[strtolower($network)]))
                                                <a href="{{ $link }}" target="_blank" class="w-7 h-7 flex items-center justify-center opacity-70 hover:opacity-100 hover:scale-110 transition-all" title="{{ ucfirst($network) }}">
                                                    <img src="{{ asset('assets/images/icons/r-social/' . $socialIconMap[strtolower($network)]) }}" alt="{{ $network }}" class="w-full h-full object-contain">
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif

                                <div class="grid grid-cols-2 gap-3 mt-5">
                                    <button class="w-full bg-dark-bg hover:bg-gold-500 text-white hover:text-dark-bg font-semibold py-2.5 px-3 rounded-lg transition-colors flex items-center justify-center gap-2 border border-dark-border hover:border-gold-500 text-sm">
                                        <ion-icon name="person-add-outline" class="text-lg"></ion-icon>
                                        <span>Seguir</span>
                                    </button>
                                    <a href="{{ route('profile.show', $course->user) }}" target="_blank" class="w-full bg-gold-500 hover:bg-gold-400 text-dark-bg font-semibold py-2.5 px-3 rounded-lg transition-colors flex items-center justify-center gap-2 text-sm">
                                        <ion-icon name="eye-outline" class="text-lg"></ion-icon>
                                        <span>Ver Perfil</span>
                                    </a>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>

                @include('livewire.cursos.player.partials.footer')
            </div>

            @include('livewire.cursos.player.partials.scripts')
        </main>

</div>
