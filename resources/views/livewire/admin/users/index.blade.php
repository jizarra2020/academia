<div>
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #ffc800; }
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-track { background: #1e293b; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
        /* Toggle Switch */
        .toggle-checkbox:checked { right: 0; border-color: #ffc800; }
        .toggle-checkbox:checked + .toggle-label { background-color: #ffc800; }
    </style>

    {{-- Flash Messages --}}
    @if($successMessage)
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => { show = false; $wire.set('successMessage', null) }, 4000)"
             class="mb-6 bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-lg flex items-center gap-2 animate-fade-in">
            <ion-icon wire:ignore name="checkmark-circle" class="text-xl"></ion-icon>
            {{ $successMessage }}
        </div>
    @endif
    @if($errorMessage)
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => { show = false; $wire.set('errorMessage', null) }, 4000)"
             class="mb-6 bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-lg flex items-center gap-2 animate-fade-in">
            <ion-icon wire:ignore name="alert-circle" class="text-xl"></ion-icon>
            {{ $errorMessage }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white font-display">Gestión de Usuarios</h1>
            <p class="text-sm text-gray-500">Administra todos los usuarios registrados en la plataforma</p>
        </div>
        <button wire:click="openCreateModal" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2.5 px-4 rounded-lg flex items-center gap-2 transition-all shadow-lg shadow-gold-400/20">
            <ion-icon wire:ignore name="person-add-outline" class="text-lg"></ion-icon>
            <span>Nuevo Usuario</span>
        </button>
    </div>

    {{-- Stats Cards --}}
    @include('livewire.admin.users.partials.stats')

    {{-- Filters Bar --}}
    @include('livewire.admin.users.partials.filters')

    {{-- Users Table --}}
    @include('livewire.admin.users.partials.table')

    {{-- User Create / Edit Modal --}}
    @include('livewire.admin.users.partials.modal-user')

    {{-- Partner Verification Modal --}}
    @include('livewire.admin.users.partials.modal-verification')
</div>
