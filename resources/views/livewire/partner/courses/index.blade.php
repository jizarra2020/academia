<div>
    @section('title', 'Mis Cursos')

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Mis Cursos</h1>
            <p class="text-gray-400 text-sm">Crea y gestiona tus productos educativos.</p>
        </div>
        <button wire:click="openModal" class="flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-black px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-gold-400/20 hover:-translate-y-1">
            <ion-icon wire:ignore name="add-circle"></ion-icon>
            Crear Nuevo Curso
        </button>
    </div>
    
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8 bg-dark-card border border-dark-border p-4 rounded-xl">
        <div class="relative w-full sm:w-auto">
            <ion-icon wire:ignore name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar curso..." class="w-full sm:w-64 pl-10 pr-4 py-2 bg-dark-bg border border-dark-border rounded-lg text-sm text-white focus:outline-none focus:border-gold-400 transition-colors">
        </div>
        <div class="flex gap-2 w-full sm:w-auto overflow-x-auto pb-1 sm:pb-0">
            <button wire:click="setStatusFilter('')"
               class="px-4 py-2 text-xs font-bold bg-dark-bg border {{ !$statusFilter ? 'border-gold-400 text-gold-400' : 'border-dark-border text-gray-400 hover:text-white' }} rounded-lg whitespace-nowrap transition-colors">
                Todos ({{ $counts['all'] }})
            </button>
            <button wire:click="setStatusFilter('published')"
               class="px-4 py-2 text-xs font-bold bg-dark-bg border {{ $statusFilter === 'published' ? 'border-gold-400 text-gold-400' : 'border-dark-border text-gray-400 hover:text-white' }} rounded-lg whitespace-nowrap transition-colors">
                Publicados ({{ $counts['published'] }})
            </button>
            <button wire:click="setStatusFilter('draft')"
               class="px-4 py-2 text-xs font-bold bg-dark-bg border {{ $statusFilter === 'draft' ? 'border-gold-400 text-gold-400' : 'border-dark-border text-gray-400 hover:text-white' }} rounded-lg whitespace-nowrap transition-colors">
                Borradores ({{ $counts['draft'] }})
            </button>
            <button wire:click="setStatusFilter('pending')"
               class="px-4 py-2 text-xs font-bold bg-dark-bg border {{ $statusFilter === 'pending' ? 'border-gold-400 text-gold-400' : 'border-dark-border text-gray-400 hover:text-white' }} rounded-lg whitespace-nowrap transition-colors">
                En Revisión ({{ $counts['pending'] }})
            </button>
            <button wire:click="setStatusFilter('closed')"
               class="px-4 py-2 text-xs font-bold bg-dark-bg border {{ $statusFilter === 'closed' ? 'border-gold-400 text-gold-400' : 'border-dark-border text-gray-400 hover:text-white' }} rounded-lg whitespace-nowrap transition-colors">
                Cerrados ({{ $counts['closed'] }})
            </button>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-6 relative" wire:loading.class="opacity-50" wire:target="search, statusFilter, setStatusFilter">
        @forelse($courses as $course)
        <div class="course-card group bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-all hover:shadow-xl hover:shadow-gold-400/5">
            <div class="relative aspect-video overflow-hidden">
                @if($course->thumbnail_url)
                    <img src="{{ $course->thumbnail_url }}" class="cover-img w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" alt="{{ $course->title }}">
                @else
                    <div class="w-full h-full bg-gradient-to-br from-dark-hover to-dark-bg flex items-center justify-center">
                        <ion-icon wire:ignore name="videocam-outline" class="text-5xl text-gray-600"></ion-icon>
                    </div>
                @endif
                @php $badge = $course->status_badge; @endphp
                <div class="absolute top-3 right-3 {{ $badge['bg'] }} {{ $badge['text_color'] }} text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider">{{ $badge['text'] }}</div>
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center gap-2 transition-opacity duration-300">
                    @if(in_array($course->status, ['published', 'closed'], true))
                        <a href="{{ route('courses.show', $course->slug) }}" target="_blank" rel="noopener noreferrer" title="Ver curso" aria-label="Ver {{ $course->title }}" class="bg-dark-bg hover:bg-white text-white hover:text-black px-3 py-2 rounded-lg font-bold text-sm transform translate-y-4 group-hover:translate-y-0 transition-all">
                            <ion-icon wire:ignore name="eye-outline"></ion-icon>
                        </a>
                    @endif
                    <a href="{{ route('partner.courses.edit', $course->slug) }}" class="bg-gold-400 text-black px-4 py-2 rounded-lg font-bold text-sm transform translate-y-4 group-hover:translate-y-0 transition-transform">
                        <ion-icon wire:ignore name="create-outline" class="mr-1"></ion-icon> Editar
                    </a>
                    <form action="{{ route('partner.courses.destroy', $course->slug) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este curso? Esta acción también eliminará todos sus videos asociados.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg font-bold text-sm transform translate-y-4 group-hover:translate-y-0 transition-transform delay-75">
                            <ion-icon wire:ignore name="trash-outline"></ion-icon>
                        </button>
                    </form>
                </div>
            </div>
            <div class="p-5">
                <h3 class="font-bold text-white text-lg mb-2 line-clamp-1 group-hover:text-gold-400 transition-colors" title="{{ $course->title }}">{{ $course->title }}</h3>
                <div class="flex items-center gap-4 text-xs text-gray-400 mb-4">
                    <span class="flex items-center gap-1"><ion-icon wire:ignore name="people"></ion-icon> {{ number_format($course->students_count) }} Alumnos</span>
                    @if($course->status === 'published')
                        <span class="flex items-center gap-1"><ion-icon wire:ignore name="star" class="text-gold-400"></ion-icon> {{ number_format($course->rating, 1) }}</span>
                    @elseif($course->status === 'closed')
                        <span class="flex items-center gap-1"><ion-icon wire:ignore name="lock-closed-outline"></ion-icon> Acceso restringido</span>
                    @else
                        <span class="flex items-center gap-1"><ion-icon wire:ignore name="time"></ion-icon> En desarrollo</span>
                    @endif
                </div>
                <div class="flex items-center justify-between pt-4 border-t border-dark-border">
                    @if($course->is_free)
                        <span class="text-green-400 font-bold text-lg">Gratis</span>
                    @elseif($course->status === 'draft')
                        <span class="text-gray-500 font-bold text-lg line-through">${{ number_format($course->price, 2) }}</span>
                    @else
                        <span class="text-gold-400 font-bold text-lg">${{ number_format($course->price, 2) }}</span>
                    @endif
                    <p class="text-xs text-gray-500">{{ $course->updated_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>
        @empty
            @if($search || $statusFilter)
                <div class="col-span-full py-16 text-center text-gray-500">
                    <ion-icon wire:ignore name="search" class="text-4xl mb-2"></ion-icon>
                    <p>No se encontraron cursos con estos filtros.</p>
                </div>
            @endif
        @endforelse

        @if(!$search && !$statusFilter)
        <div wire:click="openModal" class="group border-2 border-dashed border-dark-border rounded-xl flex flex-col items-center justify-center p-8 cursor-pointer hover:border-gold-400 hover:bg-dark-card/30 transition-all h-full min-h-[300px]">
            <div class="w-16 h-16 rounded-full bg-dark-card border border-dark-border flex items-center justify-center mb-4 group-hover:scale-110 transition-transform group-hover:border-gold-400">
                <ion-icon wire:ignore name="add" class="text-3xl text-gray-400 group-hover:text-gold-400 transition-colors"></ion-icon>
            </div>
            <h3 class="font-bold text-gray-400 group-hover:text-white transition-colors">Crear Un Nuevo Curso desde Cero</h3>
            <p class="text-xs text-gray-600 mt-2 text-center group-hover:text-gray-400">Comienza a construir tu legado hoy mismo.</p>
        </div>
        @endif
    </div>

    @if($courses->hasPages())
    <div class="mt-8">
        {{ $courses->links() }}
    </div>
    @endif
    
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" wire:click="closeModal"></div>
        <div class="bg-dark-card border border-dark-border rounded-2xl p-8 w-full max-w-md shadow-2xl relative z-10 transition-all duration-300">
            <button wire:click="closeModal" class="absolute top-4 right-4 text-gray-400 hover:text-white"><ion-icon wire:ignore name="close" class="text-xl"></ion-icon></button>
            <h2 class="text-2xl font-bold text-white mb-2">¡Vamos a crear algo increíble! 🚀</h2>
            <p class="text-gray-400 text-sm mb-6">Dale un nombre a tu nuevo curso. Podrás cambiarlo después.</p>
            <form wire:submit="createCourse">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nombre del Curso</label>
                        <input type="text" wire:model="newTitle" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-gold-400 transition-colors" placeholder="Ej. Curso Definitivo de Marketing..." autofocus>
                        @error('newTitle') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Categoría Principal</label>
                        <select wire:model="newCategoryId" required class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gold-400 transition-colors appearance-none">
                            <option value="">Seleccionar categoría...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @if($category->children->count() > 0)
                                    @foreach($category->children as $child)
                                        <option value="{{ $child->id }}">↳ {{ $child->name }}</option>
                                    @endforeach
                                @endif
                            @endforeach
                        </select>
                        @error('newCategoryId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="mt-8 flex gap-3">
                    <button type="button" wire:click="closeModal" class="flex-1 py-3 rounded-xl border border-dark-border text-gray-400 font-bold hover:bg-dark-bg hover:text-white transition-all">Cancelar</button>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-gold-400 text-black font-bold hover:bg-gold-500 hover:scale-[1.02] transition-all shadow-lg shadow-gold-400/20" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="createCourse">Crear Curso</span>
                        <span wire:loading wire:target="createCourse"><ion-icon wire:ignore name="sync" class="animate-spin"></ion-icon> Creando...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    @if(session('success'))
    <div id="toast" class="fixed bottom-6 right-6 bg-dark-card border border-green-500 text-white px-6 py-3 rounded-lg shadow-2xl flex items-center gap-3 z-50 animate-fadeInUp">
        <ion-icon wire:ignore name="checkmark-circle" class="text-green-400 text-xl"></ion-icon>
        <span class="font-bold text-sm">{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="text-gray-400 hover:text-white ml-2"><ion-icon wire:ignore name="close"></ion-icon></button>
    </div>
    <script>setTimeout(() => document.getElementById('toast')?.remove(), 5000);</script>
    @endif
</div>
