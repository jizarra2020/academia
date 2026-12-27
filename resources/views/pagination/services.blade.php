@if ($paginator->hasPages())
    <nav class="flex items-center gap-2">

        @if ($paginator->onFirstPage())
            <span class="w-10 h-10 flex items-center justify-center rounded-lg border border-[#334155] text-gray-600 cursor-not-allowed">
                <ion-icon name="chevron-back"></ion-icon>
            </span>
        @else
            <button wire:click="previousPage" wire:loading.attr="disabled" class="w-10 h-10 flex items-center justify-center rounded-lg border border-[#334155] text-gray-400 hover:border-[#ffc800] hover:text-[#ffc800] transition-colors">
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
                        <span class="w-10 h-10 flex items-center justify-center rounded-lg bg-[#ffc800] text-black font-bold">{{ $page }}</span>
                    @else
                        <button wire:click="gotoPage({{ $page }})" class="w-10 h-10 flex items-center justify-center rounded-lg border border-[#334155] text-gray-300 hover:border-[#ffc800] hover:text-[#ffc800] transition-colors">{{ $page }}</button>
                    @endif
                @endforeach
            @endif
        @endforeach


        @if ($paginator->hasMorePages())
            <button wire:click="nextPage" wire:loading.attr="disabled" class="w-10 h-10 flex items-center justify-center rounded-lg border border-[#334155] text-gray-400 hover:border-[#ffc800] hover:text-[#ffc800] transition-colors">
                <ion-icon name="chevron-forward"></ion-icon>
            </button>
        @else
            <span class="w-10 h-10 flex items-center justify-center rounded-lg border border-[#334155] text-gray-600 cursor-not-allowed">
                <ion-icon name="chevron-forward"></ion-icon>
            </span>
        @endif
    </nav>
@endif
