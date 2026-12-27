                <div>
                    <h1 class="text-3xl font-['Poppins'] font-bold text-white mb-4">
                        {{ $resource->title }}
                        @php
                            $versionSpec = $resource->specValues->first(fn($v) => Str::contains(Str::lower($v->spec->label), 'versión') || Str::contains(Str::lower($v->spec->label), 'version'));
                        @endphp
                        @if($versionSpec)
                        <span class="text-[#ffc800] text-2xl">v{{ $versionSpec->value }}</span>
                        @endif
                    </h1>
                    <div class="w-full aspect-video bg-[#000000] rounded-2xl overflow-hidden border border-gray-700 shadow-2xl relative group">
                        <img src="{{ $resource->image_url }}"
                                alt="{{ $resource->title }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                onerror="this.src='https://placehold.co/800x450/1e293b/white?text=Sin+Imagen'">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a]/90 via-transparent to-transparent opacity-60"></div>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 bg-[#000000] border border-gray-700 p-4 rounded-xl">
                    <div class="flex flex-wrap gap-2">
                        @forelse($linkButtons as $linkSpec)
                            @php
                                $href = $linkSpec->spec->type === 'text_link' ? $linkSpec->url_value : $linkSpec->value;
                                $label = $linkSpec->spec->type === 'text_link' ? $linkSpec->value : $linkSpec->spec->label;
                                $icon = $linkSpec->spec->icon ?: 'open-outline';
                                $isIonIcon = !Str::startsWith($icon, 'fa-');
                            @endphp
                            <a href="{{ $href }}" target="_blank" class="px-4 py-2 bg-[#1c1700] hover:bg-white hover:text-black text-white text-xs font-bold rounded-lg uppercase tracking-wider transition-all border border-gray-600 flex items-center">
                                @if($isIonIcon)
                                    <ion-icon wire:ignore name="{{ $icon }}" class="mr-2 text-base"></ion-icon>
                                @else
                                    <i class="{{ $icon }} mr-2"></i>
                                @endif
                                 {{ $label }}
                            </a>
                        @empty
                            <a href="#" class="px-4 py-2 bg-[#1c1700] hover:bg-white hover:text-black text-white text-xs font-bold rounded-lg uppercase tracking-wider transition-all border border-gray-600 flex items-center cursor-not-allowed opacity-50">
                                <i class="fa-solid fa-user mr-2"></i> Autor no disponible
                            </a>
                        @endforelse
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-xs text-gray-400 uppercase font-bold tracking-wide">Compartir:</span>
                        <div class="flex gap-2">
                            <button class="w-8 h-8 rounded-full bg-[#1877F2]/20 text-[#1877F2] hover:bg-[#1877F2] hover:text-white flex items-center justify-center transition-all"><i class="fa-brands fa-facebook-f"></i></button>
                            <button class="w-8 h-8 rounded-full bg-[#1DA1F2]/20 text-[#1DA1F2] hover:bg-[#1DA1F2] hover:text-white flex items-center justify-center transition-all"><i class="fa-brands fa-twitter"></i></button>
                            <button class="w-8 h-8 rounded-full bg-[#25D366]/20 text-[#25D366] hover:bg-[#25D366] hover:text-white flex items-center justify-center transition-all"><i class="fa-brands fa-whatsapp"></i></button>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-[#cca000]/20 to-[#ffc800]/20 border border-[#ffc800]/30 p-4 rounded-xl flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-[#ffc800] rounded-lg text-black"><ion-icon wire:ignore name="flash" class="text-xl"></ion-icon></div>
                        <span class="text-sm font-medium text-[#ffc800]">¿Cansado de esperar? Descarga sin publicidad.</span>
                    </div>
                    <a href="/precios" class="px-5 py-2 bg-[#ffc800] text-black text-xs font-bold rounded-lg hover:bg-yellow-300 transition-colors shadow-[0_0_15px_rgba(255,200,0,0.3)]" wire:navigate>
                        MEJORAR A PREMIUM
                    </a>
                </div>
