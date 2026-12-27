@extends('layouts.partner')

@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Configuración de Pagos</h1>
            <p class="text-gray-400 text-sm">Administra tus métodos de recepción de pagos para comisiones y ventas.</p>
        </div>
        <button onclick="saveAll()" class="flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-black px-6 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-gold-400/20 hover:scale-105">
            <ion-icon name="save-outline" class="text-lg"></ion-icon>
            Guardar Cambios
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">

        <div class="space-y-6">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <ion-icon name="globe-outline" class="text-gold-400"></ion-icon>
                Métodos Globales
            </h2>


            <div class="bg-dark-card border border-dark-border rounded-xl p-6 relative overflow-hidden group hover:border-blue-500/50 transition-colors">
                <div class="absolute right-0 top-0 p-4 opacity-50 group-hover:opacity-100 transition-opacity">
                    <ion-icon name="logo-paypal" class="text-4xl text-blue-500"></ion-icon>
                </div>
                <h3 class="font-bold text-white mb-4">PayPal</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Correo Electrónico PayPal</label>
                        <input type="email" placeholder="ejemplo@correo.com" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-blue-500 transition-colors">
                    </div>
                </div>
            </div>


            <div class="bg-dark-card border border-dark-border rounded-xl p-6 relative overflow-hidden group hover:border-yellow-500/50 transition-colors">
                <div class="absolute right-0 top-0 p-4 opacity-50 group-hover:opacity-100 transition-opacity">
                    <ion-icon name="logo-bitcoin" class="text-4xl text-yellow-500"></ion-icon>
                </div>
                <h3 class="font-bold text-white mb-4">Binance / Crypto (USDT)</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Red</label>
                        <select class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-yellow-500 transition-colors appearance-none">
                            <option value="TRC20">Tron (TRC20)</option>
                            <option value="BEP20">BNB Smart Chain (BEP20)</option>
                            <option value="ERC20">Ethereum (ERC20)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Dirección de Billetera (USDT)</label>
                        <input type="text" placeholder="0x..." class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-yellow-500 transition-colors font-mono text-sm">
                    </div>
                </div>
            </div>


            <div class="bg-dark-card border border-dark-border rounded-xl p-6 relative overflow-hidden group hover:border-yellow-600/50 transition-colors">
                <div class="absolute right-0 top-0 p-4 opacity-50 group-hover:opacity-100 transition-opacity">
                    <ion-icon name="paper-plane-outline" class="text-4xl text-yellow-600"></ion-icon>
                </div>
                <h3 class="font-bold text-white mb-4">Western Union</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nombre Completo del Beneficiario</label>
                        <input type="text" placeholder="Como aparece en tu ID" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-yellow-600 transition-colors">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">País</label>
                            <input type="text" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-yellow-600 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Ciudad</label>
                            <input type="text" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-yellow-600 transition-colors">
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="space-y-6">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <ion-icon name="location-outline" class="text-gold-400"></ion-icon>
                Métodos Nacionales (Perú / Bolivia)
            </h2>


            <div class="bg-dark-card border border-dark-border rounded-xl p-6 relative overflow-hidden group hover:border-purple-500/50 transition-colors">
                <div class="absolute right-0 top-0 p-4 opacity-50 group-hover:opacity-100 transition-opacity">
                    <ion-icon name="qr-code-outline" class="text-4xl text-purple-500"></ion-icon>
                </div>
                <h3 class="font-bold text-white mb-4">Billeteras Digitales (Yape / Plin)</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Billetera</label>
                            <select class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-purple-500 transition-colors appearance-none">
                                <option value="yape">Yape</option>
                                <option value="plin">Plin</option>
                                <option value="qr">Simple QR Bolivia</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Número de Celular</label>
                            <input type="tel" placeholder="999..." class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-purple-500 transition-colors">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nombre del Titular</label>
                        <input type="text" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-purple-500 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Código QR</label>
                        <div class="file-drop-area border-2 border-dashed border-dark-border rounded-xl h-32 flex flex-col items-center justify-center cursor-pointer hover:border-purple-500 transition-colors relative overflow-hidden">
                            <span class="text-sm font-medium text-gray-400">Elegir Imagen</span>
                            <span class="text-xs text-gray-500 mt-1">o arrastra y suelta aquí</span>
                            <input type="file" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer">
                        </div>
                        <p class="text-[10px] text-gray-500 mt-1">Sube una captura clara de tu código QR.</p>
                    </div>
                </div>
            </div>


            <div class="bg-dark-card border border-dark-border rounded-xl p-6 relative overflow-hidden group hover:border-green-500/50 transition-colors">
                 <div class="absolute right-0 top-0 p-4 opacity-50 group-hover:opacity-100 transition-opacity">
                    <ion-icon name="business-outline" class="text-4xl text-green-500"></ion-icon>
                </div>
                <h3 class="font-bold text-white mb-4">Transferencia Bancaria</h3>
                 <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Banco</label>
                        <input type="text" placeholder="Ej. BCP, Interbank, Banco Unión" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-green-500 transition-colors">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Número de Cuenta</label>
                        <input type="text" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-green-500 transition-colors font-mono text-sm">
                    </div>
                     <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">CCI (Interbancario) / Swift</label>
                        <input type="text" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-green-500 transition-colors font-mono text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nombre del Titular</label>
                        <input type="text" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-green-500 transition-colors">
                    </div>
                </div>
            </div>

            <button class="w-full border border-dashed border-dark-border text-gray-500 hover:text-white hover:border-gold-400 hover:bg-gold-400/5 rounded-xl p-4 flex items-center justify-center gap-2 transition-all group">
                <ion-icon name="add-circle-outline" class="text-2xl group-hover:scale-110 transition-transform"></ion-icon>
                <span class="font-bold text-sm">Agregar otro método nacional</span>
            </button>
        </div>
    </div>

    <script>
        function saveAll() {
            const btn = document.querySelector('button[onclick="saveAll()"]');
            const originalContent = btn.innerHTML;
            btn.innerHTML = '<ion-icon name="refresh-outline" class="animate-spin text-lg"></ion-icon> Guardando...';
            btn.disabled = true;

            setTimeout(() => {
                btn.innerHTML = '<ion-icon name="checkmark-circle-outline" class="text-lg"></ion-icon> Guardado!';
                btn.classList.add('bg-green-500', 'text-white');
                btn.classList.remove('bg-gold-400', 'text-black');

                setTimeout(() => {
                    btn.innerHTML = originalContent;
                    btn.classList.remove('bg-green-500', 'text-white');
                    btn.classList.add('bg-gold-400', 'text-black');
                    btn.disabled = false;
                }, 2000);
            }, 1000);
        }
    </script>
@endsection
