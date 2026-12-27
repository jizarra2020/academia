                    @if($similarResources->count() > 0)
                    <div class="mt-6 bg-[#000000] border border-gray-700 rounded-2xl overflow-hidden shadow-lg">
                        <div class="p-4 border-b border-gray-700 flex justify-between items-center bg-[#0c0c0c]/30">
                            <h3 class="text-white font-bold text-sm">Similares</h3>
                            <a href="{{ route('recursos.index') }}" class="text-xs text-[#ffc800] hover:text-white transition-colors" wire:navigate>Ver todo</a>
                        </div>
                        <div class="p-4 space-y-4 max-h-[600px] overflow-y-auto hide-scroll">
                            @foreach($similarResources as $similar)
                            <a href="{{ route('resources.show', $similar->slug) }}" class="flex gap-3 group hover:bg-[#1c1700]/50 p-2 rounded-lg transition-colors -mx-2" wire:navigate>
                                <div class="relative w-20 h-14 flex-shrink-0 overflow-hidden rounded-lg border border-gray-700">
                                    <img src="{{ $similar->image_url }}" alt="{{ $similar->title }}" class="w-full h-full object-cover">
                                    @if($similar->regular_price > $similar->price)
                                    <span class="absolute top-0 right-0 bg-red-500 text-white text-[9px] px-1 font-bold">-{{ round((($similar->regular_price - $similar->price)/$similar->regular_price)*100) }}%</span>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-xs font-bold text-white truncate group-hover:text-[#ffc800] transition-colors">{{ $similar->title }}</h4>
                                    <div class="flex items-center gap-2 mt-1">
                                        @if($similar->regular_price > 0)
                                        <span class="text-[10px] text-gray-500 line-through">{{ $similar->formatted_regular_price }}</span>
                                        @endif
                                        <span class="text-xs text-[#ffc800] font-bold">{{ $similar->formatted_price }}</span>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
