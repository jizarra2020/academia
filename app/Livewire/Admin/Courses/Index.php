<?php

namespace App\Livewire\Admin\Courses;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Setting;
use App\Services\ImageOptimizationService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{
    use WithFileUploads, WithPagination;

    public $activeTab = 'courses';

    // Filters for courses
    public $search = '';

    public $filterCategory = '';

    public $filterStatus = '';

    // Modals & form properties
    public $showCategoryModal = false;

    public $isEditMode = false;

    public $categoryId = null;

    public $categoryName = '';

    public $categoryParentId = '';

    public $categoryImage = null; // for upload

    // Messages
    public $successMessage = null;

    public $errorMessage = null;

    protected $queryString = [
        'activeTab' => ['except' => 'courses'],
        'search' => ['except' => ''],
        'filterCategory' => ['except' => ''],
        'filterStatus' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterCategory()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    // --- Courses Management ---

    public function updateCourseStatus($courseId, $status)
    {
        if (! in_array($status, ['published', 'pending', 'draft', 'rejected', 'closed'])) {
            return;
        }

        $course = Course::findOrFail($courseId);
        $course->status = $status;
        $course->save();

        $this->successMessage = 'Estado del curso actualizado a '.$status;
    }

    public function toggleFeatured($courseId)
    {
        $course = Course::findOrFail($courseId);
        $course->is_featured = ! $course->is_featured;
        $course->save();

        $this->successMessage = $course->is_featured ? 'Curso marcado como destacado.' : 'Curso removido de destacados.';
    }

    public function deleteCourse($courseId)
    {
        if (! auth()->user()->hasRole('super-admin')) {
            return;
        }

        $course = Course::findOrFail($courseId);
        $course->delete();

        $this->successMessage = 'Curso eliminado correctamente.';
    }

    // --- Categories Management ---

    public function openCategoryModal()
    {
        $this->resetValidation();
        $this->isEditMode = false;
        $this->categoryId = null;
        $this->categoryName = '';
        $this->categoryParentId = '';
        $this->categoryImage = null;
        $this->showCategoryModal = true;
    }

    public function editCategory($categoryId)
    {
        $this->resetValidation();
        $category = CourseCategory::findOrFail($categoryId);
        $this->isEditMode = true;
        $this->categoryId = $category->id;
        $this->categoryName = $category->name;
        $this->categoryParentId = $category->parent_id;
        $this->categoryImage = null;
        $this->showCategoryModal = true;
    }

    public function saveCategory()
    {
        $allowedTypes = Setting::get('allowed_image_types', 'jpg,jpeg,png,webp,svg,gif,avif');
        $maxSize = Setting::get('max_image_size', 10240); // Size in KB

        $this->validate([
            'categoryName' => 'required|string|max:255',
            'categoryParentId' => 'nullable|exists:course_categories,id',
            'categoryImage' => 'nullable|image|mimes:'.$allowedTypes.'|max:'.$maxSize,
        ]);

        $slug = Str::slug($this->categoryName);
        $bunnyActive = (bool) Setting::get('bunny_active', false);

        if ($this->isEditMode) {
            $category = CourseCategory::findOrFail($this->categoryId);
        } else {
            $category = new CourseCategory;
        }

        $imagePath = $category->image_path;

        if ($this->categoryImage) {
            // Remove old image if editing and exists
            if ($this->isEditMode && $category->image_path) {
                try {
                    if (Storage::disk('bunny')->exists($category->image_path)) {
                        Storage::disk('bunny')->delete($category->image_path);
                    }
                } catch (\Exception $e) {
                    // Ignore
                }

                try {
                    if (Storage::disk('public')->exists($category->image_path)) {
                        Storage::disk('public')->delete($category->image_path);
                    }
                } catch (\Exception $e) {
                    // Ignore
                }
            }

            $file = $this->categoryImage;
            $imageService = new ImageOptimizationService;
            $extension = $file->extension();

            if ($imageService->isEnabled()) {
                // $file in Livewire is a TemporaryUploadedFile, it behaves like UploadedFile
                $result = $imageService->optimize($file, $imageService->getQuality());
                $extension = $result['extension'];

                if ($result['converted'] && is_string($result['file'])) {
                    $contents = file_get_contents($result['file']);
                    @unlink($result['file']);
                } else {
                    $contents = file_get_contents($file->getPathname());
                }
            } else {
                $contents = file_get_contents($file->getPathname());
            }

            $filename = time().'_category_'.Str::slug($this->categoryName).'.'.$extension;

            if ($bunnyActive) {
                try {
                    $basePath = trim(Setting::get('bunny_base_path', '/uploads/'), '/');
                    $imagePath = $basePath.'/categories/'.$filename;
                    Storage::disk('bunny')->put($imagePath, $contents);
                } catch (\Exception $e) {
                    $imagePath = 'categories/'.$filename;
                    try {
                        Storage::disk('public')->put($imagePath, $contents);
                    } catch (\Exception $ex) {
                        // Ignore
                    }
                }
            } else {
                $imagePath = 'categories/'.$filename;
                try {
                    Storage::disk('public')->put($imagePath, $contents);
                } catch (\Exception $ex) {
                    // Ignore
                }
            }
        }

        $category->name = $this->categoryName;
        $category->slug = $slug;
        $category->parent_id = $this->categoryParentId ?: null;
        $category->image_path = $imagePath;
        $category->save();

        $this->showCategoryModal = false;
        $this->successMessage = $this->isEditMode ? 'Categoría actualizada correctamente.' : 'Categoría creada correctamente.';
    }

    public function deleteCategory($categoryId)
    {
        if (! auth()->user()->hasRole('super-admin')) {
            return;
        }

        $category = CourseCategory::findOrFail($categoryId);

        if ($category->image_path) {
            try {
                if (Storage::disk('bunny')->exists($category->image_path)) {
                    Storage::disk('bunny')->delete($category->image_path);
                }
            } catch (\Exception $e) {
                // Ignore
            }
            try {
                if (Storage::disk('public')->exists($category->image_path)) {
                    Storage::disk('public')->delete($category->image_path);
                }
            } catch (\Exception $e) {
                // Ignore
            }
        }

        $category->delete();
        $this->successMessage = 'Categoría eliminada correctamente.';
    }

    public function render()
    {
        // Get courses
        $coursesQuery = Course::with(['user', 'category'])->latest();

        if ($this->search) {
            $coursesQuery->where(function ($q) {
                $q->where('title', 'like', '%'.$this->search.'%')
                    ->orWhereHas('user', function ($q2) {
                        $q2->where('name', 'like', '%'.$this->search.'%');
                    });
            });
        }

        if ($this->filterCategory) {
            $coursesQuery->where('course_category_id', $this->filterCategory);
        }

        if ($this->filterStatus) {
            $coursesQuery->where('status', $this->filterStatus);
        }

        $courses = $coursesQuery->paginate(15);

        // Get categories
        $categories = CourseCategory::withCount('courses')->with('parent')->get();
        // Also a list for the filter and modal
        $parentCategories = $categories->whereNull('parent_id');

        return view('livewire.admin.courses.index', [
            'courses' => $courses,
            'categories' => $categories,
            'parentCategories' => $parentCategories,
        ])->extends('layouts.admin')
            ->section('content');
    }
}
