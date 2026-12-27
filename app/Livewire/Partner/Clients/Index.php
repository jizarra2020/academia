<?php

namespace App\Livewire\Partner\Clients;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public $showModal = false;

    public $modalMode = 'create'; // 'create' or 'edit'

    // Mockup form properties for the modal
    public $clientName = '';

    public $clientEmail = '';

    public $clientStatus = 'pending';

    public $clientNotes = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openModal($mode = 'create')
    {
        $this->modalMode = $mode;

        if ($mode === 'edit') {
            $this->clientName = 'Sofia Lopez';
            $this->clientEmail = 'sofia.l@email.com';
            $this->clientStatus = 'active';
            $this->clientNotes = '';
        } else {
            $this->clientName = '';
            $this->clientEmail = '';
            $this->clientStatus = 'pending';
            $this->clientNotes = '';
        }

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function saveClient()
    {
        // For now, this is just a mockup since the original code didn't have a backend implementation for this.
        // It simply closes the modal and triggers a success toast.

        $this->showModal = false;

        $this->dispatch('show-toast', message: 'Funcionalidad de guardado manual en construcción.');
    }

    public function render()
    {
        $user = Auth::user();

        $clientIds = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->distinct()
            ->pluck('user_id');

        $totalClients = $clientIds->count();

        $activeNow = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(30))
            ->distinct('user_id')
            ->count('user_id');

        $totalRevenue = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->sum('seller_earnings');

        $repeatBuyers = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->select('user_id', DB::raw('count(*) as count'))
            ->groupBy('user_id')
            ->having('count', '>', 1)
            ->get()
            ->count();

        $retentionRate = $totalClients > 0 ? ($repeatBuyers / $totalClients) * 100 : 0;

        $query = User::whereIn('id', $clientIds);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            });
        }

        $clients = $query->paginate(10);

        $clients->getCollection()->transform(function ($client) use ($user) {
            $clientTransactions = Transaction::where('seller_id', $user->id)
                ->where('user_id', $client->id)
                ->where('status', 'completed')
                ->get();

            $client->total_spent = $clientTransactions->sum('amount');
            $client->products_count = $clientTransactions->count();

            $lastTx = $clientTransactions->sortByDesc('created_at')->first();
            $client->last_activity = $lastTx ? $lastTx->created_at : null;

            $client->client_status = ($client->last_activity && $client->last_activity->diffInDays(now()) < 90) ? 'Activo' : 'Inactivo';

            $topItems = $clientTransactions->take(2)->map(function ($tx) {
                return ucfirst($tx->item_type);
            })->unique();

            $client->purchased_summary = $topItems;

            return $client;
        });

        $topClients = Transaction::where('seller_id', $user->id)
            ->where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->select('user_id', DB::raw('sum(seller_earnings) as month_earnings'), DB::raw('count(*) as items_count'))
            ->groupBy('user_id')
            ->orderByDesc('month_earnings')
            ->take(3)
            ->get();

        $topClients->load('user');

        return view('livewire.partner.clients.index', compact(
            'clients',
            'totalClients',
            'activeNow',
            'totalRevenue',
            'retentionRate',
            'topClients'
        ))->extends('layouts.partner')->section('content');
    }
}
