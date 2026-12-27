{{-- ─── Filters Bar ──────────────────────────────────────────────────── --}}
<div class="bg-dark-card border border-dark-border rounded-xl p-4 flex flex-col md:flex-row gap-4 items-center justify-between mb-8">
    <div class="relative w-full md:w-96">
        <ion-icon wire:ignore name="search-outline" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></ion-icon>
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar por nombre, correo o ID..."
            class="w-full bg-dark-bg border border-dark-border rounded-lg pl-10 pr-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors">
    </div>
    <div class="flex gap-3 w-full md:w-auto">
        <select wire:model.live="roleFilter" class="bg-dark-bg border border-dark-border rounded-lg px-4 py-2.5 text-sm text-gray-300 focus:outline-none focus:border-gold-400 transition-colors w-full md:w-auto cursor-pointer">
            <option value="">Todos los Roles</option>
            <option value="student">Usuario</option>
            <option value="partner">Partner</option>
            <option value="admin">Admin</option>
        </select>
        @if($verificationPending)
        <button wire:click="filterVerificationPending" class="bg-orange-500/10 border border-orange-500/30 text-orange-400 hover:bg-orange-500/20 rounded-lg px-4 py-2.5 flex items-center gap-2 text-sm font-bold transition-all">
            <ion-icon wire:ignore name="close-circle"></ion-icon> Solicitudes Pendientes
        </button>
        @endif
        <button wire:click="resetFilters" class="bg-dark-bg border border-dark-border hover:border-gold-400 text-gray-300 hover:text-white rounded-lg px-4 py-2.5 flex items-center gap-2 text-sm font-medium transition-all">
            <ion-icon wire:ignore name="refresh"></ion-icon> <span class="hidden sm:inline">Reset</span>
        </button>
    </div>
</div>
