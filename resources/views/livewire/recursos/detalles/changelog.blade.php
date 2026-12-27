                        @if($resource->changelogs && $resource->changelogs->count() > 0)
                        @php
                            $changelogs = $resource->changelogs->sortByDesc('published_at')->values();
                        @endphp
                        <div class="mt-8 pt-6 border-t border-gray-700" x-data="{ activeLog: 0 }">
                            <h4 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                                <ion-icon wire:ignore name="git-commit" class="text-[#ffc800]"></ion-icon>
                                Historial de Cambios
                            </h4>

                            {{-- Scrollable tab bar --}}
                            <div class="relative mb-4">
                                <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-thin scrollbar-thumb-gray-700 scrollbar-track-transparent"
                                     style="scrollbar-width: thin;">
                                    @foreach($changelogs as $index => $log)
                                    <button
                                        type="button"
                                        @click="activeLog = {{ $index }}"
                                        :class="activeLog === {{ $index }}
                                            ? 'bg-[#ffc800] text-black border-[#ffc800]'
                                            : 'bg-transparent text-gray-400 border-gray-700 hover:border-gray-500 hover:text-white'"
                                        class="flex-shrink-0 flex flex-col items-center px-4 py-2 rounded-lg border text-xs font-semibold transition-all duration-200 cursor-pointer"
                                    >
                                        <span class="font-bold">
                                            {{ $log->version ? 'v' . $log->version : 'v' . ($changelogs->count() - $index) }}
                                        </span>
                                        <span class="text-[10px] font-normal mt-0.5 opacity-70">
                                            {{ ($log->published_at ?? $log->created_at)->format('d/m/Y') }}
                                        </span>
                                        @if($index === 0)
                                        <span class="text-[9px] uppercase tracking-wide mt-0.5 opacity-80">Última</span>
                                        @endif
                                    </button>
                                    @endforeach
                                </div>
                                {{-- Fade gradient on right edge to indicate scrollability --}}
                                @if($changelogs->count() > 4)
                                <div class="absolute right-0 top-0 bottom-2 w-8 bg-gradient-to-l from-[#0f172a] to-transparent pointer-events-none"></div>
                                @endif
                            </div>

                            {{-- Tab content panels --}}
                            @foreach($changelogs as $index => $log)
                            <div
                                x-show="activeLog === {{ $index }}"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="bg-[#0c0c0c]/50 rounded-xl p-4 md:p-6 border border-gray-700/50 prose prose-invert prose-sm max-w-none"
                            >
                                <div class="flex items-center justify-between mb-3 border-b border-gray-700/50 pb-2">
                                    <div class="flex items-center gap-2">
                                        @if($log->version)
                                        <span class="bg-[#ffc800]/10 border border-[#ffc800]/30 text-[#ffc800] font-bold text-sm px-2 py-0.5 rounded-md">
                                            v{{ $log->version }}
                                        </span>
                                        @endif
                                        @if($index === 0)
                                        <span class="bg-green-500/10 border border-green-500/30 text-green-400 text-[10px] font-bold px-2 py-0.5 rounded-md uppercase tracking-wide">
                                            Última versión
                                        </span>
                                        @endif
                                    </div>
                                    <span class="text-xs text-gray-500">
                                        {{ ($log->published_at ?? $log->created_at)->format('d \d\e F, Y') }}
                                    </span>
                                </div>
                                {!! (new \Parsedown())->text($log->content) !!}
                            </div>
                            @endforeach
                        </div>
                        @endif
