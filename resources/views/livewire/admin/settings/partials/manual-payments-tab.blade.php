<div class="space-y-6 animate-fade-in max-w-6xl mx-auto">
    <div class="bg-dark-card border border-dark-border p-6 rounded-xl space-y-6">
        <div class="flex justify-between items-center border-b border-gray-700 pb-2 mb-4">
            <h3 class="text-lg font-bold text-white">Métodos de Pago Manuales</h3>

            <button type="button" onclick="document.getElementById('manual-payment-modal').classList.remove('hidden')" class="bg-gold-400 hover:bg-gold-500 text-black text-xs font-bold py-1.5 px-3 rounded flex items-center gap-1 transition-colors shadow-lg shadow-gold-400/20">
                <ion-icon name="add-outline"></ion-icon> Añadir Método
            </button>
        </div>

        <p class="text-xs text-gray-400 mb-6">
            Configura métodos de pago manuales como transferencias bancarias, Zelle, Pago Móvil o pagos QR (ej. Binance Pay). Los usuarios deberán subir su comprobante tras realizar el pago.
        </p>


        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

            <div class="bg-dark-bg border border-dark-border rounded-lg p-4 flex flex-col justify-between hover:border-gold-400/50 transition-colors">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-dark-card rounded-lg flex items-center justify-center border border-dark-border">

                            <ion-icon name="qr-code-outline" class="text-2xl text-gold-400"></ion-icon>
                        </div>
                        <div>
                            <h5 class="text-sm font-bold text-white">Binance Pay (QR)</h5>
                            <span class="inline-block px-2 py-0.5 mt-1 bg-green-500/10 text-green-400 border border-green-500/20 rounded text-[10px] uppercase font-bold">USD</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" onclick="document.getElementById('manual-payment-modal').classList.remove('hidden')" class="text-gray-400 hover:text-gold-400 transition-colors">
                            <ion-icon name="create-outline" class="text-lg"></ion-icon>
                        </button>
                        <button type="button" class="text-gray-400 hover:text-red-500 transition-colors">
                            <ion-icon name="trash-outline" class="text-lg"></ion-icon>
                        </button>
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-xs text-gray-400"><span class="font-bold text-gray-300">Beneficiario:</span> ElitMaster</p>
                    <p class="text-xs text-gray-400"><span class="font-bold text-gray-300">Comisión:</span> Ninguna</p>
                </div>
            </div>


            <div class="bg-dark-bg border border-dark-border rounded-lg p-4 flex flex-col justify-between hover:border-gold-400/50 transition-colors">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-dark-card rounded-lg flex items-center justify-center border border-dark-border">
                            <ion-icon name="business-outline" class="text-2xl text-gold-400"></ion-icon>
                        </div>
                        <div>
                            <h5 class="text-sm font-bold text-white">Transferencia Bancaria</h5>
                            <span class="inline-block px-2 py-0.5 mt-1 bg-blue-500/10 text-blue-400 border border-blue-500/20 rounded text-[10px] uppercase font-bold">EUR</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" class="text-gray-400 hover:text-gold-400 transition-colors">
                            <ion-icon name="create-outline" class="text-lg"></ion-icon>
                        </button>
                        <button type="button" class="text-gray-400 hover:text-red-500 transition-colors">
                            <ion-icon name="trash-outline" class="text-lg"></ion-icon>
                        </button>
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-xs text-gray-400"><span class="font-bold text-gray-300">Beneficiario:</span> Juan Pérez</p>
                    <p class="text-xs text-gray-400"><span class="font-bold text-gray-300">Comisión:</span> 2.50 Fija</p>
                </div>
            </div>


            <div class="bg-dark-bg border border-dark-border rounded-lg p-4 flex flex-col justify-between hover:border-gold-400/50 transition-colors">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-dark-card rounded-lg flex items-center justify-center border border-dark-border">
                            <ion-icon name="phone-portrait-outline" class="text-2xl text-gold-400"></ion-icon>
                        </div>
                        <div>
                            <h5 class="text-sm font-bold text-white">Zelle</h5>
                            <span class="inline-block px-2 py-0.5 mt-1 bg-green-500/10 text-green-400 border border-green-500/20 rounded text-[10px] uppercase font-bold">USD</span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" class="text-gray-400 hover:text-gold-400 transition-colors">
                            <ion-icon name="create-outline" class="text-lg"></ion-icon>
                        </button>
                        <button type="button" class="text-gray-400 hover:text-red-500 transition-colors">
                            <ion-icon name="trash-outline" class="text-lg"></ion-icon>
                        </button>
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-xs text-gray-400"><span class="font-bold text-gray-300">Beneficiario:</span> Empresa LLC</p>
                    <p class="text-xs text-gray-400"><span class="font-bold text-gray-300">Comisión:</span> 5%</p>
                </div>
            </div>
        </div>

    </div>
