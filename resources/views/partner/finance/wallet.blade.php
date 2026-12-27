@extends('layouts.partner')

@section('title', 'Billetera')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">Billetera de Ventas</h1>
            <p class="text-gray-400 text-sm">Gestiona tus ingresos por ventas directas de servicios y productos.</p>
        </div>
        <button onclick="document.getElementById('withdraw-modal').classList.remove('hidden')" class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-green-500/20 hover:-translate-y-1">
            <ion-icon name="cash-outline"></ion-icon>
            Solicitar Retiro
        </button>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-dark-card border border-dark-border rounded-xl p-6 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 bg-gold-400/10 w-24 h-24 rounded-full blur-xl group-hover:bg-gold-400/20 transition-colors"></div>
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">Saldo Disponible (Retirable)</p>
            <h3 class="text-3xl font-bold text-white mb-1">${{ number_format(($salesBalance ?? 0) + ($affiliateBalance ?? 0), 2) }}</h3>
            <p class="text-xs text-green-400 flex items-center gap-1 mt-2">
                <ion-icon name="checkmark-circle-outline"></ion-icon> Listo para retirar
            </p>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-6 relative overflow-hidden group">
             <div class="absolute -right-4 -top-4 bg-blue-500/10 w-24 h-24 rounded-full blur-xl group-hover:bg-blue-500/20 transition-colors"></div>
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">En Retención / Pendiente</p>
            <h3 class="text-3xl font-bold text-white mb-1">${{ number_format($pendingBalance ?? 450, 2) }}</h3>
            <p class="text-xs text-gray-500 mt-2">Se libera en 7-14 días</p>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-6 relative overflow-hidden group">
             <div class="absolute -right-4 -top-4 bg-purple-500/10 w-24 h-24 rounded-full blur-xl group-hover:bg-purple-500/20 transition-colors"></div>
            <p class="text-xs text-gray-400 uppercase font-bold mb-2">Total Retirado (Histórico)</p>
            <h3 class="text-3xl font-bold text-gray-300 mb-1">${{ number_format($totalWithdrawn ?? 12500, 2) }}</h3>
            <p class="text-xs text-gray-500 mt-2">Último retiro: {{ $lastWithdrawal ?? 'Hace 3 días' }}</p>
        </div>
    </div>


    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

        <div class="bg-dark-card border border-dark-border rounded-xl p-6 relative overflow-hidden group hover:border-green-500/50 transition-all">
            <div class="absolute -right-4 -top-4 bg-green-500/10 w-24 h-24 rounded-full blur-xl group-hover:bg-green-500/20 transition-colors"></div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-green-500/10 rounded-lg flex items-center justify-center">
                    <ion-icon name="cart-outline" class="text-xl text-green-400"></ion-icon>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase font-bold">Ganancias por Ventas</p>
                    <p class="text-[10px] text-gray-500">Cursos, Servicios, Recursos, Prompts</p>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-green-400 mb-3">${{ number_format($salesBalance ?? 890.50, 2) }}</h3>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between text-gray-400">
                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Cursos</span>
                    <span class="text-white">${{ number_format($salesCourses ?? 320, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-400">
                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-gold-400"></span> Servicios</span>
                    <span class="text-white">${{ number_format($salesServices ?? 420.50, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-400">
                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span> Recursos</span>
                    <span class="text-white">${{ number_format($salesResources ?? 100, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-400">
                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-cyan-500"></span> Prompts</span>
                    <span class="text-white">${{ number_format($salesPrompts ?? 50, 2) }}</span>
                </div>
            </div>
        </div>


        <div class="bg-dark-card border border-dark-border rounded-xl p-6 relative overflow-hidden group hover:border-gold-400/50 transition-all">
            <div class="absolute -right-4 -top-4 bg-gold-400/10 w-24 h-24 rounded-full blur-xl group-hover:bg-gold-400/20 transition-colors"></div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-gold-400/10 rounded-lg flex items-center justify-center">
                    <ion-icon name="people-outline" class="text-xl text-gold-400"></ion-icon>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase font-bold">Ganancias por Referidos</p>
                    <p class="text-[10px] text-gray-500">Comisiones de tu red de afiliados</p>
                </div>
            </div>
            <h3 class="text-2xl font-bold text-gold-400 mb-3">${{ number_format($affiliateBalance ?? 350, 2) }}</h3>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between text-gray-400">
                    <span>Referidos Directos</span>
                    <span class="text-white">{{ $directReferrals ?? 12 }} usuarios</span>
                </div>
                <div class="flex justify-between text-gray-400">
                    <span>Comisión Promedio</span>
                    <span class="text-white">{{ $avgCommission ?? 15 }}%</span>
                </div>
                <div class="flex justify-between text-gray-400">
                    <span>Este Mes</span>
                    <span class="text-green-400">+${{ number_format($affiliateThisMonth ?? 85, 2) }}</span>
                </div>
            </div>
            <a href="{{ route('partner.affiliates.index') }}" class="mt-4 block text-center text-xs text-gold-400 hover:text-white transition-colors">
                Ver Panel de Afiliados →
            </a>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <div class="lg:col-span-2 bg-dark-card border border-dark-border rounded-xl p-6">
            <h3 class="font-bold text-white mb-6">Ingresos Brutos (Últimos 6 Meses)</h3>
            <div class="relative h-64 w-full">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
        <div class="lg:col-span-1 bg-dark-card border border-dark-border rounded-xl p-6">
            <h3 class="font-bold text-white mb-6">Fuentes de Ingreso</h3>
            <div class="relative h-48 w-full flex justify-center">
                <canvas id="sourceChart"></canvas>
            </div>
            <div class="mt-6 space-y-3">
                <div class="flex justify-between text-xs text-gray-400">
                    <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-gold-400"></span> Servicios</span>
                    <span class="text-white font-bold">55%</span>
                </div>
                <div class="flex justify-between text-xs text-gray-400">
                    <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-blue-500"></span> Cursos</span>
                    <span class="text-white font-bold">30%</span>
                </div>
                <div class="flex justify-between text-xs text-gray-400">
                    <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-purple-500"></span> Productos</span>
                    <span class="text-white font-bold">15%</span>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden mb-8">
        <div class="p-6 border-b border-dark-border flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h3 class="font-bold text-white text-lg">Historial de Transacciones</h3>
            <div class="flex gap-2">
                 <button class="px-3 py-2 text-xs font-bold bg-dark-hover text-white rounded-lg border border-dark-border hover:bg-dark-border transition-colors">Exportar CSV</button>
                <select class="px-3 py-2 text-xs bg-dark-bg text-gray-300 border border-dark-border rounded-lg focus:outline-none focus:border-gold-400">
                    <option>Todos</option>
                    <option>Ingresos</option>
                    <option>Retiros</option>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-400">
                <thead class="bg-dark-bg text-xs uppercase font-medium text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Fecha</th>
                        <th class="px-6 py-4">Descripción</th>
                        <th class="px-6 py-4">Tipo</th>
                        <th class="px-6 py-4 text-center">Estado</th>
                        <th class="px-6 py-4 text-right">Monto</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                    <tr class="hover:bg-dark-hover/50 transition-colors">
                        <td class="px-6 py-4">17 Oct, 2023</td>
                        <td class="px-6 py-4 font-medium text-white">Venta: Landing Page Pro</td>
                        <td class="px-6 py-4">Servicio</td>
                        <td class="px-6 py-4 text-center"><span class="bg-yellow-500/10 text-yellow-500 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wide">Pendiente</span></td>
                        <td class="px-6 py-4 text-right text-green-400 font-bold">+$150.00</td>
                    </tr>
                    <tr class="hover:bg-dark-hover/50 transition-colors">
                        <td class="px-6 py-4">15 Oct, 2023</td>
                        <td class="px-6 py-4 font-medium text-white">Retiro a PayPal</td>
                        <td class="px-6 py-4">Retiro</td>
                        <td class="px-6 py-4 text-center"><span class="bg-green-500/10 text-green-500 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wide">Completado</span></td>
                        <td class="px-6 py-4 text-right text-red-400 font-bold">-$500.00</td>
                    </tr>
                     <tr class="hover:bg-dark-hover/50 transition-colors">
                        <td class="px-6 py-4">12 Oct, 2023</td>
                        <td class="px-6 py-4 font-medium text-white">Venta: Curso JavaScript</td>
                        <td class="px-6 py-4">Curso</td>
                        <td class="px-6 py-4 text-center"><span class="bg-green-500/10 text-green-500 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wide">Liberado</span></td>
                        <td class="px-6 py-4 text-right text-green-400 font-bold">+$29.00</td>
                    </tr>
                     <tr class="hover:bg-dark-hover/50 transition-colors">
                        <td class="px-6 py-4">10 Oct, 2023</td>
                        <td class="px-6 py-4 font-medium text-white">Venta: Pack Prompts</td>
                        <td class="px-6 py-4">Producto</td>
                        <td class="px-6 py-4 text-center"><span class="bg-green-500/10 text-green-500 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wide">Liberado</span></td>
                        <td class="px-6 py-4 text-right text-green-400 font-bold">+$15.00</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
     <div class="bg-dark-card border border-dark-border rounded-xl p-5 flex items-start gap-3 shadow-md max-w-3xl">
        <ion-icon name="information-circle" class="text-2xl text-blue-400 mt-1 flex-shrink-0"></ion-icon>
        <div>
            <h5 class="text-sm font-bold text-white">Nota sobre Saldos</h5>
            <p class="text-xs text-gray-400 leading-relaxed mt-1">
                Los ingresos por ventas tienen un período de retención de 14 días para asegurar la satisfacción del cliente.
                Este saldo aparece como "En Retención". Una vez liberado, pasa a "Disponible" y puede ser retirado inmediatamente.
            </p>
        </div>
    </div>

    
    <div id="withdraw-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" onclick="document.getElementById('withdraw-modal').classList.add('hidden')"></div>
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-dark-card border border-dark-border rounded-2xl p-8 w-full max-w-md shadow-2xl relative animate-[fadeInUp_0.3s_ease-out]">
                <button onclick="document.getElementById('withdraw-modal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-white"><ion-icon name="close" class="text-xl"></ion-icon></button>
                <div class="w-12 h-12 bg-green-500/10 rounded-full flex items-center justify-center text-green-500 mb-4 mx-auto">
                    <ion-icon name="cash" class="text-2xl"></ion-icon>
                </div>
                <h2 class="text-2xl font-bold text-white mb-2 text-center">Solicitar Retiro</h2>
                <p class="text-gray-400 text-sm mb-6 text-center">Disponible para retirar: <span class="text-white font-bold">$1,240.50</span></p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Monto a Retirar ($)</label>
                        <input type="number" value="1240.50" max="1240.50" class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-green-500 transition-colors font-bold text-lg">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Método de Pago</label>
                        <select class="w-full bg-dark-bg border border-dark-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-green-500 transition-colors appearance-none cursor-pointer">
                            <option value="paypal">PayPal (user@email.com)</option>
                            <option value="bank">Transferencia Bancaria</option>
                            <option value="crypto">USDT (TRC20)</option>
                        </select>
                    </div>
                </div>
                <button onclick="alert('Solicitud enviada')" class="w-full mt-8 py-3 rounded-xl bg-green-500 text-white font-bold hover:bg-green-600 transition-all shadow-lg shadow-green-500/20">Confirmar Retiro</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", async () => {
            initCharts();
        });

        function initCharts() {
            const ctxSales = document.getElementById('salesChart').getContext('2d');
            let gradient = ctxSales.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(34, 197, 94, 0.5)');
            gradient.addColorStop(1, 'rgba(34, 197, 94, 0)');
            new Chart(ctxSales, {
                type: 'line',
                data: {
                    labels: ['Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov'],
                    datasets: [{
                        label: 'Ventas ($)',
                        data: [1200, 1500, 1100, 1800, 2000, 1690],
                        borderColor: '#22c55e',
                        backgroundColor: gradient,
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#1e293b',
                        pointBorderColor: '#22c55e',
                        pointBorderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.05)' } },
                        x: { grid: { display: false } }
                    }
                }
            });
            const ctxSource = document.getElementById('sourceChart').getContext('2d');
            new Chart(ctxSource, {
                type: 'pie',
                data: {
                    labels: ['Servicios', 'Cursos', 'Productos'],
                    datasets: [{
                        data: [55, 30, 15],
                        backgroundColor: ['#ffc800', '#3b82f6', '#a855f7'],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }
    </script>
@endsection
