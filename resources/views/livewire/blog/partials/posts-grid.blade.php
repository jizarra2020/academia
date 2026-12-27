<div class="lg:col-span-2 space-y-10">
    <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
        @forelse($posts as $post)
        <article wire:key="post-{{ $post->id }}" class="bg-dark-card rounded-xl overflow-hidden border border-gray-800 hover:border-gold-400/50 transition-all group hover:shadow-lg hover:shadow-gold-400/5 flex flex-col h-full">
            <a href="{{ route('blog.show', $post->slug) }}" class="block h-full flex flex-col" wire:navigate>
                <div class="h-48 overflow-hidden relative">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    @if($post->category)
                    <div class="absolute top-4 left-4">
                        <span class="bg-purple-600 text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wide">{{ $post->category->name }}</span>
                    </div>
                    @endif
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <h2 class="text-xl font-bold text-white mb-3 group-hover:text-gold-400 transition-colors line-clamp-2">
                        {{ $post->title }}
                    </h2>
                    <p class="text-gray-400 text-sm mb-4 line-clamp-3 flex-1">
                        {{ $post->excerpt }}
                    </p>
                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-700/50 text-xs text-gray-500">
                        <span>{{ $post->published_at->diffForHumans() }}</span>
                        <span class="font-bold text-white hover:text-gold-400 flex items-center gap-1 transition-colors">
                            Leer más <ion-icon wire:ignore name="arrow-forward"></ion-icon>
                        </span>
                    </div>
                </div>
            </a>
        </article>
        @empty
        <div class="col-span-full text-center py-12">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-800 mb-4">
                <ion-icon wire:ignore name="search-outline" class="text-2xl text-gray-400"></ion-icon>
            </div>
            <h3 class="text-xl font-bold text-white mb-2">No se encontraron artículos</h3>
            <p class="text-gray-400">Intenta buscar con otros términos o cambia la categoría.</p>
        </div>
        @endforelse
    </div>
    <div class="mt-12">
        {{ $posts->links() }}
    </div>
</div>
