<?php

namespace App\Livewire\Services;

use App\Models\Comment;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;

class Show extends Component
{
    public Service $service;

    public int $selectedPackageIndex = 1;

    public string $activeTab = 'desc';

    public string $reviewContent = '';

    public int $reviewRating = 5;

    public function mount(string $slug): void
    {
        $this->service = Service::with(['user.partnerProfile', 'category', 'relatedCourse', 'packages', 'faqs', 'images'])
            ->where('slug', $slug)
            ->where('status', 'public')
            ->firstOrFail();

        $packages = $this->service->packages;
        if ($packages->count() > 0) {
            $featuredIndex = $packages->search(fn ($p) => $p->is_featured);
            $this->selectedPackageIndex = $featuredIndex !== false ? $featuredIndex : (int) floor($packages->count() / 2);
        }
    }

    public function selectPackage(int $index): void
    {
        $this->selectedPackageIndex = $index;
    }

    public function choosePlan(int $index)
    {
        $this->selectedPackageIndex = $index;

        return $this->buyNow();
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function getSelectedPackageProperty()
    {
        return $this->service->packages[$this->selectedPackageIndex] ?? $this->service->packages->first();
    }

    public function addToCart()
    {
        $package = $this->selectedPackage;

        if (! $package) {
            session()->flash('error', 'Por favor selecciona un paquete');

            return;
        }

        $cart = session('cart', []);
        $key = 'service_package_'.$package->id;

        $cart[$key] = [
            'type' => 'service_package',
            'id' => $package->id,
        ];

        session(['cart' => $cart]);

        $this->dispatch('cart-updated', count: count($cart));
        session()->flash('message', 'Servicio añadido al carrito');
    }

    public function buyNow()
    {
        $package = $this->selectedPackage;

        if (! $package) {
            session()->flash('error', 'Por favor selecciona un paquete');

            return null;
        }

        $cart = session('cart', []);
        $key = 'service_package_'.$package->id;

        $cart[$key] = [
            'type' => 'service_package',
            'id' => $package->id,
        ];

        session(['cart' => $cart]);

        $this->dispatch('cart-updated', count: count($cart));

        return redirect()->route('checkout');
    }

    public function saveReview()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $this->setTab('reviews');

        if (! $this->hasPurchasedService) {
            session()->flash('review_message', 'Solo los compradores verificados pueden dejar una reseña en este servicio.');

            return null;
        }

        if ($this->userReview) {
            session()->flash('review_message', 'Ya enviaste una reseña para este servicio.');

            return null;
        }

        $this->validate(
            $this->reviewRules(),
            [
                'reviewRating.required' => 'Debes seleccionar una calificación.',
                'reviewRating.integer' => 'La calificación seleccionada no es válida.',
                'reviewRating.between' => 'La calificación debe estar entre 1 y 5 estrellas.',
                'reviewContent.required' => 'Escribe tu comentario antes de enviarlo.',
                'reviewContent.min' => 'La reseña debe tener al menos 10 caracteres.',
                'reviewContent.max' => 'La reseña no puede superar los 2000 caracteres.',
            ]
        );

        $status = Comment::moderationStatusFor($this->reviewContent);

        $this->service->comments()->create([
            'user_id' => Auth::id(),
            'content' => trim($this->reviewContent),
            'rating' => $this->reviewRating,
            'status' => $status,
        ]);

        $this->reset('reviewContent');
        $this->reviewRating = 5;

        session()->flash(
            'review_message',
            $status === Comment::STATUS_PENDING
                ? 'Tu reseña quedó en revisión por moderación.'
                : 'Tu reseña fue publicada correctamente.'
        );

        return null;
    }

    protected function reviewRules(): array
    {
        return [
            'reviewRating' => ['required', 'integer', 'between:1,5'],
            'reviewContent' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function getApprovedReviewsProperty()
    {
        return $this->service->comments()
            ->root()
            ->approved()
            ->withReviews()
            ->with([
                'user',
                'replies' => fn ($query) => $query->approved()->with('user')->latest(),
            ])
            ->latest()
            ->get();
    }

    public function getReviewStatsProperty(): array
    {
        $reviews = $this->approvedReviews;
        $totalReviews = $reviews->count();
        $averageRating = $totalReviews > 0
            ? round((float) $reviews->avg('rating'), 1)
            : 0;

        $distribution = collect([5, 4, 3, 2, 1])->mapWithKeys(function (int $rating) use ($reviews, $totalReviews) {
            $count = $reviews->where('rating', $rating)->count();

            return [
                $rating => [
                    'count' => $count,
                    'percentage' => $totalReviews > 0 ? (int) round(($count / $totalReviews) * 100) : 0,
                ],
            ];
        })->all();

        return [
            'total' => $totalReviews,
            'average' => $averageRating,
            'distribution' => $distribution,
        ];
    }

    public function getHasPurchasedServiceProperty(): bool
    {
        if (! Auth::check()) {
            return false;
        }

        $packageIds = $this->service->packages->pluck('id');

        if ($packageIds->isEmpty()) {
            return false;
        }

        return Transaction::query()
            ->completed()
            ->where('user_id', Auth::id())
            ->where('item_type', ServicePackage::class)
            ->whereIn('item_id', $packageIds)
            ->exists();
    }

    public function getUserReviewProperty(): ?Comment
    {
        if (! Auth::check()) {
            return null;
        }

        return $this->service->comments()
            ->root()
            ->withReviews()
            ->where('user_id', Auth::id())
            ->latest()
            ->first();
    }

    public function getCanReviewProperty(): bool
    {
        return Auth::check()
            && $this->hasPurchasedService
            && $this->userReview === null;
    }

    public function render(): View
    {
        return view('livewire.services.show', [
            'packages' => $this->service->packages,
            'selectedPackage' => $this->selectedPackage,
            'approvedReviews' => $this->approvedReviews,
            'reviewStats' => $this->reviewStats,
            'hasPurchasedService' => $this->hasPurchasedService,
            'userReview' => $this->userReview,
            'canReview' => $this->canReview,
        ])->extends('layouts.app', [
            'title' => $this->service->title,
            'description' => Str::limit(strip_tags($this->service->description), 150),
            'image' => $this->service->image_url,
        ])->section('content');
    }
}
