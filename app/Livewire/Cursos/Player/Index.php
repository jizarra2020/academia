<?php

namespace App\Livewire\Cursos\Player;

use App\Models\Course;
use App\Models\LessonNote;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Index extends Component
{
    public $course;

    public $currentLesson;

    public $activeTab = 'overview';

    public $progress = 0;

    public $completedLessons = [];

    // Lesson access control
    public $isLessonLocked = false;

    public $lockedLessonInfo = null;

    // Notes
    #[Validate('nullable|string|max:2000')]
    public $lessonNote = '';

    public function mount($slug, $lessonId = null)
    {
        // Solo cargamos el modelo Course, sin sus relaciones pesadas (user, modules.lessons) para no inflar el payload
        $this->course = Course::where('slug', $slug)->firstOrFail();

        $user = Auth::user();

        // Check if user can access the course
        if (! $this->canAccessCourse($user)) {
            if ($this->course->status === 'closed') {
                abort(404);
            }

            // Redirect to course page if user cannot access
            session()->flash('error', 'No tienes acceso a este curso. Debes estar inscrito para acceder al contenido.');

            $this->redirect(route('courses.show', $this->course->slug));

            return;
        }

        // Load first lesson if none specified
        if ($lessonId) {
            $this->currentLesson = $this->course->lessons()->find($lessonId);
        } else {
            // Get first lesson from first module
            $firstModule = $this->modules->first();
            if ($firstModule) {
                $this->currentLesson = $firstModule->lessons->first();
            }
        }

        $this->loadProgress();

        // Check if user can access the current lesson
        $this->checkLessonAccess();
        $this->calculateProgress();
        $this->loadLessonNote();
        $this->updateEnrollmentProgress();
    }

    #[Computed]
    public function modules()
    {
        return $this->course->modules()->with('lessons')->get();
    }

    #[Computed]
    public function totalLessons()
    {
        return $this->modules->sum(fn ($m) => $m->lessons->count());
    }

    #[Computed]
    public function completedCount()
    {
        return count($this->completedLessons);
    }

    /**
     * Check if the current user can access the course player.
     *
     * Access is granted to:
     * - Super-admin (always)
     * - Course owner (the instructor)
     * - Users with VIP plan if course is marked as VIP (include_in_vip)
     * - Users enrolled in the course
     */
    protected function canAccessCourse($user): bool
    {
        if ($this->course->status === 'closed') {
            return $this->course->canBeViewedBy($user);
        }

        // Guest users cannot access
        if (! $user) {
            return false;
        }

        // Super-admin has access to all courses
        if ($user->hasAnyRole(['super-admin', 'admin'])) {
            return true;
        }

        // Course owner (instructor) has access
        if ($this->course->user_id == $user->id) {
            return true;
        }

        // Check if user is enrolled in the course
        $isEnrolled = $this->course->enrolledStudents()
            ->where('user_id', $user->id)
            ->exists();

        if ($isEnrolled) {
            return true;
        }

        // Check if course is included in VIP and user has VIP plan
        if ($this->course->include_in_vip) {
            $userPlan = $user->plan;
            if ($userPlan && $userPlan->type === 'vip') {
                return true;
            }
        }

        // No access
        return false;
    }

    public function selectLesson($lessonId)
    {
        // Asegurar que la lección pertenezca estrictamente a este curso
        $this->currentLesson = $this->course->lessons()->findOrFail($lessonId);
        $this->checkLessonAccess();
        $this->loadLessonNote();
        $this->updateEnrollmentProgress();
    }

    protected function loadProgress(): void
    {
        $this->completedLessons = [];

        if (! Auth::check()) {
            return;
        }

        $this->completedLessons = Auth::user()
            ->completedCourseLessons()
            ->wherePivot('course_id', $this->course->id)
            ->pluck('course_lessons.id')
            ->map(fn ($lessonId) => (int) $lessonId)
            ->all();
    }

    /**
     * Check if the current user can access the current lesson
     */
    protected function checkLessonAccess()
    {
        if (! $this->currentLesson) {
            $this->isLessonLocked = false;
            $this->lockedLessonInfo = null;

            return;
        }

        $user = Auth::user();

        // Super-admin or course owner (instructor) has access to all lessons
        if ($user && ($user->hasAnyRole(['super-admin', 'admin']) || $this->course->user_id == $user->id)) {
            $this->isLessonLocked = false;
            $this->lockedLessonInfo = null;

            return;
        }

        $accessInfo = $this->course->canUserAccessLesson($user, $this->currentLesson);

        $this->isLessonLocked = ! $accessInfo['can_access'];

        if ($this->isLessonLocked) {
            $this->lockedLessonInfo = [
                'required_plan' => $accessInfo['required_plan'] ?? null,
                'main_plan' => $accessInfo['main_plan'] ?? $this->course->getMainPlan(),
                'user_plan' => $accessInfo['user_plan'] ?? null,
                'course' => $this->course,
            ];
        } else {
            $this->lockedLessonInfo = null;
        }
    }

    /**
     * Check if a specific lesson is accessible (for UI indicators)
     */
    public function canAccessLesson($lesson): bool
    {
        $user = Auth::user();

        // Super-admin or course owner (instructor) has access to all lessons
        if ($user && ($user->hasAnyRole(['super-admin', 'admin']) || $this->course->user_id == $user->id)) {
            return true;
        }

        $accessInfo = $this->course->canUserAccessLesson($user, $lesson);

        return $accessInfo['can_access'];
    }

    /**
     * Load the user's note for the current lesson
     */
    protected function loadLessonNote()
    {
        $this->lessonNote = '';

        if (! $this->currentLesson || ! Auth::check()) {
            return;
        }

        $note = LessonNote::where('user_id', Auth::id())
            ->where('lesson_id', $this->currentLesson->id)
            ->first();

        if ($note) {
            $this->lessonNote = $note->content ?? '';
        }
    }

    /**
     * Save the user's note for the current lesson
     */
    public function saveNote()
    {
        if (! $this->currentLesson || ! Auth::check() || $this->isLessonLocked) {
            return;
        }

        $this->validate();

        $noteContent = trim($this->lessonNote);
        if (empty($noteContent)) {
            return;
        }

        LessonNote::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'lesson_id' => $this->currentLesson->id,
            ],
            [
                'content' => $noteContent,
            ]
        );
    }

    public function markAsComplete(?int $lessonId = null): void
    {
        if (! $this->currentLesson || $this->isLessonLocked || ! Auth::check()) {
            return;
        }

        if ($lessonId !== null && $lessonId !== $this->currentLesson->id) {
            return;
        }

        $user = Auth::user();

        if (! in_array($this->currentLesson->id, $this->completedLessons)) {
            $user->completedCourseLessons()->syncWithoutDetaching([
                $this->currentLesson->id => [
                    'course_id' => $this->course->id,
                    'completed_at' => now(),
                ],
            ]);

            $this->completedLessons[] = $this->currentLesson->id;
        }

        $this->calculateProgress();
        $this->updateEnrollmentProgress(true);

        // Auto-advance to next lesson
        $this->goToNextLesson();
    }

    public function goToNextLesson()
    {
        if (! $this->currentLesson) {
            return;
        }

        $allLessons = $this->modules->flatMap->lessons;
        $currentIndex = $allLessons->search(fn ($l) => $l->id === $this->currentLesson->id);

        if ($currentIndex !== false && $currentIndex < $allLessons->count() - 1) {
            $this->currentLesson = $allLessons[$currentIndex + 1];
            $this->checkLessonAccess();
            $this->loadLessonNote();
            $this->updateEnrollmentProgress();
        }
    }

    public function goToPreviousLesson()
    {
        if (! $this->currentLesson) {
            return;
        }

        $allLessons = $this->modules->flatMap->lessons;
        $currentIndex = $allLessons->search(fn ($l) => $l->id === $this->currentLesson->id);

        if ($currentIndex !== false && $currentIndex > 0) {
            $this->currentLesson = $allLessons[$currentIndex - 1];
            $this->checkLessonAccess();
            $this->loadLessonNote();
            $this->updateEnrollmentProgress();
        }
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
    }

    protected function calculateProgress()
    {
        $totalLessons = $this->modules->sum(fn ($m) => $m->lessons->count());
        if ($totalLessons > 0) {
            $this->progress = round((count($this->completedLessons) / $totalLessons) * 100);
        }
    }

    protected function updateEnrollmentProgress(bool $checkCompletion = false): void
    {
        if (! Auth::check()) {
            return;
        }

        $userId = Auth::id();

        if (! $this->course->enrolledStudents()->where('user_id', $userId)->exists()) {
            return;
        }

        $data = [
            'progress' => (int) $this->progress,
            'last_accessed_at' => now(),
            'last_lesson_id' => $this->currentLesson?->id,
        ];

        if ($checkCompletion) {
            $data['completed_at'] = $this->progress === 100 ? now() : null;
        }

        $this->course->enrolledStudents()->updateExistingPivot($userId, $data);
    }

    public function render()
    {
        $title = $this->currentLesson ? $this->currentLesson->title : 'Aprendiendo';

        return view('livewire.cursos.player.index')->layout('layouts.player', ['title' => $title]);
    }
}
