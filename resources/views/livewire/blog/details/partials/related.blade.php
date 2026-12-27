@if($this->relatedPosts->isNotEmpty())
<div class="bg-dark-card rounded-2xl p-6 sm:p-8 shadow-xl border border-gray-700/50 mt-8">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-700">
        <h3 class="text-lg font-bold text-white flex items-center gap-2">
            <ion-icon wire:ignore name="albums-outline" class="text-gold-400"></ion-icon> Artículos Relacionados
        </h3>
        <a href="{{ route('blog.index') }}" class="text-gold-400 hover:text-white transition-colors text-sm font-bold flex items-center gap-1" wire:navigate>
            Ver todos <ion-icon wire:ignore name="arrow-forward"></ion-icon>
        </a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($this->relatedPosts as $related)
        <a href="{{ route('blog.show', $related->slug) }}" class="group block bg-dark-bg rounded-xl border border-gray-700 hover:border-gold-400/50 transition-colors overflow-hidden h-full flex flex-col" wire:key="related-{{ $related->id }}" wire:navigate>
            <div class="relative h-40 w-full shrink-0">
                <img src="{{ $related->image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $related->title }}">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-transparent transition-colors"></div>
                @if($related->category)
                    <span class="absolute top-3 left-3 bg-gold-400 text-black text-[9px] font-bold px-2 py-1 rounded uppercase tracking-wider shadow-lg">{{ $related->category->name }}</span>
                @endif
            </div>
            <div class="p-4 flex flex-col flex-1">
                <h4 class="text-sm font-bold text-gray-200 group-hover:text-gold-400 line-clamp-2 transition-colors mb-2 flex-1">{{ $related->title }}</h4>
                <div class="flex items-center justify-between text-[11px] text-gray-500 font-medium mt-auto">
                    <span class="flex items-center gap-1"><ion-icon wire:ignore name="calendar-outline"></ion-icon> {{ $related->published_at->format('d M') }}</span>
                    <span class="flex items-center gap-1"><ion-icon wire:ignore name="heart" class="text-red-400"></ion-icon> {{ $related->likes ?? 0 }}</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endif
