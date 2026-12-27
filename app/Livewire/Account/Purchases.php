<?php

namespace App\Livewire\Account;

use App\Models\Transaction;
use Livewire\Component;
use Livewire\WithPagination;

class Purchases extends Component
{
    use WithPagination;

    public $search = '';

    public $filterType = 'all';

    public function render()
    {
        $user = auth()->user();
        $activePlan = $user->currentPlan; // Assuming relationship exists or handled via plan_id

        $transactions = Transaction::where('user_id', $user->id)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('id', 'like', '%'.$this->search.'%')
                        ->orWhere('item_type', 'like', '%'.$this->search.'%')
                        ->orWhere('amount', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filterType !== 'all', function ($query) {
                $query->where('item_type', $this->filterType);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.account.purchases', compact('transactions', 'activePlan'))
            ->layout('layouts.account');
    }
}
