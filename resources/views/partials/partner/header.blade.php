@php
    use App\Models\Transaction;
    use App\Models\Payout;

    $user = auth()->user();

    // Calcular saldo disponible
    $totalEarnings = Transaction::where('seller_id', $user->id)
        ->where('status', 'completed')
        ->sum('seller_earnings');

    $completedPayouts = Payout::where('user_id', $user->id)
        ->where('status', 'completed')
        ->sum('amount');

    $pendingPayouts = Payout::where('user_id', $user->id)
        ->whereIn('status', ['pending', 'processing'])
        ->sum('amount');

    $availableBalance = max(0, $totalEarnings - $completedPayouts - $pendingPayouts);

    // Obtener rol del usuario
    $userRole = $user->getRoleNames()->first() ?? 'partner';
    $roleBadge = match($userRole) {
        'super-admin' => 'Super Admin',
        'admin' => 'Admin',
        'partner' => 'Socio',
        default => 'Usuario'
    };
@endphp

<header class="glass-header h-16 flex items-center justify-between px-4 lg:px-8 z-30 sticky top-0">
    <div class="flex items-center gap-4 flex-1">
        <button onclick="toggleSidebar()" class="lg:hidden p-2 text-gray-400 hover:text-white hover:bg-dark-hover rounded-lg transition-colors">
            <ion-icon name="menu-outline" class="text-2xl"></ion-icon>
        </button>
        <div class="relative w-full max-w-md hidden md:block group">
            <ion-icon name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 group-focus-within:text-gold-400 transition-colors"></ion-icon>
            <input type="text" placeholder="Buscar en tus cursos, ventas o estudiantes..."
                class="w-full bg-dark-bg border border-dark-border rounded-lg py-2 pl-10 pr-4 text-sm text-white focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400 transition-all placeholder-gray-600">
            <div class="absolute right-2 top-1/2 -translate-y-1/2 flex gap-1">
                <span class="text-[10px] text-gray-500 border border-dark-border px-1.5 rounded bg-dark-card">⌘</span>
                <span class="text-[10px] text-gray-500 border border-dark-border px-1.5 rounded bg-dark-card">K</span>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-4 lg:gap-6">

        <div class="relative hidden sm:block">
            <button onclick="toggleCreateMenu()" id="create-btn" class="flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-black px-4 py-1.5 rounded-lg text-sm font-bold transition-all shadow-lg shadow-gold-400/20 active:scale-95">
                <ion-icon name="add-circle-outline" class="text-lg"></ion-icon>
                <span>Crear Nuevo</span>
                <ion-icon name="chevron-down-outline" class="text-xs ml-1 opacity-70"></ion-icon>
            </button>
            <div id="create-menu" class="absolute right-0 top-full mt-2 w-48 bg-dark-card border border-dark-border rounded-xl shadow-2xl opacity-0 invisible transition-all duration-200 transform origin-top-right z-50 overflow-hidden scale-95">
                <div class="py-1">
                    <a href="{{ route('partner.courses.create') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-300 hover:bg-dark-hover hover:text-white transition-colors group">
                        <span class="bg-blue-500/10 text-blue-400 p-1 rounded group-hover:bg-blue-500 group-hover:text-white transition-colors"><ion-icon name="videocam"></ion-icon></span>
                        Curso
                    </a>
                    <a href="{{ route('partner.resources.create') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-300 hover:bg-dark-hover hover:text-white transition-colors group">
                        <span class="bg-purple-500/10 text-purple-400 p-1 rounded group-hover:bg-purple-500 group-hover:text-white transition-colors"><ion-icon name="cube"></ion-icon></span>
                        Recurso
                    </a>
                    <a href="{{ route('partner.prompts.create') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-300 hover:bg-dark-hover hover:text-white transition-colors group">
                        <span class="bg-gold-400/10 text-gold-400 p-1 rounded group-hover:bg-gold-400 group-hover:text-black transition-colors"><ion-icon name="sparkles"></ion-icon></span>
                        Prompt IA
                    </a>
                    <a href="{{ route('partner.blog.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-300 hover:bg-dark-hover hover:text-white transition-colors group">
                        <span class="bg-green-500/10 text-green-400 p-1 rounded group-hover:bg-green-500 group-hover:text-white transition-colors"><ion-icon name="newspaper"></ion-icon></span>
                        Blog
                    </a>
                    <a href="{{ route('partner.services.create') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-300 hover:bg-dark-hover hover:text-white transition-colors group">
                        <span class="bg-pink-500/10 text-pink-400 p-1 rounded group-hover:bg-pink-500 group-hover:text-white transition-colors"><ion-icon name="briefcase"></ion-icon></span>
                        Servicio
                    </a>
                </div>
            </div>
        </div>


        <div class="hidden sm:flex flex-col items-end mr-2">
            <span class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Saldo Disponible</span>
            <span class="text-white font-bold text-sm font-mono text-green-400 flex items-center gap-1">
                ${{ number_format($availableBalance, 2) }}
                @if($availableBalance > 0)
                    <ion-icon name="caret-up-circle" class="text-xs"></ion-icon>
                @endif
            </span>
        </div>


        <a href="{{ route('partner.messages.index') }}" class="relative p-2 text-gray-400 hover:text-white transition-colors rounded-lg hover:bg-dark-hover">
            <ion-icon name="chatbubble-ellipses-outline" class="text-xl"></ion-icon>


        </a>


        <div class="relative group">
            <button class="flex items-center gap-3 focus:outline-none">
                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-9 h-9 rounded-lg object-cover border border-dark-border group-hover:border-gold-400 transition-all">
            </button>
            <div class="absolute right-0 top-full mt-2 w-56 bg-dark-card border border-dark-border rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-right z-50 overflow-hidden">
                <div class="px-4 py-3 border-b border-dark-border bg-dark-bg/50">
                    <p class="text-sm text-white font-bold">{{ $user->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                    <span class="text-[10px] text-gold-400 bg-gold-400/10 px-1.5 py-0.5 rounded border border-gold-400/20 uppercase font-bold tracking-wider">{{ $roleBadge }}</span>
                </div>
                <div class="py-1">
                    <a href="{{ route('partner.profile.show') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-300 hover:bg-dark-hover hover:text-white transition-colors">
                        <ion-icon name="person-outline"></ion-icon> Mi Perfil
                    </a>
                    <a href="{{ route('account.settings') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-300 hover:bg-dark-hover hover:text-white transition-colors">
                        <ion-icon name="settings-outline"></ion-icon> Configuración
                    </a>
                </div>
                <div class="border-t border-dark-border py-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 text-sm text-red-400 hover:bg-dark-hover hover:text-red-300 transition-colors">
                            <ion-icon name="log-out-outline"></ion-icon> Salir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
