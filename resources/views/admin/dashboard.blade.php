@extends('layouts.admin')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden group hover:border-gold-400/30 transition-all">
            <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <ion-icon name="wallet" class="text-6xl text-gold-400"></ion-icon>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Ingresos Totales</p>
                <h3 class="text-2xl font-bold text-white mb-2">${{ number_format($totalRevenue, 2) }}</h3>
                <div class="flex items-center gap-2 text-xs">
                    <span class="bg-green-500/20 text-green-400 px-1.5 py-0.5 rounded flex items-center gap-1">
                        <ion-icon name="arrow-up"></ion-icon> 12.5%
                    </span>
                    <span class="text-gray-500">vs mes anterior</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-dark-border flex justify-between text-xs text-gray-400">
                <span>Cursos: <span class="text-white font-medium">60%</span></span>
                <span>Prompts: <span class="text-white font-medium">30%</span></span>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden group hover:border-blue-400/30 transition-all">
            <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <ion-icon name="people" class="text-6xl text-blue-400"></ion-icon>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Usuarios</p>
                <h3 class="text-2xl font-bold text-white mb-2">{{ number_format($totalUsers) }}</h3>
                <div class="flex items-center gap-2 text-xs">
                    <span class="{{ $userGrowth >= 0 ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }} px-1.5 py-0.5 rounded flex items-center gap-1">
                        <ion-icon name="{{ $userGrowth >= 0 ? 'arrow-up' : 'arrow-down' }}"></ion-icon> {{ number_format(abs($userGrowth), 1) }}%
                    </span>
                    <span class="text-gray-500">Nuevos este mes: {{ $newUsersThisMonth }}</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-dark-border flex justify-between text-xs text-gray-400">
                <span>Activos hoy: <span class="text-green-400 font-bold">{{ number_format($activeUsersToday) }}</span></span>
            </div>
        </div>
        <div class="bg-gradient-to-br from-dark-card to-red-900/10 border border-red-500/30 rounded-xl p-5 relative overflow-hidden group hover:border-red-500/50 transition-all">
            <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <ion-icon name="alert-circle" class="text-6xl text-red-500"></ion-icon>
            </div>
            <div>
                <p class="text-red-400 text-xs font-bold uppercase tracking-wider mb-1 flex items-center gap-1">
                    <ion-icon name="ellipse" class="text-[8px] animate-pulse"></ion-icon> Pendientes
                </p>
                <h3 class="text-2xl font-bold text-white mb-2">{{ $totalPending }} Solicitudes</h3>
                <div class="space-y-1.5 mt-3">
                    @if($pendingPrompts > 0)
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-400">Prompts Nuevos</span>
                        <span class="text-white font-bold bg-dark-bg px-2 rounded-full border border-dark-border">{{ $pendingPrompts }}</span>
                    </div>
                    @endif
                    @if($pendingAffiliates > 0)
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-400">Afiliados</span>
                        <span class="text-white font-bold bg-dark-bg px-2 rounded-full border border-dark-border">{{ $pendingAffiliates }}</span>
                    </div>
                    @endif
                     @if($pendingCourses > 0)
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-400">Cursos</span>
                        <span class="text-white font-bold bg-dark-bg px-2 rounded-full border border-dark-border">{{ $pendingCourses }}</span>
                    </div>
                    @endif
                </div>
            </div>
            <a href="#" class="absolute bottom-2 right-2 p-1.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors shadow-lg">
                <ion-icon name="arrow-forward"></ion-icon>
            </a>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden group hover:border-purple-400/30 transition-all">
            <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <ion-icon name="cart" class="text-6xl text-purple-400"></ion-icon>
            </div>
            <div>
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Ventas Hoy</p>
                <h3 class="text-2xl font-bold text-white mb-2">
                    ${{ isset($salesChartData) && count($salesChartData) > 0 ? number_format(end($salesChartData), 2) : '0.00' }}
                </h3>
                <div class="flex items-center gap-2 text-xs">
                    <span class="bg-green-500/20 text-green-400 px-1.5 py-0.5 rounded flex items-center gap-1">
                        <ion-icon name="arrow-up"></ion-icon> --%
                    </span>
                    <span class="text-gray-500">vs ayer</span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-dark-border flex justify-between text-xs text-gray-400">
                <span>-- Transacciones completadas</span>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-dark-card border border-dark-border rounded-xl p-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                <div>
                    <h3 class="text-white font-bold text-lg">Resumen de Ventas</h3>
                    <p class="text-sm text-gray-500">Ingresos vs Periodo anterior</p>
                </div>
                <div class="flex bg-dark-bg p-1 rounded-lg border border-dark-border">
                    <button class="px-3 py-1 text-xs font-medium text-black bg-gold-400 rounded shadow">7D</button>
                    <button class="px-3 py-1 text-xs font-medium text-gray-400 hover:text-white transition-colors">1M</button>
                    <button class="px-3 py-1 text-xs font-medium text-gray-400 hover:text-white transition-colors">1A</button>
                </div>
            </div>
            <div class="w-full h-80">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-6 flex flex-col">
            <h3 class="text-white font-bold text-lg mb-4 flex items-center gap-2">
                <ion-icon name="hourglass-outline" class="text-gold-400"></ion-icon> Aprobaciones Urgentes
            </h3>
            <div class="flex-1 overflow-y-auto space-y-3 custom-scrollbar pr-2 max-h-[340px]">
                
                <div class="p-4 text-center text-gray-500 text-sm">
                    No hay solicitudes urgentes detalladas.
                </div>
            </div>
        </div>
    </div>
    <div class="bg-dark-card border border-dark-border rounded-xl overflow-hidden">
        <div class="p-6 border-b border-dark-border flex justify-between items-center">
            <h3 class="text-white font-bold text-lg">Transacciones Recientes</h3>
            <button class="text-gold-400 text-sm font-medium hover:text-white transition-colors">Ver todas</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-dark-bg text-gray-400 text-xs uppercase tracking-wider">
                        <th class="p-4 font-medium border-b border-dark-border">ID Transacción</th>
                        <th class="p-4 font-medium border-b border-dark-border">Usuario</th>
                        <th class="p-4 font-medium border-b border-dark-border">Descripción</th>
                        <th class="p-4 font-medium border-b border-dark-border">Fecha</th>
                        <th class="p-4 font-medium border-b border-dark-border">Monto</th>
                        <th class="p-4 font-medium border-b border-dark-border">Estado</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse($recentTransactions as $transaction)
                    <tr class="hover:bg-dark-hover/50 transition-colors border-b border-dark-border group">
                        <td class="p-4 text-gray-400 font-mono">#{{ substr($transaction->id, 0, 8) }}</td>
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center font-bold text-xs">
                                    {{ substr($transaction->user->name ?? 'U', 0, 2) }}
                                </div>
                                <span class="text-white font-medium">{{ $transaction->user->name ?? 'Usuario' }}</span>
                            </div>
                        </td>
                        <td class="p-4 text-gray-300">{{ $transaction->description ?? 'Compra' }}</td>
                        <td class="p-4 text-gray-400">{{ $transaction->created_at->diffForHumans() }}</td>
                        <td class="p-4 font-bold text-white">${{ number_format($transaction->amount, 2) }}</td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded text-xs font-bold border
                                {{ $transaction->status == 'completed' ? 'bg-green-500/10 text-green-500 border-green-500/20' :
                                   ($transaction->status == 'pending' ? 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20' : 'bg-red-500/10 text-red-500 border-red-500/20') }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">No hay transacciones recientes.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('salesChart').getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(255, 200, 0, 0.4)');
            gradient.addColorStop(1, 'rgba(255, 200, 0, 0.0)');

            // Data passed from Controller
            const labels = @json($salesChartLabels);
            const dataPoints = @json($salesChartData);

            const salesChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Ventas ($)',
                        data: dataPoints,
                        backgroundColor: gradient,
                        borderColor: '#ffc800',
                        borderWidth: 2,
                        pointBackgroundColor: '#1e293b',
                        pointBorderColor: '#ffc800',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleColor: '#fff',
                            bodyColor: '#ccc',
                            borderColor: '#334155',
                            borderWidth: 1,
                            displayColors: false,
                            padding: 10,
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) { label += ': '; }
                                    if (context.parsed.y !== null) {
                                        label += new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(context.parsed.y);
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: '#334155', drawBorder: false, tickColor: 'transparent' },
                            ticks: { color: '#94a3b8' }
                        },
                        y: {
                            grid: { color: '#334155', borderDash: [5, 5], drawBorder: false, tickColor: 'transparent' },
                            ticks: {
                                color: '#94a3b8',
                                callback: function(value) { return '$' + value; }
                            }
                        }
                    },
                    interaction: { intersect: false, mode: 'index' },
                }
            });
        });
    </script>
@endsection
