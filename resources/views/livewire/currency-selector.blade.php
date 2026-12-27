<div>
    @if($this->shouldRender)
        <div class="flex items-center" x-data="{ open: false }" @keydown.escape.window="open = false">
            <div class="relative">
                <button
                    type="button"
                    @click="open = ! open"
                    class="group inline-flex h-9 items-center gap-2.5 rounded-2xl border border-white/10 bg-dark-card/95 px-2.5 pr-3 text-left shadow-[0_10px_30px_rgba(0,0,0,0.28)] backdrop-blur-md transition hover:border-gold-400/40 hover:bg-dark-card focus:outline-none focus:ring-2 focus:ring-gold-400/30"
                >
                    <div class="flex h-6 w-6 items-center justify-center rounded-md bg-white/6 text-base shadow-inner shadow-black/20">
                        @if($this->selectedCurrencyMeta['icon_url'])
                            <img src="{{ $this->selectedCurrencyMeta['icon_url'] }}" alt="Icono de {{ $this->selectedCurrencyMeta['code'] }}" class="h-full w-full rounded-md object-cover">
                        @else
                            <ion-icon name="image-outline" class="text-[11px] text-gray-400"></ion-icon>
                        @endif
                    </div>
                    <div class="hidden min-w-0 pl-0.5 sm:block">
                        <p class="text-[11px] font-semibold leading-none tracking-[0.06em] text-white">{{ $this->selectedCurrencyMeta['code'] }}</p>
                    </div>
                    <ion-icon
                        name="chevron-down-outline"
                        class="text-[11px] text-gray-400 transition group-hover:text-gold-400"
                        :class="open ? 'rotate-180' : ''"
                    ></ion-icon>
                </button>

                <div
                    x-show="open"
                    x-cloak
                    @click.away="open = false"
                    x-transition:enter="transition ease-out duration-180"
                    x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-120"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                    class="absolute top-full right-0 z-[120] mt-3 w-[16rem] max-w-[calc(100vw-1rem)] overflow-hidden rounded-[1.35rem] border border-white/10 bg-[#0b111b]/96 p-2.5 shadow-[0_28px_80px_rgba(0,0,0,0.5)] backdrop-blur-xl max-sm:left-1/2 max-sm:right-auto max-sm:-translate-x-1/2 sm:w-[17rem]"
                >
                    <div class="rounded-[1.1rem] border border-white/6 bg-white/[0.02] p-2.5">
                        <div class="grid grid-cols-2 gap-1.5">
                            @foreach($this->currencyOptions as $currency)
                                <button
                                    type="button"
                                    wire:click="selectCurrency('{{ $currency['code'] }}')"
                                    @click="open = false"
                                    class="group relative flex min-h-[3rem] items-center gap-2.5 rounded-xl border px-2.5 py-2 text-left transition {{ $selectedCurrency === $currency['code'] ? 'border-gold-400/50 bg-white/6 shadow-[0_0_0_1px_rgba(251,191,36,0.16)]' : 'border-white/6 bg-transparent hover:border-white/14 hover:bg-white/[0.04]' }}"
                                >
                                    <div class="flex h-6 w-6 items-center justify-center rounded-md bg-white/6 text-lg shadow-inner shadow-black/20">
                                        @if($currency['icon_url'])
                                            <img src="{{ $currency['icon_url'] }}" alt="Icono de {{ $currency['code'] }}" class="h-full w-full rounded-md object-cover">
                                        @else
                                            <ion-icon name="image-outline" class="text-[11px] text-gray-400"></ion-icon>
                                        @endif
                                    </div>
                                    <div class="min-w-0 pl-0.5">
                                        <p class="text-[11px] font-semibold leading-none tracking-[0.06em] text-white">{{ $currency['code'] }}</p>
                                    </div>

                                    @if($selectedCurrency === $currency['code'])
                                        <span class="absolute right-1.5 top-1.5 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-emerald-500 text-[8px] text-white shadow-lg shadow-emerald-500/30">
                                            <ion-icon name="checkmark-outline"></ion-icon>
                                        </span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @once
            <script>
                document.addEventListener('livewire:init', () => {
                    Livewire.on('currency-updated', () => {
                        Livewire.navigate(window.location.href);
                    });
                });
            </script>
        @endonce
    @endif
</div>
