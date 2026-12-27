<?php

namespace App\Livewire\Partner\Courses\Edit;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\CourseModule;
use App\Models\Resource;
use App\Services\BunnyStreamService;
use App\Services\FileUploadService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Curriculum extends Component
{
    use WithFileUploads;

    public Course $course;

    // Component state
    public $modules = [];

    // Module Modal State
    public $showModuleModal = false;

    public $moduleId = null;

    public $moduleTitle = '';

    // Lesson Modal State
    public $showLessonModal = false;

    public $lessonModuleId = null;

    public $lessonId = null;

    public $lessonTitle = '';

    public $lessonType = 'video';

    public $lessonDescription = '';

    public $lessonVideoUrl = '';

    public $lessonAccessLevel = 'basic';

    public $lessonResources = [];

    // Download fields
    public $lessonDownloadType = 'url'; // 'url', 'upload', 'library'

    public $lessonDownloadUrl = '';

    public $lessonDownloadResourceId = null;

    public $lessonDownloadMode = null; // 'enrollment', 'recommendation'

    public $selectedResourceData = null;

    public $resourceSearchQuery = '';

    public $resourceSearchResults = [];

    // Article fields
    public $lessonContent = '';

    public $lessonArticleType = 'custom'; // 'custom', 'blog'

    public $lessonArticleBlogId = null;

    public $selectedBlogData = null;

    public $blogSearchQuery = '';

    public $blogSearchResults = [];

    // TUS upload state
    public $currentLessonVideoId = null;

    public $currentLessonLibraryId = null;

    public $currentVideoDuration = null;

    public $editorImage;

    public function mount(Course $course)
    {
        $this->course = $course;
        $this->loadModules();
    }

    public function loadModules()
    {
        $this->modules = $this->course->modules()->with('lessons')->orderBy('position')->get()->toArray();
    }

    public function render()
    {
        return view('livewire.partner.courses.edit.curriculum');
    }

    // --- MODULES CRUD ---

    public function openModuleModal($id = null)
    {
        $this->resetValidation();
        $this->moduleId = $id;

        if ($id) {
            $module = CourseModule::where('id', $id)->where('course_id', $this->course->id)->firstOrFail();
            $this->moduleTitle = $module->title;
        } else {
            $this->moduleTitle = '';
        }

        $this->showModuleModal = true;
    }

    public function closeModuleModal()
    {
        $this->showModuleModal = false;
        $this->moduleId = null;
        $this->moduleTitle = '';
    }

    public function saveModule()
    {
        $this->validate([
            'moduleTitle' => 'required|string|max:255',
        ]);

        if ($this->moduleId) {
            CourseModule::where('id', $this->moduleId)
                ->where('course_id', $this->course->id)
                ->update(['title' => $this->moduleTitle]);
        } else {
            $maxPosition = CourseModule::where('course_id', $this->course->id)->max('position') ?? 0;
            CourseModule::create([
                'course_id' => $this->course->id,
                'title' => $this->moduleTitle,
                'position' => $maxPosition + 1,
            ]);
        }

        $this->loadModules();
        $this->closeModuleModal();
        $this->dispatch('notify', 'Módulo guardado correctamente');
    }

    public function deleteModule($id)
    {
        $module = CourseModule::where('id', $id)->where('course_id', $this->course->id)->firstOrFail();
        $module->lessons()->delete();
        $module->delete();

        $this->loadModules();
        $this->dispatch('notify', 'Módulo eliminado correctamente');
    }

    #[On('reorderModules')]
    public function reorderModules($moduleIds)
    {
        foreach ($moduleIds as $position => $id) {
            CourseModule::where('id', $id)
                ->where('course_id', $this->course->id)
                ->update(['position' => $position + 1]);
        }
        $this->loadModules();
    }

    // --- LESSONS CRUD ---

    public function openLessonModal($moduleId, $lessonId = null)
    {
        $this->resetValidation();
        $this->lessonModuleId = $moduleId;
        $this->lessonId = $lessonId;

        if ($lessonId) {
            $lesson = CourseLesson::where('id', $lessonId)->where('module_id', $moduleId)->firstOrFail();
            $this->lessonTitle = $lesson->title;
            $this->lessonType = $lesson->type;
            $this->lessonDescription = $lesson->description;
            $this->lessonVideoUrl = $lesson->video_url;
            $this->lessonAccessLevel = $lesson->access_level ?? 'basic';
            $this->lessonResources = $lesson->resources ?? [];
            $this->currentVideoDuration = $lesson->duration;
            $this->lessonDownloadType = $lesson->download_type ?? 'url';
            $this->lessonDownloadUrl = $lesson->download_url ?? '';
            $this->lessonDownloadResourceId = $lesson->download_resource_id;
            $this->lessonDownloadMode = $lesson->download_mode;
            $this->lessonContent = $lesson->content ?? '';
            $this->lessonArticleType = $lesson->article_type ?? 'custom';
            $this->lessonArticleBlogId = $lesson->article_blog_id;
        } else {
            $this->lessonTitle = '';
            $this->lessonType = 'video';
            $this->lessonDescription = '';
            $this->lessonVideoUrl = '';
            $this->lessonAccessLevel = 'basic';
            $this->lessonResources = [];
            $this->currentVideoDuration = null;
            $this->lessonDownloadType = 'url';
            $this->lessonDownloadUrl = '';
            $this->lessonDownloadResourceId = null;
            $this->lessonDownloadMode = null;
            $this->lessonContent = '';
            $this->lessonArticleType = 'custom';
            $this->lessonArticleBlogId = null;
        }

        $this->resourceSearchQuery = '';
        $this->resourceSearchResults = [];
        $this->selectedResourceData = $this->lessonDownloadResourceId
            ? Resource::where('id', $this->lessonDownloadResourceId)->select('id', 'title', 'price')->first()?->toArray()
            : null;

        $this->blogSearchQuery = '';
        $this->blogSearchResults = [];
        $this->selectedBlogData = $this->lessonArticleBlogId
            ? BlogPost::where('id', $this->lessonArticleBlogId)->select('id', 'title')->first()?->toArray()
            : null;

        $this->showLessonModal = true;
        // Notify Alpine to update rich editor content
        $this->dispatch('lessonModalOpened', $this->lessonDescription, $this->lessonContent);
    }

    public function closeLessonModal()
    {
        $this->showLessonModal = false;
        $this->lessonModuleId = null;
        $this->lessonId = null;
        $this->lessonDescription = '';
    }

    public function addResource($name, $url)
    {
        if (empty($name) || empty($url)) {
            return;
        }
        $this->lessonResources[] = ['name' => $name, 'url' => $url];
    }

    public function removeResource($index)
    {
        unset($this->lessonResources[$index]);
        $this->lessonResources = array_values($this->lessonResources);
    }

    public function updatedResourceSearchQuery($value)
    {
        $value = trim($value);

        if ($value === '') {
            $this->resourceSearchResults = [];

            return;
        }

        $this->resourceSearchResults = Resource::where('status', Resource::STATUS_ACTIVE)
            ->where('title', 'like', '%'.$value.'%')
            ->select('id', 'title', 'price')
            ->orderBy('title')
            ->limit(10)
            ->get()
            ->toArray();
    }

    public function selectLibraryResource($id)
    {
        $resource = Resource::where('id', $id)->where('status', Resource::STATUS_ACTIVE)->select('id', 'title', 'price')->first();

        if (! $resource) {
            return;
        }

        $this->lessonDownloadResourceId = $resource->id;
        $this->selectedResourceData = $resource->toArray();
        $this->resourceSearchQuery = '';
        $this->resourceSearchResults = [];

        if ((float) $resource->price <= 0) {
            $this->lessonDownloadMode = null;
        }
    }

    public function clearLibraryResource()
    {
        $this->lessonDownloadResourceId = null;
        $this->selectedResourceData = null;
        $this->lessonDownloadMode = null;
        $this->resourceSearchQuery = '';
        $this->resourceSearchResults = [];
    }

    public function updatedBlogSearchQuery($value)
    {
        $value = trim($value);

        if ($value === '') {
            $this->blogSearchResults = [];

            return;
        }

        $this->blogSearchResults = BlogPost::where('status', 'published') // Assuming status is 'published'
            ->where('title', 'like', '%'.$value.'%')
            ->select('id', 'title')
            ->orderBy('title')
            ->limit(10)
            ->get()
            ->toArray();
    }

    public function selectBlog($id)
    {
        $blog = BlogPost::where('id', $id)->select('id', 'title')->first();

        if (! $blog) {
            return;
        }

        $this->lessonArticleBlogId = $blog->id;
        $this->selectedBlogData = $blog->toArray();
        $this->blogSearchQuery = '';
        $this->blogSearchResults = [];
    }

    public function clearBlogSelection()
    {
        $this->lessonArticleBlogId = null;
        $this->selectedBlogData = null;
        $this->blogSearchQuery = '';
        $this->blogSearchResults = [];
    }

    public function saveLesson()
    {
        $this->validate([
            'lessonTitle' => 'required|string|max:255',
            'lessonType' => 'required|in:video,text,quiz,download',
        ]);

        $data = [
            'title' => $this->lessonTitle,
            'type' => $this->lessonType,
            'description' => $this->lessonDescription,
            'content' => $this->lessonType === 'text' && $this->lessonArticleType === 'custom' ? $this->lessonContent : null,
            'video_url' => $this->lessonVideoUrl,
            'access_level' => $this->lessonAccessLevel,
            'resources' => array_values($this->lessonResources),
            'duration' => $this->currentVideoDuration ?: 0,
            'download_type' => $this->lessonType === 'download' ? $this->lessonDownloadType : null,
            'download_url' => $this->lessonType === 'download' ? $this->lessonDownloadUrl : null,
            'download_resource_id' => $this->lessonType === 'download' ? $this->lessonDownloadResourceId : null,
            'download_mode' => $this->lessonType === 'download' ? $this->lessonDownloadMode : null,
            'article_type' => $this->lessonType === 'text' ? $this->lessonArticleType : null,
            'article_blog_id' => $this->lessonType === 'text' ? $this->lessonArticleBlogId : null,
        ];

        // Ensure module exists and belongs to course
        $module = CourseModule::where('id', $this->lessonModuleId)->where('course_id', $this->course->id)->firstOrFail();

        if ($this->lessonId) {
            $lesson = CourseLesson::where('id', $this->lessonId)->where('module_id', $module->id)->firstOrFail();
            $lesson->update($data);
        } else {
            $maxPosition = CourseLesson::where('module_id', $module->id)->max('position') ?? 0;
            $data['module_id'] = $module->id;
            $data['position'] = $maxPosition + 1;
            CourseLesson::create($data);
        }

        $this->loadModules();
        $this->closeLessonModal();
        $this->dispatch('notify', 'Lección guardada correctamente');
    }

    public function deleteLesson($moduleId, $lessonId)
    {
        $module = CourseModule::where('id', $moduleId)->where('course_id', $this->course->id)->firstOrFail();
        $lesson = CourseLesson::where('id', $lessonId)->where('module_id', $module->id)->firstOrFail();

        if ($lesson->video_path) {
            app(BunnyStreamService::class)->deleteVideo($lesson->video_path);
        }

        $lesson->delete();

        $this->loadModules();
        $this->dispatch('notify', 'Lección eliminada correctamente');
    }

    #[On('reorderLessons')]
    public function reorderLessons($moduleId, $lessonIds)
    {
        $module = CourseModule::where('id', $moduleId)->where('course_id', $this->course->id)->firstOrFail();

        foreach ($lessonIds as $position => $id) {
            CourseLesson::where('id', $id)
                ->where('module_id', $module->id)
                ->update(['position' => $position + 1]);
        }
        $this->loadModules();
    }

    // --- VIDEO HANDLING ---

    public function initVideoUpload($title)
    {
        try {
            $data = app(BunnyStreamService::class)->createVideoForLesson($this->course, $title);

            return $data;
        } catch (\Exception $e) {
            $this->dispatch('notifyError', 'Error al crear video: '.$e->getMessage());

            return null;
        }
    }

    public function saveVideoUploadSuccess($videoId, $libraryId, $duration)
    {
        $this->lessonVideoUrl = app(BunnyStreamService::class)->getEmbedUrl($videoId);
        $this->currentLessonVideoId = $videoId;
        $this->currentLessonLibraryId = $libraryId;
        $this->currentVideoDuration = $duration ?: 0;

        $this->dispatch('notify', 'Video subido correctamente');
    }

    public function updatedLessonVideoUrl($value)
    {
        if ($this->lessonType === 'video' && ! empty($value)) {
            $this->setVideoDurationFromUrl($value);
        }
    }

    public function setVideoDurationFromUrl($url)
    {
        if (empty($url)) {
            return;
        }

        try {
            $duration = null;
            if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) {
                $html = @file_get_contents($url);
                if ($html && preg_match('/"lengthSeconds":"(\d+)"/', $html, $matches)) {
                    $duration = (int) $matches[1];
                }
            } elseif (str_contains($url, 'vimeo.com')) {
                // Try to get duration from Vimeo oEmbed API
                $json = @file_get_contents('https://vimeo.com/api/oembed.json?url='.urlencode($url));
                if ($json) {
                    $data = json_decode($json, true);
                    if (isset($data['duration'])) {
                        $duration = (int) $data['duration'];
                    }
                }
            }

            if ($duration) {
                $this->currentVideoDuration = $duration;
            }
        } catch (\Exception $e) {
            // Ignore exceptions from external requests
        }
    }

    public function uploadEditorImage()
    {
        $this->validate([
            'editorImage' => 'required|image|max:2048',
        ]);

        $fileUpload = app(FileUploadService::class);
        $path = $fileUpload->upload($this->editorImage, 'courses/images/editor');
        $url = $fileUpload->getUrl($path);

        $this->editorImage = null;

        $this->dispatch('editor-image-uploaded', url: $url);
    }
}
