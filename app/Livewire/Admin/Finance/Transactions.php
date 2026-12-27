<?php

namespace App\Livewire\Admin\Finance;

use App\Models\Course;
use App\Models\CoursePackage;
use App\Models\Plan;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\PaymentSuccess;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class Transactions extends Component
{
    use WithPagination;

    public $search = '';

    public $statusFilter = '';

    public $typeFilter = '';

    public $dateFilter = '';

    public $showReceiptModal = false;

    public $receiptUrl = '';

    public $showDetailsModal = false;

    public $transactionDetails = null;

    protected $queryString = ['search', 'statusFilter', 'typeFilter', 'dateFilter'];

    public function viewReceipt($transactionId)
    {
        $transaction = Transaction::find($transactionId);
        if ($transaction && $transaction->receipt_path) {
            $this->receiptUrl = $this->getAssetUrl($transaction->receipt_path);
            $this->showReceiptModal = true;
        }
    }

    protected function getAssetUrl($path)
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        if (class_exists(Setting::class)) {
            $bunnyActive = Setting::get('bunny_active');
            if ($bunnyActive) {
                $pullZone = rtrim(Setting::get('bunny_pull_zone'), '/');
                if (empty($pullZone)) {
                    return Storage::disk('bunny')->url($path);
                }

                return $pullZone.'/'.ltrim($path, '/');
            }
        }

        return asset('storage/'.$path);
    }

    public function closeReceiptModal()
    {
        $this->showReceiptModal = false;
        $this->receiptUrl = '';
    }

    public function viewDetails($transactionId)
    {
        $this->transactionDetails = Transaction::with(['user', 'seller', 'item'])->find($transactionId);
        if ($this->transactionDetails) {
            $this->showDetailsModal = true;
        }
    }

    public function closeDetailsModal()
    {
        $this->showDetailsModal = false;
        $this->transactionDetails = null;
    }

    public function approve($transactionId)
    {
        $transaction = Transaction::find($transactionId);
        if (! $transaction || $transaction->status !== 'pending') {
            return;
        }

        try {
            $transaction->status = 'completed';
            $transaction->save();

            // Grant access to the purchased item
            $this->grantAccess($transaction->type, $transaction->item_id, $transaction->user_id, $transaction->metadata['plan_index'] ?? null);

            // Send payment success notification
            if ($transaction->user) {
                $transaction->user->notify(new PaymentSuccess($transaction));
            }

            $this->dispatch('swal', [
                'title' => 'Transacción Aprobada',
                'text' => 'El pago ha sido aprobado, el acceso otorgado y se ha enviado la confirmación por correo.',
                'icon' => 'success',
            ]);
        } catch (\Exception $e) {
            Log::error('Error approving manual transaction: '.$e->getMessage());
            $this->dispatch('swal', [
                'title' => 'Error',
                'text' => 'Ocurrió un error al aprobar la transacción.',
                'icon' => 'error',
            ]);
        }
    }

    public function reject($transactionId)
    {
        $transaction = Transaction::find($transactionId);
        if (! $transaction || $transaction->status !== 'pending') {
            return;
        }

        $transaction->status = 'failed';
        $transaction->save();

        $this->dispatch('swal', [
            'title' => 'Transacción Rechazada',
            'text' => 'El pago manual ha sido marcado como fallido.',
            'icon' => 'warning',
        ]);
    }

    protected function grantAccess($itemType, $itemId, $userId, $planIndex = null)
    {
        // This is extracted from PaymentController
        switch ($itemType) {
            case 'course':
                $course = Course::find($itemId);
                if ($course) {
                    $pivotData = [
                        'enrolled_at' => now(),
                        'access_origin' => 'purchase',
                        'granted_by' => auth()->id(), // Admin granted
                        'manual_granted_at' => now(),
                    ];
                    if ($planIndex !== null) {
                        $pivotData['purchased_plan_index'] = $planIndex;
                    }
                    $isNewEnrollment = ! $course->enrolledStudents()->where('user_id', $userId)->exists();
                    $course->enrolledStudents()->syncWithoutDetaching([
                        $userId => $pivotData,
                    ]);
                    if ($isNewEnrollment) {
                        $course->increment('students_count');
                    }
                }
                break;
            case 'course_package':
                $package = CoursePackage::with('courses')->find($itemId);
                if ($package) {
                    foreach ($package->courses as $course) {
                        $isNewEnrollment = ! $course->enrolledStudents()->where('user_id', $userId)->exists();
                        $course->enrolledStudents()->syncWithoutDetaching([
                            $userId => [
                                'enrolled_at' => now(),
                                'purchased_plan_index' => null,
                                'access_origin' => 'package',
                                'granted_by' => auth()->id(),
                                'manual_granted_at' => now(),
                            ],
                        ]);
                        if ($isNewEnrollment) {
                            $course->increment('students_count');
                        }
                    }
                }
                break;
            case 'plan':
                $plan = Plan::find($itemId);
                if ($plan) {
                    // Attach plan to user
                    $user = User::find($userId);
                    if ($user) {
                        $user->plans()->syncWithoutDetaching([$plan->id => ['expires_at' => now()->addMonth()]]); // Basic assumption, we would need the billing cycle logic here. For simplicity, just adding the plan.
                        $user->plan_id = $plan->id;
                        $user->save();
                    }
                }
                break;
                // Other types: service, service_package, etc... Handle accordingly or leave empty if no pivot logic is needed.
        }
    }

    public function render()
    {
        $query = Transaction::with(['user'])->latest();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('id', 'like', "%{$this->search}%")
                    ->orWhere('payment_reference', 'like', "%{$this->search}%")
                    ->orWhereHas('user', function ($uq) {
                        $uq->where('name', 'like', "%{$this->search}%")
                            ->orWhere('email', 'like', "%{$this->search}%");
                    });
            });
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->typeFilter) {
            $query->where('type', $this->typeFilter);
        }

        if ($this->dateFilter) {
            $query->whereDate('created_at', $this->dateFilter);
        }

        $transactions = $query->paginate(15);
        $totalSales = Transaction::where('status', 'completed')->count();
        $totalIncome = Transaction::where('status', 'completed')->sum('amount');
        $refunds = Transaction::where('status', 'refunded')->sum('amount');
        $pendingPayouts = Transaction::where('status', 'pending')->where('type', 'payout')->sum('amount');

        return view('livewire.admin.finance.transactions', compact('transactions', 'totalSales', 'totalIncome', 'refunds', 'pendingPayouts'))
            ->extends('layouts.admin')
            ->section('content');
    }
}
