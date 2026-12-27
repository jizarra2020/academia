<?php

namespace App\Livewire\Cursos\Detalles;

use App\Models\Comment;
use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;

class Index extends Component
{
    public $slug;

    public $course;

    public $activeTab = 'overview';

    // Enrollment status
    public $isEnrolled = false;

    public $purchasedPlanIndex = null;

    public $hasFullAccess = false;

    public string $reviewContent = '';

    public int $reviewRating = 5;

    public function mount($slug): void
    {
        $this->slug = $slug;
        $this->loadCourse();
        $this->checkEnrollmentStatus();
    }

    public function loadCourse(): void
    {
        $this->course = Course::with([
            'user',
            'category',
            'modules.lessons',
            'reviews.user',
            'reviews.replies.user',
        ])
            ->where('slug', $this->slug)
            ->firstOrFail();

        abort_unless($this->course->canBeViewedBy(Auth::user()), 404);
    }

    /**
     * Check if user is enrolled and what plan they purchased
     */
    public function checkEnrollmentStatus(): void
    {
        if (! Auth::check()) {
            $this->isEnrolled = false;
            $this->purchasedPlanIndex = null;
            $this->hasFullAccess = false;

            return;
        }

        $user = Auth::user();

        // Admins and course owner have full access
        if ($user->hasAnyRole(['super-admin', 'admin']) || $user->id == $this->course->user_id) {
            $this->hasFullAccess = true;
            $this->isEnrolled = true; // Mark as enrolled too for UI buttons

            return;
        }

        // Free courses have full access
        if ($this->course->is_free) {
            $this->hasFullAccess = true;

            return;
        }

        // Check enrollment
        $enrollment = $this->course->enrolledStudents()->where('user_id', $user->id)->first();

        if ($enrollment) {
            $this->isEnrolled = true;
            $this->purchasedPlanIndex = $enrollment->pivot->purchased_plan_index;

            // Check if user has full access
            if ($this->course->pricing_type !== 'plans') {
                // One-time or subscription - full access
                $this->hasFullAccess = true;
            } elseif ($this->purchasedPlanIndex !== null && $this->course->plans) {
                // Check if purchased plan is the main plan
                $purchasedPlan = $this->course->plans[$this->purchasedPlanIndex] ?? null;
                if ($purchasedPlan && ($purchasedPlan['is_main'] ?? false)) {
                    $this->hasFullAccess = true;
                }
            } elseif ($this->purchasedPlanIndex === null) {
                // Old enrollment without plan - grant full access for compatibility
                $this->hasFullAccess = true;
            }
        }
    }

    /**
     * Get the next upgrade plan index (plan with higher price than purchased)
     * Returns null if user has the highest priced plan
     */
    public function getNextUpgradePlanIndexProperty()
    {
        if ($this->purchasedPlanIndex === null || ! $this->course->plans || ! is_array($this->course->plans)) {
            return null;
        }

        $purchasedPlan = $this->course->plans[$this->purchasedPlanIndex] ?? null;
        if (! $purchasedPlan) {
            return null;
        }

        $purchasedPrice = $purchasedPlan['price'] ?? 0;

        // Find plans with higher price and get the cheapest one (next tier)
        $upgradePlans = [];
        foreach ($this->course->plans as $index => $plan) {
            $planPrice = $plan['price'] ?? 0;
            if ($planPrice > $purchasedPrice) {
                $upgradePlans[$index] = $planPrice;
            }
        }

        if (empty($upgradePlans)) {
            return null; // No higher plan available
        }

        // Return the index of the cheapest upgrade option
        asort($upgradePlans);

        return array_key_first($upgradePlans);
    }

    /**
     * Get the default selected plan index
     * If enrolled with a plan, select the next upgrade plan. Otherwise, select main plan.
     */
    public function getDefaultPlanIndexProperty()
    {
        // If user is enrolled and has a purchased plan, select the next upgrade plan
        if ($this->isEnrolled && $this->purchasedPlanIndex !== null) {
            $nextPlan = $this->nextUpgradePlanIndex;
            if ($nextPlan !== null) {
                return $nextPlan;
            }

            // If no upgrade available, return purchased plan (will be disabled in UI)
            return $this->purchasedPlanIndex;
        }

        // Find main plan for non-enrolled users
        if ($this->course->plans && is_array($this->course->plans)) {
            foreach ($this->course->plans as $index => $plan) {
                if ($plan['is_main'] ?? false) {
                    return $index;
                }
            }
        }

        return 0;
    }

    /**
     * Check if a plan can be purchased (is higher than current plan)
     */
    public function canPurchasePlan($planIndex): bool
    {
        if (! $this->isEnrolled || $this->purchasedPlanIndex === null) {
            return true; // Not enrolled, can purchase any plan
        }

        if (! $this->course->plans || ! is_array($this->course->plans)) {
            return true;
        }

        $purchasedPlan = $this->course->plans[$this->purchasedPlanIndex] ?? null;
        $targetPlan = $this->course->plans[$planIndex] ?? null;

        if (! $purchasedPlan || ! $targetPlan) {
            return true;
        }

        $purchasedPrice = $purchasedPlan['price'] ?? 0;
        $targetPrice = $targetPlan['price'] ?? 0;

        // Can only purchase if target plan price is higher
        return $targetPrice > $purchasedPrice;
    }

    public function switchTab($tab): void
    {
        $this->activeTab = $tab;
    }

    public function saveReview()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $this->activeTab = 'reviews';

