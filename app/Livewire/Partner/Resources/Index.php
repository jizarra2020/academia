<?php

namespace App\Livewire\Partner\Resources;

use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\ResourceType;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public $typeFilter = '';

    // Create Modal
    public $showCreateModal = false;

    public $newTitle = '';

    public $newTypeId = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'typeFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingTypeFilter()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->reset(['newTitle', 'newTypeId']);
        $this->showCreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->showCreateModal = false;
    }

    public function createResource()
    {
        $this->validate([
            'newTitle' => 'required|string|max:255',
            'newTypeId' => 'required|exists:resource_types,id',
        ]);

        $defaultCategory = ResourceCategory::firstOrCreate(
            ['slug' => 'general'],
            ['name' => 'General']
        );

        $resource = Resource::create([
            'user_id' => Auth::id(),
            'title' => $this->newTitle,
            'slug' => Resource::generateSlug($this->newTitle),
            'resource_category_id' => $defaultCategory->id,
            'resource_type_id' => $this->newTypeId,
            'status' => 'draft',
            'price' => 0,
        ]);

        return redirect()->route('partner.resources.edit', $resource->id);
    }

    public function render()
    {
        $query = Resource::where('user_id', Auth::id())
            ->whereNull('parent_id')
            ->with(['category', 'draft']);

        if ($this->search) {
            $query->where('title', 'like', '%'.$this->search.'%');
        }

        if ($this->typeFilter) {
            $query->whereHas('type', function ($q) {
                $q->where('slug', $this->typeFilter);
            });
        }

        $resources = $query->latest()->paginate(12);
        $types = ResourceType::where('is_active', true)->get();

        return view('livewire.partner.resources.index', [
            'resources' => $resources,
            'types' => $types,
        ])->extends('layouts.partner')
            ->section('content');
    }
}
