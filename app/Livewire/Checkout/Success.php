<?php

namespace App\Livewire\Checkout;

use App\Models\Transaction;
use Livewire\Component;

class Success extends Component
{
    public Transaction $transaction;

    public function mount(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

    public function render()
    {
        return view('livewire.checkout.success')
            ->extends('layouts.app', ['title' => 'Pago Exitoso'])
            ->section('content');
    }
}
