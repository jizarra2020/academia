<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Payout;
use App\Models\Prompt;
use App\Models\Resource;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Estadísticas principales
        $stats = [
            'available_balance' => $this->calculateAvailableBalance($user),
            'income_this_month' => $this->getIncomeThisMonth($user),
            'total_sales' => $this->getTotalSalesCount($user),
            'unique_buyers' => $this->getUniqueBuyersCount($user),
            'total_referrals' => $user->referrals()->count(),
        ];

        // Datos para gráficos (últimos 6 meses)
        $chartData = $this->getRevenueChartData($user);

        // Ventas por tipo de producto
        $salesByType = $this->getSalesByType($user);

        // Productos mejor vendidos
        $topProducts = $this->getTopSellingProducts($user);

        // Actividad reciente
        $recentActivity = $this->getRecentActivity($user);

        return view('partner.dashboard', compact(
            'user',
            'stats',
            'chartData',
            'salesByType',
            'topProducts',
            'recentActivity'
        ));
    }

    /**
     * Calcular el balance disponible del partner
     * Balance = Ganancias totales - Retiros completados - Retiros pendientes
     */
    private function calculateAvailableBalance($user): float
    {
        // Ganancias totales como vendedor
        $totalEarnings = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->sum('seller_earnings');

        // Retiros completados
        $completedPayouts = Payout::where('user_id', $user->id)
            ->where('status', 'completed')
            ->sum('amount');

        // Retiros pendientes (reservados)
        $pendingPayouts = Payout::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'processing'])
            ->sum('amount');

        return max(0, $totalEarnings - $completedPayouts - $pendingPayouts);
    }

    /**
     * Obtener ingresos del mes actual
     */
    private function getIncomeThisMonth($user): float
    {
        return Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('seller_earnings');
    }

    /**
     * Obtener cantidad total de ventas
     */
    private function getTotalSalesCount($user): int
    {
        return Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->count();
    }

    /**
     * Obtener cantidad de compradores únicos
     */
    private function getUniqueBuyersCount($user): int
    {
        return Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->distinct('user_id')
            ->count('user_id');
    }

    /**
     * Obtener datos para el gráfico de evolución de ganancias (últimos 6 meses)
     */
    private function getRevenueChartData($user): array
    {
        $months = [];
        $values = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->translatedFormat('M');

            $monthlyRevenue = Transaction::where('seller_id', $user->id)
                ->where('status', 'completed')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('seller_earnings');

            $values[] = (float) $monthlyRevenue;
        }

        return [
            'labels' => $months,
            'data' => $values,
        ];
    }

    /**
     * Obtener distribución de ventas por tipo de producto
     */
    private function getSalesByType($user): array
    {
        $types = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->select('item_type', DB::raw('count(*) as count'), DB::raw('sum(seller_earnings) as total'))
            ->groupBy('item_type')
            ->get();

        $result = [
            'course' => ['count' => 0, 'total' => 0, 'percentage' => 0],
            'prompt' => ['count' => 0, 'total' => 0, 'percentage' => 0],
            'resource' => ['count' => 0, 'total' => 0, 'percentage' => 0],
            'service' => ['count' => 0, 'total' => 0, 'percentage' => 0],
        ];

        $grandTotal = $types->sum('total');

        foreach ($types as $type) {
            if (isset($result[$type->item_type])) {
                $result[$type->item_type]['count'] = $type->count;
                $result[$type->item_type]['total'] = $type->total;
                $result[$type->item_type]['percentage'] = $grandTotal > 0
                    ? round(($type->total / $grandTotal) * 100)
                    : 0;
            }
        }

        return $result;
    }

    /**
     * Obtener los productos mejor vendidos del partner
     */
    private function getTopSellingProducts($user, $limit = 5): array
    {
        $topProducts = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->select('item_type', 'item_id', DB::raw('count(*) as sales_count'), DB::raw('sum(seller_earnings) as total_earnings'))
            ->groupBy('item_type', 'item_id')
            ->orderByDesc('total_earnings')
            ->limit($limit)
            ->get();

        $products = [];

        foreach ($topProducts as $item) {
            $product = null;
            $name = 'Producto eliminado';
            $image = null;

            switch ($item->item_type) {
                case 'course':
                    $product = Course::find($item->item_id);
                    break;
                case 'prompt':
                    $product = Prompt::find($item->item_id);
                    break;
                case 'resource':
                    $product = Resource::find($item->item_id);
                    break;
            }

            if ($product) {
                $name = $product->title ?? $product->name ?? 'Sin nombre';
                $image = $product->thumbnail ?? $product->image ?? null;
            }

            $products[] = [
                'name' => $name,
                'type' => $item->item_type,
                'sales' => $item->sales_count,
                'earnings' => $item->total_earnings,
                'image' => $image,
            ];
        }

        return $products;
    }

    /**
     * Obtener actividad reciente del partner
     */
    private function getRecentActivity($user, $limit = 5): array
    {
        $activities = [];

        // Ventas recientes
        $recentSales = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->with('user')
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        foreach ($recentSales as $sale) {
            $activities[] = [
                'type' => 'sale',
                'icon' => 'cart',
                'color' => 'green',
                'title' => 'Nueva venta',
                'description' => 'Comprador: '.($sale->user->name ?? 'Usuario').' (+$'.number_format($sale->seller_earnings, 2).')',
                'time' => $sale->created_at,
            ];
        }

        // Pagos recientes
        $recentPayouts = Payout::where('user_id', $user->id)
            ->whereIn('status', ['completed', 'processing'])
            ->orderByDesc('created_at')
            ->limit(2)
            ->get();

        foreach ($recentPayouts as $payout) {
            $activities[] = [
                'type' => 'payout',
                'icon' => 'cash',
                'color' => $payout->status === 'completed' ? 'gold' : 'yellow',
                'title' => $payout->status === 'completed' ? 'Retiro Procesado' : 'Retiro en Proceso',
                'description' => 'Se '.($payout->status === 'completed' ? 'enviaron' : 'solicitaron').' $'.number_format($payout->amount, 2),
                'time' => $payout->processed_at ?? $payout->requested_at,
            ];
        }

        // Ordenar por fecha y limitar
        usort($activities, fn ($a, $b) => $b['time'] <=> $a['time']);

        return array_slice($activities, 0, $limit);
    }
}
