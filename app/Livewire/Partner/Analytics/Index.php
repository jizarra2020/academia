<?php

namespace App\Livewire\Partner\Analytics;

use App\Models\Course;
use App\Models\Prompt;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    public $dateRange = 'Oct 1 - Oct 31, 2023';

    public function render()
    {
        $user = Auth::user();

        $transactions = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed');

        $totalTransactions = (clone $transactions)->count();
        $totalRevenue = (clone $transactions)->sum('seller_earnings');

        $avgTicket = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        $refundedCount = Transaction::where('seller_id', $user->id)
            ->where('status', 'refunded')
            ->count();

        $totalAttempts = $totalTransactions + $refundedCount;
        $refundRate = $totalAttempts > 0 ? ($refundedCount / $totalAttempts) * 100 : 0;

        $totalVisits = 0;
        $globalConversion = 0;

        $salesData = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'), DB::raw('sum(seller_earnings) as amount'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $dates = [];
        $salesCounts = [];

        $period = new \DatePeriod(
            new \DateTime(now()->subDays(29)->format('Y-m-d')),
            new \DateInterval('P1D'),
            new \DateTime(now()->addDay()->format('Y-m-d'))
        );

        foreach ($period as $date) {
            $formattedDate = $date->format('Y-m-d');
            $dates[] = $date->format('d M');

            $dayData = $salesData->firstWhere('date', $formattedDate);
            $salesCounts[] = $dayData ? $dayData->count : 0;
        }

        $chartData = [
            'labels' => $dates,
            'sales' => $salesCounts,
            'visits' => array_fill(0, count($dates), 0),
        ];

        $trafficSources = [
            'Directo' => 100,
            'Redes Sociales' => 0,
            'Email' => 0,
            'Referidos' => 0,
        ];

        $bestCourses = $this->getContentPerformance(Course::class, $user->id, 'course');
        $bestPrompts = $this->getContentPerformance(Prompt::class, $user->id, 'prompt');

        $bestResources = collect([]);
        if (class_exists('App\Models\Resource')) {
            $bestResources = $this->getContentPerformance(\App\Models\Resource::class, $user->id, 'resource');
        }

        $contentPerformance = $bestCourses->merge($bestPrompts)->merge($bestResources)
            ->sortByDesc('revenue')
            ->take(10);

        return view('livewire.partner.analytics.index', [
            'user' => $user,
            'totalVisits' => $totalVisits,
            'globalConversion' => $globalConversion,
            'avgTicket' => $avgTicket,
            'refundRate' => $refundRate,
            'chartData' => $chartData,
            'trafficSources' => $trafficSources,
            'contentPerformance' => $contentPerformance,
        ])->extends('layouts.partner')->section('content');
    }

    private function getContentPerformance($modelClass, $userId, $typeLabel)
    {
        $products = $modelClass::where('user_id', $userId)->get();

        return $products->map(function ($product) use ($userId, $typeLabel) {
            $stats = Transaction::where('seller_id', $userId)
                ->where('item_type', $typeLabel)
                ->where('item_id', $product->id)
                ->where('status', 'completed')
                ->select(DB::raw('count(*) as sales_count'), DB::raw('sum(seller_earnings) as revenue'))
                ->first();

            return (object) [
                'id' => $product->id,
                'title' => $product->title,
                'type' => ucfirst($typeLabel),
                'views' => $product->views ?? 0,
                'sales' => $stats->sales_count ?? 0,
                'revenue' => $stats->revenue ?? 0,
                'conversion' => 0,
            ];
        });
    }
}
