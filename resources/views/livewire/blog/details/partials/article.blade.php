<article class="bg-dark-card rounded-2xl overflow-hidden shadow-2xl border border-gray-700/50">
    <div class="relative h-64 sm:h-80 w-full group">
        <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-dark-card to-transparent opacity-90"></div>
        <div class="absolute bottom-4 left-4 sm:bottom-6 sm:left-6">
            @if($post->category)
            <span class="bg-gold-400 text-black text-[10px] font-bold px-2 py-1 rounded mb-3 inline-block uppercase tracking-wider shadow-lg">{{ $post->category->name }}</span>
            @endif
            <h1 class="text-2xl sm:text-3xl font-bold text-white leading-tight font-display mb-2 drop-shadow-md">
                {{ $post->title }}
            </h1>
        </div>
    </div>
    <div class="p-6 sm:p-8 pt-2">
        <div class="flex items-center justify-between mb-8 pb-6 border-b border-gray-700">
            <div class="flex items-center gap-3">
                <img src="{{ $post->user->profile_photo_url }}" alt="{{ $post->user->name }}" class="w-10 h-10 rounded-full border-2 border-gold-400" onerror="this.src='https://placehold.co/100/1e293b/white?text=User'">
                <div>
                    <div class="text-white font-bold text-sm">{{ $post->user->name }}</div>
                    <div class="text-gray-500 text-xs flex items-center gap-1">
                        <span>{{ $post->published_at->translatedFormat('d M, Y') }}</span> • <span>{{ ceil(str_word_count(strip_tags($post->content)) / 200) }} min lectura</span>
                    </div>
                </div>
            </div>
            <div class="flex gap-2">
                <button class="w-8 h-8 rounded-full bg-dark-bg hover:bg-dark-hover text-gray-400 hover:text-gold-400 flex items-center justify-center transition-colors">
                    <ion-icon wire:ignore name="share-social-outline"></ion-icon>
                </button>
                <button class="w-8 h-8 rounded-full bg-dark-bg hover:bg-dark-hover text-gray-400 hover:text-gold-400 flex items-center justify-center transition-colors">
                    <ion-icon wire:ignore name="bookmark-outline"></ion-icon>
                </button>
            </div>
        </div>
        <x-ui.rich-text class="max-w-none text-gray-300 font-serif">
             {!! $post->content !!}
        </x-ui.rich-text>
        <div class="mt-8 pt-6 border-t border-gray-700 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <ion-icon wire:ignore name="pricetags-outline" class="text-gold-400 text-sm"></ion-icon>
                @if($post->tags)
                    @foreach(explode(',', $post->tags) as $tag)
                    <a href="#" class="text-gray-400 hover:text-white text-xs bg-dark-bg px-2 py-1 rounded transition-colors" wire:key="tag-{{ trim($tag) }}">#{{ trim($tag) }}</a>
                    @endforeach
                @endif
            </div>
            <div class="flex items-center gap-4">
                <button class="flex items-center gap-2 text-gray-400 hover:text-red-500 transition-colors group">
                    <ion-icon wire:ignore name="heart" class="text-lg group-hover:scale-110 transition-transform"></ion-icon>
                    <span class="text-sm font-bold">{{ $post->likes ?? 0 }}</span>
                </button>
                <button class="flex items-center gap-2 text-gray-400 hover:text-white transition-colors">
                    <ion-icon wire:ignore name="chatbubble" class="text-lg"></ion-icon>
                    <span class="text-sm font-bold">{{ $this->comments->count() }}</span>
                </button>
            </div>
        </div>
    </div>
</article>
