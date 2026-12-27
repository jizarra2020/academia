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
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white font-display">Gestión de Cursos</h1>
            <p class="text-sm text-gray-500">Administra cursos, aprobaciones y categorías</p>
        </div>
    </div>

    {{-- Tabs --}}
    @include('livewire.admin.courses.partials.tabs')

    {{-- Content --}}
    <div class="mt-6 animate-fade-in">
        @if($activeTab === 'courses')
            @include('livewire.admin.courses.partials.courses-list')
        @elseif($activeTab === 'categories')
            @include('livewire.admin.courses.partials.categories-list')
        @endif
    </div>

    {{-- Modal --}}
    @if($activeTab === 'categories')
        @include('livewire.admin.courses.partials.category-modal')
    @endif
</div>
