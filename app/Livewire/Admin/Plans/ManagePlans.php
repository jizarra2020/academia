<?php

namespace App\Livewire\Admin\Plans;

use App\Models\Plan;
use App\Models\ResourceCategory;
use Illuminate\Support\Str;
use Livewire\Component;

class ManagePlans extends Component
{
    // State
    public $activeTab = 'subscription'; // subscription, instructor, vip

    public $plans = [];

    public $showModal = false;

    public $modalType = ''; // subscription, instructor, vip

    public $isEditing = false;

    public $editId = null;

    // Form Fields
    public $name;

    public $description;

    public $price;

    public $discount_price;

    public $billing_cycle = 'monthly'; // monthly, yearly, lifetime (default/primary)

    public $features = [];

    public $newFeature = '';

    public $metadata = []; // For plan-specific settings (limits, commissions, etc.)

    // Price Variants - allows multiple prices per billing cycle
    public $priceVariants = [];

    public $resourceCategories = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
        'priceVariants' => 'required|array|min:1',
        'priceVariants.*.cycle' => 'required|in:monthly,yearly,lifetime',
        'priceVariants.*.price' => 'required|numeric|min:0',
        'priceVariants.*.discount_price' => 'nullable|numeric|min:0',
        'features' => 'array',
        'metadata' => 'array',
    ];

    public function mount()
    {
        $this->refreshPlans();
    }

    public function refreshPlans()
    {
        $this->plans = Plan::all();
        // Only get parent categories (where parent_id is null)
        $this->resourceCategories = ResourceCategory::whereNull('parent_id')->get();
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function openModal($type)
    {
        $this->resetForm();
        $this->modalType = $type;
        $this->showModal = true;

        // Initialize with one default price variant
        $this->priceVariants = [
            ['cycle' => 'monthly', 'price' => '', 'discount_price' => ''],
        ];

        if ($type === 'subscription') {
            $this->metadata = [
                'download_limit' => 5,
                'prompt_view_limit' => 5,
                'access_vip' => false,
                'allowed_categories' => [], // Stores IDs of allowed ResourceCategory
            ];
        } elseif ($type === 'instructor') {
            $this->metadata = [
                'max_free_courses' => 3, // Changed key to be more specific as requested
                'commission_percent' => 70,
            ];
        } elseif ($type === 'vip') {
            $this->metadata = [
                'commission_course' => 70,
                'commission_service' => 80,
                'commission_prompt' => 60,
                'commission_resource' => 50,
            ];
            $this->priceVariants = [
                ['cycle' => 'monthly', 'price' => '29', 'discount_price' => ''],
            ];
        }
    }

    public function edit($id)
    {
        $plan = Plan::find($id);
        if (! $plan) {
            return;
        }

        $this->isEditing = true;
        $this->editId = $id;
        $this->modalType = $plan->type;

        $this->name = $plan->name;
        $this->description = $plan->description;
        $this->features = $plan->features ?? [];
        $this->metadata = $plan->metadata ?? [];

        // Load price variants from metadata, or create from legacy fields
        if (isset($this->metadata['pricing']) && is_array($this->metadata['pricing']) && count($this->metadata['pricing']) > 0) {
            $this->priceVariants = $this->metadata['pricing'];
        } else {
            // Migrate legacy single price to variant format
            $this->priceVariants = [
                [
                    'cycle' => $plan->billing_cycle ?? 'monthly',
                    'price' => $plan->price ?? 0,
                    'discount_price' => $plan->discount_price ?? '',
                ],
            ];
        }

        // Ensure array existence for bindings
        if ($this->modalType === 'subscription' && ! isset($this->metadata['allowed_categories'])) {
            $this->metadata['allowed_categories'] = [];
        }

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        // Filter allowed_categories to only include valid parent category IDs
        if ($this->modalType === 'subscription' && isset($this->metadata['allowed_categories'])) {
            $validParentIds = ResourceCategory::whereNull('parent_id')
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->toArray();

            $this->metadata['allowed_categories'] = array_values(
                array_filter($this->metadata['allowed_categories'], function ($id) use ($validParentIds) {
                    return in_array((string) $id, $validParentIds);
                })
            );
        }

        // Store pricing variants in metadata
        $this->metadata['pricing'] = array_values($this->priceVariants);

        // Use first price variant as primary price/cycle (for backward compatibility)
        $primaryPrice = $this->priceVariants[0] ?? ['cycle' => 'monthly', 'price' => 0, 'discount_price' => null];

        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'slug' => Str::slug($this->name),
            'type' => $this->modalType,
            'price' => $primaryPrice['price'] !== '' ? $primaryPrice['price'] : 0,
            'discount_price' => ! empty($primaryPrice['discount_price']) ? $primaryPrice['discount_price'] : null,
            'billing_cycle' => $primaryPrice['cycle'],
            'features' => $this->features,
            'metadata' => $this->metadata,
        ];

        if ($this->isEditing) {
            Plan::find($this->editId)->update($data);
        } else {
            Plan::create($data);
        }

        $this->showModal = false;
        $this->refreshPlans();
        $this->resetForm();
    }

    public function delete($id)
    {
        Plan::find($id)->delete();
        $this->refreshPlans();
    }

    public function addFeature()
    {
        $this->features[] = '';
    }

    public function removeFeature($index)
    {
        unset($this->features[$index]);
        $this->features = array_values($this->features);
    }

    public function addPriceVariant()
    {
        $this->priceVariants[] = ['cycle' => 'monthly', 'price' => '', 'discount_price' => ''];
    }

    public function removePriceVariant($index)
    {
        // Don't allow removing the last variant
        if (count($this->priceVariants) > 1) {
            unset($this->priceVariants[$index]);
            $this->priceVariants = array_values($this->priceVariants);
        }
    }

    public function resetForm()
    {
        $this->name = '';
        $this->description = '';
        $this->price = '';
        $this->discount_price = '';
        $this->billing_cycle = 'monthly';
        $this->features = [];
        $this->metadata = [];
        $this->priceVariants = [];
        $this->editId = null;
        $this->isEditing = false;
        $this->newFeature = '';
    }

    public function render()
    {
        $filteredPlans = $this->plans->where('type', $this->activeTab);

        return view('admin.plans.index', [
            'filteredPlans' => $filteredPlans,
        ])->extends('layouts.admin')->section('content');
    }
}
