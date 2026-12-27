{{-- ─── Stats Cards ──────────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden group hover:border-gold-400/30 transition-all">
        <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <ion-icon wire:ignore name="trophy" class="text-6xl text-gold-400"></ion-icon>
        </div>
        <div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Total Logros</p>
            <h3 class="text-2xl font-bold text-white mb-2">{{ $this->stats['total'] }}</h3>
            <p class="text-xs text-gray-400">Activos en el sistema</p>
        </div>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden group hover:border-blue-400/30 transition-all">
        <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <ion-icon wire:ignore name="medal" class="text-6xl text-blue-400"></ion-icon>
        </div>
        <div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Otorgados</p>
            <h3 class="text-2xl font-bold text-white mb-2">{{ $this->stats['awarded_count'] }}</h3>
            <p class="text-xs text-green-400 flex items-center gap-1">
                <ion-icon wire:ignore name="arrow-up"></ion-icon> Total asignaciones
            </p>
        </div>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden group hover:border-purple-400/30 transition-all">
        <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <ion-icon wire:ignore name="star" class="text-6xl text-purple-400"></ion-icon>
        </div>
        <div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Top Rareza</p>
            <h3 class="text-xl font-bold text-white mb-1 truncate">{{ $this->stats['top_rare']?->name ?? 'N/A' }}</h3>
            <p class="text-xs text-purple-400 font-bold">Menos obtenido</p>
        </div>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden group hover:border-green-400/30 transition-all">
        <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <ion-icon wire:ignore name="gift" class="text-6xl text-green-400"></ion-icon>
        </div>
        <div>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Recompensas</p>
            <h3 class="text-2xl font-bold text-white mb-2">XP System</h3>
            <p class="text-xs text-gray-400">Gamificación activa</p>
        </div>
    </div>

</div>
