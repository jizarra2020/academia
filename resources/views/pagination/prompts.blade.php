@if ($paginator->hasPages())
    <nav class="flex items-center gap-2">

        @if ($paginator->onFirstPage())
            <button disabled class="w-10 h-10 flex items-center justify-center rounded-lg border border-dark-border text-gray-400 opacity-50 cursor-not-allowed">
                <ion-icon name="chevron-back"></ion-icon>
            </button>
        @else
            <button wire:click="previousPage" wire:loading.attr="disabled" class="w-10 h-10 flex items-center justify-center rounded-lg border border-dark-border text-gray-400 hover:border-gold-400 hover:text-gold-400 transition-colors">
                <ion-icon name="chevron-back"></ion-icon>
            </button>
        @endif


        @foreach ($elements as $element)

            @if (is_string($element))
                <span class="text-gray-500">{{ $element }}</span>
            @endif


            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <button class="w-10 h-10 flex items-center justify-center rounded-lg bg-gold-400 text-black font-bold">{{ $page }}</button>
                    @else
                        <button wire:click="gotoPage({{ $page }})" class="w-10 h-10 flex items-center justify-center rounded-lg border border-dark-border text-gray-300 hover:border-gold-400 hover:text-gold-400 transition-colors">{{ $page }}</button>
                    @endif
                @endforeach
            @endif
        @endforeach


        @if ($paginator->hasMorePages())
            <button wire:click="nextPage" wire:loading.attr="disabled" class="w-10 h-10 flex items-center justify-center rounded-lg border border-dark-border text-gray-400 hover:border-gold-400 hover:text-gold-400 transition-colors">
                <ion-icon name="chevron-forward"></ion-icon>
            </button>
        @else
            <button disabled class="w-10 h-10 flex items-center justify-center rounded-lg border border-dark-border text-gray-400 opacity-50 cursor-not-allowed">
                <ion-icon name="chevron-forward"></ion-icon>
            </button>
        @endif
    </nav>
@endif
