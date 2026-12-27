<?php

namespace App\Livewire\Blog\Details;

use App\Models\BlogPost;
use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Index extends Component
{
    public $slug;

    public $post;

    #[Validate('required|string|min:3|max:1000', message: [
        'required' => 'Escribe un comentario antes de publicarlo.',
        'min' => 'El comentario debe tener al menos 3 caracteres.',
        'max' => 'El comentario no puede superar los 1000 caracteres.',
    ])]
    public $newComment = '';

    public function mount($slug): void
    {
        $this->slug = $slug;
        $this->post = BlogPost::published()
            ->where('slug', $slug)
            ->with(['user', 'category'])
            ->firstOrFail();

        $this->post->increment('views');
    }

    public function getRelatedPostsProperty()
    {
        if (! $this->post->category_id) {
            return collect();
        }

        return BlogPost::published()
            ->where('category_id', $this->post->category_id)
            ->where('id', '!=', $this->post->id)
            ->limit(3)
            ->get();
    }

    public function getCommentsProperty()
    {
        return $this->post->comments()
            ->root()
            ->approved()
            ->withoutReviews()
            ->with([
                'user',
                'replies' => fn ($query) => $query->approved()->with('user')->latest(),
            ])
            ->latest()
            ->get();
    }

    public function saveComment()
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $this->validate();

        $status = Comment::moderationStatusFor($this->newComment);

        $this->post->comments()->create([
            'user_id' => auth()->id(),
            'content' => trim($this->newComment),
            'status' => $status,
        ]);

        $this->reset('newComment');

        session()->flash(
            'message',
            $status === Comment::STATUS_PENDING
                ? 'Tu comentario quedó en revisión por moderación.'
                : 'Comentario publicado con éxito.'
        );
    }

    public function render(): View
    {
        return view('livewire.blog.details.index')->extends('layouts.app', [
            'title' => $this->post->title,
            'description' => $this->post->excerpt,
            'keywords' => $this->post->tags,
            'image' => $this->post->image_url,
            'type' => 'article',
        ])->section('content');
    }
}
