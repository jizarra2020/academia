{{-- ─── Stats Cards ──────────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex items-center gap-4">
        <div class="p-3 bg-blue-500/10 rounded-lg">
            <ion-icon wire:ignore name="people" class="text-2xl text-blue-400"></ion-icon>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-bold uppercase">Total Usuarios</p>
            <h3 class="text-xl font-bold text-white">{{ $this->stats['total'] }}</h3>
        </div>
    </div>
    <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex items-center gap-4">
        <div class="p-3 bg-green-500/10 rounded-lg">
            <ion-icon wire:ignore name="shield-checkmark" class="text-2xl text-green-400"></ion-icon>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-bold uppercase">Activos</p>
            <h3 class="text-xl font-bold text-white">{{ $this->stats['active'] }}</h3>
        </div>
    </div>
    <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex items-center gap-4">
        <div class="p-3 bg-purple-500/10 rounded-lg">
            <ion-icon wire:ignore name="star" class="text-2xl text-purple-400"></ion-icon>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-bold uppercase">Partners</p>
            <h3 class="text-xl font-bold text-white">{{ $this->stats['partners'] }}</h3>
        </div>
    </div>
    <div class="bg-dark-card border border-dark-border rounded-xl p-4 flex items-center gap-4">
        <div class="p-3 bg-red-500/10 rounded-lg">
            <ion-icon wire:ignore name="ban" class="text-2xl text-red-500"></ion-icon>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-bold uppercase">Suspendidos</p>
            <h3 class="text-xl font-bold text-white">{{ $this->stats['suspended'] }}</h3>
        </div>
    </div>
    <div wire:click="filterVerificationPending"
         class="bg-dark-card border rounded-xl p-4 flex items-center gap-4 cursor-pointer transition-colors {{ $verificationPending ? 'border-orange-400/50 bg-orange-500/5' : 'border-dark-border hover:border-orange-400/50' }}">
        <div class="p-3 bg-orange-500/10 rounded-lg">
            <ion-icon wire:ignore name="document-text" class="text-2xl text-orange-400"></ion-icon>
        </div>
        <div>
            <p class="text-xs text-gray-500 font-bold uppercase">Solicitudes</p>
            <h3 class="text-xl font-bold text-white">{{ $this->stats['pending_verifications'] }}</h3>
        </div>
    </div>
</div>
