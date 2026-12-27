<div>
    @php
        $siteName = \App\Models\Setting::get('site_name', 'Elitmaster Academy');
    @endphp


    @if(session()->has('success'))
    <div class="max-w-6xl mx-auto px-4 pt-4">
        <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-4 py-3 rounded-xl flex items-center gap-2">
            <ion-icon name="checkmark-circle" class="text-xl"></ion-icon>
            {{ session('success') }}
        </div>
    </div>
    @endif

    <div class="max-w-6xl mx-auto">

        <div class="text-center mb-16 pt-8">
            <span class="inline-block py-1 px-3 rounded-full bg-gold-400/10 text-gold-400 text-xs font-bold tracking-wider uppercase mb-4 border border-gold-400/20 animate-pulse">
                Oportunidad de Negocio
            </span>
            <h1 class="text-4xl md:text-5xl font-display font-bold text-white mb-6">
                Gana dinero recomendando <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-gold-400 to-yellow-100" style="background-image: linear-gradient(to right, #ffc800, #fef9c3); -webkit-background-clip: text; background-clip: text; color: transparent;">lo mejor de {{ $siteName }}</span>
            </h1>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                Únete a nuestro programa de afiliados y genera ingresos pasivos. Escala niveles y aumenta tus comisiones hasta un 50%.
            </p>
        </div>


        <div class="relative mb-20 px-4">
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full max-w-3xl h-64 bg-gold-400/10 blur-[100px] rounded-full -z-10"></div>
            <div class="flex flex-col md:flex-row items-end justify-center gap-6 md:gap-8">

                @if(isset($topAffiliates[1]))
                <div class="order-2 md:order-1 w-full max-w-xs bg-[#000000] border border-gray-700 rounded-t-2xl p-6 text-center transform hover:-translate-y-2 transition-transform duration-300 relative">
                    <div class="absolute -top-6 left-1/2 transform -translate-x-1/2">
                        <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center border-4 border-dark-bg shadow-lg">
                            <span class="text-gray-800 font-bold text-lg">2</span>
                        </div>
                    </div>
                    <div class="mt-4 mb-3">
                        <img src="{{ $topAffiliates[1]->profile_photo_url }}"
                             class="w-20 h-20 rounded-full border-4 border-gray-300 mx-auto object-cover">
                    </div>
                    <h3 class="text-white font-bold text-lg">{{ $topAffiliates[1]->name }} {{ $topAffiliates[1]->surname ? substr($topAffiliates[1]->surname, 0, 1) . '.' : '' }}</h3>
                    <p class="text-gray-400 text-sm mb-4">{{ $topAffiliates[1]->affiliateLevel->name ?? 'Afiliado' }}</p>
                    <div class="bg-gray-800/50 rounded-lg p-3 border border-gray-700">
                        <p class="text-xs text-gray-500 uppercase font-bold">Nivel</p>
                        <p class="text-xl font-bold text-gray-300">{{ $topAffiliates[1]->affiliateLevel->commission_percentage ?? 20 }}%</p>
                    </div>
                    <div class="mt-4 text-gray-400 text-4xl">
                        <ion-icon name="trophy"></ion-icon>
                    </div>
                </div>
                @else
                <div class="order-2 md:order-1 w-full max-w-xs bg-[#000000] border border-gray-700 rounded-t-2xl p-6 text-center relative opacity-50">
                    <div class="absolute -top-6 left-1/2 transform -translate-x-1/2">
                        <div class="w-12 h-12 bg-gray-600 rounded-full flex items-center justify-center border-4 border-dark-bg shadow-lg">
                            <span class="text-gray-400 font-bold text-lg">2</span>
                        </div>
                    </div>
                    <div class="mt-8 mb-3">
                        <div class="w-20 h-20 rounded-full border-4 border-gray-600 mx-auto bg-gray-700 flex items-center justify-center">
                            <ion-icon name="person" class="text-3xl text-gray-500"></ion-icon>
                        </div>
                    </div>
                    <h3 class="text-gray-500 font-bold text-lg">Puesto disponible</h3>
                    <p class="text-gray-600 text-sm mb-4">¡Únete ahora!</p>
                </div>
                @endif


                @if(isset($topAffiliates[0]))
                <div class="order-1 md:order-2 w-full max-w-xs bg-gradient-to-b from-gold-400/20 to-dark-card border border-gold-400/50 rounded-t-3xl p-8 text-center transform scale-105 z-10 shadow-[0_0_50px_rgba(255,200,0,0.15)] relative">
                    <div class="absolute -top-5 left-1/2 transform -translate-x-1/2 text-gold-400 text-5xl drop-shadow-lg animate-bounce">
                        <ion-icon name="trophy"></ion-icon>
                    </div>
                    <div class="mt-8 mb-4 relative">
                        <div class="absolute inset-0 bg-gold-400 rounded-full blur-md opacity-50"></div>
                        <img src="{{ $topAffiliates[0]->profile_photo_url }}"
                             class="w-24 h-24 rounded-full border-4 border-gold-400 mx-auto object-cover relative z-10">
                        <div class="absolute -bottom-2 -right-2 bg-gold-400 text-black text-xs font-bold px-2 py-1 rounded-full z-20">TOP 1</div>
                    </div>
                    <h3 class="text-white font-bold text-2xl">{{ $topAffiliates[0]->name }} {{ $topAffiliates[0]->surname ? substr($topAffiliates[0]->surname, 0, 1) . '.' : '' }}</h3>
                    <p class="text-gold-400 text-sm font-bold mb-6 tracking-wide">{{ $topAffiliates[0]->affiliateLevel->name ?? 'Master Affiliate' }}</p>
                    <div class="bg-gold-400/10 rounded-xl p-4 border border-gold-400/30 mb-2">
                        <p class="text-xs text-gold-400 uppercase font-bold mb-1">Comisión Actual</p>
                        <p class="text-3xl font-display font-bold text-white">{{ $topAffiliates[0]->affiliateLevel->commission_percentage ?? 50 }}%</p>
                    </div>
                </div>
                @else
                <div class="order-1 md:order-2 w-full max-w-xs bg-gradient-to-b from-gold-400/10 to-dark-card border border-gold-400/30 rounded-t-3xl p-8 text-center transform scale-105 z-10 relative opacity-60">
                    <div class="absolute -top-5 left-1/2 transform -translate-x-1/2 text-gold-400/50 text-5xl">
                        <ion-icon name="trophy"></ion-icon>
                    </div>
                    <div class="mt-8 mb-4">
                        <div class="w-24 h-24 rounded-full border-4 border-gold-400/30 mx-auto bg-gray-800 flex items-center justify-center">
                            <ion-icon name="person" class="text-4xl text-gray-500"></ion-icon>
                        </div>
                    </div>
                    <h3 class="text-gray-400 font-bold text-2xl">Primer puesto</h3>
                    <p class="text-gold-400/50 text-sm font-bold mb-6">¡Sé el primero!</p>
                </div>
                @endif


                @if(isset($topAffiliates[2]))
                <div class="order-3 w-full max-w-xs bg-[#000000] border border-gray-700 rounded-t-2xl p-6 text-center transform hover:-translate-y-2 transition-transform duration-300 relative">
                    <div class="absolute -top-6 left-1/2 transform -translate-x-1/2">
                        <div class="w-12 h-12 bg-yellow-700 rounded-full flex items-center justify-center border-4 border-dark-bg shadow-lg">
                            <span class="text-white font-bold text-lg">3</span>
                        </div>
                    </div>
                    <div class="mt-4 mb-3">
                        <img src="{{ $topAffiliates[2]->profile_photo_url }}"
                             class="w-20 h-20 rounded-full border-4 border-yellow-700 mx-auto object-cover">
                    </div>
                    <h3 class="text-white font-bold text-lg">{{ $topAffiliates[2]->name }} {{ $topAffiliates[2]->surname ? substr($topAffiliates[2]->surname, 0, 1) . '.' : '' }}</h3>
                    <p class="text-gray-400 text-sm mb-4">{{ $topAffiliates[2]->affiliateLevel->name ?? 'Afiliado' }}</p>
                    <div class="bg-gray-800/50 rounded-lg p-3 border border-gray-700">
                        <p class="text-xs text-gray-500 uppercase font-bold">Nivel</p>
                        <p class="text-xl font-bold text-yellow-700">{{ $topAffiliates[2]->affiliateLevel->commission_percentage ?? 20 }}%</p>
                    </div>
                    <div class="mt-4 text-yellow-800 text-4xl">
                        <ion-icon name="trophy"></ion-icon>
                    </div>
                </div>
                @else
                <div class="order-3 w-full max-w-xs bg-[#000000] border border-gray-700 rounded-t-2xl p-6 text-center relative opacity-50">
                    <div class="absolute -top-6 left-1/2 transform -translate-x-1/2">
                        <div class="w-12 h-12 bg-yellow-900 rounded-full flex items-center justify-center border-4 border-dark-bg shadow-lg">
                            <span class="text-gray-400 font-bold text-lg">3</span>
                        </div>
                    </div>
                    <div class="mt-8 mb-3">
                        <div class="w-20 h-20 rounded-full border-4 border-gray-600 mx-auto bg-gray-700 flex items-center justify-center">
                            <ion-icon name="person" class="text-3xl text-gray-500"></ion-icon>
                        </div>
                    </div>
                    <h3 class="text-gray-500 font-bold text-lg">Puesto disponible</h3>
                    <p class="text-gray-600 text-sm mb-4">¡Únete ahora!</p>
                </div>
                @endif
            </div>
            <div class="h-4 bg-gradient-to-r from-transparent via-gray-800 to-transparent w-full mt-0 rounded-full opacity-50"></div>
        </div>


        <div class="mb-20">
            <h2 class="text-3xl font-bold text-white text-center mb-12">Tu Camino al Éxito</h2>
            <div class="relative">
                <div class="absolute top-1/2 left-0 w-full h-1 bg-gray-800 -translate-y-1/2 hidden md:block z-0"></div>
                <div class="absolute top-1/2 left-0 h-1 bg-gradient-to-r from-blue-500 to-purple-500 -translate-y-1/2 hidden md:block z-0" style="width: 50%"></div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
                    @forelse($affiliateLevels as $index => $level)
                    @php
                        $colors = [
                            0 => ['bg' => 'blue-500/20', 'text' => 'blue-400', 'icon' => 'rocket', 'border' => 'blue-400'],
                            1 => ['bg' => 'green-500/20', 'text' => 'green-400', 'icon' => 'trending-up', 'border' => 'green-400'],
                            2 => ['bg' => 'purple-500/20', 'text' => 'purple-400', 'icon' => 'diamond', 'border' => 'purple-400'],
                            3 => ['bg' => 'gold-400', 'text' => 'gold-400', 'icon' => 'ribbon', 'border' => 'gold-400', 'special' => true],
                        ];
                        $color = $colors[$index] ?? $colors[0];
                    @endphp

                    @if(isset($color['special']) && $color['special'])

                    <div class="bg-[#000000] border border-gold-400 p-6 rounded-2xl text-center group shadow-[0_0_20px_rgba(255,200,0,0.1)] relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-16 h-16 bg-gold-400/20 rounded-bl-full -mr-8 -mt-8"></div>
                        <div class="w-16 h-16 bg-gold-400 text-black rounded-full flex items-center justify-center text-3xl mx-auto mb-4 border-4 border-dark-bg group-hover:scale-110 transition-transform shadow-lg">
                            <ion-icon name="{{ $color['icon'] }}"></ion-icon>
                        </div>
                        <h3 class="text-white font-bold text-lg mb-1">{{ $level->name }}</h3>
                        <p class="text-gold-400 font-bold text-3xl mb-2">{{ $level->commission_percentage }}%</p>
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-3">Comisión por Venta</p>
                        <div class="text-xs bg-gold-400/20 border border-gold-400/30 py-1 px-2 rounded text-gold-400 font-bold inline-block">
                            Al ganar ${{ number_format($level->sales_requirement, 0) }}
                        </div>
                    </div>
                    @else

                    <div class="bg-[#000000] border border-gray-700 p-6 rounded-2xl text-center group hover:border-{{ $color['border'] }} transition-all">
                        <div class="w-16 h-16 bg-{{ $color['bg'] }} text-{{ $color['text'] }} rounded-full flex items-center justify-center text-2xl mx-auto mb-4 border-4 border-dark-bg group-hover:scale-110 transition-transform">
                            <ion-icon name="{{ $color['icon'] }}"></ion-icon>
                        </div>
                        <h3 class="text-white font-bold text-lg mb-1">{{ $level->name }}</h3>
                        <p class="text-{{ $color['text'] }} font-bold text-2xl mb-2">{{ $level->commission_percentage }}%</p>
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-3">Comisión por Venta</p>
                        <div class="text-xs bg-gray-800 py-1 px-2 rounded text-gray-300 inline-block">
                            @if($level->sales_requirement == 0)
                                Inicio inmediato
                            @else
                                Al ganar <span class="text-white font-bold">${{ number_format($level->sales_requirement, 0) }}</span>
                            @endif
                        </div>
                    </div>
                    @endif
                    @empty

                    <div class="bg-[#000000] border border-gray-700 p-6 rounded-2xl text-center group hover:border-blue-400 transition-all">
                        <div class="w-16 h-16 bg-blue-500/20 text-blue-400 rounded-full flex items-center justify-center text-2xl mx-auto mb-4 border-4 border-dark-bg group-hover:scale-110 transition-transform">
                            <ion-icon name="rocket"></ion-icon>
                        </div>
                        <h3 class="text-white font-bold text-lg mb-1">Iniciado</h3>
                        <p class="text-blue-400 font-bold text-2xl mb-2">20%</p>
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-3">Comisión por Venta</p>
                        <div class="text-xs bg-gray-800 py-1 px-2 rounded text-gray-300 inline-block">Inicio inmediato</div>
                    </div>
                    <div class="bg-[#000000] border border-gray-700 p-6 rounded-2xl text-center group hover:border-green-400 transition-all">
                        <div class="w-16 h-16 bg-green-500/20 text-green-400 rounded-full flex items-center justify-center text-2xl mx-auto mb-4 border-4 border-dark-bg group-hover:scale-110 transition-transform">
                            <ion-icon name="trending-up"></ion-icon>
                        </div>
                        <h3 class="text-white font-bold text-lg mb-1">Avanzado</h3>
                        <p class="text-green-400 font-bold text-2xl mb-2">25%</p>
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-3">Comisión por Venta</p>
                        <div class="text-xs bg-gray-800 py-1 px-2 rounded text-gray-300 inline-block">Al ganar <span class="text-white font-bold">$100</span></div>
                    </div>
                    <div class="bg-[#000000] border border-gray-700 p-6 rounded-2xl text-center group hover:border-purple-400 transition-all">
                        <div class="w-16 h-16 bg-purple-500/20 text-purple-400 rounded-full flex items-center justify-center text-2xl mx-auto mb-4 border-4 border-dark-bg group-hover:scale-110 transition-transform">
                            <ion-icon name="diamond"></ion-icon>
                        </div>
                        <h3 class="text-white font-bold text-lg mb-1">Experto</h3>
                        <p class="text-purple-400 font-bold text-2xl mb-2">30%</p>
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-3">Comisión por Venta</p>
                        <div class="text-xs bg-gray-800 py-1 px-2 rounded text-gray-300 inline-block">Al ganar <span class="text-white font-bold">$500</span></div>
                    </div>
                    <div class="bg-[#000000] border border-gold-400 p-6 rounded-2xl text-center group shadow-[0_0_20px_rgba(255,200,0,0.1)] relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-16 h-16 bg-gold-400/20 rounded-bl-full -mr-8 -mt-8"></div>
                        <div class="w-16 h-16 bg-gold-400 text-black rounded-full flex items-center justify-center text-3xl mx-auto mb-4 border-4 border-dark-bg group-hover:scale-110 transition-transform shadow-lg">
                            <ion-icon name="ribbon"></ion-icon>
                        </div>
                        <h3 class="text-white font-bold text-lg mb-1">Master</h3>
                        <p class="text-gold-400 font-bold text-3xl mb-2">50%</p>
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-3">Comisión por Venta</p>
                        <div class="text-xs bg-gold-400/20 border border-gold-400/30 py-1 px-2 rounded text-gold-400 font-bold inline-block">Al ganar $1,000</div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>


        <div class="bg-[#000000] border border-[#334155] rounded-2xl overflow-hidden mb-12">
            <div class="p-6 border-b border-gray-700">
                <h3 class="text-lg font-bold text-white">Lista de socios afiliados</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-400">
                    <thead class="bg-gray-800/50 text-xs uppercase font-medium text-gray-300">
                        <tr>
                            <th class="px-6 py-4">#</th>
                            <th class="px-6 py-4">Afiliado</th>
                            <th class="px-6 py-4 text-center">Rango</th>
                            <th class="px-6 py-4 text-center">Miembro desde</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700/50">
                        @forelse($affiliatesList as $index => $affiliate)
                        <tr class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4 font-bold text-white">{{ $affiliatesList->firstItem() + $index }}</td>
                            <td class="px-6 py-4 flex items-center gap-3">
                                <img src="{{ $affiliate->profile_photo_url }}"
                                     class="w-8 h-8 rounded-full object-cover">
                                {{ $affiliate->name }} {{ $affiliate->surname }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($affiliate->affiliateLevel)
                                <span class="bg-{{ $affiliate->affiliateLevel->id == 4 ? 'gold-400/10 text-gold-400 border-gold-400/20' : 'purple-500/10 text-purple-400 border-purple-500/20' }} border px-2 py-0.5 rounded text-xs">
                                    {{ $affiliate->affiliateLevel->name }}
                                </span>
                                @else
                                <span class="bg-blue-500/10 text-blue-400 border border-blue-500/20 px-2 py-0.5 rounded text-xs">Iniciado</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">{{ $affiliate->created_at->format('M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                <ion-icon name="people-outline" class="text-4xl mb-2 block mx-auto"></ion-icon>
                                Aún no hay afiliados aprobados. ¡Sé el primero!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($affiliatesList->hasPages())
            <div class="p-4 border-t border-gray-700 bg-[#000000]">
                {{ $affiliatesList->links() }}
            </div>
            @endif
        </div>


        <div class="bg-gradient-to-r from-gold-600 to-gold-400 rounded-2xl p-8 md:p-12 text-center text-black shadow-2xl relative overflow-hidden" style="background-image: linear-gradient(to right, #cca000, #ffc800);">
            <div class="relative z-10">
                <h2 class="text-3xl font-display font-bold mb-4">¿Listo para empezar a ganar?</h2>
                <p class="text-lg font-medium opacity-90 mb-8 max-w-2xl mx-auto">
                    No necesitas experiencia previa. Te damos los banners, los enlaces y el material de marketing. Tú solo comparte y cobra.
                </p>


                @if($userStatus === 'guest')
                    <a href="{{ route('login') }}" class="bg-black text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-gray-900 transition-transform hover:-translate-y-1 shadow-xl inline-flex items-center justify-center gap-2">
                        <ion-icon name="log-in"></ion-icon> Inicia sesión para calificar
                    </a>
                @elseif($userStatus === 'pending')
                    <div class="bg-black/20 text-black px-8 py-4 rounded-xl font-bold text-lg inline-flex items-center justify-center gap-2 border-2 border-black/20">
                        <ion-icon name="time" class="text-xl"></ion-icon> Solicitud en revisión
                    </div>
                    <p class="text-sm mt-4 font-bold opacity-70">El administrador está revisando tu solicitud.</p>
                @elseif($userStatus === 'approved')
                    <a href="{{ route('partner.affiliates.index') }}" class="bg-black text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-gray-900 transition-transform hover:-translate-y-1 shadow-xl inline-flex items-center justify-center gap-2">
                        <ion-icon name="analytics"></ion-icon> Ver mi panel de afiliado
                    </a>
                @else

                    <button wire:click="openModal" class="bg-black text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-gray-900 transition-transform hover:-translate-y-1 shadow-xl inline-flex items-center justify-center gap-2">
                        <ion-icon name="person-add"></ion-icon> Unirme al Programa
                    </button>
                    <p class="text-xs mt-4 font-bold opacity-70">Es gratis y toma menos de 1 minuto.</p>
                @endif
            </div>
            <div class="absolute top-0 left-0 w-full h-full bg-[url('assets/images/pattern.png')] opacity-10"></div>
            <ion-icon name="cash-outline" class="absolute -bottom-10 -right-10 text-9xl opacity-20 rotate-12"></ion-icon>
        </div>
    </div>


    @if($showModal)
    <div class="fixed inset-0 z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-black/90 backdrop-blur-sm transition-opacity" wire:click="closeModal"></div>
        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-[#000000] border border-gray-700 text-left shadow-2xl sm:w-full sm:max-w-lg z-50" wire:click.stop>
                <div class="bg-gray-800/50 px-4 py-4 sm:px-6 border-b border-gray-700 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <ion-icon name="document-text" class="text-[#ffc800]"></ion-icon> Solicitud de Afiliado
                    </h3>
                    <button type="button" wire:click="closeModal" class="text-gray-400 hover:text-white transition-colors p-1 rounded-full hover:bg-white/10">
                        <ion-icon name="close" class="text-xl"></ion-icon>
                    </button>
                </div>
                <form wire:submit="submitApplication" class="px-4 py-6 sm:p-6 max-h-[70vh] overflow-y-auto space-y-5">

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-bold text-gray-300 mb-1">Nombre Completo</label>
                            <input type="text" value="{{ auth()->user()->name }} {{ auth()->user()->surname }}" readonly
                                   class="w-full bg-[#0c0c0c]/50 border border-gray-600 rounded-lg px-3 py-2.5 text-gray-400 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-300 mb-1">Email</label>
                            <input type="email" value="{{ auth()->user()->email }}" readonly
                                   class="w-full bg-[#0c0c0c]/50 border border-gray-600 rounded-lg px-3 py-2.5 text-gray-400 cursor-not-allowed">
                        </div>
                    </div>

                    <div>
                        <label for="experience" class="block text-sm font-bold text-gray-300 mb-1">¿Tienes experiencia previa?</label>
                        <div class="relative">
                            <select wire:model="experience" id="experience" class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg px-3 py-2.5 text-white appearance-none focus:outline-none focus:border-[#ffc800] focus:ring-1 focus:ring-gold-400 transition-colors">
                                <option value="">Selecciona una opción</option>
                                <option value="no">No, soy nuevo en esto</option>
                                <option value="si_basica">Sí, tengo experiencia básica</option>
                                <option value="si_experto">Sí, soy afiliado experto</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                <ion-icon name="chevron-down"></ion-icon>
                            </div>
                        </div>
                        @error('experience') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="socials" class="block text-sm font-bold text-gray-300 mb-1">¿Dónde nos promocionarás?</label>
                        <input type="text" wire:model="socials" id="socials"
                               class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg px-3 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:border-[#ffc800] focus:ring-1 focus:ring-gold-400 transition-colors"
                               placeholder="Ej: Instagram, TikTok, YouTube, Blog...">
                        <p class="text-xs text-gray-500 mt-1">Menciona tus principales redes sociales o sitios web.</p>
                        @error('socials') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="strategy" class="block text-sm font-bold text-gray-300 mb-1">¿Cuál es tu estrategia?</label>
                        <textarea wire:model="strategy" id="strategy" rows="3"
                                  class="w-full bg-[#0c0c0c] border border-gray-700 rounded-lg px-3 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:border-[#ffc800] focus:ring-1 focus:ring-gold-400 transition-colors resize-none"
                                  placeholder="Cuéntanos brevemente cómo planeas traer tráfico..."></textarea>
                        @error('strategy') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </form>
                <div class="bg-gray-800/50 px-4 py-4 sm:px-6 border-t border-gray-700 flex flex-col sm:flex-row-reverse gap-3">
                    <button type="button" wire:click="submitApplication" wire:loading.attr="disabled"
                            class="w-full sm:w-auto inline-flex justify-center items-center gap-2 rounded-lg bg-[#ffc800] px-4 py-2.5 text-sm font-bold text-black shadow-sm hover:bg-yellow-300 focus:outline-none transition-all disabled:opacity-50">
                        <span wire:loading.remove wire:target="submitApplication">Enviar Solicitud</span>
                        <span wire:loading wire:target="submitApplication" class="flex items-center gap-2">
                            <ion-icon name="sync" class="animate-spin"></ion-icon> Enviando...
                        </span>
                    </button>
                    <button type="button" wire:click="closeModal" class="w-full sm:w-auto inline-flex justify-center rounded-lg bg-transparent border border-gray-600 px-4 py-2.5 text-sm font-semibold text-gray-300 shadow-sm hover:bg-white/5 focus:outline-none transition-colors">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
