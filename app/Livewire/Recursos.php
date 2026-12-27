<?php

namespace App\Livewire;

use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\ResourceType;
use App\Models\ResourceUsage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Recursos extends Component
{
    use WithPagination;

    public $search = '';

    public $selectedTypes = [];

    public $selectedCategories = [];

    public $selectedUsages = [];

    public $sortBy = 'latest'; // latest, downloads, alphabetical

    public $viewMode = 'grid'; // grid, list

    public $tipos = '';

    public $categoria = '';

    public $uso = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'tipos' => ['except' => ''],
        'categoria' => ['except' => ''],
        'uso' => ['except' => ''],
        'sortBy' => ['except' => 'latest'],

    ];

    public function mount()
    {
        if ($this->tipos) {
            $this->selectedTypes = ResourceType::whereIn('slug', explode(',', $this->tipos))->pluck('id')->toArray();
        }
        if ($this->categoria) {
            $this->selectedCategories = ResourceCategory::whereIn('slug', explode(',', $this->categoria))->pluck('id')->toArray();
        }
        if ($this->uso) {
            $slugs = explode(',', $this->uso);
            $this->selectedUsages = ResourceUsage::all()->filter(function ($usage) use ($slugs) {
                return in_array(Str::slug($usage->name), $slugs);
            })->pluck('id')->toArray();
        }
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSortBy()
    {
        $this->resetPage();
    }

    public function toggleType($typeId)
    {
        if (in_array($typeId, $this->selectedTypes)) {
            $this->selectedTypes = array_diff($this->selectedTypes, [$typeId]);
        } else {
            $this->selectedTypes[] = $typeId;
        }
        $this->tipos = ResourceType::whereIn('id', $this->selectedTypes)->pluck('slug')->implode(',');
        $this->resetPage();
    }

    public function toggleCategory($categoryId)
    {
        if (in_array($categoryId, $this->selectedCategories)) {
            $this->selectedCategories = array_diff($this->selectedCategories, [$categoryId]);
        } else {
            $this->selectedCategories[] = $categoryId;
        }
        $this->categoria = ResourceCategory::whereIn('id', $this->selectedCategories)->pluck('slug')->implode(',');
        $this->resetPage();
    }

    public function toggleUsage($usageId)
    {
        if (in_array($usageId, $this->selectedUsages)) {
            $this->selectedUsages = array_diff($this->selectedUsages, [$usageId]);
        } else {
            $this->selectedUsages[] = $usageId;
        }

        $usages = ResourceUsage::whereIn('id', $this->selectedUsages)->get();
        $this->uso = $usages->map(function ($u) {
            return Str::slug($u->name);
        })->implode(',');

        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'selectedTypes', 'selectedCategories', 'selectedUsages', 'sortBy', 'tipos', 'categoria', 'uso']);
        $this->resetPage();
    }

    public function getResourcesProperty()
    {
        $query = Resource::with(['type', 'category', 'usage', 'license', 'specValues.spec'])
            ->where('status', 'active')
            ->whereHas('type', function ($q) {
                $q->where('is_active', true);
            })
            ->whereHas('category', function ($q) {
                $q->where('is_active', true);
            });

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%')
                    ->orWhere('tags', 'like', '%'.$this->search.'%');
            });
        }

        // Type filter
        if (! empty($this->selectedTypes)) {
            $query->whereIn('resource_type_id', $this->selectedTypes);
        }

        // Category filter (including children)
        if (! empty($this->selectedCategories)) {
            $categoryIds = $this->selectedCategories;

            // Include child categories
            $childIds = ResourceCategory::whereIn('parent_id', $this->selectedCategories)->pluck('id')->toArray();
            $categoryIds = array_merge($categoryIds, $childIds);

            $query->whereIn('resource_category_id', $categoryIds);
        }

        // Usage filter
        if (! empty($this->selectedUsages)) {
            $query->whereIn('resource_usage_id', $this->selectedUsages);
        }

        // Sort
        switch ($this->sortBy) {
            case 'downloads':
                $query->orderBy('download_count', 'desc');
                break;
            case 'alphabetical':
                $query->orderBy('title', 'asc');
                break;
            default: // latest
                $query->latest();
        }

        return $query->paginate(12);
    }

    public function getTypesProperty()
    {
        return ResourceType::where('is_active', true)
            ->withCount(['resources' => function ($query) {
                $query->where('status', 'active');
            }])->get();
    }

    public function getCategoriesProperty()
    {
        return ResourceCategory::where('is_active', true)
            ->whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->where('is_active', true)
                    ->withCount(['resources' => function ($q) {
                        $q->where('status', 'active');
                    }]);
            }])
            ->withCount(['resources' => function ($query) {
                $query->where('status', 'active');
            }])
            ->get();
    }

    public function getUsagesProperty()
    {
        return ResourceUsage::withCount(['resources' => function ($query) {
            $query->where('status', 'active');
        }])->get();
    }

    public function render()
    {
        return view('livewire.recursos', [
            'resources' => $this->resources,
            'types' => $this->types,
            'categories' => $this->categories,
            'usages' => $this->usages,
        ]);
    }
}
