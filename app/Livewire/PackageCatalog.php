<?php

namespace App\Livewire;

use App\Models\CourseCategory;
use App\Models\CoursePackage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Livewire\WithPagination;

class PackageCatalog extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $selectedCategory = null;

    public string $priceFilter = 'all';

    public string $sortBy = 'latest';

    public string $viewMode = 'grid';

    public bool $filterSidebarOpen = false;

    protected array $queryString = [
        'search' => ['except' => ''],
        'selectedCategory' => ['except' => null],
        'priceFilter' => ['except' => 'all'],
        'sortBy' => ['except' => 'latest'],
    ];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedCategory(): void
    {
        $this->resetPage();
    }

    public function updatedPriceFilter(): void
    {
        $this->resetPage();
    }

    public function selectCategory(?int $categoryId): void
    {
        $this->selectedCategory = $categoryId;
    }

    public function toggleFilterSidebar(): void
    {
        $this->filterSidebarOpen = ! $this->filterSidebarOpen;
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'selectedCategory', 'priceFilter']);
        $this->resetPage();
    }

    public function getPackagesProperty(): LengthAwarePaginator
    {
        $query = CoursePackage::query()
            ->with(['user', 'category'])
            ->withCount('courses')
            ->published();

        if ($this->search !== '') {
            $query->where(function ($q): void {
                $q->where('title', 'like', '%'.$this->search.'%')
                    ->orWhere('subtitle', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%')
                    ->orWhereHas('user', function ($userQuery): void {
                        $userQuery->where('name', 'like', '%'.$this->search.'%');
                    });
            });
        }

        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        if ($this->priceFilter === 'free') {
            $query->where(function ($q): void {
                $q->where('is_free', true)
                    ->orWhere('price', 0)
                    ->orWhere('sale_price', 0);
            });
        }

        if ($this->priceFilter === 'paid') {
            $query->where('is_free', false)
                ->where(function ($q): void {
                    $q->where('price', '>', 0)->orWhere('sale_price', '>', 0);
                });
        }

        switch ($this->sortBy) {
            case 'popular':
                $query->orderBy('courses_count', 'desc')->latest();
                break;
            case 'price_low':
                $query->orderByRaw('COALESCE(sale_price, price) asc');
                break;
            case 'price_high':
                $query->orderByRaw('COALESCE(sale_price, price) desc');
                break;
            default:
                $query->latest();
        }

        return $query->paginate(12);
    }

    public function getFeaturedPackagesProperty(): Collection
    {
        return CoursePackage::query()
            ->with(['user', 'category'])
            ->withCount('courses')
            ->published()
            ->orderBy('courses_count', 'desc')
            ->latest()
            ->take(6)
            ->get();
    }

    public function getCategoriesProperty(): Collection
    {
        return CourseCategory::query()
            ->withCount(['packages' => function ($query): void {
                $query->published();
            }])
            ->orderBy('name')
            ->get();
    }

    public function getPopularCategoriesProperty(): Collection
    {
        return CourseCategory::query()
            ->withCount(['packages' => function ($query): void {
                $query->published();
            }])
            ->having('packages_count', '>', 0)
            ->orderBy('packages_count', 'desc')
            ->take(6)
            ->get();
    }

    public function render(): mixed
    {
        return view('livewire.package-catalog', [
            'packages' => $this->packages,
            'featuredPackages' => $this->featuredPackages,
            'categories' => $this->categories,
            'popularCategories' => $this->popularCategories,
        ]);
    }
}
