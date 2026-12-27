
<div id="view-packages" class="max-w-6xl mx-auto space-y-8 hidden animate-fade-in">
    <div class="bg-dark-card border border-dark-border rounded-xl p-6 md:p-8 overflow-x-auto">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 gap-4">
            <div>
                <h2 class="text-xl font-bold text-white">Configuración de Paquetes</h2>
                <p class="text-xs text-gray-500">Añade o elimina columnas según tu estrategia de precios.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                 <button type="button" onclick="addPackageColumn()" class="px-3 py-1.5 text-xs font-bold text-white bg-dark-hover border border-dark-border rounded-lg hover:bg-white hover:text-black transition-colors flex items-center gap-1">
                    <ion-icon name="add-circle-outline"></ion-icon> Añadir Plan (Columna)
                </button>
                <div class="w-px h-6 bg-dark-border mx-1 self-center"></div>
                 <button type="button" onclick="addPackageRow('text')" class="px-3 py-1.5 text-xs font-bold text-gray-300 bg-dark-hover border border-dark-border rounded-lg hover:text-white transition-colors flex items-center gap-1">
                    <ion-icon name="text-outline"></ion-icon> Fila Texto
                </button>
                 <button type="button" onclick="addPackageRow('check')" class="px-3 py-1.5 text-xs font-bold text-black bg-gold-400 rounded-lg hover:bg-gold-500 transition-colors flex items-center gap-1">
                    <ion-icon name="checkmark-done-outline"></ion-icon> Fila Check
                </button>
            </div>
        </div>
        <div class="overflow-x-auto pb-4">
            <table class="w-full text-sm text-left text-gray-400 min-w-[800px]" id="packages-table">
                <thead class="text-xs text-gray-200 uppercase bg-dark-hover border-b border-gray-700">
                    <tr id="header-row">
                        <th class="px-4 py-3 w-1/4 sticky left-0 bg-dark-hover z-10 shadow-lg md:shadow-none">
                            <span class="block text-center text-gray-500 text-[10px] mb-1">ATRIBUTO / CARACTERÍSTICA</span>
                        </th>

                        <th class="w-10"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700" id="packages-body">
                </tbody>
            </table>
        </div>
        <div class="mt-8 border-t border-dark-border pt-6 space-y-4">
            <div>
                <h3 class="text-sm font-bold text-white">Cobro por plan</h3>
                <p class="text-xs text-gray-500">Define si cada plan es de pago unico o renovable. Si es renovable, indica la cantidad y la unidad del periodo.</p>
            </div>
            <div id="package-billing-configs" class="grid grid-cols-1 lg:grid-cols-3 gap-4"></div>
        </div>
    </div>
</div>
