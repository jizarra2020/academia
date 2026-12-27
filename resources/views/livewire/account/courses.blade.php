<div>
    <div class="mb-8 animate-fade-in-up">
        <h1 class="text-3xl font-bold text-white mb-2">Mis Cursos</h1>
        <p class="text-gray-400">Continúa aprendiendo donde lo dejaste y revisa tu progreso.</p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-dark-card border border-dark-border p-4 rounded-xl flex flex-col items-center justify-center text-center hover:border-gold-400/30 transition-colors">
                <div class="w-10 h-10 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center mb-2">
                <ion-icon wire:ignore name="library"></ion-icon>
                </div>
                <span class="text-2xl font-bold text-white">{{ $this->inProgressCount }}</span>
                <span class="text-xs text-gray-400 font-bold uppercase">En Curso</span>
        </div>
        <div class="bg-dark-card border border-dark-border p-4 rounded-xl flex flex-col items-center justify-center text-center hover:border-gold-400/30 transition-colors">
                <div class="w-10 h-10 rounded-full bg-green-500/20 text-green-400 flex items-center justify-center mb-2">
                <ion-icon wire:ignore name="checkmark-circle"></ion-icon>
                </div>
                <span class="text-2xl font-bold text-white">{{ $this->completedCount }}</span>
                <span class="text-xs text-gray-400 font-bold uppercase">Completados</span>
        </div>
            <div class="bg-dark-card border border-dark-border p-4 rounded-xl flex flex-col items-center justify-center text-center hover:border-gold-400/30 transition-colors">
                <div class="w-10 h-10 rounded-full bg-purple-500/20 text-purple-400 flex items-center justify-center mb-2">
                <ion-icon wire:ignore name="time"></ion-icon>
                </div>
                <span class="text-2xl font-bold text-white">--</span>
                <span class="text-xs text-gray-400 font-bold uppercase">Aprendizaje</span>
        </div>
            <div class="bg-dark-card border border-dark-border p-4 rounded-xl flex flex-col items-center justify-center text-center hover:border-gold-400/30 transition-colors">
                <div class="w-10 h-10 rounded-full bg-gold-400/20 text-gold-400 flex items-center justify-center mb-2">
                <ion-icon wire:ignore name="trophy"></ion-icon>
                </div>
                <span class="text-2xl font-bold text-white">{{ $this->certificatesCount }}</span>
                <span class="text-xs text-gray-400 font-bold uppercase">Certificados</span>
        </div>
    </div>

    <div class="flex gap-4 mb-6 border-b border-dark-border pb-1">
        <button wire:click="setFilter('all')" class="px-4 py-2 text-sm font-medium transition-colors {{ $filter === 'all' ? 'text-gold-400 border-b-2 border-gold-400 font-bold' : 'text-gray-400 hover:text-white' }}">Todos los Cursos</button>
        <button wire:click="setFilter('in_progress')" class="px-4 py-2 text-sm font-medium transition-colors {{ $filter === 'in_progress' ? 'text-gold-400 border-b-2 border-gold-400 font-bold' : 'text-gray-400 hover:text-white' }}">En Progreso</button>
        <button wire:click="setFilter('completed')" class="px-4 py-2 text-sm font-medium transition-colors {{ $filter === 'completed' ? 'text-gold-400 border-b-2 border-gold-400 font-bold' : 'text-gray-400 hover:text-white' }}">Completados</button>
    </div>

    <div class="space-y-6">
        @forelse($this->courses as $course)
        <div class="bg-dark-card border border-dark-border rounded-xl p-4 sm:p-5 flex flex-col sm:flex-row gap-5 hover:border-gold-400/30 transition-all group">
            <div class="w-full sm:w-48 h-32 rounded-lg overflow-hidden relative flex-shrink-0">
                    <img src="{{ $course->thumbnail_url }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('courses.learn', $course->slug) }}">
                            <ion-icon wire:ignore name="play-circle" class="text-4xl text-white drop-shadow-lg"></ion-icon>
                        </a>
                    </div>
            </div>
            <div class="flex-1 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-1">
                        <h3 class="text-lg font-bold text-white group-hover:text-gold-400 transition-colors">{{ $course->title }}</h3>
                        @if($course->pivot->progress == 100)
                            <div class="bg-green-500/10 text-green-500 text-[10px] font-bold px-2 py-1 rounded uppercase">Completado</div>
                        @elseif($course->pivot->progress > 0)
                            <div class="bg-gold-400/10 text-gold-400 text-[10px] font-bold px-2 py-1 rounded uppercase">En Curso</div>
                        @else
                            <div class="bg-blue-500/10 text-blue-400 text-[10px] font-bold px-2 py-1 rounded uppercase">Iniciado</div>
                        @endif
                    </div>


                </div>
                <div>
                        <div class="flex justify-between text-xs text-gray-400 mb-1.5">
                        <span>Progreso general</span>
                        <span class="text-white font-bold">{{ $course->pivot->progress }}%</span>
                    </div>
                    <div class="w-full bg-dark-bg/50 rounded-full h-2 mb-4 overflow-hidden">
                        <div class="bg-gold-400 h-2 rounded-full relative" style="width: {{ $course->pivot->progress }}%">
                            <div class="absolute right-0 top-0 bottom-0 w-2 bg-white/50 animate-pulse"></div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 mt-2">
                        <a href="{{ route('courses.learn', $course->slug) }}" class="bg-white text-black hover:bg-gold-400 text-xs font-bold px-4 py-2 rounded-lg transition-colors shadow-lg shadow-white/5 hover:shadow-gold-400/20">
                            {{ $course->pivot->progress > 0 ? 'Continuar Aprendiendo' : 'Empezar Curso' }}
                        </a>
                        @if($course->pivot->progress == 100)
                        <button class="flex items-center gap-2 bg-dark-hover border border-dark-border text-gray-300 px-4 py-2 rounded-lg text-xs font-bold hover:bg-white hover:text-black transition-colors">
                            <ion-icon wire:ignore name="download-outline"></ion-icon> Certificado
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-10">
            <div class="w-16 h-16 bg-dark-card rounded-full flex items-center justify-center mx-auto mb-4 text-gray-500 text-3xl">
                <ion-icon wire:ignore name="library-outline"></ion-icon>
            </div>
            <h3 class="text-white font-bold mb-2">No se encontraron cursos</h3>
            <p class="text-gray-400 text-sm">Empieza a aprender hoy mismo explorando nuestro catálogo.</p>
            <a href="{{ route('courses.index') }}" class="mt-4 inline-block px-6 py-2 bg-gold-400 text-black font-bold rounded-lg hover:bg-gold-500 transition-colors">Explorar Cursos</a>
        </div>
        @endforelse
    </div>
</div>
