<?php

namespace App\Livewire\Blog;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public $selectedCategory = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function selectCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
        $this->resetPage();
    }

    public function getFeaturedPostProperty()
    {

        return BlogPost::published()
            ->with(['user', 'category'])
            ->latest('published_at')
            ->first();
    }

    public function getMainCategoriesProperty()
    {

        return BlogCategory::mainCategories()->get();
    }

    public function getSubCategoriesProperty()
    {

        return BlogCategory::withCount('posts')
            ->having('posts_count', '>', 0)
            ->orderBy('posts_count', 'desc')
            ->limit(5)
            ->get();
    }

    public function render()
    {
        $query = BlogPost::published()
            ->with(['user', 'category']);

        if ($this->featuredPost) {
            $query->where('id', '!=', $this->featuredPost->id);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%'.$this->search.'%')
                    ->orWhere('excerpt', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->selectedCategory) {
            // Obtener la categoría seleccionada
            $category = BlogCategory::find($this->selectedCategory);

            if ($category) {
                // Si es categoría padre (no tiene parent_id), incluir también sus subcategorías
                if (is_null($category->parent_id)) {
                    $childIds = BlogCategory::where('parent_id', $category->id)->pluck('id')->toArray();
                    $categoryIds = array_merge([$category->id], $childIds);
                    $query->whereIn('category_id', $categoryIds);
                } else {
                    // Si es subcategoría, filtrar solo por esa subcategoría
                    $query->where('category_id', $this->selectedCategory);
                }
            }
        }

        $posts = $query->latest('published_at')->paginate(9);

        return view('livewire.blog.index', [
            'posts' => $posts,
        ])->extends('layouts.app', ['title' => 'Blog'])->section('content');
    }
}
