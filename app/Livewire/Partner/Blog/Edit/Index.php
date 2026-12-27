<?php

namespace App\Livewire\Partner\Blog\Edit;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;

    public BlogPost $post;

    public $title;

    public $category_id;

    public $excerpt;

    public $tags;

    public $content;

    public $status;

    public $newImage;

    public $editorImage;

    public function mount(BlogPost $post)
    {
        if ($post->user_id != Auth::id()) {
            abort(403, 'No tienes permiso para editar este artículo.');
        }

        $this->post = $post;
        $this->title = $post->title;
        $this->category_id = $post->category_id;
        $this->excerpt = $post->excerpt;
        $this->tags = $post->tags;
        $this->content = $post->content;
        $this->status = $post->status;
    }

    public function updatedNewImage()
    {
        $this->validate([
            'newImage' => 'image|max:2048', // max 2MB
        ]);

        $fileUpload = app(FileUploadService::class);

        $path = $fileUpload->replace(
            $this->newImage,
            'blog/images',
            $this->post->image_path
        );

        $this->post->update(['image_path' => $path]);

        // Dispatch event for toast
        $this->dispatch('show-toast', message: 'Imagen de portada actualizada');
    }

    public function uploadEditorImage()
    {
        $this->validate([
            'editorImage' => 'required|image|max:2048',
        ]);

        $fileUpload = app(FileUploadService::class);
        $path = $fileUpload->upload($this->editorImage, 'blog/images/editor');
        $url = $fileUpload->getUrl($path);

        $this->editorImage = null;

        $this->dispatch('editor-image-uploaded', url: $url);
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:blog_categories,id',
            'excerpt' => 'nullable|string|max:500',
            'tags' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'status' => 'required|in:draft,pending,published',
        ]);

        $data = [
            'title' => $this->title,
            'category_id' => $this->category_id,
            'excerpt' => $this->excerpt,
            'tags' => $this->tags,
            'content' => $this->content,
            'status' => $this->status,
        ];

        // Regenerate slug if title changed
        if ($this->title !== $this->post->title) {
            $data['slug'] = $this->generateSlug($this->title, $this->post->id);
        }

        // Handle status change
        $user = Auth::user();
        if ($this->status === 'published') {
            if ($user->auto_publish) {
                if (empty($this->post->published_at)) {
                    $data['published_at'] = now();
                }
            } else {
                $data['status'] = 'pending';
                $this->status = 'pending';
            }
        }

        if ($this->status !== 'published' && $this->post->status === 'published') {
            $data['published_at'] = null;
        }

        $this->post->update($data);

        $this->dispatch('show-toast', message: 'Artículo guardado correctamente');
    }

    private function generateSlug(string $title, ?int $excludeId = null): string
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

        $query = BlogPost::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        while ($query->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
            $query = BlogPost::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }

        return $slug;
    }

    public function render()
    {
        return view('livewire.partner.blog.edit.index', [
            'categories' => BlogCategory::whereNull('parent_id')->with('children')->get(),
        ])->extends('layouts.partner')->section('content');
    }
}
