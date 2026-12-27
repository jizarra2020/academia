@extends('layouts.admin')

@php
    $blockedWordList = collect(preg_split('/[\r\n,;]+/', $blockedWords) ?: [])
        ->map(fn ($word) => trim($word))
        ->filter()
        ->values();
@endphp

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white font-display">Gestión de Comentarios y Reseñas</h1>
                <p class="text-sm text-gray-500">Moderación centralizada para servicios y futuros módulos del sitio.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="border-b border-dark-border">
            <nav class="flex gap-6">
                <a
                    href="{{ route('admin.comments.index', array_merge(request()->except('page'), ['mode' => 'comments'])) }}"
                    class="flex items-center gap-2 border-b-2 px-2 py-4 text-sm font-bold transition-colors {{ $mode === 'comments' ? 'border-gold-400 text-gold-400' : 'border-transparent text-gray-500 hover:text-white' }}"
                >
                    <ion-icon name="chatbubble-ellipses-outline"></ion-icon>
                    Solo comentarios
                </a>
                <a
                    href="{{ route('admin.comments.index', array_merge(request()->except('page'), ['mode' => 'reviews'])) }}"
                    class="flex items-center gap-2 border-b-2 px-2 py-4 text-sm font-bold transition-colors {{ $mode === 'reviews' ? 'border-gold-400 text-gold-400' : 'border-transparent text-gray-500 hover:text-white' }}"
                >
                    <ion-icon name="star-outline"></ion-icon>
                    Comentarios con reseñas
                </a>
            </nav>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-dark-border bg-dark-card p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-gray-500">Solo comentarios</p>
                <p class="mt-2 text-2xl font-bold text-white">{{ number_format($stats['comments']) }}</p>
            </div>
            <div class="rounded-xl border border-dark-border bg-dark-card p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-gray-500">Comentarios con reseña</p>
                <p class="mt-2 text-2xl font-bold text-white">{{ number_format($stats['reviews']) }}</p>
            </div>
            <div class="rounded-xl border border-dark-border bg-dark-card p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-gray-500">Pendientes</p>
                <p class="mt-2 text-2xl font-bold text-amber-400">{{ number_format($stats['pending']) }}</p>
            </div>
            <div class="rounded-xl border border-dark-border bg-dark-card p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-gray-500">Promedio reseñas</p>
                <p class="mt-2 text-2xl font-bold text-gold-400">{{ number_format($stats['average_rating'], 1) }}</p>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
            <div class="space-y-6">
                <form method="GET" action="{{ route('admin.comments.index') }}" class="flex flex-col gap-4 rounded-xl border border-dark-border bg-dark-card p-4 lg:flex-row lg:items-center">
                    <input type="hidden" name="mode" value="{{ $mode }}">
                    <div class="relative flex-1">
                        <ion-icon name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
                        <input
                            type="text"
                            name="search"
                            value="{{ $filters['search'] }}"
                            placeholder="Buscar por usuario o contenido..."
                            class="w-full rounded-lg border border-dark-border bg-dark-bg py-2.5 pl-10 pr-4 text-sm text-white focus:border-gold-400 focus:outline-none"
                        >
                    </div>
                    <select name="type" class="rounded-lg border border-dark-border bg-dark-bg px-4 py-2.5 text-sm text-gray-300 focus:border-gold-400 focus:outline-none">
                        <option value="">Todos los módulos</option>
                        <option value="service" @selected($filters['type'] === 'service')>Servicios</option>
                        <option value="course" @selected($filters['type'] === 'course')>Cursos</option>
                        <option value="blog" @selected($filters['type'] === 'blog')>Blog</option>
                        <option value="prompt" @selected($filters['type'] === 'prompt')>Prompts</option>
                        <option value="resource" @selected($filters['type'] === 'resource')>Recursos</option>
                    </select>
                    <select name="status" class="rounded-lg border border-dark-border bg-dark-bg px-4 py-2.5 text-sm text-gray-300 focus:border-gold-400 focus:outline-none">
                        <option value="">Todos los estados</option>
                        <option value="pending" @selected($filters['status'] === 'pending')>Pendiente</option>
                        <option value="approved" @selected($filters['status'] === 'approved')>Aprobado</option>
                        <option value="rejected" @selected($filters['status'] === 'rejected')>Rechazado</option>
                    </select>
                    <div class="flex gap-3">
                        <button type="submit" class="rounded-lg bg-gold-400 px-4 py-2.5 text-sm font-bold text-black hover:bg-gold-500 transition-colors">
                            Filtrar
                        </button>
                        <a href="{{ route('admin.comments.index', ['mode' => $mode]) }}" class="rounded-lg border border-dark-border px-4 py-2.5 text-sm font-bold text-gray-300 hover:bg-dark-hover hover:text-white transition-colors">
                            Limpiar
                        </a>
                    </div>
                </form>

                <div class="space-y-4">
                    @forelse($comments as $comment)
                        @php
                            $statusClasses = match ($comment->status) {
                                \App\Models\Comment::STATUS_APPROVED => 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300',
                                \App\Models\Comment::STATUS_REJECTED => 'border-rose-500/30 bg-rose-500/10 text-rose-300',
                                default => 'border-amber-500/30 bg-amber-500/10 text-amber-300',
                            };
                            $contentTitle = $comment->commentable->title ?? $comment->commentable->name ?? 'Contenido eliminado';
                        @endphp

                        <article class="rounded-xl border border-dark-border bg-dark-card p-5">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2 mb-3">
                                        <span class="text-sm font-bold text-white">{{ $comment->user->name }}</span>
                                        <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide {{ $statusClasses }}">
                                            {{ $comment->status }}
                                        </span>
                                        <span class="rounded-full border border-dark-border bg-dark-bg px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide text-gray-400">
                                            {{ $comment->commentableLabel() }}
                                        </span>
                                        <span class="text-xs text-gray-500">{{ $comment->created_at->translatedFormat('d M Y H:i') }}</span>
                                    </div>

                                    <div class="mb-3">
                                        <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Contenido relacionado</p>
                                        <p class="text-sm font-medium text-gray-300">{{ $contentTitle }}</p>
                                    </div>

                                    @if($comment->rating)
                                        <div class="mb-3 flex items-center gap-1 text-gold-400">
                                            @for($star = 1; $star <= 5; $star++)
                                                <ion-icon name="{{ $star <= $comment->rating ? 'star' : 'star-outline' }}"></ion-icon>
                                            @endfor
                                        </div>
                                    @endif

                                    <p class="text-sm leading-relaxed text-gray-300">{{ $comment->content }}</p>

                                    @if($comment->replies->isNotEmpty())
                                        <div class="mt-4 space-y-3 border-t border-dark-border pt-4">
                                            @foreach($comment->replies as $reply)
                                                <div class="rounded-lg border border-dark-border bg-dark-bg px-4 py-3">
                                                    <div class="mb-1 flex items-center gap-2">
                                                        <span class="text-xs font-bold text-gold-400">{{ $reply->user->name }}</span>
                                                        <span class="text-[11px] text-gray-500">{{ $reply->created_at->translatedFormat('d M Y H:i') }}</span>
                                                    </div>
                                                    <p class="text-sm text-gray-300">{{ $reply->content }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="w-full max-w-xs space-y-3">
                                    @if($comment->status !== \App\Models\Comment::STATUS_APPROVED)
                                        <form method="POST" action="{{ route('admin.comments.status.update', $comment) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="w-full rounded-lg bg-emerald-500/15 px-4 py-2.5 text-sm font-bold text-emerald-300 hover:bg-emerald-500/25 transition-colors">
                                                Aprobar
                                            </button>
                                        </form>
                                    @endif

                                    @if($comment->status !== \App\Models\Comment::STATUS_PENDING)
                                        <form method="POST" action="{{ route('admin.comments.status.update', $comment) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="pending">
                                            <button type="submit" class="w-full rounded-lg bg-amber-500/15 px-4 py-2.5 text-sm font-bold text-amber-300 hover:bg-amber-500/25 transition-colors">
                                                Marcar en revisión
                                            </button>
                                        </form>
                                    @endif

                                    @if($comment->status !== \App\Models\Comment::STATUS_REJECTED)
                                        <form method="POST" action="{{ route('admin.comments.status.update', $comment) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="w-full rounded-lg bg-rose-500/15 px-4 py-2.5 text-sm font-bold text-rose-300 hover:bg-rose-500/25 transition-colors">
                                                Rechazar
                                            </button>
                                        </form>
                                    @endif

                                    <details class="rounded-lg border border-dark-border bg-dark-bg p-3">
                                        <summary class="cursor-pointer text-sm font-bold text-white">Responder</summary>
                                        <form method="POST" action="{{ route('admin.comments.reply', $comment) }}" class="mt-3 space-y-3">
                                            @csrf
                                            <textarea
                                                name="content"
                                                rows="4"
                                                class="w-full rounded-lg border border-dark-border bg-dark-card px-3 py-2 text-sm text-white focus:border-gold-400 focus:outline-none"
                                                placeholder="Escribe una respuesta..."
                                            ></textarea>
                                            <button type="submit" class="w-full rounded-lg bg-gold-400 px-4 py-2.5 text-sm font-bold text-black hover:bg-gold-500 transition-colors">
                                                Enviar respuesta
                                            </button>
                                        </form>
                                    </details>

                                    <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('¿Eliminar este comentario y sus respuestas?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full rounded-lg bg-rose-500/15 px-4 py-2.5 text-sm font-bold text-rose-300 hover:bg-rose-500/25 transition-colors">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-xl border border-dark-border bg-dark-card px-6 py-10 text-center text-gray-500">
                            No hay registros para este modo con los filtros actuales.
                        </div>
                    @endforelse
                </div>

                <div>
                    {{ $comments->links() }}
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-xl border border-dark-border bg-dark-card p-5 xl:sticky xl:top-6">
                    <div class="mb-4">
                        <h2 class="text-lg font-bold text-white">Moderación automática</h2>
                        <p class="mt-1 text-sm text-gray-500">Si una reseña contiene una de estas palabras, entrará en revisión automáticamente.</p>
                    </div>

                    <form method="POST" action="{{ route('admin.comments.settings.update') }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="comments_blocked_words" class="mb-2 block text-xs font-bold uppercase tracking-wide text-gray-500">
                                Palabras bloqueadas
                            </label>
                            <textarea
                                id="comments_blocked_words"
                                name="comments_blocked_words"
                                rows="8"
                                class="w-full rounded-lg border border-dark-border bg-dark-bg px-4 py-3 text-sm text-white focus:border-gold-400 focus:outline-none"
                                placeholder="Ejemplo: estafa, fraude, scam"
                            >{{ old('comments_blocked_words', $blockedWords) }}</textarea>
                            <p class="mt-2 text-xs text-gray-500">Puedes separar por comas, saltos de línea o punto y coma.</p>
                        </div>

                        <button type="submit" class="w-full rounded-lg bg-gold-400 px-4 py-2.5 text-sm font-bold text-black hover:bg-gold-500 transition-colors">
                            Guardar filtros
                        </button>
                    </form>

                    @if($blockedWordList->isNotEmpty())
                        <div class="mt-5 border-t border-dark-border pt-5">
                            <p class="mb-3 text-xs font-bold uppercase tracking-wide text-gray-500">Activas ahora</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($blockedWordList as $word)
                                    <span class="rounded-full border border-dark-border bg-dark-bg px-3 py-1 text-xs font-bold text-gray-300">{{ $word }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
