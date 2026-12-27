@extends('layouts.partner')

@section('title', 'Dashboard')

@section('content')
    <div class="relative bg-gradient-to-r from-purple-900 to-blue-900 rounded-2xl p-8 mb-8 overflow-hidden shadow-2xl border border-white/5">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-display font-bold text-white mb-2">¡Hola, {{ $user->name }}! 👋</h1>
                <p class="text-blue-100 text-sm">Aquí tienes el resumen de tu actividad como 
                    @if($user->hasRole('partner'))
                        <span class="font-bold text-gold-400">Socio Partner</span>
                    @else
                        <span class="font-bold text-gold-400">Afiliado</span>
                    @endif
                .</p>
            </div>
            <div class="flex gap-3">
                <div class="text-right hidden md:block">
                    <p class="text-xs text-blue-200 uppercase font-bold">Nivel Actual</p>
                    <p class="text-white font-bold flex items-center justify-end gap-1">
                        @if($user->affiliateLevel)
                            <ion-icon name="{{ $user->affiliateLevel->icon ?? 'diamond' }}" class="text-gold-400"></ion-icon> 
                            {{ $user->affiliateLevel->name }}
                        @else
                            <ion-icon name="star" class="text-gray-400"></ion-icon> Sin nivel
                        @endif
                    </p>
                </div>
                <div class="h-10 w-[1px] bg-white/20 hidden md:block"></div>
                <a href="{{ route('partner.analytics.index') }}" class="bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-bold backdrop-blur-md transition-colors border border-white/10">
                    Ver Reportes
                </a>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                <ion-icon name="wallet" class="text-6xl text-green-400"></ion-icon>
            </div>
            <p class="text-xs text-gray-400 uppercase font-bold mb-1">Saldo Disponible</p>
            <h3 class="text-3xl font-bold text-white mb-4">${{ number_format($stats['available_balance'], 2) }}</h3>
            <div class="flex gap-2">
                <a href="{{ route('partner.finance.payouts') }}" class="flex-1 bg-green-500 hover:bg-green-600 text-white text-xs font-bold py-2 rounded-lg transition-colors text-center">Retirar</a>
                <a href="{{ route('partner.finance.wallet') }}" class="px-3 py-2 border border-gray-600 rounded-lg hover:bg-dark-hover transition-colors text-white" title="Historial"><ion-icon name="time"></ion-icon></a>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 bg-gold-400/10 text-gold-400 rounded-lg">
                    <ion-icon name="trending-up" class="text-xl"></ion-icon>
                </div>
                @if($stats['income_this_month'] > 0)
                <span class="bg-green-500/10 text-green-400 text-xs font-bold px-2 py-1 rounded flex items-center gap-1">
                    Este mes
                </span>
                @endif
            </div>
            <h3 class="text-2xl font-bold text-white mb-1">${{ number_format($stats['income_this_month'], 2) }}</h3>
            <p class="text-xs text-gray-400">Ingresos este mes</p>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                <ion-icon name="cart" class="text-6xl text-blue-400"></ion-icon>
            </div>
            <div class="flex justify-between items-start mb-2">
                <div class="p-2 bg-blue-500/10 text-blue-400 rounded-lg">
                    <ion-icon name="people-circle" class="text-xl"></ion-icon>
                </div>
                <span class="text-gray-500 text-xs font-bold px-2 py-1">Ventas Propias</span>
            </div>
            <h3 class="text-2xl font-bold text-white mb-1">{{ $stats['unique_buyers'] }}</h3>
            <p class="text-xs text-gray-400 mb-3">Ventas Únicas (Clientes)</p>
            <div class="flex justify-between items-center">
                <a href="{{ route('partner.clients.index') }}" class="text-xs text-blue-400 hover:text-blue-300 font-medium flex items-center gap-1 transition-colors">
                    Ver clientes <ion-icon name="arrow-forward-outline"></ion-icon>
                </a>
                <span class="text-[10px] text-gray-500">{{ $stats['total_sales'] }} Transacciones</span>
            </div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-xl p-5 relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity">
                <ion-icon name="people" class="text-6xl text-purple-400"></ion-icon>
            </div>
            <div class="flex justify-between items-start mb-2">
                <div class="p-2 bg-purple-500/10 text-purple-400 rounded-lg">
                    <ion-icon name="people" class="text-xl"></ion-icon>
                </div>
                <span class="text-gray-500 text-xs font-bold px-2 py-1">Afiliados</span>
            </div>
            <h3 class="text-2xl font-bold text-white mb-1">{{ $stats['total_referrals'] }}</h3>
            <p class="text-xs text-gray-400 mb-3">Referidos Totales</p>
            <a href="{{ route('partner.affiliates.index') }}" class="text-xs text-purple-400 hover:text-purple-300 font-medium flex items-center gap-1 transition-colors">
                Ver resumen completo <ion-icon name="arrow-forward-outline"></ion-icon>
            </a>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <div class="lg:col-span-2 bg-dark-card border border-dark-border rounded-xl p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-white">Evolución de Ganancias</h3>
                <span class="bg-dark-bg border border-dark-border text-xs text-gray-300 rounded-lg px-2 py-1">Últimos 6 meses</span>
            </div>
            <div class="relative h-64 w-full">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
        <div class="lg:col-span-1 bg-dark-card border border-dark-border rounded-xl p-6">
            <h3 class="font-bold text-white mb-6">Ventas por Tipo</h3>
            <div class="relative h-48 w-full flex justify-center">
                <canvas id="distributionChart"></canvas>
            </div>
            <div class="mt-6 space-y-3">
                <div class="flex justify-between text-xs text-gray-400">
                    <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-gold-400"></span> Cursos</span>
                    <span class="text-white font-bold">{{ $salesByType['course']['percentage'] }}%</span>
                </div>
                <div class="flex justify-between text-xs text-gray-400">
                    <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-blue-500"></span> Recursos</span>
                    <span class="text-white font-bold">{{ $salesByType['resource']['percentage'] }}%</span>
                </div>
                <div class="flex justify-between text-xs text-gray-400">
                    <span class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-purple-500"></span> Prompts</span>
                    <span class="text-white font-bold">{{ $salesByType['prompt']['percentage'] }}%</span>
                </div>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-dark-card border border-dark-border rounded-xl overflow-hidden">
            <div class="p-6 border-b border-dark-border flex justify-between items-center">
                <h3 class="font-bold text-white">Contenido Mejor Vendido</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-400">
                    <thead class="bg-dark-bg text-xs uppercase font-medium text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Nombre</th>
                            <th class="px-6 py-4">Tipo</th>
                            <th class="px-6 py-4 text-center">Ventas</th>
                            <th class="px-6 py-4 text-right">Ingresos</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-dark-border">
                        @forelse($topProducts as $product)
                        <tr class="hover:bg-dark-hover/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-white flex items-center gap-3">
                                <div class="w-8 h-8 rounded bg-gray-700 flex-shrink-0 overflow-hidden flex items-center justify-center">
                                    @if($product['image'])
                                        <img src="{{ $product['image'] }}" class="w-full h-full object-cover">
                                    @else
                                        <ion-icon name="document-outline" class="text-gray-400"></ion-icon>
                                    @endif
                                </div>
                                {{ Str::limit($product['name'], 30) }}
                            </td>
                            <td class="px-6 py-4">
                                @switch($product['type'])
                                    @case('course')
                                        <span class="bg-blue-500/10 text-blue-400 px-2 py-0.5 rounded text-xs">Curso</span>
                                        @break
                                    @case('prompt')
                                        <span class="bg-purple-500/10 text-purple-400 px-2 py-0.5 rounded text-xs">Prompt</span>
                                        @break
                                    @case('resource')
                                        <span class="bg-gold-400/10 text-gold-400 px-2 py-0.5 rounded text-xs">Recurso</span>
                                        @break
                                    @default
                                        <span class="bg-gray-500/10 text-gray-400 px-2 py-0.5 rounded text-xs">{{ ucfirst($product['type']) }}</span>
                                @endswitch
                            </td>
                            <td class="px-6 py-4 text-center">{{ $product['sales'] }}</td>
                            <td class="px-6 py-4 text-right text-white font-bold">${{ number_format($product['earnings'], 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                <ion-icon name="analytics-outline" class="text-4xl mb-2"></ion-icon>
                                <p>Aún no tienes ventas registradas.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="lg:col-span-1 bg-dark-card border border-dark-border rounded-xl p-6">
            <h3 class="font-bold text-white mb-6">Actividad Reciente</h3>
            <div class="relative pl-4 border-l border-dark-border space-y-8">
                @forelse($recentActivity as $activity)
                <div class="relative">
                    <div class="absolute -left-[21px] bg-{{ $activity['color'] }}-500 h-2.5 w-2.5 rounded-full border-2 border-dark-card"></div>
                    <p class="text-xs text-gray-500 mb-1">{{ $activity['time']->diffForHumans() }}</p>
                    <p class="text-sm text-white font-medium">{{ $activity['title'] }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $activity['description'] }}</p>
                </div>
                @empty
                <div class="text-center py-4">
                    <p class="text-xs text-gray-500">Sin actividad reciente.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            initCharts();
        });
        
        function initCharts() {
            const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
            let gradient = ctxRevenue.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(255, 200, 0, 0.5)'); 
            gradient.addColorStop(1, 'rgba(255, 200, 0, 0)');
            new Chart(ctxRevenue, {
                type: 'line',
                data: {
                    labels: @json($chartData['labels']),
                    datasets: [{
                        label: 'Ingresos ($)',
                        data: @json($chartData['data']),
                        borderColor: '#ffc800',
                        backgroundColor: gradient,
                        borderWidth: 2,
                        tension: 0.4, 
                        fill: true,
                        pointBackgroundColor: '#1e293b',
                        pointBorderColor: '#ffc800',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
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
                            bodyColor: '#cbd5e1',
                            borderColor: '#334155',
                            borderWidth: 1,
                            padding: 10,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return '$ ' + context.parsed.y.toFixed(2);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#64748b' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#64748b' }
                        }
                    }
                }
            });
            const ctxDist = document.getElementById('distributionChart').getContext('2d');
            new Chart(ctxDist, {
                type: 'doughnut',
                data: {
                    labels: ['Cursos', 'Recursos', 'Prompts'],
                    datasets: [{
                        data: [
                            {{ $salesByType['course']['percentage'] }},
                            {{ $salesByType['resource']['percentage'] }},
                            {{ $salesByType['prompt']['percentage'] }}
                        ],
                        backgroundColor: ['#ffc800', '#3b82f6', '#a855f7'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%', 
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
    </script>
@endsection

