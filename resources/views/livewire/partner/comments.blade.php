<div>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Comentarios y Reseñas</h1>
            <p class="text-gray-400 text-sm">Administra las opiniones de tus estudiantes y clientes.</p>
        </div>
    </div>


    <div class="flex flex-col sm:flex-row flex-wrap items-center justify-between gap-4 mb-6 bg-dark-card border border-dark-border p-4 rounded-xl sticky top-0 z-10 shadow-lg shadow-black/20">
        <div class="flex gap-2 p-1 bg-dark-bg/50 rounded-lg w-full sm:w-auto overflow-x-auto">
            <button wire:click="filterBy('all')" class="px-4 py-2 rounded-lg text-sm font-medium transition-all hover:text-white {{ $filterType === 'all' ? 'text-gold-400 bg-dark-hover' : 'text-gray-400' }}">Todos</button>
            <button wire:click="filterBy('course')" class="px-4 py-2 rounded-lg text-sm font-medium transition-all hover:text-white {{ $filterType === 'course' ? 'text-gold-400 bg-dark-hover' : 'text-gray-400' }}">Cursos</button>
            <button wire:click="filterBy('blog')" class="px-4 py-2 rounded-lg text-sm font-medium transition-all hover:text-white {{ $filterType === 'blog' ? 'text-gold-400 bg-dark-hover' : 'text-gray-400' }}">Blogs</button>
            <button wire:click="filterBy('service')" class="px-4 py-2 rounded-lg text-sm font-medium transition-all hover:text-white {{ $filterType === 'service' ? 'text-gold-400 bg-dark-hover' : 'text-gray-400' }}">Servicios</button>
        </div>
        <div class="relative w-full sm:w-64">
            <ion-icon name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar en comentarios..." class="w-full pl-10 pr-4 py-2 bg-dark-bg border border-dark-border rounded-lg text-sm text-white focus:outline-none focus:border-gold-400 transition-colors">
        </div>
    </div>


    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-dark-card border border-dark-border p-4 rounded-xl flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs uppercase font-bold">Total Comentarios</p>
                <h3 class="text-2xl font-bold text-white mt-1">{{ number_format($stats['total']) }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-500">
                <ion-icon name="chatbubbles" class="text-xl"></ion-icon>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border p-4 rounded-xl flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs uppercase font-bold">Sin Responder</p>
                <h3 class="text-2xl font-bold text-gold-400 mt-1">{{ $stats['unanswered'] }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-gold-400/10 flex items-center justify-center text-gold-400">
                <ion-icon name="alert-circle" class="text-xl"></ion-icon>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border p-4 rounded-xl flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs uppercase font-bold">Valoración Promedio</p>
                <h3 class="text-2xl font-bold text-green-500 mt-1">{{ number_format($stats['average_rating'], 1) }} <span class="text-xs text-gray-500 font-normal">/ 5.0</span></h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-green-500/10 flex items-center justify-center text-green-500">
                <ion-icon name="star" class="text-xl"></ion-icon>
            </div>
        </div>
    </div>


    @if (session()->has('message'))
        <div class="mb-6 bg-dark-card border border-gold-400 text-white px-6 py-3 rounded-lg shadow-2xl flex items-center gap-3 animate-fade-in">
            <ion-icon name="checkmark-circle" class="text-gold-400 text-xl"></ion-icon>
            <span class="font-bold text-sm">{{ session('message') }}</span>
        </div>
    @endif


    <div class="space-y-4">
        @forelse($comments as $comment)
            @php
                $typeLabel = match($comment->commentable_type) {
                    'App\\Models\\Course' => 'Curso: ' . ($comment->commentable->title ?? 'N/A'),
                    'App\\Models\\BlogPost' => 'Blog: ' . ($comment->commentable->title ?? 'N/A'),
                    'App\\Models\\Service' => 'Servicio: ' . ($comment->commentable->title ?? 'N/A'),
                    'App\\Models\\Prompt' => 'Prompt: ' . ($comment->commentable->title ?? 'N/A'),
                    'App\\Models\\Resource' => 'Recurso: ' . ($comment->commentable->title ?? 'N/A'),
                    default => 'Producto',
                };

                $badgeColor = match($comment->commentable_type) {
                    'App\\Models\\Course' => 'bg-blue-500/20 text-blue-400 border-blue-500/30',
                    'App\\Models\\BlogPost' => 'bg-purple-500/20 text-purple-400 border-purple-500/30',
                    'App\\Models\\Service' => 'bg-green-500/20 text-green-400 border-green-500/30',
                    'App\\Models\\Prompt' => 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30',
                    'App\\Models\\Resource' => 'bg-pink-500/20 text-pink-400 border-pink-500/30',
                    default => 'bg-gray-500/20 text-gray-400 border-gray-500/30',
                };

                $hasReplies = $comment->replies->count() > 0;
            @endphp

            <div class="bg-dark-card border border-dark-border rounded-xl p-5 hover:border-gold-400/30 transition-all group animate-fade-in-up">
                <div class="flex items-start gap-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name) }}&background=random" class="w-10 h-10 rounded-full object-cover border border-dark-border">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                            <div class="flex items-center gap-2">
                                <h4 class="text-white font-bold text-sm bg-clip-text text-transparent bg-gradient-to-r from-white to-gray-400">{{ $comment->user->name }}</h4>
                                <div class="w-2 h-2 rounded-full {{ $comment->status === 'approved' ? 'bg-green-500' : 'bg-orange-500 animate-pulse' }}" title="{{ $comment->status === 'approved' ? 'Aprobado' : 'Pendiente' }}"></div>
                                <span class="text-xs text-gray-500">• {{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                @if($hasReplies)
                                    <span class="text-[10px] bg-dark-bg border border-dark-border px-2 py-0.5 rounded text-gray-400 flex items-center gap-1">
                                        <ion-icon name="return-down-forward"></ion-icon> Respondido
                                    </span>
                                @endif
                                <span class="text-[10px] px-2 py-0.5 rounded border {{ $badgeColor }} font-bold uppercase tracking-wide">{{ $typeLabel }}</span>
                            </div>
                        </div>

                        @if($comment->rating)
                            <div class="flex items-center gap-1 mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <ion-icon name="{{ $i <= $comment->rating ? 'star' : 'star-outline' }}" class="{{ $i <= $comment->rating ? 'text-yellow-400' : 'text-gray-600' }} text-xs"></ion-icon>
                                @endfor
                            </div>
                        @endif

                        <p class="text-gray-300 text-sm leading-relaxed mb-3">{{ $comment->content }}</p>

                        @if($hasReplies)
                            @foreach($comment->replies as $reply)
                                <div class="bg-dark-bg/50 border-l-2 border-gold-400 p-3 rounded-r-lg mb-3">
                                    <p class="text-xs text-gray-400">
                                        <span class="text-gold-400 font-bold">{{ $reply->user->name }}:</span> {{ $reply->content }}
                                    </p>
                                    <span class="text-[10px] text-gray-500 mt-1 block">{{ $reply->created_at->diffForHumans() }}</span>
                                </div>
                            @endforeach
                        @endif

                        <div class="flex items-center gap-3 pt-3 border-t border-dark-border opacity-60 group-hover:opacity-100 transition-opacity">
                            <button wire:click="openReplyModal({{ $comment->id }})" class="text-xs font-bold text-gray-400 hover:text-white flex items-center gap-1 hover:bg-dark-hover px-2 py-1 rounded transition-colors">
                                <ion-icon name="arrow-undo"></ion-icon> Responder
                            </button>
                            @if($comment->status === 'pending')
                                <button wire:click="approveComment({{ $comment->id }})" class="text-xs font-bold text-green-500 hover:text-green-400 flex items-center gap-1 hover:bg-green-500/10 px-2 py-1 rounded transition-colors">
                                    <ion-icon name="checkmark-circle"></ion-icon> Aprobar
                                </button>
                            @endif
                            <button wire:click="deleteComment({{ $comment->id }})" wire:confirm="¿Estás seguro de eliminar este comentario?" class="text-xs font-bold text-red-500 hover:text-red-400 flex items-center gap-1 hover:bg-red-500/10 px-2 py-1 rounded transition-colors ml-auto">
                                <ion-icon name="trash"></ion-icon> Eliminar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12 text-gray-500">
                <ion-icon name="chatbox-ellipses-outline" class="text-4xl mb-2"></ion-icon>
                <p>No hay comentarios {{ $filterType !== 'all' ? 'en esta categoría' : 'aún' }}.</p>
            </div>
        @endforelse
    </div>


    <div class="mt-8">
        {{ $comments->links() }}
    </div>


    @if($replyModalOpen && $replyingTo)
        <div class="fixed inset-0 z-50">
            <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" wire:click="closeReplyModal"></div>
            <div class="fixed inset-0 flex items-center justify-center p-4">
                <div class="bg-dark-card border border-dark-border rounded-2xl w-full max-w-lg transform scale-100 opacity-100 transition-all duration-300">
                    <div class="p-6 border-b border-dark-border">
                        <h3 class="text-xl font-bold text-white">Responder Comentario</h3>
                        <p class="text-sm text-gray-400 mt-1">Estás respondiendo a <span class="text-gold-400 font-bold">{{ $replyingTo->user->name }}</span></p>
                    </div>
                    <div class="p-6">
                        <div class="bg-dark-bg p-4 rounded-lg mb-4 border border-dark-border">
                            <p class="text-sm text-gray-400 italic">"{{ $replyingTo->content }}"</p>
                        </div>
                        <textarea wire:model="replyText" rows="4" class="w-full bg-dark-bg border border-dark-border rounded-xl p-4 text-white focus:outline-none focus:border-gold-400 custom-scrollbar resize-none" placeholder="Escribe tu respuesta aquí..."></textarea>
                        @error('replyText') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="p-6 border-t border-dark-border flex justify-end gap-3 bg-dark-bg/50 rounded-b-2xl">
                        <button wire:click="closeReplyModal" class="px-4 py-2 rounded-lg text-sm font-bold text-gray-400 hover:text-white transition-colors">Cancelar</button>
                        <button wire:click="sendReply" class="px-4 py-2 bg-gold-400 text-black rounded-lg text-sm font-bold hover:bg-gold-500 transition-colors shadow-lg shadow-gold-400/20">Enviar Respuesta</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