        if (! $this->hasPurchasedCourse) {
            session()->flash('review_message', 'Solo los estudiantes inscritos pueden dejar una reseña en este curso.');

            return null;
        }

        if ($this->userReview) {
            session()->flash('review_message', 'Ya enviaste una reseña para este curso.');

            return null;
        }

        $this->validate(
            $this->reviewRules(),
            [
                'reviewRating.required' => 'Debes seleccionar una calificación.',
                'reviewRating.integer' => 'La calificación seleccionada no es válida.',
                'reviewRating.between' => 'La calificación debe estar entre 1 y 5 estrellas.',
                'reviewContent.required' => 'Escribe tu comentario antes de enviarlo.',
                'reviewContent.min' => 'La reseña debe tener al menos 10 caracteres.',
                'reviewContent.max' => 'La reseña no puede superar los 2000 caracteres.',
            ]
        );

        $status = Comment::moderationStatusFor($this->reviewContent);

        $this->course->comments()->create([
            'user_id' => Auth::id(),
            'content' => trim($this->reviewContent),
            'rating' => $this->reviewRating,
            'status' => $status,
        ]);

        $this->reset('reviewContent');
        $this->reviewRating = 5;

        $this->loadCourse();

        session()->flash(
            'review_message',
            $status === Comment::STATUS_PENDING
                ? 'Tu reseña quedó en revisión por moderación.'
                : 'Tu reseña fue publicada correctamente.'
        );

        return null;
    }

    protected function reviewRules(): array
    {
        return [
            'reviewRating' => ['required', 'integer', 'between:1,5'],
            'reviewContent' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function getApprovedReviewsProperty()
    {
        return $this->course->comments()
            ->root()
            ->approved()
            ->withReviews()
            ->with([
                'user',
                'replies' => fn ($query) => $query->approved()->with('user')->latest(),
            ])
            ->latest()
            ->get();
    }

    public function getReviewStatsProperty(): array
    {
        $reviews = $this->approvedReviews;
        $totalReviews = $reviews->count();
        $averageRating = $totalReviews > 0
            ? round((float) $reviews->avg('rating'), 1)
            : 0;

        $distribution = collect([5, 4, 3, 2, 1])->mapWithKeys(function (int $rating) use ($reviews, $totalReviews): array {
            $count = $reviews->where('rating', $rating)->count();

            return [
                $rating => [
                    'count' => $count,
                    'percentage' => $totalReviews > 0 ? (int) round(($count / $totalReviews) * 100) : 0,
                ],
            ];
        })->all();

        return [
            'total' => $totalReviews,
            'average' => $averageRating,
            'distribution' => $distribution,
        ];
    }

    public function getHasPurchasedCourseProperty(): bool
    {
        if (! Auth::check()) {
            return false;
        }

        if ($this->course->is_free) {
            return true;
        }

        return $this->course->enrolledStudents()
            ->where('user_id', Auth::id())
            ->exists();
    }

    public function getUserReviewProperty(): ?Comment
    {
        if (! Auth::check()) {
            return null;
        }

        return $this->course->comments()
            ->root()
            ->withReviews()
            ->where('user_id', Auth::id())
            ->latest()
            ->first();
    }

    public function getCanReviewProperty(): bool
    {
        return Auth::check()
            && $this->hasPurchasedCourse
            && $this->userReview === null;
    }

    public function enrollNow()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->hasAnyRole(['super-admin', 'admin']) || $user->id == $this->course->user_id) {
            return redirect()->route('courses.learn', $this->course->slug);
        }

        if ($this->course->is_free) {
            return redirect()->route('courses.learn', $this->course->slug);
        }

        session()->flash('message', 'Redirigiendo al proceso de pago...');
    }

    public function addToCart($planIndex = null): void
    {
        // Validate that user cannot add a plan they already have or a lower plan
        if ($planIndex !== null && ! $this->canPurchasePlan($planIndex)) {
            session()->flash('error', 'No puedes comprar un plan igual o menor al que ya tienes.');

            return;
        }

        $cart = session('cart', []);
        $key = 'course_'.$this->course->id;

        $cart[$key] = [
            'type' => 'course',
            'id' => $this->course->id,
            'plan_index' => $planIndex,
        ];

        session(['cart' => $cart]);

        $this->dispatch('cart-updated', count: count($cart));
        session()->flash('message', 'Curso a���adido al carrito');
    }

    public function buyNow($planIndex = null)
    {
        $this->addToCart($planIndex);

        return redirect()->route('checkout');
    }

    public function getRelatedCoursesProperty()
    {
        return Course::where('category_id', $this->course->category_id)
            ->where('id', '!=', $this->course->id)
            ->where('status', 'published')
            ->limit(3)
            ->get();
    }

    public function getRatingDistributionProperty()
    {
        return collect($this->reviewStats['distribution']);
    }

    public function render(): View
    {
        return view('livewire.cursos.detalles.index', [
            'relatedCourses' => $this->relatedCourses,
            'ratingDistribution' => $this->ratingDistribution,
            'defaultPlanIndex' => $this->defaultPlanIndex,
            'nextUpgradePlanIndex' => $this->nextUpgradePlanIndex,
            'approvedReviews' => $this->approvedReviews,
            'reviewStats' => $this->reviewStats,
            'hasPurchasedCourse' => $this->hasPurchasedCourse,
            'userReview' => $this->userReview,
            'canReview' => $this->canReview,
        ])->layout('layouts.app', [
            'title' => $this->course->title,
            'description' => Str::limit(strip_tags($this->course->description), 150),
            'image' => $this->course->thumbnail_url,
            'type' => 'article',
        ]);
    }
}
