                <div class="sticky top-6">
                    <div class="bg-[#000000] border border-gray-700 rounded-2xl p-6 shadow-2xl relative overflow-hidden group">
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-[#ffc800]/20 blur-3xl rounded-full group-hover:bg-[#ffc800]/30 transition-all"></div>
                        <div class="flex items-end gap-3 mb-6 pb-6 border-b border-gray-700 relative z-10">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Precio Oficial</p>
                                @if($resource->regular_price > 0)
                                <span class="text-gray-500 line-through text-lg decoration-red-500/60">{{ $resource->formatted_regular_price }}</span>
                                @else
                                <span class="text-gray-500 text-lg">Gratis</span>
                                @endif
                            </div>
                            <div class="text-right flex-1">
                                <p class="text-xs text-[#ffc800] mb-1 font-bold uppercase tracking-wider">Oferta Club</p>
                                <span class="text-white text-4xl font-display font-bold">{{ $resource->price > 0 ? $resource->formatted_price : 'GRATIS' }}</span>
                            </div>
                        </div>
                        <div class="space-y-3 text-xs text-gray-400 mb-8 bg-[#0c0c0c]/50 p-4 rounded-xl border border-gray-700/50">
                            <div class="flex justify-between items-center">
                                <span class="flex items-center gap-2"><i class="fa-solid fa-arrows-rotate"></i> Actualizado</span>
                                <span class="text-green-400">{{ $resource->updated_at->diffForHumans() }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="flex items-center gap-2"><ion-icon wire:ignore name="calendar-outline"></ion-icon> Publicado</span>
                                <span class="text-green-400">{{ $resource->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="flex items-center gap-2"><ion-icon wire:ignore name="folder-outline"></ion-icon> Categoría</span>
                                <a href="{{ url('/recursos?categoria=' . $resource->category->slug) }}" wire:navigate class="text-[#ffc800] hover:underline">{{ $resource->category->name }}</a>
                            </div>
                            <div class="flex justify-between items-center">
                                 <span class="flex items-center gap-2"><ion-icon wire:ignore name="hammer-outline"></ion-icon> Uso</span>
                                 @if($resource->usage)
                                     <a href="{{ url('/recursos?uso=' . Str::slug($resource->usage->name)) }}" wire:navigate class="text-[#ffc800] hover:underline">{{ $resource->usage->name }}</a>
                                 @else
                                     <span class="text-white">General</span>
                                 @endif
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="flex items-center gap-2"><ion-icon wire:ignore name="person-outline"></ion-icon> Autor</span>
                                <a href="{{ route('profile.show', $resource->user) }}" wire:navigate class="text-[#ffc800] hover:underline">{{ $resource->user->name }}</a>
                            </div>
                            @foreach($resource->specValues as $specVal)
                                @if(!$specVal->spec->is_link_button && !Str::contains(Str::lower($specVal->spec->label), 'version') && !Str::contains(Str::lower($specVal->spec->label), 'versión') && ($specVal->value || $specVal->url_value))
                                <div class="flex justify-between items-center border-t border-gray-700/50 pt-2 mt-2">
                                    <span class="flex items-center gap-2">
                                        @if($specVal->spec->icon)
                                            @if(Str::startsWith($specVal->spec->icon, 'fa-'))
                                                <i class="{{ $specVal->spec->icon }}"></i>
                                            @else
                                                <ion-icon wire:ignore name="{{ $specVal->spec->icon }}"></ion-icon>
                                            @endif
                                        @else
                                            <ion-icon wire:ignore name="information-circle-outline"></ion-icon>
                                        @endif
                                        {{ $specVal->spec->label }}
                                    </span>
                                    @if($specVal->url_value)
                                        <a href="{{ $specVal->url_value }}" target="_blank" rel="noopener noreferrer"
                                           class="text-[#ffc800] hover:underline text-right break-words max-w-[50%] flex items-center gap-1">
                                            {{ $specVal->value ?: $specVal->url_value }}
                                            <ion-icon wire:ignore name="open-outline" class="text-xs flex-shrink-0"></ion-icon>
                                        </a>
                                    @else
                                        <span class="text-white text-right break-words max-w-[50%]">{{ $specVal->value }}</span>
                                    @endif
                                </div>
                                @endif
                            @endforeach
                        </div>
                        @if($resource->regular_price == 0 || $hasPurchased)

                        <div class="text-center py-4 border-y border-gray-800 my-4 bg-black/20 rounded">
                            @if($hasPurchased)
                            <div class="flex flex-col items-center justify-center text-green-400 font-bold uppercase text-xs">
                                <ion-icon wire:ignore name="checkmark-circle" class="text-2xl mb-1"></ion-icon>
                                <span>Producto Comprado</span>
                                <span class="text-gray-400 normal-case mt-1">Desplázate hacia arriba para descargar</span>
                            </div>
                            @else
                            <div class="flex flex-col items-center justify-center text-[#ffc800] font-bold uppercase text-xs animate-pulse">
                                <i class="fas fa-chevron-down text-lg mb-1"></i>
                                <span>Desplázate para descargar</span>
                            </div>
                            @endif
                        </div>
                        @endif
                        <div class="space-y-3">
                            @if($resource->price > 0 && !$hasPurchased && !$hasAccessViaPlan)


                            <button
                                wire:click="addToCart"
                                wire:loading.attr="disabled"
                                class="w-full py-3.5 bg-[#ffc800] text-black font-bold rounded-xl hover:bg-yellow-300 transition-all shadow-[0_0_20px_rgba(255,200,0,0.2)] flex items-center justify-center gap-2 group-hover:scale-[1.02] disabled:opacity-50 disabled:cursor-wait">
                                <span wire:loading.remove wire:target="addToCart" class="flex items-center gap-2">
                                    <ion-icon wire:ignore name="cart-outline" class="text-xl"></ion-icon>
                                    AÑADIR AL CARRITO
                                </span>
                                <span wire:loading wire:target="addToCart" class="flex items-center gap-2">
                                    <i class="fas fa-spinner fa-spin"></i>
                                    AÑADIENDO...
                                </span>
                            </button>
                            @elseif($hasAccessViaPlan)

                            <div class="w-full py-3.5 bg-green-500/20 border border-green-500/30 text-green-400 font-bold rounded-xl flex items-center justify-center gap-2 text-sm">
                                <ion-icon wire:ignore name="checkmark-circle" class="text-xl"></ion-icon>
                                INCLUIDO EN TU PLAN
                            </div>
                            @endif
                            <a href="https://t.me/elitmasteracademy" target="_blank" class="w-full py-3.5 bg-[#1c1700] border border-gray-600 text-white font-bold rounded-xl hover:bg-gray-600 transition-all flex items-center justify-center gap-2">
                                <i class="fa-brands fa-telegram text-xl text-blue-400"></i> Únete al Canal VIP
                            </a>
                        </div>
                    </div>
