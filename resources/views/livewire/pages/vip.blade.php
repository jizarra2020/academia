<div>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Estilos base para scrollbar y utilidades */
        .vip-container ::-webkit-scrollbar { width: 8px; height: 8px; }
        .vip-container ::-webkit-scrollbar-track { background: #0f172a; }
        .vip-container ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        .vip-container ::-webkit-scrollbar-thumb:hover { background: #ffc800; }

        .glass-effect {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
    </style>


    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>


    <div class="vip-container relative w-full overflow-hidden bg-slate-900 text-gray-300 font-sans antialiased selection:bg-[#ffc800] selection:text-black">


        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#ffc800]/5 rounded-full blur-[100px] pointer-events-none -z-10"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-purple-600/5 rounded-full blur-[100px] pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto w-full px-4 lg:px-8 py-8">


            <div class="relative rounded-3xl overflow-hidden mb-16 border border-[#ffc800]/20 shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-black to-gray-900"></div>
                <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
                <div class="absolute top-0 right-0 w-96 h-96 bg-[#ffc800]/10 rounded-full blur-[100px] pointer-events-none"></div>

                <div class="relative z-10 px-8 py-16 md:py-24 text-center">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-[#ffc800]/30 bg-[#ffc800]/10 text-[#ffc800] text-xs font-bold uppercase tracking-widest mb-6 backdrop-blur-md">
                        <ion-icon wire:ignore name="diamond"></ion-icon> Membresía Todo Incluido
                    </div>
                    <h1 class="text-4xl md:text-6xl font-['Poppins'] font-bold text-white mb-6 leading-tight">
                        Gana el <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#ffc800] to-yellow-200">100% en Referidos</span> <br>
                        y Vende tus Productos
                    </h1>
                    <p class="text-lg text-gray-400 max-w-3xl mx-auto mb-10 leading-relaxed">
                        La membresía definitiva: Acceso ilimitado a todo el contenido, derecho de reventa de nuestros planes con 100% de comisión y tu propia tienda digital con regalías de hasta el 90%.
                    </p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="#planes-vip" class="px-8 py-4 bg-gradient-to-r from-[#ffc800] to-yellow-500 hover:from-yellow-400 hover:to-yellow-600 text-black font-bold rounded-xl transition-all shadow-lg hover:shadow-[#ffc800]/20 transform hover:-translate-y-1 flex items-center gap-2">
                            <ion-icon wire:ignore name="rocket"></ion-icon> Ver Planes VIP
                        </a>
                    </div>
                </div>
            </div>


            <div class="flex items-center justify-center mb-8">
                <div class="bg-gray-900/80 border border-gray-700 p-1.5 rounded-full inline-flex relative shadow-xl backdrop-blur-sm">
                    @foreach($availableCycles as $cycle)
                        <button type="button"
                                wire:key="billing-btn-{{ $cycle }}"
                                wire:click.prevent="setBillingCycle('{{ $cycle }}')"
                                class="px-6 py-2 rounded-full text-sm font-semibold transition-all duration-300 relative z-10 flex items-center gap-2 cursor-pointer {{ $billingCycle === $cycle ? 'bg-[#ffc800] text-black shadow-lg shadow-[#ffc800]/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">

                            <span>{{ $cycleLabels[$cycle] ?? ucfirst($cycle) }}</span>

                            @if($cycle === 'lifetime')
                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded {{ $billingCycle === $cycle ? 'bg-black/10 text-black' : 'bg-purple-500/20 text-purple-400' }}">
                                    Único
                                </span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
            <div class="bg-gradient-to-r from-purple-900/50 to-blue-900/50 border border-purple-500/30 rounded-2xl p-6 mb-16 text-center relative overflow-hidden group">
                <div class="absolute inset-0 bg-[url('{{ asset('assets/images/pattern.png') }}')] opacity-10"></div>
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-center gap-6">
                    <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center text-3xl text-[#ffc800] shadow-[0_0_20px_rgba(255,200,0,0.3)]">
                        <ion-icon wire:ignore name="gift"></ion-icon>
                    </div>
                    <div class="text-left">
                        <h3 class="text-xl font-bold text-white mb-1">¿Aun no estas listo para ser socio vip?</h3>
                        <p class="text-sm text-gray-300">
                            No te preocupes, puedes generar ingresos como afiliado gratuitamente.
                        </p>
                    </div>
                    <a href="{{ url('afiliados') }}" class="inline-block px-6 py-2 bg-white/10 hover:bg-white/20 border border-white/20 rounded-lg text-white font-bold text-sm transition-all whitespace-nowrap">
                        Ver Detalles de Afiliado
                    </a>
                </div>
            </div>


            <div class="grid grid-cols-1 md:grid-cols-{{ min($plans->count(), 3) ?: 3 }} gap-8 mb-20 items-start" id="planes-vip">

                @forelse($plans as $index => $plan)
                    @php
                        $isUserPlan = $userVipPlanId === $plan->id;
                        $isFeatured = $plan->metadata['is_featured'] ?? ($plans->count() > 1 && $index === 1);
                        $isElite = $index === 2 || ($plan->metadata['tier'] ?? '') === 'elite';


                        $commissionCourse = $plan->metadata['commission_course'] ?? 70;
                        $commissionService = $plan->metadata['commission_service'] ?? 80;
                        $commissionPrompt = $plan->metadata['commission_prompt'] ?? 60;
                        $commissionResource = $plan->metadata['commission_resource'] ?? 50;


                        $displayPrice = $this->getDisplayPrice($plan);
                        $yearlyTotal = $this->getYearlyTotal($plan);
                        $savings = $this->getSavingsInfo($plan);
                        $billingLabel = $billingCycle === 'lifetime' ? '' : '/ mes';
                        $originalPrice = $this->getOriginalPrice($plan);
                    @endphp

                    @if($isFeatured)

                        <div wire:key="plan-{{ $plan->id }}" class="bg-slate-800 border-2 border-[#ffc800] rounded-2xl p-8 relative transform md:-translate-y-4 shadow-[0_0_30px_rgba(255,200,0,0.15)] {{ $isUserPlan ? 'opacity-60' : '' }}">
                            @if(!$isUserPlan)
                            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                <span class="bg-[#ffc800] text-black text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg flex items-center gap-1">
                                    <ion-icon wire:ignore name="star"></ion-icon> Mejor Valor
                                </span>
                            </div>
                            @else
                            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                <span class="bg-gray-600 text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg">Tu Plan Actual</span>
                            </div>
                            @endif
                            <div class="mb-4">
                                <h3 class="text-xl font-bold text-white">{{ $plan->name }}</h3>
                                <p class="text-sm text-gray-400 mt-2">{{ $plan->description ?? 'Para creadores que buscan maximizar ingresos.' }}</p>
                            </div>
                            <div class="mb-6">
                                <div class="flex items-baseline gap-2 flex-wrap">
                                    @if($originalPrice)
                                    <span class="text-2xl font-bold text-gray-500 line-through">{{ \App\Support\CurrencyManager::formatConverted($originalPrice) }}</span>
                                    @endif
                                    <span class="text-5xl font-bold text-[#ffc800]">{{ \App\Support\CurrencyManager::formatConverted($displayPrice) }}</span>
                                    @if($billingLabel)
                                    <span class="text-gray-500 text-sm">{{ $billingLabel }}</span>
                                    @endif
                                </div>
                                @if($savings['percent'] > 0 && $billingCycle !== 'monthly')
                                <p class="text-xs text-green-400 mt-2 font-bold flex items-center gap-1">
                                    <ion-icon wire:ignore name="checkmark-circle"></ion-icon>
                                    Ahorras {{ \App\Support\CurrencyManager::formatConverted($savings['amount']) }} ({{ $savings['percent'] }}%)
                                </p>
                                @endif
                            </div>
                            <div class="bg-gradient-to-r from-[#ffc800]/10 to-transparent rounded-xl p-4 mb-6 border border-[#ffc800]/30">
                                 <h4 class="text-xs text-[#ffc800] uppercase font-bold mb-3 border-b border-[#ffc800]/30 pb-2">Comisión Por ventas</h4>
                                 <div class="space-y-3 mb-4">
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs text-gray-300">Cursos</span>
                                            <span class="text-white text-xs font-bold">{{ $commissionCourse }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-700 rounded-full h-1">
                                            <div class="bg-[#ffc800] h-1 rounded-full shadow-[0_0_10px_#ffc800]" style="width: {{ $commissionCourse }}%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs text-gray-300">Servicios</span>
                                            <span class="text-white text-xs font-bold">{{ $commissionService }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-700 rounded-full h-1">
                                            <div class="bg-[#ffc800] h-1 rounded-full shadow-[0_0_10px_#ffc800]" style="width: {{ $commissionService }}%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs text-gray-300">Prompts</span>
                                            <span class="text-white text-xs font-bold">{{ $commissionPrompt }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-700 rounded-full h-1">
                                            <div class="bg-[#ffc800] h-1 rounded-full shadow-[0_0_10px_#ffc800]" style="width: {{ $commissionPrompt }}%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs text-gray-300">Recursos</span>
                                            <span class="text-white text-xs font-bold">{{ $commissionResource }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-700 rounded-full h-1">
                                            <div class="bg-[#ffc800] h-1 rounded-full shadow-[0_0_10px_#ffc800]" style="width: {{ $commissionResource }}%"></div>
                                        </div>
                                    </div>
                                 </div>
                                 <div class="flex justify-between items-center pt-2 border-t border-[#ffc800]/30">
                                    <span class="text-[10px] text-gray-400 uppercase font-bold">Comisión por Referir</span>
                                    <span class="text-green-400 font-bold text-xs">100%</span>
                                </div>
                            </div>
                            @if($isUserPlan)
                                <div class="block w-full py-3.5 text-center bg-gray-600 text-gray-400 font-bold rounded-xl cursor-not-allowed mb-8">
                                    Ya tienes este plan
                                </div>
                            @else
                                <a href="{{ route('checkout.plan', ['id' => $plan->id, 'billing' => $billingCycle]) }}" class="block w-full py-3.5 text-center bg-[#ffc800] text-black font-bold rounded-xl hover:bg-yellow-300 transition-colors shadow-lg shadow-[#ffc800]/20 mb-8 hover:scale-[1.02] transform duration-200">
                                    Hacerme VIP Ahora
                                </a>
                            @endif
                            <div class="space-y-4">
                                <p class="text-xs font-bold text-[#ffc800] uppercase tracking-wide">Incluye Beneficios Premium:</p>
                                @if($plan->features && count($plan->features) > 0)
                                    <ul class="space-y-3 text-sm text-gray-300">
                                        @foreach($plan->features as $feature)
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark-circle" class="text-[#ffc800] text-lg"></ion-icon> {!! $feature !!}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <ul class="space-y-3 text-sm text-gray-300">
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark-circle" class="text-[#ffc800] text-lg"></ion-icon> Vender Recursos Propios (Mejorado)</li>
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark-circle" class="text-[#ffc800] text-lg"></ion-icon> Vender Membresías (100%)</li>
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark-circle" class="text-[#ffc800] text-lg"></ion-icon> <strong>Publicar Cursos</strong></li>
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark-circle" class="text-[#ffc800] text-lg"></ion-icon> <strong>Ver/Descargar TODO ilimitado</strong></li>
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark-circle" class="text-[#ffc800] text-lg"></ion-icon> Acceso a Prompts Premium</li>
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @elseif($isElite)

                        <div wire:key="plan-{{ $plan->id }}" class="bg-slate-800 border border-slate-700 rounded-2xl p-8 hover:border-purple-500 transition-all duration-300 group {{ $isUserPlan ? 'opacity-60' : '' }}">
                            @if($isUserPlan)
                            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                <span class="bg-gray-600 text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg">Tu Plan Actual</span>
                            </div>
                            @endif
                             <div class="mb-4">
                                <h3 class="text-xl font-bold text-white group-hover:text-purple-400 transition-colors">{{ $plan->name }}</h3>
                                <p class="text-sm text-gray-400 mt-2">{{ $plan->description ?? 'Máxima rentabilidad para agencias top.' }}</p>
                            </div>
                            <div class="mb-6">
                                <div class="flex items-baseline gap-2 flex-wrap">
                                    @if($originalPrice)
                                    <span class="text-xl font-bold text-gray-500 line-through">{{ \App\Support\CurrencyManager::formatConverted($originalPrice) }}</span>
                                    @endif
                                    <span class="text-4xl font-bold text-white">{{ \App\Support\CurrencyManager::formatConverted($displayPrice) }}</span>
                                    @if($billingLabel)
                                    <span class="text-gray-500 text-sm">{{ $billingLabel }}</span>
                                    @endif
                                </div>
                                @if($savings['percent'] > 0 && $billingCycle !== 'monthly')
                                <p class="text-xs text-purple-400 mt-2 font-bold flex items-center gap-1">
                                    <ion-icon wire:ignore name="checkmark-circle"></ion-icon>
                                    Ahorras {{ \App\Support\CurrencyManager::formatConverted($savings['amount']) }} ({{ $savings['percent'] }}%)
                                </p>
                                @endif
                            </div>
                             <div class="bg-purple-500/10 rounded-xl p-4 mb-6 border border-purple-500/30">
                                <h4 class="text-xs text-purple-400 uppercase font-bold mb-3 border-b border-purple-500/30 pb-2">Comisión Por ventas</h4>
                                <div class="space-y-3 mb-4">
                                     <div class="flex justify-between items-center mb-1">
                                         <span class="text-xs text-gray-300">Cursos</span>
                                         <span class="text-white text-xs font-bold">{{ $commissionCourse }}%</span>
                                     </div>
                                     <div class="w-full bg-gray-700 rounded-full h-1 mb-3">
                                         <div class="bg-purple-500 h-1 rounded-full shadow-[0_0_10px_#a855f7]" style="width: {{ $commissionCourse }}%"></div>
                                     </div>
                                     <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-300">Servicios</span>
                                        <span class="text-white text-xs font-bold">{{ $commissionService }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-700 rounded-full h-1 mb-3">
                                        <div class="bg-purple-500 h-1 rounded-full shadow-[0_0_10px_#a855f7]" style="width: {{ $commissionService }}%"></div>
                                    </div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-300">Prompts</span>
                                        <span class="text-white text-xs font-bold">{{ $commissionPrompt }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-700 rounded-full h-1 mb-3">
                                        <div class="bg-purple-500 h-1 rounded-full shadow-[0_0_10px_#a855f7]" style="width: {{ $commissionPrompt }}%"></div>
                                    </div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-300">Recursos</span>
                                        <span class="text-white text-xs font-bold">{{ $commissionResource }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-700 rounded-full h-1">
                                        <div class="bg-purple-500 h-1 rounded-full shadow-[0_0_10px_#a855f7]" style="width: {{ $commissionResource }}%"></div>
                                    </div>
                                </div>
                                 <div class="flex justify-between items-center pt-2 border-t border-purple-500/30">
                                    <span class="text-[10px] text-gray-400 uppercase font-bold">Comisión por Referir</span>
                                    <span class="text-green-400 font-bold text-xs">100%</span>
                                </div>
                             </div>
                             @if($isUserPlan)
                                <div class="block w-full py-3 text-center bg-gray-600 text-gray-400 font-bold rounded-xl cursor-not-allowed mb-8">
                                    Ya tienes este plan
                                </div>
                            @else
                                <a href="{{ route('checkout.plan', ['id' => $plan->id, 'billing' => $billingCycle]) }}" class="block w-full py-3 text-center bg-slate-900 border border-gray-600 group-hover:border-purple-500 group-hover:text-purple-400 text-white font-bold rounded-xl hover:bg-gray-800 transition-all mb-8">
                                    Obtener Acceso Elite
                                </a>
                            @endif
                             <div class="space-y-4">
                                <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">Ventajas exclusivas:</p>
                                @if($plan->features && count($plan->features) > 0)
                                    <ul class="space-y-3 text-sm text-gray-400">
                                        @foreach($plan->features as $feature)
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-purple-400"></ion-icon> {!! $feature !!}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <ul class="space-y-3 text-sm text-gray-400">
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-purple-400"></ion-icon> Vender Recursos Propios (90%+)</li>
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-purple-400"></ion-icon> <strong>Consumo Ilimitado (Todo incluido)</strong></li>
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-purple-400"></ion-icon> Publicar Cursos & Servicios Ilimitados</li>
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-purple-400"></ion-icon> Destacado en búsquedas</li>
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-purple-400"></ion-icon> Soporte Prioritario 24/7</li>
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @else

                        <div wire:key="plan-{{ $plan->id }}" class="bg-slate-800 border border-slate-700 rounded-2xl p-8 hover:border-gray-500 transition-all duration-300 relative group {{ $isUserPlan ? 'opacity-60' : '' }}">
                            @if($isUserPlan)
                            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                <span class="bg-gray-600 text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg">Tu Plan Actual</span>
                            </div>
                            @endif
                            <div class="mb-4">
                                <h3 class="text-xl font-bold text-white">{{ $plan->name }}</h3>
                                <p class="text-sm text-gray-400 mt-2">{{ $plan->description ?? 'Para empezar a vender tus recursos.' }}</p>
                            </div>
                            <div class="mb-6">
                                <div class="flex items-baseline gap-2 flex-wrap">
                                    @if($originalPrice)
                                    <span class="text-xl font-bold text-gray-500 line-through">{{ \App\Support\CurrencyManager::formatConverted($originalPrice) }}</span>
                                    @endif
                                    <span class="text-4xl font-bold text-white">{{ \App\Support\CurrencyManager::formatConverted($displayPrice) }}</span>
                                    @if($billingLabel)
                                    <span class="text-gray-500 text-sm">{{ $billingLabel }}</span>
                                    @endif
                                </div>
                                @if($savings['percent'] > 0 && $billingCycle !== 'monthly')
                                <p class="text-xs text-green-400 mt-2 font-bold flex items-center gap-1">
                                    <ion-icon wire:ignore name="checkmark-circle"></ion-icon>
                                    Ahorras {{ \App\Support\CurrencyManager::formatConverted($savings['amount']) }} ({{ $savings['percent'] }}%)
                                </p>
                                @endif
                            </div>
                            <div class="bg-slate-900 rounded-xl p-4 mb-6 border border-gray-800">
                                <h4 class="text-xs text-gray-400 uppercase font-bold mb-3 border-b border-gray-700 pb-2">Comisión Por ventas</h4>
                                <div class="space-y-3 mb-4">
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs text-gray-300">Cursos</span>
                                            <span class="text-white text-xs font-bold">{{ $commissionCourse }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-700 rounded-full h-1">
                                            <div class="bg-blue-400 h-1 rounded-full" style="width: {{ $commissionCourse }}%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs text-gray-300">Servicios</span>
                                            <span class="text-white text-xs font-bold">{{ $commissionService }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-700 rounded-full h-1">
                                            <div class="bg-blue-400 h-1 rounded-full" style="width: {{ $commissionService }}%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs text-gray-300">Prompts</span>
                                            <span class="text-white text-xs font-bold">{{ $commissionPrompt }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-700 rounded-full h-1">
                                            <div class="bg-blue-400 h-1 rounded-full" style="width: {{ $commissionPrompt }}%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs text-gray-300">Recursos</span>
                                            <span class="text-white text-xs font-bold">{{ $commissionResource }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-700 rounded-full h-1">
                                            <div class="bg-blue-400 h-1 rounded-full" style="width: {{ $commissionResource }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center pt-2 border-t border-gray-700">
                                    <span class="text-[10px] text-gray-500 uppercase font-bold">Comisión por Referir Membresías</span>
                                    <span class="text-green-400 font-bold text-xs">100%</span>
                                </div>
                            </div>
                            @if($isUserPlan)
                                <div class="block w-full py-3 text-center bg-gray-600 text-gray-400 font-bold rounded-xl cursor-not-allowed mb-8">
                                    Ya tienes este plan
                                </div>
                            @else
                                <a href="{{ route('checkout.plan', ['id' => $plan->id, 'billing' => $billingCycle]) }}" class="block w-full py-3 text-center border border-gray-600 text-white font-bold rounded-xl hover:bg-white hover:text-black transition-colors mb-8">
                                    Elegir Plan {{ $plan->name }}
                                </a>
                            @endif
                            <div class="space-y-4">
                                <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">Incluye:</p>
                                @if($plan->features && count($plan->features) > 0)
                                    <ul class="space-y-3 text-sm text-gray-400">
                                        @foreach($plan->features as $feature)
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-white"></ion-icon> {!! $feature !!}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <ul class="space-y-3 text-sm text-gray-400">
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-white"></ion-icon> Vender Recursos Propios</li>
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-white"></ion-icon> Vender Membresías (100%)</li>
                                        <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-white"></ion-icon> Panel de Ventas Básico</li>
                                        <li class="flex items-center gap-3 opacity-50"><ion-icon wire:ignore name="close" class="text-gray-600"></ion-icon> Publicar Cursos</li>
                                        <li class="flex items-center gap-3 opacity-50"><ion-icon wire:ignore name="close" class="text-gray-600"></ion-icon> Acceso de descarga ilimitado</li>
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @endif
                @empty


                    <div class="bg-slate-800 border border-slate-700 rounded-2xl p-8 hover:border-gray-500 transition-all duration-300 relative group">
                        <div class="mb-4">
                            <h3 class="text-xl font-bold text-white">Creator</h3>
                            <p class="text-sm text-gray-400 mt-2">Para empezar a vender tus recursos.</p>
                        </div>
                        <div class="mb-6">
                            <div class="flex items-baseline gap-1">
                                <span class="text-4xl font-bold text-white">{{ \App\Support\CurrencyManager::formatConverted($billingCycle === 'yearly' ? 7.99 : 9.99) }}</span>
                                <span class="text-gray-500 text-sm">/ mes</span>
                            </div>
                            @if($billingCycle === 'yearly')
                            <p class="text-xs text-green-400 mt-1 font-bold">Facturado {{ \App\Support\CurrencyManager::formatConverted(95) }} anualmente</p>
                            @endif
                        </div>
                        <div class="bg-slate-900 rounded-xl p-4 mb-6 border border-gray-800">
                            <h4 class="text-xs text-gray-400 uppercase font-bold mb-3 border-b border-gray-700 pb-2">Comisión Por ventas</h4>
                            <div class="space-y-3 mb-4">
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-300">Cursos</span>
                                        <span class="text-white text-xs font-bold">70%</span>
                                    </div>
                                    <div class="w-full bg-gray-700 rounded-full h-1">
                                        <div class="bg-blue-400 h-1 rounded-full" style="width: 70%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-300">Servicios</span>
                                        <span class="text-white text-xs font-bold">80%</span>
                                    </div>
                                    <div class="w-full bg-gray-700 rounded-full h-1">
                                        <div class="bg-blue-400 h-1 rounded-full" style="width: 80%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-300">Prompts</span>
                                        <span class="text-white text-xs font-bold">60%</span>
                                    </div>
                                    <div class="w-full bg-gray-700 rounded-full h-1">
                                        <div class="bg-blue-400 h-1 rounded-full" style="width: 60%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-300">Recursos</span>
                                        <span class="text-white text-xs font-bold">50%</span>
                                    </div>
                                    <div class="w-full bg-gray-700 rounded-full h-1">
                                        <div class="bg-blue-400 h-1 rounded-full" style="width: 50%"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-between items-center pt-2 border-t border-gray-700">
                                <span class="text-[10px] text-gray-500 uppercase font-bold">Comisión por Referir Membresías</span>
                                <span class="text-green-400 font-bold text-xs">100%</span>
                            </div>
                        </div>
                        <a href="{{ route('login') }}" class="block w-full py-3 text-center border border-gray-600 text-white font-bold rounded-xl hover:bg-white hover:text-black transition-colors mb-8">
                            Elegir Plan Creator
                        </a>
                        <div class="space-y-4">
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">Incluye:</p>
                            <ul class="space-y-3 text-sm text-gray-400">
                                <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-white"></ion-icon> Vender Recursos Propios</li>
                                <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-white"></ion-icon> Vender Membresías (100%)</li>
                                <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-white"></ion-icon> Panel de Ventas Básico</li>
                                <li class="flex items-center gap-3 opacity-50"><ion-icon wire:ignore name="close" class="text-gray-600"></ion-icon> Publicar Cursos</li>
                                <li class="flex items-center gap-3 opacity-50"><ion-icon wire:ignore name="close" class="text-gray-600"></ion-icon> Acceso de descarga ilimitado</li>
                            </ul>
                        </div>
                    </div>


                    <div class="bg-slate-800 border-2 border-[#ffc800] rounded-2xl p-8 relative transform md:-translate-y-4 shadow-[0_0_30px_rgba(255,200,0,0.15)]">
                        <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                            <span class="bg-[#ffc800] text-black text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg flex items-center gap-1">
                                <ion-icon wire:ignore name="star"></ion-icon> Mejor Valor
                            </span>
                        </div>
                        <div class="mb-4">
                            <h3 class="text-xl font-bold text-white">Socio VIP</h3>
                            <p class="text-sm text-gray-400 mt-2">Para creadores que buscan maximizar ingresos.</p>
                        </div>
                        <div class="mb-6">
                            <div class="flex items-baseline gap-1">
                                <span class="text-5xl font-bold text-[#ffc800]">{{ \App\Support\CurrencyManager::formatConverted($billingCycle === 'yearly' ? 24 : 29) }}</span>
                                <span class="text-gray-500 text-sm">/ mes</span>
                            </div>
                            @if($billingCycle === 'yearly')
                            <p class="text-xs text-green-400 mt-1 font-bold">Facturado {{ \App\Support\CurrencyManager::formatConverted(288) }} anualmente</p>
                            @endif
                        </div>
                        <div class="bg-gradient-to-r from-[#ffc800]/10 to-transparent rounded-xl p-4 mb-6 border border-[#ffc800]/30">
                             <h4 class="text-xs text-[#ffc800] uppercase font-bold mb-3 border-b border-[#ffc800]/30 pb-2">Comisión Por ventas</h4>
                             <div class="space-y-3 mb-4">
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-300">Cursos</span>
                                        <span class="text-white text-xs font-bold">80%</span>
                                    </div>
                                    <div class="w-full bg-gray-700 rounded-full h-1">
                                        <div class="bg-[#ffc800] h-1 rounded-full shadow-[0_0_10px_#ffc800]" style="width: 80%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-300">Servicios</span>
                                        <span class="text-white text-xs font-bold">90%</span>
                                    </div>
                                    <div class="w-full bg-gray-700 rounded-full h-1">
                                        <div class="bg-[#ffc800] h-1 rounded-full shadow-[0_0_10px_#ffc800]" style="width: 90%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-300">Prompts</span>
                                        <span class="text-white text-xs font-bold">70%</span>
                                    </div>
                                    <div class="w-full bg-gray-700 rounded-full h-1">
                                        <div class="bg-[#ffc800] h-1 rounded-full shadow-[0_0_10px_#ffc800]" style="width: 70%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-300">Recursos</span>
                                        <span class="text-white text-xs font-bold">70%</span>
                                    </div>
                                    <div class="w-full bg-gray-700 rounded-full h-1">
                                        <div class="bg-[#ffc800] h-1 rounded-full shadow-[0_0_10px_#ffc800]" style="width: 70%"></div>
                                    </div>
                                </div>
                             </div>
                             <div class="flex justify-between items-center pt-2 border-t border-[#ffc800]/30">
                                <span class="text-[10px] text-gray-400 uppercase font-bold">Comisión por Referir</span>
                                <span class="text-green-400 font-bold text-xs">100%</span>
                            </div>
                        </div>
                        <a href="{{ route('login') }}" class="block w-full py-3.5 text-center bg-[#ffc800] text-black font-bold rounded-xl hover:bg-yellow-300 transition-colors shadow-lg shadow-[#ffc800]/20 mb-8 hover:scale-[1.02] transform duration-200">
                            Hacerme VIP Ahora
                        </a>
                        <div class="space-y-4">
                            <p class="text-xs font-bold text-[#ffc800] uppercase tracking-wide">Incluye Beneficios Premium:</p>
                            <ul class="space-y-3 text-sm text-gray-300">
                                <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark-circle" class="text-[#ffc800] text-lg"></ion-icon> Vender Recursos Propios (Mejorado)</li>
                                <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark-circle" class="text-[#ffc800] text-lg"></ion-icon> Vender Membresías (100%)</li>
                                <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark-circle" class="text-[#ffc800] text-lg"></ion-icon> <strong>Publicar Cursos</strong></li>
                                <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark-circle" class="text-[#ffc800] text-lg"></ion-icon> <strong>Ver/Descargar TODO ilimitado</strong></li>
                                <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark-circle" class="text-[#ffc800] text-lg"></ion-icon> Acceso a Prompts Premium</li>
                            </ul>
                        </div>
                    </div>


                    <div class="bg-slate-800 border border-slate-700 rounded-2xl p-8 hover:border-purple-500 transition-all duration-300 group">
                         <div class="mb-4">
                            <h3 class="text-xl font-bold text-white group-hover:text-purple-400 transition-colors">Elite Agency</h3>
                            <p class="text-sm text-gray-400 mt-2">Máxima rentabilidad para agencias top.</p>
                        </div>
                         <div class="mb-6">
                            <div class="flex items-baseline gap-1">
                                <span class="text-4xl font-bold text-white">{{ \App\Support\CurrencyManager::formatConverted($billingCycle === 'yearly' ? 49 : 59) }}</span>
                                <span class="text-gray-500 text-sm">/ mes</span>
                            </div>
                            @if($billingCycle === 'yearly')
                            <p class="text-xs text-purple-400 mt-1 font-bold">Ahorras {{ \App\Support\CurrencyManager::formatConverted(120) }} al año</p>
                            @endif
                        </div>
                         <div class="bg-purple-500/10 rounded-xl p-4 mb-6 border border-purple-500/30">
                            <h4 class="text-xs text-purple-400 uppercase font-bold mb-3 border-b border-purple-500/30 pb-2">Comisión Por ventas</h4>
                            <div class="space-y-3 mb-4">
                                 <div class="flex justify-between items-center mb-1">
                                     <span class="text-xs text-gray-300">Cursos</span>
                                     <span class="text-white text-xs font-bold">90%</span>
                                 </div>
                                 <div class="w-full bg-gray-700 rounded-full h-1 mb-3">
                                     <div class="bg-purple-500 h-1 rounded-full shadow-[0_0_10px_#a855f7]" style="width: 90%"></div>
                                 </div>
                                 <div class="flex justify-between items-center mb-1">
                                    <span class="text-xs text-gray-300">Servicios</span>
                                    <span class="text-white text-xs font-bold">95%</span>
                                </div>
                                <div class="w-full bg-gray-700 rounded-full h-1 mb-3">
                                    <div class="bg-purple-500 h-1 rounded-full shadow-[0_0_10px_#a855f7]" style="width: 95%"></div>
                                </div>
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-xs text-gray-300">Prompts</span>
                                    <span class="text-white text-xs font-bold">80%</span>
                                </div>
                                <div class="w-full bg-gray-700 rounded-full h-1 mb-3">
                                    <div class="bg-purple-500 h-1 rounded-full shadow-[0_0_10px_#a855f7]" style="width: 80%"></div>
                                </div>
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-xs text-gray-300">Recursos</span>
                                    <span class="text-white text-xs font-bold">90%</span>
                                </div>
                                <div class="w-full bg-gray-700 rounded-full h-1">
                                    <div class="bg-purple-500 h-1 rounded-full shadow-[0_0_10px_#a855f7]" style="width: 90%"></div>
                                </div>
                            </div>
                             <div class="flex justify-between items-center pt-2 border-t border-purple-500/30">
                                <span class="text-[10px] text-gray-400 uppercase font-bold">Comisión por Referir</span>
                                <span class="text-green-400 font-bold text-xs">100%</span>
                            </div>
                         </div>
                         <a href="{{ route('login') }}" class="block w-full py-3 text-center bg-slate-900 border border-gray-600 group-hover:border-purple-500 group-hover:text-purple-400 text-white font-bold rounded-xl hover:bg-gray-800 transition-all mb-8">
                            Obtener Acceso Elite
                        </a>
                         <div class="space-y-4">
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">Ventajas exclusivas:</p>
                            <ul class="space-y-3 text-sm text-gray-400">
                                <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-purple-400"></ion-icon> Vender Recursos Propios (90%+)</li>
                                <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-purple-400"></ion-icon> <strong>Consumo Ilimitado (Todo incluido)</strong></li>
                                <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-purple-400"></ion-icon> Publicar Cursos & Servicios Ilimitados</li>
                                <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-purple-400"></ion-icon> Destacado en búsquedas</li>
                                <li class="flex items-center gap-3"><ion-icon wire:ignore name="checkmark" class="text-purple-400"></ion-icon> Soporte Prioritario 24/7</li>
                            </ul>
                        </div>
                    </div>
                @endforelse
            </div>


            <div class="mb-20">
                <h2 class="text-3xl font-['Poppins'] font-bold text-white text-center mb-12">Cómo multiplicas tus ganancias</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-slate-800 border border-slate-700 rounded-2xl p-8 hover:border-[#ffc800]/50 transition-colors">
                        <div class="w-16 h-16 bg-[#ffc800]/10 rounded-full flex items-center justify-center mb-6 text-[#ffc800] text-3xl">
                            <ion-icon wire:ignore name="storefront"></ion-icon>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">1. Venta de Tus Recursos</h3>
                        <p class="text-gray-400 text-sm mb-4">
                            Publica tus Prompts, Plantillas, Scripts o Servicios en nuestro marketplace.
                        </p>
                        <div class="bg-purple-500/10 border border-purple-500/20 rounded-xl p-4 text-center">
                            <span class="block text-gray-300 text-xs uppercase font-bold mb-1">Podras genera multimplos ingresos desde</span>
                            <span class="block text-4xl font-bold text-purple-400">50% - 90%</span>
                            <span class="text-xs text-gray-400">Por cada venta de tu contenido</span>
                        </div>
                    </div>
                    <div class="bg-slate-800 border border-slate-700 rounded-2xl p-8 hover:border-green-400/50 transition-colors">
                        <div class="w-16 h-16 bg-green-500/10 rounded-full flex items-center justify-center mb-6 text-green-400 text-3xl">
                            <ion-icon wire:ignore name="people"></ion-icon>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">2. Venta de Membresías (Referidos)</h3>
                        <p class="text-gray-400 text-sm mb-4">
                            Recomienda nuestros planes de suscripción (Mensual o Anual) a otros usuarios.
                        </p>
                        <div class="bg-green-500/10 border border-green-500/20 rounded-xl p-4 text-center">
                            <span class="block text-gray-300 text-xs uppercase font-bold mb-1">Tu Comisión en 1ra Venta</span>
                            <span class="block text-4xl font-bold text-green-400">100%</span>
                            <span class="text-xs text-gray-400">Disponible para TODOS los socios</span>
                        </div>
                    </div>
                </div>
            </div>


            <div class="max-w-3xl mx-auto mb-20 bg-slate-800 border border-slate-700 rounded-2xl p-8">
                <h2 class="text-2xl font-bold text-white text-center mb-8">Preguntas Frecuentes</h2>
                <div class="space-y-4">
                    <details class="group border-b border-gray-700 pb-4">
                        <summary class="flex justify-between items-center cursor-pointer list-none py-2">
                            <span class="text-white font-medium">¿Qué significa consumo ilimitado?</span>
                            <span class="text-gray-400 transition group-open:rotate-180"><ion-icon wire:ignore name="chevron-down"></ion-icon></span>
                        </summary>
                        <div class="text-gray-400 text-sm mt-2 leading-relaxed">
                            Al ser Socio VIP o Elite, no solo puedes vender, sino que también obtienes acceso completo como estudiante. Puedes ver todos los cursos, descargar recursos y copiar prompts sin límites, ahorrándote el costo de una suscripción separada.
                        </div>
                    </details>
                    <details class="group border-b border-gray-700 pb-4">
                        <summary class="flex justify-between items-center cursor-pointer list-none py-2">
                            <span class="text-white font-medium">¿Cómo funciona el 100% de comisión en referidos?</span>
                            <span class="text-gray-400 transition group-open:rotate-180"><ion-icon wire:ignore name="chevron-down"></ion-icon></span>
                        </summary>
                        <div class="text-gray-400 text-sm mt-2 leading-relaxed">
                            Si compartes tu enlace de afiliado y un usuario compra una membresía Premium (ej. el plan de {{ \App\Support\CurrencyManager::formatConverted(29) }}/mes), tú recibes el 100% de ese primer pago ({{ \App\Support\CurrencyManager::formatConverted(29) }}) directamente en tu saldo.
                        </div>
                    </details>
                    <details class="group border-b border-gray-700 pb-4">
                        <summary class="flex justify-between items-center cursor-pointer list-none py-2">
                            <span class="text-white font-medium">¿Cuándo recibo mis pagos?</span>
                            <span class="text-gray-400 transition group-open:rotate-180"><ion-icon wire:ignore name="chevron-down"></ion-icon></span>
                        </summary>
                        <div class="text-gray-400 text-sm mt-2 leading-relaxed">
                            Los socios Creator reciben pagos mensuales. Los socios VIP y Elite disfrutan de retiros semanales (cada lunes) una vez alcanzado el mínimo de retiro.
                        </div>
                    </details>
                </div>
            </div>


            <div class="bg-gradient-to-r from-[#cca000] to-yellow-500 rounded-2xl p-10 text-center text-black shadow-2xl relative overflow-hidden group">
                <div class="relative z-10">
                    <h2 class="text-3xl font-['Poppins'] font-bold mb-4">¿Listo para monetizar tu conocimiento?</h2>
                    <p class="text-lg font-medium opacity-90 mb-8 max-w-xl mx-auto">
                        Únete hoy y comienza a generar ingresos pasivos con nuestros planes de socio.
                    </p>
                    <div class="flex justify-center gap-4">
                        <a href="#planes-vip" class="bg-black text-white px-8 py-3.5 rounded-xl font-bold text-lg hover:bg-gray-900 transition-transform hover:-translate-y-1 shadow-xl flex items-center gap-2">
                            Convertirme en Socio <ion-icon wire:ignore name="arrow-forward"></ion-icon>
                        </a>
                    </div>
                </div>
                <div class="absolute top-0 left-0 w-full h-full bg-[url('{{ asset('assets/images/pattern.png') }}')] opacity-10"></div>
                <ion-icon wire:ignore name="rocket" class="absolute -bottom-6 -left-6 text-9xl opacity-20 rotate-45 group-hover:translate-x-4 group-hover:-translate-y-4 transition-transform duration-700"></ion-icon>
                <ion-icon wire:ignore name="wallet" class="absolute -top-6 -right-6 text-9xl opacity-20 -rotate-12 group-hover:-translate-x-4 group-hover:translate-y-4 transition-transform duration-700"></ion-icon>
            </div>
        </div>
    </div>
</div>
