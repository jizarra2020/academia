<?php

namespace App\Livewire\Partner\Courses;

use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public $statusFilter = '';

    public $showModal = false;

    public $newTitle = '';

    public $newCategoryId = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => '', 'as' => 'status'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function setStatusFilter($status)
    {
        $this->statusFilter = $status;
        $this->resetPage();
    }

    public function openModal()
    {
        $this->newTitle = '';
        $this->newCategoryId = '';
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function createCourse()
    {
        $this->validate([
            'newTitle' => 'required|string|max:255',
            'newCategoryId' => 'required|exists:course_categories,id',
        ]);

        $course = Course::create([
            'user_id' => Auth::id(),
            'category_id' => $this->newCategoryId,
            'title' => $this->newTitle,
            'status' => 'draft',
            'price' => 0,
        ]);

        $this->showModal = false;

        session()->flash('success', '¡Curso creado! Ahora puedes agregar el contenido.');

        return redirect()->route('partner.courses.edit', $course->slug);
    }

    public function render()
    {
        $user = Auth::user();

        $query = Course::byUser($user->id)->with('category')->latest();

        if ($this->search) {
            $query->where('title', 'like', "%{$this->search}%");
        }

        if ($this->statusFilter && in_array($this->statusFilter, ['published', 'pending', 'draft', 'rejected', 'closed'])) {
            $query->byStatus($this->statusFilter);
        }

        $courses = $query->paginate(12);

        $counts = [
            'all' => Course::byUser($user->id)->count(),
            'published' => Course::byUser($user->id)->byStatus('published')->count(),
            'draft' => Course::byUser($user->id)->byStatus('draft')->count(),
            'pending' => Course::byUser($user->id)->byStatus('pending')->count(),
            'rejected' => Course::byUser($user->id)->byStatus('rejected')->count(),
            'closed' => Course::byUser($user->id)->byStatus('closed')->count(),
        ];

        $categories = CourseCategory::whereNull('parent_id')->with('children')->get();

        return view('livewire.partner.courses.index', compact('courses', 'counts', 'categories'))
            ->extends('layouts.partner')
            ->section('content');
    }
}
