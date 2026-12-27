<div>
    @section('title', 'Mis Blogs')

    @include('livewire.partner.blog.partials.header')

    @include('livewire.partner.blog.partials.filters')

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 relative" wire:loading.class="opacity-50">
        @forelse($posts ?? [] as $post)
            @include('livewire.partner.blog.partials.post-card')
        @empty
        <div class="col-span-full text-center py-16">
            <ion-icon wire:ignore name="document-text-outline" class="text-6xl text-gray-600 mb-4"></ion-icon>
            <h3 class="text-xl font-bold text-gray-400 mb-2">No tienes artículos aún</h3>
            <p class="text-gray-500 mb-6">¡Crea tu primer artículo y comparte tu conocimiento!</p>
            <button wire:click="openModal" class="bg-gold-400 hover:bg-gold-500 text-black px-6 py-3 rounded-xl font-bold transition-all">
                <ion-icon wire:ignore name="add-circle"></ion-icon> Crear mi primer artículo
            </button>
        </div>
        @endforelse
    </div>

    @if(($posts ?? collect())->hasPages())
    <div class="mt-8">
        {{ $posts->links() }}
    </div>
    @endif

    @include('livewire.partner.blog.partials.create-modal')
</div>
