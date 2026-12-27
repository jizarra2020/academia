<div class="border-b border-dark-border mb-6">
    <nav class="flex gap-6 overflow-x-auto">
        <button wire:click="switchTab('general')" class="py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap border-b-2 {{ $activeTab === 'general' ? 'border-gold-400 text-gold-400' : 'border-transparent text-gray-500 hover:text-white' }}">
            <ion-icon name="settings-outline" class="text-lg"></ion-icon> General
        </button>
        <button wire:click="switchTab('integrations')" class="py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap border-b-2 {{ $activeTab === 'integrations' ? 'border-gold-400 text-gold-400' : 'border-transparent text-gray-500 hover:text-white' }}">
            <ion-icon name="flash-outline" class="text-lg"></ion-icon> Integraciones
        </button>
        <button wire:click="switchTab('email')" class="py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap border-b-2 {{ $activeTab === 'email' ? 'border-gold-400 text-gold-400' : 'border-transparent text-gray-500 hover:text-white' }}">
            <ion-icon name="mail-outline" class="text-lg"></ion-icon> Correo (SMTP)
        </button>
        <button wire:click="switchTab('storage')" class="py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap border-b-2 {{ $activeTab === 'storage' ? 'border-gold-400 text-gold-400' : 'border-transparent text-gray-500 hover:text-white' }}">
            <ion-icon name="cloud-outline" class="text-lg"></ion-icon> Almacenamiento
        </button>
        <button wire:click="switchTab('payments')" class="py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap border-b-2 {{ $activeTab === 'payments' ? 'border-gold-400 text-gold-400' : 'border-transparent text-gray-500 hover:text-white' }}">
            <ion-icon name="card-outline" class="text-lg"></ion-icon> Pagos
        </button>
        <button wire:click="switchTab('manual_payments')" class="py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap border-b-2 {{ $activeTab === 'manual_payments' ? 'border-gold-400 text-gold-400' : 'border-transparent text-gray-500 hover:text-white' }}">
            <ion-icon name="wallet-outline" class="text-lg"></ion-icon> Pagos Manuales
        </button>
        <button wire:click="switchTab('multicurrency')" class="py-4 px-2 text-sm font-medium transition-colors flex items-center gap-2 whitespace-nowrap border-b-2 {{ $activeTab === 'multicurrency' ? 'border-gold-400 text-gold-400' : 'border-transparent text-gray-500 hover:text-white' }}">
            <ion-icon name="cash-outline" class="text-lg"></ion-icon> Multimoneda
        </button>
    </nav>
</div>
