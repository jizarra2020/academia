<?php

namespace App\Livewire\Pages;

use App\Models\AffiliateLevel;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Affiliates extends Component
{
    use WithPagination;

    public bool $showModal = false;

    public string $experience = '';

    public string $socials = '';

    public string $strategy = '';

    public $affiliateLevels = [];

    public $topAffiliates = [];

    protected $rules = [
        'experience' => 'required|string',
        'socials' => 'required|string|min:5',
        'strategy' => 'required|string|min:20',
    ];

    protected $messages = [
        'experience.required' => 'Selecciona tu nivel de experiencia.',
        'socials.required' => 'Indica dónde nos promocionarás.',
        'socials.min' => 'Por favor, sé más específico sobre tus redes.',
        'strategy.required' => 'Cuéntanos tu estrategia.',
        'strategy.min' => 'Tu estrategia debe tener al menos 20 caracteres.',
    ];

    public function mount()
    {
        $this->affiliateLevels = AffiliateLevel::orderBy('sales_requirement', 'asc')->get();
        $this->topAffiliates = User::where('affiliate_status', 'approved')
            ->whereNotNull('affiliate_level_id')
            ->whereDoesntHave('roles', function ($query) {
                $query->whereIn('name', ['super-admin', 'admin']);
            })
            ->with('affiliateLevel')
            ->orderByDesc('affiliate_level_id')
            ->orderBy('created_at', 'asc')
            ->take(3)
            ->get();
    }

    public function openModal()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['experience', 'socials', 'strategy']);
        $this->resetValidation();
    }

    public function submitApplication()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }
        $this->validate();
        $user = Auth::user();
        $user->update([
            'affiliate_status' => 'pending',
            'affiliate_request_strategy' => $this->strategy,
            'affiliate_request_socials' => $this->socials,
        ]);
        $this->closeModal();
        session()->flash('success', '¡Solicitud enviada con éxito! El administrador revisará tu perfil.');
    }

    public function getUserAffiliateStatus()
    {
        if (! Auth::check()) {
            return 'guest';
        }

        return Auth::user()->affiliate_status ?? 'none';
    }

    public function render()
    {
        $affiliatesList = User::where('affiliate_status', 'approved')
            ->whereDoesntHave('roles', function ($query) {
                $query->whereIn('name', ['super-admin', 'admin']);
            })
            ->with('affiliateLevel')
            ->orderByDesc('affiliate_level_id')
            ->orderBy('created_at', 'asc')
            ->paginate(10);

        return view('livewire.pages.affiliates', [
            'affiliatesList' => $affiliatesList,
            'userStatus' => $this->getUserAffiliateStatus(),
        ])->extends('layouts.app', ['title' => 'Genera ingresos con nosotros'])->section('content');
    }
}
