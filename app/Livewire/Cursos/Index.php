<?php

namespace App\Livewire\Cursos;

use App\Models\Course;
use App\Models\CourseCategory;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public $selectedCategory = null;

    public $priceFilter = 'all'; // all, free, paid

    public $sortBy = 'latest'; // latest, popular, price_low, price_high

    public $viewMode = 'grid'; // grid, list

    public $filterSidebarOpen = false;

    // Advanced filters
    public $ratingFilter = [];

    public $durationFilter = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCategory' => ['except' => null],
        'priceFilter' => ['except' => 'all'],
        'sortBy' => ['except' => 'latest'],
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedCategory()
    {
        $this->resetPage();
    }

    public function updatedPriceFilter()
    {
        $this->resetPage();
    }

    public function selectCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
    }

    public function toggleFilterSidebar()
    {
        $this->filterSidebarOpen = ! $this->filterSidebarOpen;
    }

    public function resetFilters()
    {
        $this->reset(['search', 'selectedCategory', 'priceFilter', 'ratingFilter', 'durationFilter']);
        $this->resetPage();
    }

    public function getCoursesProperty()
    {
        $query = Course::with(['user', 'category'])
            ->withCount('lessons')
            ->where('status', 'published');

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%')
                    ->orWhereHas('user', function ($userQuery) {
                        $userQuery->where('name', 'like', '%'.$this->search.'%');
                    });
            });
        }

        // Category filter
        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        // Price filter
        if ($this->priceFilter === 'free') {
            $query->where('price', 0);
        } elseif ($this->priceFilter === 'paid') {
            $query->where('price', '>', 0);
        }

        // Sort
        switch ($this->sortBy) {
            case 'popular':
                $query->withCount('enrollments')->orderBy('enrollments_count', 'desc');
                break;
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            default: // latest
                $query->latest();
        }

        return $query->paginate(12);
    }

    public function getFeaturedCoursesProperty()
    {
        return Course::with(['user', 'category'])
            ->withCount('lessons')
            ->where('status', 'published')
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();
    }

    public function getCategoriesProperty()
    {
        return CourseCategory::withCount(['courses' => function ($query) {
            $query->where('status', 'published');
        }])
            ->orderBy('name')
            ->get();
    }

    public function getPopularCategoriesProperty()
    {
        return CourseCategory::withCount(['courses' => function ($query) {
            $query->where('status', 'published');
        }])
            ->having('courses_count', '>', 0)
            ->orderBy('courses_count', 'desc')
            ->take(6)
            ->get();
    }

    public function render()
    {
        return view('livewire.cursos.index', [
            'courses' => $this->courses,
            'featuredCourses' => $this->featuredCourses,
            'categories' => $this->categories,
            'popularCategories' => $this->popularCategories,
        ])->layout('layouts.app');
    }
}
