<?php

namespace App\Livewire\Prompts;

use App\Models\AiModel;
use App\Models\Prompt;
use App\Models\PromptCategory;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public $selectedModels = [];

    public $selectedCategories = [];

    public $activeTab = 'all';

    public $sort = 'popular';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedModels' => ['except' => []],
        'selectedCategories' => ['except' => []],
        'sort' => ['except' => 'popular'],
        'activeTab' => ['except' => 'all'],
    ];

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    /**
     * Get unique output types from all AI models
     */
    public function getOutputTypes()
    {
        $models = AiModel::pluck('type');
        $types = [];

        foreach ($models as $modelTypes) {
            // Handle comma-separated types
            $typeArray = is_array($modelTypes)
                ? $modelTypes
                : explode(',', $modelTypes);

            foreach ($typeArray as $type) {
                $type = trim(strtolower($type));
                if (! empty($type) && ! in_array($type, $types)) {
                    $types[] = $type;
                }
            }
        }

        return $types;
    }

    /**
     * Get display name and icon for output type
     */
    public function getTypeInfo($type)
    {
        $typeInfo = [
            'text' => ['name' => 'Texto', 'icon' => 'document-text-outline'],
            'image' => ['name' => 'Imágenes', 'icon' => 'image-outline'],
            'video' => ['name' => 'Videos', 'icon' => 'videocam-outline'],
            'audio' => ['name' => 'Audio', 'icon' => 'musical-notes-outline'],
            'code' => ['name' => 'Código', 'icon' => 'code-slash-outline'],
            '3d' => ['name' => '3D', 'icon' => 'cube-outline'],
        ];

        return $typeInfo[$type] ?? ['name' => ucfirst($type), 'icon' => 'sparkles-outline'];
    }

    public function render()
    {
        $query = Prompt::where('status', 'active');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%')
                    ->orWhere('prompt_text', 'like', '%'.$this->search.'%');
            });
        }

        if (! empty($this->selectedModels)) {
            $query->whereIn('ai_model_id', $this->selectedModels);
        }

        if (! empty($this->selectedCategories)) {
            $query->whereIn('category_id', $this->selectedCategories);
        }

        // Filter by output type (dynamic)
        if ($this->activeTab !== 'all') {
            $query->whereHas('aiModel', function ($q) {
                // Match the type anywhere in the comma-separated string
                $q->where('type', 'like', '%'.$this->activeTab.'%');
            });
        }

        switch ($this->sort) {
            case 'recent':
                $query->latest();
                break;
            case 'rated':
                $query->orderBy('usage_count', 'desc');
                break;
            case 'popular':
            default:
                $query->orderBy('usage_count', 'desc');
                break;
        }

        $prompts = $query->with(['category', 'aiModel'])->paginate(12);

        $aiModels = AiModel::all();
        $categories = PromptCategory::all();
        $outputTypes = $this->getOutputTypes();

        return view('livewire.prompts.index', [
            'prompts' => $prompts,
            'aiModels' => $aiModels,
            'categories' => $categories,
            'outputTypes' => $outputTypes,
        ])->extends('layouts.app')->section('content');
    }

    public function paginationView()
    {
        return 'pagination.prompts';
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'selectedModels', 'selectedCategories', 'sort', 'activeTab'])) {
            $this->resetPage();
        }
    }
}
