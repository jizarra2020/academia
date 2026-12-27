<div>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Reseñas y Calificaciones</h1>
            <p class="text-gray-400 text-sm">Monitorea la satisfacción de tus estudiantes.</p>
        </div>
        <div class="flex gap-3">
            <button class="flex items-center gap-2 px-4 py-2 bg-dark-card border border-dark-border rounded-lg text-sm font-medium hover:border-gold-400 transition-colors">
                <ion-icon name="download-outline"></ion-icon> Exportar
            </button>
        </div>
    </div>


    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-dark-card border border-dark-border p-6 rounded-xl flex flex-col items-center justify-center text-center">
            <div class="w-20 h-20 rounded-full bg-gold-400/10 flex items-center justify-center mb-3">
                <ion-icon name="star" class="text-4xl text-gold-400"></ion-icon>
            </div>
            <h2 class="text-4xl font-bold text-white">{{ number_format($stats['average'], 1) }}</h2>
            <div class="flex items-center gap-1 my-2">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= floor($stats['average']))
                        <ion-icon name="star" class="text-gold-400 text-sm"></ion-icon>
                    @elseif($i - 0.5 <= $stats['average'])
                        <ion-icon name="star-half" class="text-gold-400 text-sm"></ion-icon>
                    @else
                        <ion-icon name="star-outline" class="text-gray-600 text-sm"></ion-icon>
                    @endif
                @endfor
            </div>
            <p class="text-sm text-gray-400">Basado en {{ number_format($stats['total']) }} reseñas</p>
        </div>

        <div class="lg:col-span-2 bg-dark-card border border-dark-border p-6 rounded-xl flex flex-col justify-center">
            <h3 class="font-bold text-white mb-6 flex items-center gap-2">
                <ion-icon name="analytics-outline"></ion-icon> Distribución de Calificaciones
            </h3>
            <div class="space-y-3">
                @foreach($stats['distribution'] as $rating => $data)
                    <div class="flex items-center gap-4 text-sm">
                        <span class="w-8 font-bold text-right flex items-center justify-end gap-1">
                            {{ $rating }} <ion-icon name="star" class="text-xs text-gray-500"></ion-icon>
                        </span>
                        <progress value="{{ $data['percentage'] }}" max="100" class="star-bar w-full h-2 rounded-full overflow-hidden bg-dark-bg"></progress>
                        <span class="w-12 text-gray-400 text-xs">{{ $data['percentage'] }}%</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>


    <div class="flex flex-col sm:flex-row gap-4 mb-6 sticky top-0 bg-dark-bg/95 backdrop-blur-sm z-10 py-2">
        <div class="relative flex-1">
            <ion-icon name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar por usuario o contenido..." class="w-full pl-10 pr-4 py-2.5 bg-dark-card border border-dark-border rounded-lg text-sm text-white focus:outline-none focus:border-gold-400 transition-colors shadow-sm">
        </div>
        <select wire:model.live="ratingFilter" class="bg-dark-card border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 cursor-pointer hover:text-white transition-colors">
            <option value="all">Todas las Estrellas</option>
            <option value="5">5 Estrellas</option>
            <option value="4">4 Estrellas</option>
            <option value="3">3 Estrellas</option>
            <option value="low">Menos de 3</option>
        </select>
        <select wire:model.live="sortBy" class="bg-dark-card border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 cursor-pointer hover:text-white transition-colors">
            <option value="recent">Más Recientes</option>
            <option value="oldest">Más Antiguas</option>
        </select>
    </div>


    @if (session()->has('message'))
        <div class="mb-6 bg-dark-card border border-gold-400 text-white px-6 py-3 rounded-lg shadow-2xl flex items-center gap-3 animate-fade-in">
            <ion-icon name="star" class="text-gold-400 text-xl"></ion-icon>
            <span class="font-bold text-sm">{{ session('message') }}</span>
        </div>
    @endif


    <div class="grid grid-cols-1 gap-4">
        @forelse($reviews as $review)
            @php
                $productName = match($review->commentable_type) {
                    'App\\Models\\Course' => $review->commentable->title ?? 'Curso',
                    'App\\Models\\BlogPost' => $review->commentable->title ?? 'Blog',
                    'App\\Models\\Service' => $review->commentable->title ?? 'Servicio',
                    'App\\Models\\Prompt' => $review->commentable->title ?? 'Prompt',
                    'App\\Models\\Resource' => $review->commentable->title ?? 'Recurso',
                    default => 'Producto',
                };
            @endphp

            <div class="bg-dark-card border border-dark-border p-5 rounded-xl hover:shadow-lg hover:shadow-black/20 transition-all group">
                <div class="flex flex-col md:flex-row md:items-start gap-4">
                    <div class="flex-shrink-0">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($review->user->name) }}&background=random" class="w-12 h-12 rounded-full object-cover border-2 border-dark-border">
                    </div>
                    <div class="flex-1 w-full">
                        <div class="flex flex-wrap justify-between items-start gap-2 mb-2">
                            <div>
                                <h4 class="text-white font-bold text-base">{{ $review->user->name }}</h4>
                                <p class="text-xs text-gold-400 font-medium uppercase tracking-wide mt-0.5">{{ $productName }}</p>
                            </div>
                            <span class="text-xs text-gray-500 flex items-center gap-1">
                                <ion-icon name="calendar-outline"></ion-icon> {{ $review->created_at->format('d M, Y') }}
                            </span>
                        </div>
                        <div class="flex items-center gap-1 mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                <ion-icon name="{{ $i <= $review->rating ? 'star' : 'star-outline' }}" class="{{ $i <= $review->rating ? 'text-gold-400' : 'text-gray-600' }} text-sm"></ion-icon>
                            @endfor
                        </div>
                        <div class="relative">
                            <ion-icon name="quote" class="absolute -top-2 -left-2 text-4xl text-gray-600/20 z-0"></ion-icon>
                            <p class="text-gray-300 text-sm leading-relaxed relative z-10 italic">"{{ $review->content }}"</p>
                        </div>

                        <div class="flex items-center gap-3 mt-4 pt-4 border-t border-dark-border opacity-80 group-hover:opacity-100 transition-opacity">
                            <button wire:click="toggleFeatured({{ $review->id }})" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-xs font-bold transition-all text-gray-500 border-gray-600 hover:text-white hover:border-gray-400">
                                <ion-icon name="star-outline"></ion-icon>
                                Destacar
                            </button>
                            <button class="flex items-center gap-1.5 px-3 py-1.5 text-gray-400 hover:text-white transition-colors text-xs font-bold ml-auto">
                                <ion-icon name="share-social"></ion-icon> Compartir
                            </button>
                            <button class="flex items-center gap-1.5 px-3 py-1.5 text-red-500 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-colors text-xs font-bold">
                                <ion-icon name="flag"></ion-icon> Reportar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-10 text-gray-500">
                <ion-icon name="star-outline" class="text-4xl mb-2"></ion-icon>
                <p>No hay reseñas {{ $ratingFilter !== 'all' ? 'con este filtro' : 'aún' }}.</p>
            </div>
        @endforelse
    </div>


    <div class="mt-8">
        {{ $reviews->links() }}
    </div>

    <style>
        .star-bar::-webkit-progress-bar { background-color: #334155; border-radius: 999px; }
        .star-bar::-webkit-progress-value { background-color: #ffc800; border-radius: 999px; }
        .star-bar::-moz-progress-bar { background-color: #ffc800; border-radius: 999px; }
    </style>
</div>
