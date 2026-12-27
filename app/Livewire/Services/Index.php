<?php

namespace App\Livewire\Services;

use App\Models\Service;
use App\Models\ServiceCategory;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public $selectedCategories = [];

    public $priceRange = null;

    public $sort = 'relevance';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCategories' => ['except' => []],
        'priceRange' => ['except' => null],
        'sort' => ['except' => 'relevance'],
    ];

    public function clearFilters()
    {
        $this->search = '';
        $this->selectedCategories = [];
        $this->priceRange = null;
        $this->sort = 'relevance';
        $this->resetPage();
    }

    public function removeCategory($categoryId)
    {
        $this->selectedCategories = array_values(array_diff($this->selectedCategories, [$categoryId]));
        $this->resetPage();
    }

    public function clearPriceFilter()
    {
        $this->priceRange = null;
        $this->resetPage();
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'selectedCategories', 'priceRange', 'sort'])) {
            $this->resetPage();
        }
    }

    /**
     * Obtener categorías padre (sin parent_id) con sus subcategorías
     */
    public function getParentCategoriesProperty()
    {
        return ServiceCategory::whereNull('parent_id')
            ->with(['children' => function ($q) {
                $q->withCount(['services' => function ($sq) {
                    $sq->where('status', 'public');
                }]);
            }])
            ->withCount(['services' => function ($q) {
                $q->where('status', 'public');
            }])
            ->get();
    }

    /**
     * Obtener subcategorías (con parent_id)
     */
    public function getSubCategoriesProperty()
    {
        return ServiceCategory::whereNotNull('parent_id')
            ->withCount(['services' => function ($q) {
                $q->where('status', 'public');
            }])
            ->get();
    }

    public function render()
    {
        $query = Service::where('status', 'public');

        // Filtro de búsqueda
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }

        // Filtro de categorías (incluyendo subcategorías cuando se selecciona padre)
        if (! empty($this->selectedCategories)) {
            $allCategoryIds = [];

            foreach ($this->selectedCategories as $categoryId) {
                $category = ServiceCategory::find($categoryId);

                if ($category) {
                    // Agregar la categoría seleccionada
                    $allCategoryIds[] = $category->id;

                    // Si es categoría padre, agregar también sus subcategorías
                    if (is_null($category->parent_id)) {
                        $childIds = ServiceCategory::where('parent_id', $category->id)->pluck('id')->toArray();
                        $allCategoryIds = array_merge($allCategoryIds, $childIds);
                    }
                }
            }

            // Eliminar duplicados y filtrar
            $allCategoryIds = array_unique($allCategoryIds);
            $query->whereIn('category_id', $allCategoryIds);
        }

        // Filtro de precio
        if ($this->priceRange) {
            $query->whereHas('packages', function ($q) {
                switch ($this->priceRange) {
                    case 'under10':
                        $q->where('price', '<', 10);
                        break;
                    case '10to50':
                        $q->whereBetween('price', [10, 50]);
                        break;
                    case 'over50':
                        $q->where('price', '>', 50);
                        break;
                }
            });
        }

        // Ordenamiento
        switch ($this->sort) {
            case 'price_low':
                $query->withMin('packages', 'price')->orderBy('packages_min_price', 'asc');
                break;
            case 'price_high':
                $query->withMin('packages', 'price')->orderBy('packages_min_price', 'desc');
                break;
            case 'newest':
                $query->latest();
                break;
            case 'relevance':
            default:
                $query->latest();
                break;
        }

        $services = $query->with(['user', 'category', 'packages'])->paginate(12);

        // Obtener todas las categorías para los tags de filtros activos
        $categories = ServiceCategory::withCount(['services' => function ($q) {
            $q->where('status', 'public');
        }])->get();

        // Contar total de servicios
        $totalServices = Service::where('status', 'public')->count();

        return view('livewire.services.index', [
            'services' => $services,
            'categories' => $categories,
            'totalServices' => $totalServices,
        ])->extends('layouts.app')->section('content');
    }

    public function paginationView()
    {
        return 'pagination.services';
    }
}
