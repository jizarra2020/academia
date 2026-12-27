<div class="space-y-6 animate-fade-in max-w-4xl">
    <div class="bg-dark-card border border-dark-border p-6 rounded-xl space-y-6">
        <h3 class="text-lg font-bold text-white mb-4 border-b border-gray-700 pb-2">Configuración SMTP</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Servidor SMTP (Host)</label>
                <input type="text" wire:model="smtp_host" placeholder="smtp.gmail.com" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Puerto</label>
                <input type="number" wire:model="smtp_port" placeholder="587" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Usuario SMTP</label>
                <input type="email" wire:model="smtp_username" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Contraseña</label>
                <input type="password" wire:model="smtp_password" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Encriptación</label>
                <select wire:model="smtp_encryption" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                    <option value="tls">TLS</option>
                    <option value="ssl">SSL</option>
                    <option value="">Ninguna</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Correo remitente</label>
                <input type="email" wire:model="smtp_from_address" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
            </div>
        </div>
    </div>
</div>
