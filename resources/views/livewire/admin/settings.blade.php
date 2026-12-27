<div class="animate-fade-in">
    @php
        // Helper function to resolve asset URLs (Local vs Bunny)
        if (!function_exists('getAssetUrl')) {
            function getAssetUrl($path) {
                if (!$path) return null;
                $bunnyActive = \App\Models\Setting::get('bunny_active');
                if ($bunnyActive) {
                    $pullZone = rtrim(\App\Models\Setting::get('bunny_pull_zone'), '/');
                    if (empty($pullZone)) return \Illuminate\Support\Facades\Storage::disk('bunny')->url($path);
                    // Ensure we don't double slash if path has it, but usually path is 'uploads/file.png'
                    return $pullZone . '/' . ltrim($path, '/');
                }
                return \Illuminate\Support\Facades\Storage::url($path);
            }
        }
    @endphp

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white font-display">Ajustes del Sitio</h1>
            <p class="text-sm text-gray-500">Configura identidad, pagos, correo y servidores de almacenamiento</p>
        </div>
        <button wire:click="save" wire:loading.attr="disabled" class="bg-gold-400 hover:bg-gold-500 text-black font-bold py-2 px-6 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg shadow-gold-400/20 disabled:opacity-50 disabled:cursor-not-allowed">
            <span wire:loading.remove><ion-icon name="save-outline" class="text-lg"></ion-icon> Guardar Cambios</span>
            <span wire:loading><ion-icon name="sync" class="text-lg animate-spin"></ion-icon> Guardando...</span>
        </button>
    </div>


    @include('livewire.admin.settings.partials.tabs')


    @if (session()->has('message'))
        <div class="bg-green-500/10 border border-green-500/20 text-green-400 p-4 rounded-lg mb-6 flex items-center gap-2 animate-fade-in">
            <ion-icon name="checkmark-circle" class="text-xl"></ion-icon>
            {{ session('message') }}
        </div>
    @endif


    @if($activeTab === 'general')
        @include('livewire.admin.settings.partials.general-tab')
    @endif

    @if($activeTab === 'integrations')
        @include('livewire.admin.settings.partials.integrations-tab')
    @endif

    @if($activeTab === 'email')
        @include('livewire.admin.settings.partials.email-tab')
    @endif

    @if($activeTab === 'storage')
        @include('livewire.admin.settings.partials.storage-tab')
    @endif

    @if($activeTab === 'payments')
        @include('livewire.admin.settings.partials.payments-tab')
    @endif

    @if($activeTab === 'manual_payments')
        <livewire:admin.settings.manual-payments />
    @endif

    @if($activeTab === 'multicurrency')
        @include('livewire.admin.settings.partials.multicurrency-tab')
    @endif
</div>
