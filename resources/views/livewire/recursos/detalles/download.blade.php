                        @php
                            // Show download section if:
                            // 1. Resource is free (regular_price == 0), OR
                            // 2. User has purchased this resource, OR
                            // 3. User has access via their plan (category included)
                            $showDownloadSection = (
                                $resource->regular_price == 0 ||
                                $hasPurchased ||
                                $hasAccessViaPlan
                            ) && count($resource->files) > 0;
                        @endphp
                        @if($showDownloadSection)
                        <div class="mt-8 pt-8 border-t border-gray-800" id="download-section">
                            @if($hasPurchased)
                                <div class="bg-green-500/10 border border-green-500/30 rounded-lg px-4 py-2 mb-4 flex items-center justify-center gap-2 text-sm">
                                    <ion-icon wire:ignore name="checkmark-circle" class="text-green-400 text-lg"></ion-icon>
                                    <span class="text-green-400 font-bold">¡Producto Comprado!</span>
                                    <span class="text-gray-300">Tienes acceso a todas las descargas.</span>
                                </div>
                            @endif
                            <h3 class="text-center !border-none !mb-6 text-white font-bold"><i class="fas fa-download text-[#ffc800] mr-2"></i>Enlaces de Descarga</h3>
                            @auth
                            @php
                                $user = auth()->user();
                                $remainingDownloads = $user->getRemainingDownloads();
                                $dailyLimit = $user->getDailyDownloadLimit();
                                $hasUnlimited = $user->hasUnlimitedDownloads();
                                $canDownload = $user->canDownload();
                                // If user purchased this specific resource, they have unlimited access to it
                                $purchasedThisResource = $hasPurchased;
                                if ($purchasedThisResource) {
                                    $canDownload = true; // Override daily limit for purchased products
                                }
                            @endphp

                            <div class="max-w-md mx-auto mb-4">
                                @if($purchasedThisResource)

                                <div class="bg-gradient-to-r from-green-500/10 to-green-600/5 border border-green-500/30 rounded-lg px-4 py-2 flex items-center justify-center gap-2 text-sm">
                                    <ion-icon wire:ignore name="checkmark-done" class="text-green-400 text-lg"></ion-icon>
                                    <span class="text-gray-300">Acceso <span class="text-green-400 font-bold">ilimitado</span> a este recurso</span>
                                </div>
                                @elseif($hasUnlimited)
                                <div class="bg-gradient-to-r from-[#ffc800]/10 to-yellow-600/5 border border-[#ffc800]/30 rounded-lg px-4 py-2 flex items-center justify-center gap-2 text-sm">
                                    <ion-icon wire:ignore name="infinite" class="text-[#ffc800] text-lg"></ion-icon>
                                    <span class="text-gray-300">Descargas <span class="text-[#ffc800] font-bold">ilimitadas</span></span>
                                </div>
                                @elseif($canDownload)
                                <div class="bg-dark-card border border-dark-border rounded-lg px-4 py-2 flex items-center justify-between text-sm">
                                    <span class="text-gray-400">Descargas restantes hoy:</span>
                                    <span class="text-white font-bold">{{ $remainingDownloads }} <span class="text-gray-500">/ {{ $dailyLimit }}</span></span>
                                </div>
                                @else

                                <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4 text-center">
                                    <div class="flex items-center justify-center gap-2 text-red-400 mb-2">
                                        <ion-icon wire:ignore name="ban" class="text-xl"></ion-icon>
                                        <span class="font-bold">Límite de descargas alcanzado</span>
                                    </div>
                                    <p class="text-xs text-gray-400 mb-3">Has usado tus {{ $dailyLimit }} descargas diarias. Vuelve mañana o mejora tu plan.</p>
                                    <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-[#ffc800] hover:bg-yellow-300 text-black text-sm font-bold rounded-lg transition-all" wire:navigate>
                                        <ion-icon wire:ignore name="diamond"></ion-icon>
                                        Mejora a Premium
                                    </a>
                                </div>
                                @endif
                            </div>
                            @if($canDownload)

                            <div class="space-y-3 max-w-md mx-auto">
                                @foreach($resource->files as $file)
                                    @if($file->is_external)

                                        <a href="{{ route('download.initiate', ['fileId' => $file->id]) }}" target="_blank" class="block w-full bg-purple-900/30 hover:bg-purple-900/50 border border-purple-500/30 text-white font-bold py-3 px-4 rounded flex items-center justify-between group transition">
                                            <span class="flex items-center gap-3">
                                                <i class="fas fa-external-link-alt text-purple-400"></i> {{ $file->file_name }}
                                            </span>
                                            <span class="text-xs bg-purple-500 text-white px-2 py-1 rounded group-hover:bg-purple-400">Descargar</span>
                                        </a>
                                    @else

                                        <a href="{{ route('download.initiate', ['fileId' => $file->id]) }}" target="_blank" class="block w-full bg-gray-800 hover:bg-gray-700 border border-gray-700 text-white font-bold py-3 px-4 rounded flex items-center justify-between group transition">
                                            <span class="flex items-center gap-3">
                                                <i class="fas fa-cloud text-blue-400"></i> {{ $file->file_name }}
                                            </span>
                                            <span class="text-xs bg-blue-500 text-white px-2 py-1 rounded group-hover:bg-blue-400">Descargar</span>
                                        </a>
                                    @endif
                                @endforeach
                            </div>

                            @if($resource->passwords && $resource->passwords->count() > 0)
                            <div class="max-w-md mx-auto mt-6 bg-amber-500/10 border border-amber-500/30 rounded-xl p-4">
                                <h4 class="text-amber-400 font-bold text-sm mb-3 flex items-center gap-2">
                                    <ion-icon wire:ignore name="key" class="text-lg"></ion-icon>
                                    Contraseñas de los Archivos
                                </h4>
                                <div class="space-y-2">
                                    @foreach($resource->passwords as $pwd)
                                    <div class="flex items-center justify-between bg-dark-bg/50 px-3 py-2 rounded-lg">
                                        <span class="text-gray-300 text-sm">{{ $pwd->label }}</span>
                                        <div class="flex items-center gap-2">
                                            <code class="bg-dark-card px-2 py-1 rounded text-amber-400 font-mono text-sm select-all">{{ $pwd->password }}</code>
                                            <button type="button" onclick="navigator.clipboard.writeText('{{ $pwd->password }}'); this.innerHTML='<ion-icon name=checkmark class=text-green-400></ion-icon>'; setTimeout(() => this.innerHTML='<ion-icon name=copy-outline></ion-icon>', 2000);" class="p-1 text-gray-400 hover:text-white transition-colors" title="Copiar">
                                                <ion-icon wire:ignore name="copy-outline"></ion-icon>
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                            @endif
                            @else

                            <div class="max-w-md mx-auto">
                                <div class="bg-gradient-to-br from-[#1e293b] to-[#0f172a] border border-[#ffc800]/30 rounded-2xl p-6 text-center relative overflow-hidden">
                                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-[#ffc800] to-transparent"></div>
                                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-[#ffc800]/10 blur-3xl rounded-full"></div>
                                    <div class="relative z-10">
                                        <div class="w-16 h-16 bg-[#ffc800]/10 rounded-full flex items-center justify-center mx-auto mb-4 text-[#ffc800] border border-[#ffc800]/20">
                                            <ion-icon wire:ignore name="gift" class="text-3xl"></ion-icon>
                                        </div>
                                        <h4 class="text-xl font-bold text-white mb-2">¡Este recurso es GRATIS!</h4>
                                        <p class="text-sm text-gray-400 mb-5 leading-relaxed">
                                            Solo necesitas crear una cuenta gratuita para descargar este y muchos otros recursos premium.
                                        </p>
                                        <div class="space-y-3">
                                            <a href="{{ route('register') }}" class="block w-full py-3 px-4 bg-[#ffc800] hover:bg-yellow-300 font-bold rounded-xl border border-yellow-300/80 transition-all shadow-[0_0_20px_rgba(255,200,0,0.2)] flex items-center justify-center gap-2" wire:navigate>
                                                <ion-icon wire:ignore name="person-add" class="text-xl text-slate-950 shrink-0"></ion-icon>
                                                <span class="text-slate-950">Crear cuenta gratis</span>
                                            </a>
                                            <a href="{{ route('login') }}" class="block w-full py-3 bg-gray-800 hover:bg-gray-700 border border-gray-700 text-white font-bold rounded-xl transition-all flex items-center justify-center gap-2" wire:navigate>
                                                <ion-icon wire:ignore name="log-in" class="text-xl"></ion-icon>
                                                Ya tengo cuenta
                                            </a>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-4 flex items-center justify-center gap-1">
                                            <ion-icon wire:ignore name="shield-checkmark" class="text-green-400"></ion-icon>
                                            100% gratis • Sin tarjeta de crédito
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endauth
                        </div>
                        @endif
