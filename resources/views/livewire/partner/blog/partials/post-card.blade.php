@php
    $categoryColors = [
        'blue' => 'bg-blue-600/90',
        'green' => 'bg-green-600/90',
        'purple' => 'bg-purple-600/90',
        'red' => 'bg-red-600/90',
        'yellow' => 'bg-yellow-600/90',
    ];
    $colors = array_values($categoryColors);
    $colorClass = $colors[($post->category_id ?? 0) % count($colors)];
@endphp
<div class="blog-card bg-dark-card border border-dark-border rounded-xl overflow-hidden group hover:border-gold-400/50 transition-all hover:shadow-xl hover:shadow-gold-400/5">
    <div class="relative h-48 overflow-hidden">
        @if($post->image_path)
        <img src="{{ $post->image_url ?? asset('storage/' . $post->image_path) }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="{{ $post->title }}">
        @else
        <div class="w-full h-full bg-gradient-to-br from-dark-hover to-dark-bg flex items-center justify-center">
            <ion-icon wire:ignore name="document-text" class="text-4xl text-gray-600"></ion-icon>
        </div>
        @endif
        <div class="absolute top-3 left-3">
            <span class="{{ $colorClass }} text-white text-[10px] font-bold px-2 py-1 rounded">{{ $post->category->name ?? 'Sin categoría' }}</span>
        </div>
        <div class="absolute top-3 right-3">
            @php
                $statusBadges = [
                    'published' => ['bg' => 'bg-green-500', 'text' => 'Publicado'],
                    'pending' => ['bg' => 'bg-yellow-500', 'text' => 'En Revisión'],
                    'draft' => ['bg' => 'bg-gray-500', 'text' => 'Borrador'],
                    'rejected' => ['bg' => 'bg-red-500', 'text' => 'Rechazado'],
                ];
                $badge = $statusBadges[$post->status] ?? $statusBadges['draft'];
            @endphp
            <span class="{{ $badge['bg'] }} text-white text-[10px] font-bold px-2 py-1 rounded">{{ $badge['text'] }}</span>
        </div>
        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center gap-2 transition-opacity duration-300">
            <a href="{{ route('partner.blog.edit', $post->id) }}" class="bg-gold-400 text-black px-4 py-2 rounded-lg font-bold text-sm transform translate-y-4 group-hover:translate-y-0 transition-transform">
                <ion-icon wire:ignore name="create"></ion-icon> Editar
            </a>
            <button wire:click="deletePost({{ $post->id }})" wire:confirm="¿Estás seguro de eliminar este artículo? Esta acción no se puede deshacer." class="bg-red-500 text-white px-4 py-2 rounded-lg font-bold text-sm transform translate-y-4 group-hover:translate-y-0 transition-transform delay-75">
                <ion-icon wire:ignore name="trash"></ion-icon>
            </button>
        </div>
    </div>
    <div class="p-5">
        <h3 class="font-bold text-white text-lg mb-2 line-clamp-2">{{ $post->title }}</h3>
        <div class="flex items-center gap-4 text-xs text-gray-500 mt-4 pt-4 border-t border-dark-border">
            <span class="flex items-center gap-1"><ion-icon wire:ignore name="calendar"></ion-icon> {{ $post->created_at->format('d M, Y') }}</span>
            <span class="flex items-center gap-1"><ion-icon wire:ignore name="eye"></ion-icon> {{ number_format($post->views ?? 0) }} Vistas</span>
        </div>
    </div>
</div>
