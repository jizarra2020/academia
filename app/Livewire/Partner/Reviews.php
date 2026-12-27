<?php

namespace App\Livewire\Partner;

use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Reviews extends Component
{
    use WithPagination;

    public $search = '';

    public $ratingFilter = 'all';

    public $sortBy = 'recent';

    protected $queryString = ['search', 'ratingFilter', 'sortBy'];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedRatingFilter()
    {
        $this->resetPage();
    }

    public function filterByRating($rating)
    {
        $this->ratingFilter = $rating;
    }

    public function toggleFeatured($reviewId)
    {
        // TODO: Implement featured reviews functionality
        // This would require adding a 'featured' column to comments table
        session()->flash('message', 'Funcionalidad de destacados próximamente');
    }

    public function getReviewsProperty()
    {
        $query = Comment::with(['user', 'commentable'])
            ->whereNotNull('rating') // Only comments with ratings are reviews
            ->whereNull('parent_id') // Only parent comments
            ->whereHas('commentable', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->where('status', 'approved'); // Only show approved reviews

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('content', 'like', '%'.$this->search.'%')
                    ->orWhereHas('user', function ($userQuery) {
                        $userQuery->where('name', 'like', '%'.$this->search.'%');
                    });
            });
        }

        // Filter by rating
        if ($this->ratingFilter !== 'all') {
            if ($this->ratingFilter === 'low') {
                $query->where('rating', '<', 3);
            } else {
                $query->where('rating', $this->ratingFilter);
            }
        }

        // Sort
        if ($this->sortBy === 'recent') {
            $query->latest();
        } else {
            $query->oldest();
        }

        return $query->paginate(10);
    }

    public function getStatsProperty()
    {
        $baseQuery = Comment::whereNotNull('rating')
            ->whereNull('parent_id')
            ->whereHas('commentable', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->where('status', 'approved');

        $totalReviews = $baseQuery->count();
        $averageRating = $baseQuery->avg('rating') ?? 0;

        // Rating distribution
        $distribution = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = $baseQuery->clone()->where('rating', $i)->count();
            $distribution[$i] = [
                'count' => $count,
                'percentage' => $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0,
            ];
        }

        return [
            'total' => $totalReviews,
            'average' => $averageRating,
            'distribution' => $distribution,
        ];
    }

    public function render()
    {
        return view('livewire.partner.reviews', [
            'reviews' => $this->reviews,
            'stats' => $this->stats,
        ]);
    }
}
