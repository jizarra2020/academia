<div>
    @section('title', 'Mis Afiliados')

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Mis Afiliados</h1>
            <p class="text-gray-400 text-sm">Gestiona tu red y aumenta tus ingresos pasivos.</p>
        </div>
        <button class="flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-black px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-gold-400/20 hover:-translate-y-1">
            <ion-icon name="share-social"></ion-icon>
            Invitar Nuevo Socio
        </button>
    </div>
    <div class="gradient-border p-6 md:p-8 mb-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-2xl relative bg-dark-card rounded-xl overflow-hidden">
        <style>
             .gradient-border::before {
                content: "";
                position: absolute;
                inset: 0;
                border-radius: 0.75rem;
                padding: 2px;
                background: linear-gradient(45deg, #ffc800, #3b82f6, #a855f7);
                -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                z-index: 1;
                pointer-events: none;
            }
        </style>
        <div class="flex-1 w-full relative z-10">
            <h3 class="text-xl font-bold text-white mb-2 flex items-center gap-2">
                <ion-icon name="link" class="text-gold-400"></ion-icon> Tu Enlace de Referido Único
            </h3>
            <p class="text-sm text-gray-400 mb-4">Comparte este enlace para invitar a nuevos estudiantes o socios. Ganarás comisiones por cada registro exitoso.</p>
            <div x-data="{ copied: false, textToCopy: '{{ route('referral.link', ['code' => $user->referral_code ?? 'GENERATE']) }}' }" class="flex items-center gap-0 bg-dark-bg border border-dark-border rounded-lg p-1 max-w-xl">
                <div class="pl-3 pr-2 text-gray-500 select-none">
                    <ion-icon name="globe-outline"></ion-icon>
                </div>
                <input type="text" x-model="textToCopy" readonly 
                    class="flex-1 bg-transparent border-none text-white text-sm focus:ring-0 selection:bg-gold-400 selection:text-black truncate focus:outline-none">
                <button 
                    @click="navigator.clipboard.writeText(textToCopy); copied = true; setTimeout(() => copied = false, 2000)" 
                    :class="copied ? 'bg-green-500 text-white' : 'bg-dark-hover hover:bg-gold-400 hover:text-black text-white'"
                    class="px-4 py-2 rounded-md text-sm font-bold transition-colors ml-2">
                    <span x-text="copied ? '¡Copiado!' : 'Copiar'"></span>
                </button>
            </div>
        </div>
        <div class="hidden md:block w-px h-24 bg-dark-border mx-4"></div>
        <div class="flex gap-4 relative z-10">
            <button class="p-3 bg-blue-600/20 hover:bg-blue-600 text-blue-500 hover:text-white rounded-full transition-all border border-blue-600/30">
                <ion-icon name="logo-facebook" class="text-xl"></ion-icon>
            </button>
            <button class="p-3 bg-sky-500/20 hover:bg-sky-500 text-sky-400 hover:text-white rounded-full transition-all border border-sky-500/30">
                <ion-icon name="logo-twitter" class="text-xl"></ion-icon>
            </button>
            <button class="p-3 bg-green-500/20 hover:bg-green-500 text-green-400 hover:text-white rounded-full transition-all border border-green-500/30">
                <ion-icon name="logo-whatsapp" class="text-xl"></ion-icon>
            </button>
            <button class="p-3 bg-pink-500/20 hover:bg-pink-500 text-pink-400 hover:text-white rounded-full transition-all border border-pink-500/30">
                <ion-icon name="logo-instagram" class="text-xl"></ion-icon>
            </button>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-dark-card border border-dark-border rounded-xl p-5">
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">Total Referidos</p>
            <h3 class="text-3xl font-bold text-white mb-1">{{ $totalReferrals }}</h3>
            <div class="flex items-center gap-1 text-xs text-green-400 mt-2">
                <ion-icon name="people"></ion-icon> Tu red global
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5">
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">Socios Activos</p>
            <h3 class="text-3xl font-bold text-white mb-1">{{ $activePartners }}</h3>
            <p class="text-xs text-gray-500 mt-2">Usuarios verificados</p>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5">
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">Comisiones Totales</p>
            <h3 class="text-3xl font-bold text-gold-400 mb-1">${{ number_format($totalCommissions, 2) }}</h3>
            <p class="text-xs text-gray-500 mt-2">Desde el inicio</p>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5">
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">Pendiente de Pago</p>
            <h3 class="text-3xl font-bold text-white mb-1">${{ number_format($pendingPayment, 2) }}</h3>
            <a href="{{ route('partner.finance.payouts') }}" class="text-xs text-blue-400 hover:underline mt-2">Solicitar Retiro</a>
        </div>
    </div>
    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden mb-8">
        <div class="p-6 border-b border-dark-border flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h3 class="font-bold text-white text-lg">Tu Red de Afiliados</h3>
            <div class="flex flex-wrap gap-2">
                <div class="relative">
                    <ion-icon name="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm"></ion-icon>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar afiliado..." class="pl-9 pr-4 py-2 bg-dark-bg border border-dark-border rounded-lg text-sm text-white focus:outline-none focus:border-gold-400 w-40 sm:w-auto">
                </div>
                <select wire:model.live="status" class="px-3 py-2 text-sm bg-dark-bg text-gray-300 border border-dark-border rounded-lg focus:outline-none focus:border-gold-400">
                    <option>Todos los Estados</option>
                    <option>Activo</option>
                    <option>Inactivo</option>
                </select>
                <button class="px-3 py-2 text-sm font-medium text-white bg-dark-hover rounded-lg border border-dark-border hover:bg-dark-border transition-colors">
                    <ion-icon name="download-outline"></ion-icon>
                </button>
            </div>
        </div>
        <div class="overflow-x-auto relative min-h-[200px]">
            <!-- Loading indicator -->
            <div wire:loading class="absolute inset-0 bg-dark-card/80 z-10 flex items-center justify-center">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-gold-400"></div>
            </div>

            <table class="w-full text-left text-sm text-gray-400">
                <thead class="bg-dark-bg text-xs uppercase font-medium text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Afiliado</th>
                        <th class="px-6 py-4">Fecha Registro</th>
                        <th class="px-6 py-4">Nivel</th>
                        <th class="px-6 py-4 text-center">Referidos</th>
                        <th class="px-6 py-4 text-center">Estado</th>
                        <th class="px-6 py-4 text-right">Comisión Gen.</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                    @forelse($referrals as $referral)
                    <tr class="hover:bg-dark-hover/50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="relative">
                                    <img src="{{ $referral->profile_photo_url }}" class="w-9 h-9 rounded-full object-cover border border-dark-border group-hover:border-gold-400 transition-colors">
                                    @if($referral->email_verified_at)
                                        <div class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-green-500 rounded-full border-2 border-dark-card" title="Verificado"></div>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-white font-medium">{{ $referral->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $referral->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">{{ $referral->created_at->format('d M, Y') }}</td>
                        <td class="px-6 py-4">
                            @if($referral->affiliateLevel)
                                <span class="text-xs font-bold text-gold-400 bg-gold-400/10 px-2 py-0.5 rounded border border-gold-400/20">{{ $referral->affiliateLevel->name }}</span>
                            @else
                                <span class="text-xs font-bold text-gray-400 bg-gray-400/10 px-2 py-0.5 rounded border border-gray-400/20">Sin nivel</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">{{ $referral->referrals_count ?? 0 }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($referral->email_verified_at)
                                <span class="bg-green-500/10 text-green-400 px-2 py-1 rounded-full text-xs font-bold flex items-center justify-center gap-1 w-20 mx-auto">Activo</span>
                            @else
                                <span class="bg-yellow-500/10 text-yellow-400 px-2 py-1 rounded-full text-xs font-bold flex items-center justify-center gap-1 w-20 mx-auto">Pendiente</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right text-white font-bold">${{ number_format($referral->generated_commission ?? 0, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            <ion-icon name="people-outline" class="text-4xl mb-2"></ion-icon>
                            <p>No tienes afiliados registrados aún o la búsqueda no obtuvo resultados.</p>
                            @if($search == '')
                            <p class="text-xs mt-1">Comparte tu enlace para empezar a crecer tu red.</p>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-dark-border bg-dark-bg/30">
            {{ $referrals->links() }}
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-dark-card border border-dark-border rounded-xl p-6">
            <h3 class="font-bold text-white mb-4 flex items-center gap-2">
                <ion-icon name="folder-open" class="text-gold-400"></ion-icon> Materiales de Promoción
            </h3>
            <p class="text-sm text-gray-400 mb-6">Accede a nuestra carpeta exclusiva con imágenes, textos persuasivos, videos y recursos listos para tus campañas.</p>
            <a href="https://drive.google.com/" target="_blank" class="block bg-dark-bg border border-dark-border border-dashed rounded-xl p-8 flex flex-col items-center justify-center text-center hover:border-gold-400/50 hover:bg-dark-hover/30 transition-all group">
                <div class="w-16 h-16 bg-blue-500/10 text-blue-400 rounded-full flex items-center justify-center text-3xl mb-4 group-hover:scale-110 transition-transform">
                    <ion-icon name="logo-google"></ion-icon>
                </div>
                <h4 class="text-white font-bold mb-1 group-hover:text-gold-400 transition-colors">Carpeta de Recursos (Drive)</h4>
                <p class="text-xs text-gray-500 mb-4">Contiene: Banners, Copys, Videos, Logos</p>
                <span class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-lg transition-colors flex items-center gap-2 shadow-lg shadow-blue-600/20">
                    Abrir en Google Drive <ion-icon name="open-outline"></ion-icon>
                </span>
            </a>
        </div>
        <div class="bg-gradient-to-br from-purple-900/50 to-dark-card border border-dark-border rounded-xl p-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-purple-600/20 rounded-full blur-3xl -mr-10 -mt-10"></div>
            <h3 class="font-bold text-white mb-4 relative z-10">Consejo Pro 💡</h3>
            <p class="text-sm text-gray-300 mb-6 relative z-10 leading-relaxed">
                Los socios que comparten contenido de valor (tutoriales, reseñas) en lugar de solo enlaces directos, tienen una 
                <span class="text-gold-400 font-bold">tasa de conversión 3x mayor</span>.
            </p>
            <a href="#" class="inline-flex items-center gap-2 text-purple-400 hover:text-white text-sm font-bold transition-colors relative z-10">
                Leer guía de mejores prácticas <ion-icon name="arrow-forward"></ion-icon>
            </a>
        </div>
    </div>
    

</div>
