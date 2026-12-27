<div>
    @php
        $siteName = \App\Models\Setting::get('site_name', 'Elitmaster Academy');
        $activeCurrency = \App\Support\CurrencyManager::activeCurrency();
        $activeCurrencySymbol = \App\Support\CurrencyManager::symbol($activeCurrency);
    @endphp
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 10px 10px -5px rgba(0, 0, 0, 0.3);
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }
    </style>
    <div class="max-w-7xl mx-auto w-full">

        <div class="grid lg:grid-cols-2 gap-12 items-center mb-20 pt-8">
            <div>
                <span class="inline-block py-1 px-3 rounded-full bg-gold-400/10 border border-gold-400/20 text-gold-400 text-xs font-bold uppercase tracking-wider mb-4">
                    Enseña y Gana
                </span>
                <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-6 leading-tight">
                    Comparte tu conocimiento, <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-400 to-yellow-200">Construye tu Legado</span>
                </h1>
                <p class="text-lg text-gray-400 mb-8 leading-relaxed">
                    Únete a la plataforma de aprendizaje de mayor crecimiento. Sube tus cursos, llega a miles de estudiantes y genera ingresos pasivos con las comisiones más altas del mercado.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#planes" class="px-8 py-3.5 bg-gold-400 hover:bg-gold-500 text-black font-bold rounded-xl transition-all shadow-lg hover:shadow-gold-400/20 flex items-center gap-2">
                        <ion-icon wire:ignore name="videocam"></ion-icon> Empezar a Enseñar
                    </a>
                    <button wire:click="openCalculator" class="px-8 py-3.5 bg-dark-card border border-gray-600 hover:border-white text-white font-bold rounded-xl transition-all">
                        Calcular Ganancias
                    </button>
                </div>
                <div class="mt-8 flex gap-8 border-t border-gray-800 pt-6">
                    <div>
                        <span class="block text-2xl font-bold text-white">{{ number_format($totalStudents) ?: '50k+' }}</span>
                        <span class="text-xs text-gray-500 uppercase">Estudiantes</span>
                    </div>
                    <div>
                        <span class="block text-2xl font-bold text-white">{{ $totalPaidToInstructors > 0 ? \App\Support\CurrencyManager::formatConverted($totalPaidToInstructors) : $activeCurrencySymbol . '2M+' }}</span>
                        <span class="text-xs text-gray-500 uppercase">Pagado a Instructores</span>
                    </div>
                </div>
            </div>
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-gold-400 to-purple-600 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-1000"></div>
                <div class="video-container relative z-10 bg-black rounded-2xl border border-gray-800">
                    <iframe src="https://iframe.mediadelivery.net/embed/279891/f7530833-a992-48db-8cb3-a981ce30a636" loading="lazy" allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture;" allowfullscreen="true"></iframe>
                </div>
            </div>
        </div>

        <div class="mb-20">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-display font-bold text-white mb-2">Historias de Éxito</h2>
                <p class="text-gray-400">Conoce a quienes ya están viviendo de su pasión.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($topInstructors as $index => $instructor)
                <div class="bg-dark-card border border-gray-700 rounded-2xl p-6 text-center hover:border-gold-400/50 transition-all group">
                    <div class="relative w-24 h-24 mx-auto mb-4">
                        <img src="{{ $instructor->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($instructor->name . ' ' . $instructor->surname) . '&background=random' }}"
                             class="w-full h-full rounded-full object-cover border-4 border-dark-bg shadow-lg group-hover:border-gold-400 transition-colors"
                             alt="{{ $instructor->name }}">
                        @if($index === 0)
                        <div class="absolute bottom-0 right-0 bg-gold-400 text-black text-xs font-bold px-2 py-0.5 rounded-full border border-white">TOP 1</div>
                        @endif
                    </div>
                    <h3 class="text-lg font-bold text-white mb-1">{{ $instructor->name }} {{ $instructor->surname }}</h3>
                    <p class="text-xs text-gray-400 mb-4">{{ $instructor->partnerProfile->professional_title ?? ($instructor->currentPlan->name ?? 'Instructor') }}</p>
                    <div class="bg-dark-bg rounded-xl p-3 border border-gray-800">
                        <span class="text-[10px] text-gray-500 uppercase font-bold tracking-wide block mb-1">Ganancias Totales</span>
                        <span class="text-2xl font-display font-bold text-green-400">{{ \App\Support\CurrencyManager::formatConverted($instructor->transactions_as_seller_sum_seller_earnings ?? 0) }}</span>
                    </div>
                </div>
                @empty

                <div class="col-span-full">
                    <div class="bg-dark-card border border-gray-700 rounded-2xl p-12 text-center">
                        <ion-icon wire:ignore name="school-outline" class="text-6xl text-gray-600 mb-4"></ion-icon>
                        <h3 class="text-xl font-bold text-white mb-2">¡Sé el primero en destacar!</h3>
                        <p class="text-gray-400 max-w-md mx-auto">
                            Aún no tenemos instructores destacados. Crea tu primer curso y aparece aquí.
                        </p>
                        <a href="#planes" class="mt-6 inline-flex items-center gap-2 px-6 py-3 bg-gold-400 text-black font-bold rounded-xl hover:bg-gold-500 transition-colors">
                            <ion-icon wire:ignore name="videocam"></ion-icon> Convertirme en Instructor
                        </a>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        <div id="planes" class="mb-20 scroll-mt-20">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-display font-bold text-white mb-4">Elige tu Plan de Instructor</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">
                    Empieza gratis y escala tus beneficios a medida que creces. Sin contratos forzosos, cancela cuando quieras.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start relative">
                @forelse($instructorPlans as $index => $plan)
                @php
                    $metadata = is_array($plan->metadata) ? $plan->metadata : json_decode($plan->metadata ?? '{}', true);
                    $features = is_array($plan->features) ? $plan->features : json_decode($plan->features ?? '[]', true);
                    $commission = $metadata['commission_percent'] ?? 70;
                    $isPopular = $index === 1 || $plan->price > 0 && $plan->price < 50;
                    $colors = [
                        0 => ['border' => 'gray-700', 'hover' => 'gray-500', 'text' => 'blue-400', 'bg' => 'dark-bg/50', 'bgBorder' => 'gray-700'],
                        1 => ['border' => 'gold-400', 'hover' => 'gold-500', 'text' => 'gold-400', 'bg' => 'gold-400/10', 'bgBorder' => 'gold-400/30'],
                        2 => ['border' => 'gray-700', 'hover' => 'purple-500', 'text' => 'purple-400', 'bg' => 'purple-500/10', 'bgBorder' => 'purple-500/30'],
                    ];
                    $color = $colors[$index] ?? $colors[0];
                @endphp
                <div class="bg-dark-card border{{ $isPopular ? '-2' : '' }} border-{{ $color['border'] }} rounded-2xl p-8 {{ $isPopular ? 'relative transform md:-translate-y-4 shadow-2xl' : 'hover:border-' . $color['hover'] }} transition-all">
                    @if($isPopular)
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-gold-400 text-black text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider">
                        Más Popular
                    </div>
                    @endif
                    <h3 class="text-xl font-bold text-white mb-2">{{ $plan->name }}</h3>
                    <p class="text-sm text-gray-400 mb-6">{{ $plan->description ?: 'Plan para instructores.' }}</p>
                    <div class="mb-6">
                        @if($plan->price == 0)
                        <span class="text-4xl font-bold text-white">Gratis</span>
                        <span class="text-sm text-gray-500">/ de por vida</span>
                        @else
                            @if($plan->discount_price && $plan->discount_price < $plan->price)
                            <span class="text-lg line-through text-gray-500">{{ \App\Support\CurrencyManager::formatConverted($plan->price) }}</span>
                            <span class="text-4xl font-bold {{ $isPopular ? 'text-gold-400' : 'text-white' }}">{{ \App\Support\CurrencyManager::formatConverted($plan->discount_price) }}</span>
                            @else
                            <span class="text-4xl font-bold {{ $isPopular ? 'text-gold-400' : 'text-white' }}">{{ \App\Support\CurrencyManager::formatConverted($plan->price) }}</span>
                            @endif
                        <span class="text-sm text-gray-500">/ {{ $plan->billing_cycle == 'monthly' ? 'mes' : ($plan->billing_cycle == 'yearly' ? 'año' : 'único') }}</span>
                        @endif
                    </div>
                    <div class="bg-{{ $color['bg'] }} rounded-xl p-4 mb-6 text-center border border-{{ $color['bgBorder'] }}">
                        <span class="block text-{{ $color['text'] }} text-xs uppercase font-bold">Tu Comisión</span>
                        <span class="block {{ $isPopular ? 'text-5xl' : 'text-4xl' }} font-display font-bold text-white">{{ $commission }}%</span>
                        <span class="text-xs text-{{ $color['text'] }}">por venta</span>
                    </div>
                    <ul class="space-y-3 text-sm text-gray-300 mb-8">
                        @foreach($features as $feature)
                        <li class="flex items-center gap-3">
                            <ion-icon wire:ignore name="checkmark-circle" class="text-{{ $color['text'] }}"></ion-icon>
                            {!! $feature !!}
                        </li>
                        @endforeach
                    </ul>
                    @if($plan->price == 0)
                    <a href="{{ auth()->check() ? route('partner.dashboard') : route('register') }}" class="block w-full py-3 text-center bg-dark-bg border border-gray-600 text-white font-bold rounded-xl hover:bg-white hover:text-black transition-all">
                        Empezar Gratis
                    </a>
                    @elseif($isPopular)
                    <a href="{{ route('checkout.plan', ['id' => $plan->id, 'billing' => $plan->billing_cycle ?? 'monthly']) }}" class="block w-full py-4 text-center bg-gold-400 text-black font-bold rounded-xl hover:bg-gold-500 transition-all shadow-lg shadow-gold-400/20">
                        Elegir Plan {{ $plan->name }}
                    </a>
                    @else
                    <a href="{{ route('checkout.plan', ['id' => $plan->id, 'billing' => $plan->billing_cycle ?? 'monthly']) }}" class="block w-full py-3 text-center bg-dark-bg border border-gray-600 text-white font-bold rounded-xl hover:bg-{{ $color['text'] }} hover:border-{{ $color['text'] }} transition-all">
                        Elegir {{ $plan->name }}
                    </a>
                    @endif
                </div>
                @empty

                <div class="col-span-full">
                    <div class="bg-dark-card border border-gray-700 rounded-2xl p-12 text-center">
                        <ion-icon wire:ignore name="layers-outline" class="text-6xl text-gray-600 mb-4"></ion-icon>
                        <h3 class="text-xl font-bold text-white mb-2">Planes próximamente</h3>
                        <p class="text-gray-400 max-w-md mx-auto">
                            Estamos preparando planes de instructor increíbles. ¡Vuelve pronto!
                        </p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        <div class="max-w-3xl mx-auto mb-20 bg-dark-card border border-dark-border rounded-2xl p-8">
            <h3 class="text-2xl font-bold text-white text-center mb-8">Preguntas Frecuentes</h3>
            <div class="space-y-4">
                <details class="group border-b border-gray-700 pb-4">
                    <summary class="flex justify-between items-center cursor-pointer list-none">
                        <span class="text-white font-medium">¿Cuándo recibo mis pagos?</span>
                        <span class="transition group-open:rotate-180"><ion-icon wire:ignore name="chevron-down"></ion-icon></span>
                    </summary>
                    <div class="text-gray-400 text-sm mt-3 group-open:animate-fadeIn">
                        Los pagos se procesan mensualmente. Recibirás tus ganancias entre el día 1 y 5 de cada mes a través de PayPal, Payoneer o Transferencia Bancaria.
                    </div>
                </details>
                <details class="group border-b border-gray-700 pb-4">
                    <summary class="flex justify-between items-center cursor-pointer list-none">
                        <span class="text-white font-medium">¿Qué significa 2 cursos gratis en el plan Starter?</span>
                        <span class="transition group-open:rotate-180"><ion-icon wire:ignore name="chevron-down"></ion-icon></span>
                    </summary>
                    <div class="text-gray-400 text-sm mt-3 group-open:animate-fadeIn">
                        Significa que puedes publicar hasta 2 cursos que los estudiantes pueden tomar sin pagar. No hay límite para la cantidad de cursos de pago (Premium) que puedes subir.
                    </div>
                </details>
                <details class="group">
                    <summary class="flex justify-between items-center cursor-pointer list-none">
                        <span class="text-white font-medium">¿Puedo cambiar de plan en cualquier momento?</span>
                        <span class="transition group-open:rotate-180"><ion-icon wire:ignore name="chevron-down"></ion-icon></span>
                    </summary>
                    <div class="text-gray-400 text-sm mt-3 group-open:animate-fadeIn">
                        Sí, puedes mejorar tu plan (Upgrade) o bajar de plan (Downgrade) en cualquier momento desde tu panel de instructor. Los cambios de comisión se aplican inmediatamente.
                    </div>
                </details>
            </div>
        </div>
    </div>

    @if($showCalculator)
    <div class="fixed inset-0 z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" wire:click="closeCalculator"></div>
        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-2xl bg-dark-card border border-gray-700 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg" wire:click.stop>
                    <div class="bg-dark-bg/50 px-4 py-3 sm:px-6 border-b border-gray-700 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-white flex items-center gap-2" id="modal-title">
                            <ion-icon wire:ignore name="calculator" class="text-gold-400"></ion-icon> Simulador de Ingresos
                        </h3>
                        <button type="button" class="text-gray-400 hover:text-white transition-colors" wire:click="closeCalculator">
                            <ion-icon wire:ignore name="close" class="text-2xl"></ion-icon>
                        </button>
                    </div>
                    <div class="px-4 py-6 sm:p-6 space-y-6">
                        <div>
                            <label for="course-price" class="block text-sm font-medium text-gray-300 mb-2">Precio de tu Curso ({{ $activeCurrencySymbol }})</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <span class="text-gray-500 sm:text-sm">{{ $activeCurrencySymbol }}</span>
                                </div>
                                <input type="number" wire:model.live="coursePrice" id="course-price" min="1"
                                       class="block w-full rounded-xl border-gray-600 bg-dark-bg pl-7 pr-12 py-3 text-white focus:border-gold-400 focus:ring-gold-400 sm:text-sm transition-colors"
                                       placeholder="0.00">
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <label for="monthly-sales" class="block text-sm font-medium text-gray-300">Ventas estimadas al mes</label>
                                <span class="text-gold-400 font-bold">{{ $monthlySales }}</span>
                            </div>
                            <input type="range" wire:model.live="monthlySales" id="monthly-sales" min="1" max="1000"
                                   class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer accent-gold-400">
                        </div>
                        <div>
                            <label for="plan-select" class="block text-sm font-medium text-gray-300 mb-2">Tu Plan de Instructor</label>
                            <select wire:model.live="selectedCommission" id="plan-select"
                                    class="block w-full rounded-xl border-gray-600 bg-dark-bg py-3 px-4 text-white focus:border-gold-400 focus:ring-gold-400 sm:text-sm">
                                @forelse($instructorPlans as $plan)
                                    @php
                                        $planMeta = is_array($plan->metadata) ? $plan->metadata : json_decode($plan->metadata ?? '{}', true);
                                        $commissionPercent = ($planMeta['commission_percent'] ?? 70) / 100;
                                    @endphp
                                    <option value="{{ $commissionPercent }}">{{ $plan->name }} ({{ $planMeta['commission_percent'] ?? 70 }}% Comisión)</option>
                                @empty
                                    <option value="0.70">Starter (70% Comisión)</option>
                                    <option value="0.80">Pro (80% Comisión)</option>
                                    <option value="0.95">Expert (95% Comisión)</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="bg-gradient-to-r from-gold-400/10 to-transparent border border-gold-400/30 rounded-xl p-5 text-center relative overflow-hidden">
                            <div class="relative z-10">
                                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Tus Ganancias Mensuales</p>
                                <h2 class="text-4xl font-display font-bold text-white mb-1">
                                    {{ \App\Support\CurrencyManager::formatRaw($coursePrice * $monthlySales * $selectedCommission, $activeCurrency) }}
                                </h2>
                                <p class="text-xs text-green-400 font-medium">Ingreso 100% pasivo</p>
                            </div>
                            <div class="absolute -right-4 -bottom-4 text-gold-400/10 transform rotate-12">
                                <ion-icon wire:ignore name="cash" class="text-8xl"></ion-icon>
                            </div>
                        </div>
                    </div>
                    <div class="bg-dark-bg/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-700">
                        <a href="#planes" wire:click="closeCalculator" class="inline-flex w-full justify-center rounded-xl bg-gold-400 px-3 py-2.5 text-sm font-bold text-black shadow-sm hover:bg-gold-500 sm:ml-3 sm:w-auto transition-colors">
                            Ver Planes
                        </a>
                        <button type="button" wire:click="closeCalculator" class="mt-3 inline-flex w-full justify-center rounded-xl bg-transparent border border-gray-600 px-3 py-2.5 text-sm font-semibold text-gray-300 shadow-sm hover:bg-dark-hover hover:text-white sm:mt-0 sm:w-auto transition-colors">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
