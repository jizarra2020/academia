<div>
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #ffc800; }
    </style>

    {{-- Flash Messages --}}
    @if($successMessage)
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => { show = false; $wire.set('successMessage', null) }, 4000)"
             class="mb-6 bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-lg flex items-center gap-2">
            <ion-icon wire:ignore name="checkmark-circle" class="text-xl"></ion-icon>
            {{ $successMessage }}
        </div>
    @endif
    @if($errorMessage)
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => { show = false; $wire.set('errorMessage', null) }, 4000)"
             class="mb-6 bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-lg flex items-center gap-2">
            <ion-icon wire:ignore name="alert-circle" class="text-xl"></ion-icon>
            {{ $errorMessage }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white font-display">Logros y Gamificación</h1>
            <p class="text-gray-400 text-sm">Configura medallas y recompensas automáticas para usuarios.</p>
        </div>
        <button wire:click="openCreateModal"
            class="flex items-center gap-2 bg-gold-400 text-black px-4 py-2 rounded-lg hover:bg-yellow-300 transition-colors text-sm font-bold shadow-lg shadow-gold-400/20">
            <ion-icon wire:ignore name="add-circle"></ion-icon> Crear Nuevo Logro
        </button>
    </div>

    {{-- Stats Cards --}}
    @include('livewire.admin.achievements.partials.stats')

    {{-- Filter Tabs --}}
    @include('livewire.admin.achievements.partials.filters')

    {{-- Achievements Grid --}}
    @include('livewire.admin.achievements.partials.grid')

    {{-- Create / Edit Modal --}}
    @include('livewire.admin.achievements.partials.modal')
</div>
