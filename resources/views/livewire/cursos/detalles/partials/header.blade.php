                <div class="relative rounded-2xl overflow-hidden shadow-2xl bg-dark-card border border-gray-700">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-900 to-purple-900 opacity-50"></div>
                    @if($course->thumbnail_url)
                        <img src="{{ $course->thumbnail_url }}" alt="{{ $course->title }}" class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-20">
                    @endif
                    @if($course->hasActiveDiscount())
                    <div class="relative z-10 overflow-hidden bg-gradient-to-r from-red-900 via-red-600 to-rose-600"
                        x-show="!expired"
                        x-data="{
                            end: new Date(@js($course->discount_ends_at->toIso8601String())).getTime(),
                            d: 0, h: 0, m: 0, s: 0, expired: false,
                            tick() {
                                const diff = this.end - Date.now();
                                if (diff <= 0) { this.expired = true; this.d = this.h = this.m = this.s = 0; return; }
                                this.d = Math.floor(diff / 86400000);
                                this.h = Math.floor((diff % 86400000) / 3600000);
                                this.m = Math.floor((diff % 3600000) / 60000);
                                this.s = Math.floor((diff % 60000) / 1000);
                            },
                            pad(n) { return String(n).padStart(2, '0'); },
                            init() { this.tick(); setInterval(() => this.tick(), 1000); }
                        }">
                        <div class="absolute inset-0 opacity-15 pointer-events-none" style="background-image: repeating-linear-gradient(45deg, rgba(255,255,255,.18) 0, rgba(255,255,255,.18) 12px, transparent 12px, transparent 24px);"></div>
                        <div class="absolute -top-10 -left-10 w-48 h-48 bg-yellow-400/20 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="absolute -bottom-14 right-10 w-56 h-56 bg-rose-300/20 rounded-full blur-3xl pointer-events-none"></div>

                        <div class="relative px-6 md:px-8 py-5 flex flex-col lg:flex-row items-center justify-between gap-4">
                            <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-1">
                                <span class="text-white font-black uppercase tracking-wider text-2xl md:text-3xl leading-none"
                                    style="text-shadow: 0 1px 0 #b91c1c, 0 2px 0 #991b1b, 0 3px 0 #7f1d1d, 0 5px 10px rgba(0,0,0,.45);">
                                    Aprovecha esta oferta
                                </span>
                                <span class="flex items-center gap-2.5">
                                    <span class="font-black text-4xl md:text-5xl leading-none bg-gradient-to-b from-yellow-100 via-yellow-300 to-amber-500 bg-clip-text text-transparent"
                                        style="filter: drop-shadow(0 2px 0 #92400e) drop-shadow(0 4px 8px rgba(0,0,0,.5));">
                                        -{{ $course->discount_percent }}%
                                    </span>
                                    <span class="text-yellow-100 font-bold uppercase tracking-[0.2em] text-xs md:text-sm leading-tight"
                                        style="text-shadow: 0 1px 2px rgba(0,0,0,.5);">
                                        <br>de descuento
                                    </span>
                                </span>
                            </div>

                            <div class="flex flex-col items-center lg:items-end gap-1.5" x-cloak>
                                <span class="text-white/90 font-semibold uppercase tracking-[0.25em] text-xs md:text-sm" style="text-shadow: 0 1px 2px rgba(0,0,0,.4);">Finaliza en</span>
                                <div class="flex items-end gap-2">
                                <template x-if="d > 0">
                                    <div class="flex items-end gap-2">
                                        <div class="text-center">
                                            <div class="bg-black/40 backdrop-blur-sm border border-white/20 rounded-lg px-3 py-2 min-w-[3.25rem] shadow-lg">
                                                <span class="text-white font-black text-2xl md:text-3xl tabular-nums leading-none" x-text="pad(d)"></span>
                                            </div>
                                            <span class="block text-[10px] font-bold text-white/80 uppercase tracking-widest mt-1">Días</span>
                                        </div>
                                        <span class="text-white/70 font-black text-2xl pb-5">:</span>
                                    </div>
                                </template>
                                <template x-if="d > 0 || h > 0">
                                    <div class="flex items-end gap-2">
                                        <div class="text-center">
                                            <div class="bg-black/40 backdrop-blur-sm border border-white/20 rounded-lg px-3 py-2 min-w-[3.25rem] shadow-lg">
                                                <span class="text-white font-black text-2xl md:text-3xl tabular-nums leading-none" x-text="pad(h)"></span>
                                            </div>
                                            <span class="block text-[10px] font-bold text-white/80 uppercase tracking-widest mt-1">Horas</span>
                                        </div>
                                        <span class="text-white/70 font-black text-2xl pb-5">:</span>
                                    </div>
                                </template>
                                <template x-if="d > 0 || h > 0 || m > 0">
                                    <div class="flex items-end gap-2">
                                        <div class="text-center">
                                            <div class="bg-black/40 backdrop-blur-sm border border-white/20 rounded-lg px-3 py-2 min-w-[3.25rem] shadow-lg">
                                                <span class="text-white font-black text-2xl md:text-3xl tabular-nums leading-none" x-text="pad(m)"></span>
                                            </div>
                                            <span class="block text-[10px] font-bold text-white/80 uppercase tracking-widest mt-1">Min</span>
                                        </div>
                                        <span class="text-white/70 font-black text-2xl pb-5">:</span>
                                    </div>
                                </template>
                                <div class="text-center">
                                    <div class="bg-black/40 backdrop-blur-sm border border-white/20 rounded-lg px-3 py-2 min-w-[3.25rem] shadow-lg">
                                        <span class="text-white font-black text-2xl md:text-3xl tabular-nums leading-none" x-text="pad(s)"></span>
                                    </div>
                                    <span class="block text-[10px] font-bold text-white/80 uppercase tracking-widest mt-1">Seg</span>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="relative p-8 z-10">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="bg-gold-400 text-gray-900 text-xs font-bold px-2 py-1 rounded uppercase tracking-wide">{{ $course->category->name }}</span>
                            @if($course->last_updated_content)
                                <span class="text-gray-300 text-xs font-medium"><i class="fas fa-clock mr-1"></i> Última act: {{ $course->last_updated_content->format('m/Y') }}</span>
                            @endif
                        </div>
                        <h1 class="text-3xl md:text-4xl font-bold text-white mb-4 leading-tight">
                            {{ $course->title }}
                        </h1>
                        @if($course->subtitle)
                            <p class="text-gray-300 text-lg mb-6 max-w-2xl">
                                {{ $course->subtitle }}
                            </p>
                        @endif
                        <div class="flex flex-wrap items-center gap-6 text-sm">
                            <div class="flex items-center gap-2">
                                <div class="flex text-gold-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($course->rating))
                                            <i class="fas fa-star"></i>
                                        @elseif($i - 0.5 <= $course->rating)
                                            <i class="fas fa-star-half-alt"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-white font-bold">{{ number_format($course->rating, 1) }}</span>
                                <span class="text-gray-400">({{ $course->reviews->count() }} reseñas)</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-300">
                                <i class="fas fa-user-graduate"></i>
                                <span>{{ number_format($course->students_count) }} estudiantes</span>
                            </div>
                            @if($course->language)
                            <div class="flex items-center gap-2 text-gray-300">
                                <i class="fas fa-globe"></i>
                                <span>{{ $course->language }}</span>
                            </div>
                            @endif
                            @if($course->level)
                            <div class="flex items-center gap-2 text-gray-300">
                                <i class="fas fa-signal"></i>
                                <span>{{ ucfirst($course->level) }}</span>
                            </div>
                            @endif
                            <div class="flex items-center gap-2">
                                <img src="{{ $course->user->profile_photo_url }}" alt="{{ $course->user->name }}" class="w-6 h-6 rounded-full border border-gray-500 object-cover">
                                <span class="text-gray-300">Creado por <a href="{{ route('profile.show', $course->user) }}" class="text-gold-400 hover:underline" wire:navigate>{{ $course->user->name }}</a></span>
                            </div>
                            @if($course->created_at)
                            <div class="flex items-center gap-2 text-gray-300">
                                <i class="fas fa-calendar-plus"></i>
                                <span>Publicado el {{ $course->created_at->translatedFormat('d \\d\\e F \\d\\e Y') }}</span>
                            </div>
                            @endif
                            @if($course->updated_at && $course->updated_at->gt($course->created_at->addDay()))
                            <div class="flex items-center gap-2 text-gray-300">
                                <i class="fas fa-sync-alt"></i>
                                <span>Actualizado el {{ $course->updated_at->translatedFormat('d \\d\\e F \\d\\e Y') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
