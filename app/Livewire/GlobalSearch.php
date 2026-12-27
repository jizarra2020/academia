<?php

namespace App\Livewire;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\Prompt;
use App\Models\Resource;
use App\Models\Service;
use Livewire\Attributes\Url;
use Livewire\Component;

class GlobalSearch extends Component
{
    #[Url]
    public string $query = '';

    public bool $showResults = false;

    public array $results = [
        'courses' => [],
        'prompts' => [],
        'resources' => [],
        'services' => [],
        'blogs' => [],
    ];

    public function updatedQuery(): void
    {
        if (strlen($this->query) >= 2) {
            $this->search();
            $this->showResults = true;
        } else {
            $this->results = [
                'courses' => [],
                'prompts' => [],
                'resources' => [],
                'services' => [],
                'blogs' => [],
            ];
            $this->showResults = false;
        }
    }

    public function search(): void
    {
        $term = '%'.$this->query.'%';

        // Cursos
        $this->results['courses'] = Course::where('status', 'published')
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term);
            })
            ->limit(3)
            ->get(['id', 'title', 'slug', 'thumbnail'])
            ->toArray();

        // Prompts (uses 'active' status)
        $this->results['prompts'] = Prompt::where('status', 'active')
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term);
            })
            ->limit(3)
            ->get(['id', 'title', 'slug', 'image_path'])
            ->toArray();

        // Recursos (uses 'active' status)
        $this->results['resources'] = Resource::where('status', 'active')
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term);
            })
            ->limit(3)
            ->get(['id', 'title', 'slug', 'image_path'])
            ->toArray();

        // Servicios (uses 'public' status)
        $this->results['services'] = Service::where('status', 'public')
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term);
            })
            ->limit(3)
            ->get(['id', 'title', 'slug', 'image_path'])
            ->toArray();

        // Blog
        $this->results['blogs'] = BlogPost::where('status', 'published')
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('content', 'like', $term);
            })
            ->limit(3)
            ->get(['id', 'title', 'slug', 'image_path'])
            ->toArray();
    }

    public function goToResults(): void
    {
        if (! empty($this->query)) {
            $this->redirect(route('search', ['q' => $this->query]));
        }
    }

    public function hideResults(): void
    {
        $this->showResults = false;
    }

    public function hasResults(): bool
    {
        return ! empty($this->results['courses']) ||
               ! empty($this->results['prompts']) ||
               ! empty($this->results['resources']) ||
               ! empty($this->results['services']) ||
               ! empty($this->results['blogs']);
    }

    public function render()
    {
        return view('livewire.global-search');
    }
}
