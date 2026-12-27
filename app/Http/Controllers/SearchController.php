<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\Prompt;
use App\Models\Resource;
use App\Models\Service;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return view('search.index', [
                'query' => $query,
                'courses' => collect(),
                'prompts' => collect(),
                'resources' => collect(),
                'services' => collect(),
                'blogs' => collect(),
            ]);
        }

        $term = '%'.$query.'%';

        $courses = Course::where('status', 'published')
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term);
            })
            ->limit(12)
            ->get();

        $prompts = Prompt::where('status', 'active')
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term);
            })
            ->limit(12)
            ->get();

        $resources = Resource::where('status', 'active')
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term);
            })
            ->limit(12)
            ->get();

        $services = Service::where('status', 'public')
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term);
            })
            ->limit(12)
            ->get();

        $blogs = BlogPost::where('status', 'published')
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('content', 'like', $term);
            })
            ->limit(12)
            ->get();

        return view('search.index', compact('query', 'courses', 'prompts', 'resources', 'services', 'blogs'));
    }
}
