<?php

namespace App\Livewire\Recursos\Detalles;

use App\Models\Resource;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;

class Index extends Component
{
    public $slug;

    public Resource $resource;

    // Access status
    public $hasPurchased = false;

    public $hasAccessViaPlan = false;

    public function mount($slug)
    {
        $this->slug = $slug;
        $this->loadResource();
        $this->checkAccessStatus();
    }

    public function loadResource()
    {
        $this->resource = Resource::where('slug', $this->slug)
            ->where('status', 'active')
            ->with([
                'type',
                'category',
                'user',
                'usage',
                'license',
                'files',
                'specValues.spec',
                'passwords',
                'videos',
                'changelogs' => function ($query) {
                    $query->orderBy('published_at', 'desc')->orderBy('created_at', 'desc');
                },
            ])
            ->firstOrFail();

        // Increment views without updating timestamps
        Resource::withoutTimestamps(fn () => $this->resource->increment('views'));
    }

    public function checkAccessStatus()
    {
        if (! Auth::check()) {
            $this->hasPurchased = false;
            $this->hasAccessViaPlan = false;

            return;
        }

        $user = Auth::user();

        // Check if user has purchased this resource (individual purchase)
        $this->hasPurchased = Transaction::where('user_id', $user->id)
            ->where('item_type', Resource::class)
            ->where('item_id', $this->resource->id)
            ->where('status', 'completed')
            ->exists();

        // Check if user has access via their plan
        $accessCheck = $user->canDownloadResource($this->resource);
        $this->hasAccessViaPlan = $accessCheck['allowed'] ?? false;
    }

    public function getLinkButtonsProperty()
    {
        return $this->resource->specValues->filter(function ($value) {
            return $value->spec && $value->spec->is_link_button;
        });
    }

    public function getSimilarResourcesProperty()
    {
        return Resource::where('status', 'active')
            ->where('id', '!=', $this->resource->id)
            ->where(function ($q) {
                $q->where('resource_category_id', $this->resource->resource_category_id)
                    ->orWhere('resource_type_id', $this->resource->resource_type_id);
            })
            ->inRandomOrder()
            ->take(3)
            ->get();
    }

    public function addToCart()
    {
        $cart = session('cart', []);
        $key = 'resource_'.$this->resource->id;

        $cart[$key] = [
            'type' => 'resource',
            'id' => $this->resource->id,
        ];

        session(['cart' => $cart]);

        $this->dispatch('cart-updated', count: count($cart));
        session()->flash('message', 'Recurso añadido al carrito');
    }

    public function render()
    {
        return view('livewire.recursos.detalles.index', [
            'linkButtons' => $this->linkButtons,
            'similarResources' => $this->similarResources,
        ])->extends('layouts.app', [
            'title' => $this->resource->title,
            'description' => $this->resource->short_description ?? Str::limit(strip_tags($this->resource->description), 150),
            'image' => $this->resource->image_url,
            'keywords' => $this->resource->tags,
        ])->section('content');
    }
}