</div>


<div id="manual-payment-modal" class="fixed inset-0 z-[100] hidden bg-black/80 backdrop-blur-sm flex items-center justify-center overflow-y-auto animate-fade-in py-10">
    <div class="bg-dark-card border border-dark-border rounded-xl w-full max-w-2xl relative shadow-2xl my-auto mx-4">


        <div class="flex justify-between items-center p-5 border-b border-gray-700">
            <h4 class="text-md font-bold text-white flex items-center gap-2">
                <ion-icon name="wallet-outline" class="text-gold-400"></ion-icon>
                Crear / Editar Método de Pago
            </h4>
            <button type="button" onclick="document.getElementById('manual-payment-modal').classList.add('hidden')" class="text-gray-400 hover:text-white transition-colors">
                <ion-icon name="close-outline" class="text-2xl"></ion-icon>
            </button>
        </div>


        <div class="p-5 max-h-[70vh] overflow-y-auto custom-scrollbar">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre de la Pasarela/Método</label>
                        <input type="text" placeholder="Ej. Binance Pay, Banco de Crédito, Zelle" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre del Beneficiario</label>
                        <input type="text" placeholder="Ej. Juan Pérez" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Moneda Disponible (ISO)</label>
                        <input type="text" placeholder="Ej. USD, EUR, COP" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400 uppercase">
                        <p class="text-[10px] text-gray-500 mt-1">Si está disponible, se mostrará solo cuando el usuario seleccione esta moneda.</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Tipo de Comisión</label>
                            <select class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                                <option value="none">Ninguna</option>
                                <option value="fixed">Fija</option>
                                <option value="percentage">Porcentaje (%)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Valor Comisión</label>
                            <input type="number" step="0.01" placeholder="Ej. 1.50" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400">
                        </div>
                    </div>
                </div>


                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Logo del Método (Opcional)</label>
                        <div class="border-2 border-dashed border-dark-border rounded-lg p-4 flex flex-col items-center justify-center text-center bg-dark-bg/30 relative h-24 hover:border-gold-400 transition-colors cursor-pointer group">
                            <ion-icon name="image-outline" class="text-3xl text-gray-500 mb-2 group-hover:text-gold-400 transition-colors"></ion-icon>
                            <span class="text-xs text-gold-400 underline">Subir Logo</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Imagen / Código QR (Opcional)</label>
                        <div class="border-2 border-dashed border-dark-border rounded-lg p-4 flex flex-col items-center justify-center text-center bg-dark-bg/30 relative h-32 hover:border-gold-400 transition-colors cursor-pointer group">
                            <ion-icon name="qr-code-outline" class="text-4xl text-gray-500 mb-2 group-hover:text-gold-400 transition-colors"></ion-icon>
                            <span class="text-xs text-gold-400 underline">Subir Imagen QR</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-2">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Instrucciones de Pago</label>
                <textarea rows="4" placeholder="Ej. Realiza la transferencia a la siguiente cuenta y sube el comprobante para procesar tu pago..." class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-2 text-white focus:outline-none focus:border-gold-400"></textarea>
            </div>
        </div>


        <div class="p-5 border-t border-dark-border flex justify-end gap-3 bg-dark-bg/50 rounded-b-xl">
            <button type="button" onclick="document.getElementById('manual-payment-modal').classList.add('hidden')" class="bg-dark-card hover:bg-gray-800 border border-dark-border text-white text-xs font-bold py-2.5 px-6 rounded-lg transition-colors">
                Cancelar
            </button>
            <button type="button" class="bg-gold-400 hover:bg-gold-500 text-black text-xs font-bold py-2.5 px-6 rounded-lg transition-colors shadow-lg shadow-gold-400/20 flex items-center gap-2">
                <ion-icon name="save-outline"></ion-icon> Guardar Método
            </button>
        </div>

    </div>
</div>
