<div class="relative">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-500/20 rounded-full mix-blend-screen filter blur-3xl opacity-30 animate-blob pointer-events-none"></div>
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-gold-400/10 rounded-full mix-blend-screen filter blur-3xl opacity-30 animate-blob animation-delay-2000 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto">
            <span class="text-gold-400 font-bold uppercase tracking-widest text-xs mb-2 block">Membresía Premium</span>
            <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-6">
                Invierte en tu futuro, <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-400 to-yellow-200">Acelera tu carrera</span>
            </h1>
            <p class="text-lg text-gray-400 mb-8">
                Acceso ilimitado a todos los cursos, descargas de recursos premium y nuestra librería exclusiva de prompts de IA.
            </p>


            <div class="flex items-center justify-center">
                <div class="bg-gray-900/80 border border-gray-700 p-1.5 rounded-full inline-flex relative shadow-xl backdrop-blur-sm">
                    @foreach($availableCycles as $cycle)
                        <button type="button"
                                wire:key="billing-btn-{{ $cycle }}"
                                wire:click.prevent="setBillingCycle('{{ $cycle }}')"
                                class="px-6 py-2 rounded-full text-sm font-semibold transition-all duration-300 relative z-10 flex items-center gap-2 cursor-pointer {{ $billingCycle === $cycle ? 'bg-gold-400 text-black shadow-lg shadow-gold-400/20' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">

                            <span>{{ $cycleLabels[$cycle] ?? ucfirst($cycle) }}</span>

                            @if($cycle === 'yearly')
                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded {{ $billingCycle === $cycle ? 'bg-black/10 text-black' : 'bg-gold-400/20 text-gold-400' }}">
                                    Ahorro
                                </span>
                            @elseif($cycle === 'lifetime')
                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded {{ $billingCycle === $cycle ? 'bg-black/10 text-black' : 'bg-purple-500/20 text-purple-400' }}">
                                    Único
                                </span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-{{ min($plans->count(), 3) }} gap-8 mb-20 items-center {{ $plans->count() === 2 ? 'max-w-4xl mx-auto' : '' }}">
            @foreach($plans as $index => $plan)
                @php
                    $isUserPlan = $userPlanId === $plan->id;
                    $isFeatured = $plan->metadata['is_featured'] ?? ($plans->count() > 1 && $index === 1);
                    $accentColor = $plan->metadata['accent_color'] ?? ($isFeatured ? 'gold' : ($index === 2 ? 'purple' : 'gray'));


                    $displayPrice = $this->getDisplayPrice($plan);
                    $originalPrice = $this->getOriginalPrice($plan);
                    $savings = $this->getSavingsInfo($plan);

                    $periodLabel = match($billingCycle) {
                        'monthly' => '/ mes',
                        'yearly' => '/ año',
                        'lifetime' => '',
                        default => '/ mes',
                    };
                @endphp

                <div wire:key="plan-card-{{ $plan->id }}-{{ $billingCycle }}" class="{{ $isFeatured ? 'bg-dark-card border-2 border-gold-400 rounded-2xl p-8 relative transform md:-translate-y-4 shadow-[0_0_30px_rgba(255,200,0,0.15)]' : 'bg-dark-card border border-dark-border rounded-2xl p-8 hover:border-' . $accentColor . '-500 transition-all duration-300 group' }} {{ $isUserPlan ? 'opacity-60' : '' }}">

                    @if($isFeatured && !$isUserPlan)
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                        <span class="bg-gold-400 text-black text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-lg">Más Popular</span>
                    </div>
                    @endif

                    @if($isUserPlan)
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                        <span class="bg-gray-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-lg">Tu Plan Actual</span>
                    </div>
                    @endif

                    <div class="mb-4">
                        <h3 class="text-xl font-bold {{ $isUserPlan ? 'text-gray-400' : ($isFeatured ? 'text-white' : 'text-white group-hover:text-' . $accentColor . '-400') }} transition-colors">{{ $plan->name }}</h3>
                        <p class="text-sm text-gray-400 mt-2">{{ $plan->description ?? 'Plan de suscripción premium.' }}</p>
                    </div>

                    <div class="mb-6">
                        <div class="flex items-baseline gap-2 flex-wrap">
                            @if($originalPrice)
                            <span class="text-xl font-bold text-gray-500 line-through">{{ \App\Support\CurrencyManager::formatConverted($originalPrice) }}</span>
                            @endif
                            <span class="{{ $isFeatured ? 'text-5xl font-bold text-gold-400' : 'text-4xl font-bold text-white' }}">{{ \App\Support\CurrencyManager::formatConverted($displayPrice) }}</span>
                            @if($periodLabel)
                            <span class="text-gray-500 text-sm">{{ $periodLabel }}</span>
                            @endif
                        </div>
                        @if($savings['percent'] > 0 && $billingCycle !== 'monthly')
                        <p class="text-xs text-green-400 mt-2 font-bold flex items-center gap-1">
                            <ion-icon name="checkmark-circle"></ion-icon>
                            Ahorras {{ \App\Support\CurrencyManager::formatConverted($savings['amount']) }} ({{ $savings['percent'] }}%)
                        </p>
                        @endif
                    </div>

                    @if($isUserPlan)
                        <div class="block w-full py-3 text-center bg-gray-600 text-gray-400 font-bold rounded-xl cursor-not-allowed mb-8">
                            Ya tienes este plan
                        </div>
                    @elseif($isFeatured)
                        <a href="{{ route('checkout.plan', ['id' => $plan->id, 'billing' => $billingCycle]) }}" class="block w-full py-3.5 text-center bg-gold-400 text-black font-bold rounded-xl hover:bg-yellow-300 transition-colors shadow-lg shadow-gold-400/20 mb-8 hover:scale-[1.02] transform duration-200">
                            Unirme Ahora
                        </a>
                    @else
                        <a href="{{ route('checkout.plan', ['id' => $plan->id, 'billing' => $billingCycle]) }}" class="block w-full py-3 text-center {{ $accentColor === 'purple' ? 'bg-dark-hover text-white border border-gray-600 group-hover:border-purple-500 group-hover:text-purple-400' : 'border border-gray-600 text-white hover:bg-gray-800' }} font-bold rounded-xl transition-colors mb-8">
                            {{ $index === 2 ? 'Obtener Acceso Elite' : 'Comenzar' }}
                        </a>
                    @endif

                    @if($plan->features && count($plan->features) > 0)
                    <ul class="space-y-4 text-sm {{ $isFeatured ? 'text-gray-300' : 'text-gray-400' }}">
                        @foreach($plan->features as $feature)
                        <li class="flex items-center gap-3">
                            <ion-icon name="{{ $isFeatured ? 'checkmark-circle' : 'checkmark' }}" class="{{ $isFeatured ? 'text-gold-400' : ($accentColor === 'purple' ? 'text-purple-400' : 'text-white') }} text-lg"></ion-icon>
                            {!! $feature !!}
                        </li>
                        @endforeach


                        @php
                            $allowedCategories = $plan->metadata['allowed_categories'] ?? [];
                        @endphp
                        @foreach($resourceCategories as $category)
                            @if(in_array((string)$category->id, $allowedCategories, true) || in_array($category->id, $allowedCategories))
                            <li class="flex items-center gap-3">
                                <ion-icon name="{{ $isFeatured ? 'checkmark-circle' : 'checkmark' }}" class="{{ $isFeatured ? 'text-gold-400' : ($accentColor === 'purple' ? 'text-purple-400' : 'text-green-400') }} text-lg"></ion-icon>
                                Recursos premium de {{ $category->name }}
                            </li>
                            @else
                            <li class="flex items-center gap-3 opacity-50">
                                <ion-icon name="close" class="text-gray-600 text-lg"></ion-icon>
                                <span class="line-through">Recursos de {{ $category->name }}</span>
                            </li>
                            @endif
                        @endforeach
                    </ul>
                    @else

                    <ul class="space-y-4 text-sm {{ $isFeatured ? 'text-gray-300' : 'text-gray-400' }}">
                        @php
                            $allowedCategories = $plan->metadata['allowed_categories'] ?? [];
                        @endphp
                        @foreach($resourceCategories as $category)
                            @if(in_array((string)$category->id, $allowedCategories, true) || in_array($category->id, $allowedCategories))
                            <li class="flex items-center gap-3">
                                <ion-icon name="{{ $isFeatured ? 'checkmark-circle' : 'checkmark' }}" class="{{ $isFeatured ? 'text-gold-400' : ($accentColor === 'purple' ? 'text-purple-400' : 'text-green-400') }} text-lg"></ion-icon>
                                Recursos premium de {{ $category->name }}
                            </li>
                            @else
                            <li class="flex items-center gap-3 opacity-50">
                                <ion-icon name="close" class="text-gray-600 text-lg"></ion-icon>
                                <span class="line-through">Recursos de {{ $category->name }}</span>
                            </li>
                            @endif
                        @endforeach
                    </ul>
                    @endif
                </div>
            @endforeach
        </div>


        @if($plans->count() > 0)
        <div class="mb-20">
            <h2 class="text-2xl font-bold text-white text-center mb-10">Comparación de Características</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-400 bg-dark-card rounded-2xl border border-dark-border overflow-hidden">
                    <thead class="text-xs text-gray-200 uppercase bg-dark-hover">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-bold w-1/4">Característica</th>
                            @foreach($plans as $index => $plan)
                            <th scope="col" class="px-6 py-4 text-center w-1/4 {{ $index === 1 ? 'text-gold-400 font-bold' : ($index === 2 ? 'text-purple-400 font-bold' : '') }}">{{ $plan->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        <tr>
                            <td class="px-6 py-4 font-medium text-white bg-gray-800/50" colspan="{{ $plans->count() + 1 }}">Cursos, recursos digitales y prompts de IA</td>
                        </tr>
                        <tr class="hover:bg-dark-hover/30">
                            <td class="px-6 py-4">Descargas por día</td>
                            @foreach($plans as $plan)
                            @php $limit = $plan->metadata['download_limit'] ?? 5; @endphp
                            <td class="px-6 py-4 text-center {{ $limit > 50 ? 'text-white font-bold' : '' }}">{{ $limit > 50 ? 'Ilimitado' : $limit . ' descargas' }}</td>
                            @endforeach
                        </tr>
                        <tr class="hover:bg-dark-hover/30">
                            <td class="px-6 py-4">Vistas de Prompts</td>
                            @foreach($plans as $plan)
                            @php $limit = $plan->metadata['prompt_view_limit'] ?? 10; @endphp
                            <td class="px-6 py-4 text-center {{ $limit > 50 ? 'text-white font-bold' : '' }}">{{ $limit > 50 ? 'Ilimitado' : $limit . ' vistas/día' }}</td>
                            @endforeach
                        </tr>
                        <tr class="hover:bg-dark-hover/30">
                            <td class="px-6 py-4">Acceso VIP</td>
                            @foreach($plans as $index => $plan)
                            @php $hasVip = $plan->metadata['access_vip'] ?? false; @endphp
                            <td class="px-6 py-4 text-center">
                                @if($hasVip)
                                <ion-icon name="checkmark" class="{{ $index === 1 ? 'text-gold-400' : 'text-purple-400' }} text-lg"></ion-icon>
                                @else
                                <span class="text-gray-600">No</span>
                                @endif
                            </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        @endif


        <div class="max-w-3xl mx-auto mb-20">
            <h2 class="text-2xl font-bold text-white text-center mb-8">Preguntas Frecuentes</h2>
            <div class="space-y-4">
                <details class="group bg-dark-card border border-dark-border rounded-xl open:border-gold-400/50 transition-colors">
                    <summary class="flex items-center justify-between p-5 cursor-pointer font-medium text-white select-none">
                        <span>¿Puedo cancelar en cualquier momento?</span>
                        <ion-icon name="chevron-down" class="text-gray-400 group-open:rotate-180 transition-transform"></ion-icon>
                    </summary>
                    <div class="px-5 pb-5 text-sm text-gray-400 pt-0 group-open:text-gray-300">
                        Sí, no tenemos contratos de permanencia. Puedes cancelar tu suscripción desde tu panel de usuario en cualquier momento y mantendrás el acceso hasta el final del ciclo de facturación.
                    </div>
                </details>
                <details class="group bg-dark-card border border-dark-border rounded-xl open:border-gold-400/50 transition-colors">
                    <summary class="flex items-center justify-between p-5 cursor-pointer font-medium text-white select-none">
                        <span>¿Los recursos tienen licencia GPL?</span>
                        <ion-icon name="chevron-down" class="text-gray-400 group-open:rotate-180 transition-transform"></ion-icon>
                    </summary>
                    <div class="px-5 pb-5 text-sm text-gray-400 pt-0 group-open:text-gray-300">
                        La mayoría de nuestros temas y plugins de WordPress se distribuyen bajo licencia GPL v3, lo que significa que puedes usarlos en tantos sitios como desees.
                    </div>
                </details>
                <details class="group bg-dark-card border border-dark-border rounded-xl open:border-gold-400/50 transition-colors">
                    <summary class="flex items-center justify-between p-5 cursor-pointer font-medium text-white select-none">
                        <span>¿Ofrecen reembolsos?</span>
                        <ion-icon name="chevron-down" class="text-gray-400 group-open:rotate-180 transition-transform"></ion-icon>
                    </summary>
                    <div class="px-5 pb-5 text-sm text-gray-400 pt-0 group-open:text-gray-300">
                        Ofrecemos una garantía de devolución de dinero de 7 días si no has descargado más de 3 recursos premium, para proteger nuestra propiedad intelectual.
                    </div>
                </details>
            </div>
        </div>


        <div class="text-center pb-8 border-t border-gray-800 pt-10">
            <p class="text-gray-500 text-sm mb-4">Empresas que confían en nuestros alumnos y recursos</p>
            <div class="flex flex-wrap justify-center gap-8 opacity-50 grayscale hover:grayscale-0 transition-all duration-500">
                <i class="fa-brands fa-google text-2xl"></i>
                <i class="fa-brands fa-microsoft text-2xl"></i>
                <i class="fa-brands fa-spotify text-2xl"></i>
                <i class="fa-brands fa-amazon text-2xl"></i>
                <i class="fa-brands fa-stripe text-2xl"></i>
            </div>
        </div>
    </div>
</div>
