<?php

namespace App\Livewire\Pages;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\HomeAd;
use App\Models\Prompt;
use App\Models\Resource;
use App\Models\Service;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Inicio')]
class Home extends Component
{
    public function render()
    {
        $ads = HomeAd::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->ordered()
            ->get();
        $featuredCourses = Course::where('is_featured', true)
            ->where('status', 'published')
            ->with('user')
            ->withCount('lessons')
            ->limit(8)
            ->get();
        if ($featuredCourses->isEmpty()) {
            $featuredCourses = Course::where('status', 'published')
                ->orderBy('students_count', 'desc')
                ->with('user')
                ->withCount('lessons')
                ->limit(8)
                ->get();
        }
        $featuredResources = Resource::where('status', 'active')
            ->orderBy('views', 'desc')
            ->with(['user', 'category'])
            ->limit(4)
            ->get();
        $latestPrompts = Prompt::where('status', 'active')
            ->with(['user', 'aiModel', 'category'])
            ->latest()
            ->limit(4)
            ->get();
        $latestServices = Service::where('status', 'public')
            ->with(['user', 'category', 'packages'])
            ->latest()
            ->limit(4)
            ->get();
        $latestPosts = BlogPost::where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->with('user')
            ->limit(4)
            ->get();

        return view('livewire.pages.home', [
            'ads' => $ads,
            'featuredCourses' => $featuredCourses,
            'featuredResources' => $featuredResources,
            'latestPrompts' => $latestPrompts,
            'latestServices' => $latestServices,
            'latestPosts' => $latestPosts,
        ])->extends('layouts.app', ['title' => 'Inicio'])->section('content');
    }
}
