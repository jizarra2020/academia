@if($this->featuredPost)
<div class="relative rounded-2xl overflow-hidden shadow-2xl mb-12 group h-[400px] md:h-[500px]">
    <img src="{{ $this->featuredPost->image_url }}" alt="{{ $this->featuredPost->title }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
    <div class="absolute inset-0 bg-gradient-to-t from-dark-bg via-dark-bg/60 to-transparent"></div>
    <div class="absolute bottom-0 left-0 p-6 md:p-10 max-w-3xl">
        @if($this->featuredPost->category)
        <span class="inline-block py-1 px-3 rounded bg-gold-400 text-black text-xs font-bold uppercase tracking-wider mb-4">
            {{ $this->featuredPost->category->name }}
        </span>
        @endif
        <a href="{{ route('blog.show', $this->featuredPost->slug) }}" class="block" wire:navigate>
            <h1 class="text-3xl md:text-5xl font-display font-bold text-white mb-4 leading-tight group-hover:text-gold-400 transition-colors cursor-pointer">
                {{ $this->featuredPost->title }}
            </h1>
        </a>
        <div class="flex items-center gap-4 text-sm text-gray-300">
            <div class="flex items-center gap-2">
                <img src="{{ $this->featuredPost->user->profile_photo_url }}" alt="{{ $this->featuredPost->user->name }}" class="w-8 h-8 rounded-full border border-gray-500" onerror="this.src='https://placehold.co/100/1e293b/white?text=User'">
                <span class="font-medium">{{ $this->featuredPost->user->name }}</span>
            </div>
            <span>•</span>
            <span>{{ $this->featuredPost->published_at->translatedFormat('d M, Y') }}</span>
            <span>•</span>
            <span class="flex items-center gap-1"><ion-icon wire:ignore name="time-outline"></ion-icon> {{ ceil(str_word_count(strip_tags($this->featuredPost->content)) / 200) }} min de lectura</span>
        </div>
    </div>
</div>
@endif
