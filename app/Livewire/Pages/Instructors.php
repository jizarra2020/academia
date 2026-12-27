<?php

namespace App\Livewire\Pages;

use App\Models\Course;
use App\Models\Plan;
use App\Models\Transaction;
use App\Models\User;
use Livewire\Component;

class Instructors extends Component
{
    public bool $showCalculator = false;

    public float $coursePrice = 29;

    public int $monthlySales = 50;

    public float $selectedCommission = 0.80;

    public int $totalStudents = 0;

    public float $totalPaidToInstructors = 0;

    public function mount()
    {
        $this->totalStudents = Course::where('status', 'published')->sum('students_count') ?: 0;
        $this->totalPaidToInstructors = Transaction::where('status', 'completed')
            ->sum('seller_earnings') ?: 0;
        $avgPrice = Course::where('status', 'published')
            ->where('price', '>', 0)
            ->avg('price');
        $this->coursePrice = $avgPrice ? round($avgPrice, 2) : 29;
        $firstPlan = Plan::where('type', 'instructor')
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->first();
        if ($firstPlan) {
            $metadata = is_array($firstPlan->metadata)
                ? $firstPlan->metadata
                : json_decode($firstPlan->metadata ?? '{}', true);
            $this->selectedCommission = ($metadata['commission_percent'] ?? 70) / 100;
        }
    }

    public function openCalculator()
    {
        $this->showCalculator = true;
    }

    public function closeCalculator()
    {
        $this->showCalculator = false;
    }

    public function getCalculatedEarnings()
    {
        return $this->coursePrice * $this->monthlySales * $this->selectedCommission;
    }

    public function render()
    {
        $instructorPlans = Plan::where('type', 'instructor')
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->get();
        $instructorPlanIds = Plan::whereIn('type', ['instructor', 'vip'])
            ->where('is_active', true)
            ->pluck('id');
        $topInstructors = User::whereIn('plan_id', $instructorPlanIds)
            ->with(['currentPlan', 'partnerProfile'])
            ->withSum(['transactionsAsSeller' => function ($q) {
                $q->where('status', 'completed');
            }], 'seller_earnings')
            ->orderByDesc('transactions_as_seller_sum_seller_earnings')
            ->take(4)
            ->get();

        return view('livewire.pages.instructors', [
            'instructorPlans' => $instructorPlans,
            'topInstructors' => $topInstructors,
        ])->extends('layouts.app', ['title' => 'Conviértete en Instructor'])->section('content');
    }
}
