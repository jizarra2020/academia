<div>
    <div class="mb-8 animate-fade-in-up">
        <h1 class="text-3xl font-bold text-white mb-2">Panel de Control</h1>
        <p class="text-gray-400">Bienvenido de nuevo, aquí tienes un resumen de tu actividad reciente.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-dark-card border border-dark-border p-5 rounded-xl flex items-center gap-4 hover:border-gold-400/30 transition-colors">
            <div class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center text-blue-400 text-xl">
                <ion-icon wire:ignore name="school"></ion-icon>
            </div>
            <div>
                <h4 class="text-2xl font-bold text-white">{{ $activeCoursesCount }}</h4>
                <p class="text-xs text-gray-400 uppercase font-bold tracking-wide">Cursos Activos</p>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border p-5 rounded-xl flex items-center gap-4 hover:border-gold-400/30 transition-colors">
            <div class="w-12 h-12 rounded-full bg-green-500/20 flex items-center justify-center text-green-400 text-xl">
                <ion-icon wire:ignore name="checkmark-done"></ion-icon>
            </div>
            <div>
                <h4 class="text-2xl font-bold text-white">{{ $completedCoursesCount }}</h4>
                <p class="text-xs text-gray-400 uppercase font-bold tracking-wide">Completados</p>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border p-5 rounded-xl flex items-center gap-4 hover:border-gold-400/30 transition-colors">
            <div class="w-12 h-12 rounded-full bg-purple-500/20 flex items-center justify-center text-purple-400 text-xl">
                <ion-icon wire:ignore name="extension-puzzle"></ion-icon>
            </div>
            <div>
                <h4 class="text-2xl font-bold text-white">{{ $promptsUsedCount }}</h4>
                <p class="text-xs text-gray-400 uppercase font-bold tracking-wide">Prompts</p>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border p-5 rounded-xl flex items-center gap-4 hover:border-gold-400/30 transition-colors">
            <div class="w-12 h-12 rounded-full bg-gold-400/20 flex items-center justify-center text-gold-400 text-xl">
                <ion-icon wire:ignore name="trophy"></ion-icon>
            </div>
            <div>
                <h4 class="text-2xl font-bold text-white">{{ $certificatesCount }}</h4>
                <p class="text-xs text-gray-400 uppercase font-bold tracking-wide">Certificados</p>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <div class="xl:col-span-2 space-y-8">
            @if($continueWatchingCourse)
            <div class="bg-gradient-to-r from-dark-card to-dark-bg border border-dark-border rounded-2xl p-6 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-64 h-64 bg-gold-400/5 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>
                <div class="flex flex-col sm:flex-row gap-6 relative z-10">
                    <div class="w-full sm:w-48 h-32 rounded-lg overflow-hidden flex-shrink-0 relative shadow-lg">
                        <img src="{{ $continueWatchingCourse->thumbnail_url }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                            <a href="{{ route('courses.learn', $continueWatchingCourse->slug) }}" class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center text-white hover:scale-110 transition-transform">
                                <ion-icon wire:ignore name="play" class="pl-1"></ion-icon>
                            </a>
                        </div>
                    </div>
                    <div class="flex-1 flex flex-col justify-center">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-xs font-bold text-gold-400 uppercase tracking-widest bg-gold-400/10 px-2 py-1 rounded">Continuar Viendo</span>
                            <span class="text-xs text-gray-400">{{ $continueWatchingCourse->pivot->progress }}% completado</span>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2 line-clamp-1">{{ $continueWatchingCourse->title }}</h3>

                        <p class="text-sm text-gray-400 mb-4 line-clamp-1">Reanuda donde lo dejaste</p>
                        <div class="w-full bg-dark-bg/50 rounded-full h-2 mb-4 overflow-hidden">
                                <div class="bg-gold-400 h-2 rounded-full" style="width: {{ $continueWatchingCourse->pivot->progress }}%"></div>
                        </div>
                        <a href="{{ route('courses.learn', $continueWatchingCourse->slug) }}" class="w-fit bg-gold-400 hover:bg-gold-500 text-black text-sm font-bold px-5 py-2 rounded-lg transition-transform hover:scale-105 shadow-lg shadow-gold-400/20">
                            Reanudar Curso
                        </a>
                    </div>
                </div>
            </div>
            @else
            <div class="bg-dark-card border border-dark-border rounded-2xl p-6 text-center">
                <p class="text-gray-400">No tienes cursos activos en este momento.</p>
                <a href="{{ route('courses.index') }}" class="text-gold-400 hover:underline mt-2 inline-block">Explorar Cursos</a>
            </div>
            @endif
            <div>
                <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <ion-icon wire:ignore name="time-outline"></ion-icon> Actividad Reciente
                </h2>
                <div class="bg-dark-card border border-dark-border rounded-xl divide-y divide-dark-border">
                    @forelse($recentTransactions as $transaction)
                        <div class="p-4 flex gap-4 hover:bg-dark-hover/30 transition-colors">
                            <div class="w-12 h-12 rounded-lg bg-blue-500/10 flex-shrink-0 flex items-center justify-center text-blue-400">
                                <ion-icon wire:ignore name="card" class="text-xl"></ion-icon>
                            </div>
                            <div class="flex-1">
                                @php
                                    $typeLabel = match($transaction->type) {
                                        'course_purchase' => 'Compra de Curso',
                                        'resource_purchase' => 'Compra de Recurso',
                                        'prompt_purchase' => 'Compra de Prompt',
                                        'service_purchase' => 'Compra de Servicio',
                                        'service_package_purchase' => 'Compra de Paquete',
                                        'plan_purchase' => 'Compra de Plan',
                                        'affiliate_commission' => 'Comisión de Afiliado',
                                        default => ucfirst(str_replace('_', ' ', $transaction->type)),
                                    };
                                @endphp
                                <h4 class="text-sm font-bold text-white">{{ $typeLabel }}</h4>
                                <p class="text-xs text-gray-400 mt-1">{{ $transaction->item_name }} - ${{ number_format($transaction->amount, 2) }}</p>
                            </div>
                            <span class="text-xs text-gray-500 font-medium">{{ $transaction->created_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <div class="p-4 text-center text-gray-500">No hay actividad reciente.</div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="space-y-6">
            @if($lastPurchase)
            <div class="bg-dark-card border border-dark-border rounded-xl p-6">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Última Compra</h3>
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-10 h-10 rounded-lg bg-gold-400/10 flex items-center justify-center text-gold-400">
                        <ion-icon wire:ignore name="receipt" class="text-xl"></ion-icon>
                    </div>
                    <div>
                        <div class="text-white font-bold text-sm">{{ $lastPurchase->item_name }}</div>
                        <div class="text-xs text-gray-500">{{ $lastPurchase->created_at->format('d M, Y') }}</div>
                    </div>
                    <div class="ml-auto text-white font-bold">${{ $lastPurchase->amount }}</div>
                </div>
                    <button class="w-full py-2 text-xs font-bold text-gray-400 border border-dark-border rounded-lg hover:text-white hover:border-gold-400 transition-colors">
                    Ver Historial de Facturación
                </button>
            </div>
            @endif
            @if($recommendedItem)
            <div>
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Recomendado para ti</h3>
                <div class="space-y-3">
                    <a href="{{ route('courses.show', $recommendedItem) }}" class="block group">
                        <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden hover:border-gold-400/50 transition-all">
                            <div class="h-24 overflow-hidden relative">
                                <img src="{{ $recommendedItem->thumbnail_url }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-black/50"></div>
                                <div class="absolute bottom-2 left-3 text-white font-bold text-xs drop-shadow-md">Nuevo: {{ $recommendedItem->title }}</div>
                            </div>
                            <div class="p-3 flex justify-between items-center text-xs">
                                <span class="text-gold-400 font-bold">{{ $recommendedItem->formatted_price }}</span>
                                <span class="text-gray-400 group-hover:text-white transition-colors">Ver ahora &rarr;</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            @endif
            <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl p-6 text-white relative overflow-hidden">
                <ion-icon wire:ignore name="help-buoy" class="absolute -bottom-4 -right-4 text-9xl text-white/10 rotate-12"></ion-icon>
                <h3 class="font-bold text-lg relative z-10">¿Necesitas Ayuda?</h3>
                <p class="text-blue-100 text-xs mt-2 mb-4 relative z-10 text-pretty">Nuestro equipo de soporte está disponible 24/7 para resolver tus dudas.</p>
                <button class="bg-white text-blue-900 px-4 py-2 rounded-lg text-xs font-bold w-full relative z-10 hover:bg-blue-50 transition-colors">
                    Contactar Soporte
                </button>
            </div>
        </div>
    </div>
</div>
