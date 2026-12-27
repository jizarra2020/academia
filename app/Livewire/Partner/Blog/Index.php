<?php

namespace App\Livewire\Partner\Blog;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $search = '';

    public $categoryId = '';

    public $newTitle = '';

    public $newCategoryId = '';

    public $newImage;

    public $showModal = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoryId()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->reset(['newTitle', 'newCategoryId', 'newImage']);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function createPost(FileUploadService $fileUpload)
    {
        $this->validate([
            'newTitle' => 'required|string|max:255',
            'newCategoryId' => 'required|exists:blog_categories,id',
            'newImage' => 'nullable|image|max:2048',
        ]);

        $post = BlogPost::create([
            'user_id' => Auth::id(),
            'category_id' => $this->newCategoryId,
            'title' => $this->newTitle,
            'slug' => $this->generateSlug($this->newTitle),
            'excerpt' => '',
            'content' => '<p>Contenido pendiente...</p>',
            'status' => 'draft',
            'views' => 0,
        ]);

        if ($this->newImage) {
            $path = $fileUpload->replace(
                $this->newImage,
                'blog/images',
                $post->image_path
            );
            $post->update(['image_path' => $path]);
        }

        $this->showModal = false;

        return redirect()->route('partner.blog.edit', $post->id);
    }

    public function deletePost($id, FileUploadService $fileUpload)
    {
        $post = BlogPost::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($post->image_path) {
            $fileUpload->delete($post->image_path);
        }

        $post->delete();
    }

    private function generateSlug(string $title): string
    {
        $transliteration = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
            'ñ' => 'n', 'Ñ' => 'n', 'ü' => 'u', 'Ü' => 'u',
        ];

        $transliterated = strtr($title, $transliteration);
        $baseSlug = Str::slug($transliterated);

        $slug = $baseSlug;
        $counter = 1;

        while (BlogPost::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    public function render()
    {
        $query = BlogPost::where('user_id', Auth::id())
            ->with('category')
            ->latest();

        if ($this->search) {
            $query->where('title', 'like', '%'.$this->search.'%');
        }

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        return view('livewire.partner.blog.index', [
            'posts' => $query->paginate(12),
            'categories' => BlogCategory::whereNull('parent_id')->with('children')->get(),
        ])->extends('layouts.partner')->section('content');
    }
}
