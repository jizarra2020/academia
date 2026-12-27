<?php

namespace App\Livewire\Partner\Courses\Edit;

use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    public Course $course;

    // General fields
    public $title;

    public $slug;

    public $subtitle;

    public $category_id;

    public $description;

    public $duration;

    public $level;

    public $language;

    public $learning_points = [];

    public $requirements = [];

    public $includes = [];

    public $faqs = [];

    public $has_certificate;

    public $community_link;

    public $promo_video_url;

    public $status;

    // Pricing fields
    public $include_in_vip;

    public $pricing_type;

    public $price;

    public $has_discount = false;

    public $discount_type = 'percentage';

    public $discount_value;

    public $discount_ends_at;

    public $subscription_monthly;

    public $subscription_quarterly;

    public $subscription_yearly;

    public $plans = [];

    // Categories for select
    public $categories;

    public function mount(Course $course)
    {
        $authId = Auth::id();
        $courseUserId = $course->user_id;

        if ($courseUserId != $authId && ! Auth::user()->hasAnyRole(['admin', 'super-admin'])) {
            abort(403, 'No tienes permiso para editar este curso.');
        }

        $course->load([
            'modules.lessons',
            'category',
            'enrollments' => fn ($query) => $query->with('sponsor')->orderByPivot('enrolled_at', 'desc'),
            'manualAccessStudents' => fn ($query) => $query->orderByPivot('manual_granted_at', 'desc'),
        ]);

        $this->course = $course;

        $this->title = $course->title;
        $this->slug = $course->slug;
        $this->subtitle = $course->subtitle;
        $this->category_id = $course->category_id;
        $this->description = $course->description;
        $this->duration = $course->duration;
        $this->level = $course->level ?? 'beginner';
        $this->language = $course->language ?? 'Español';
        $this->learning_points = collect($course->learning_points ?? [])->map(fn ($item) => ['id' => uniqid(), 'value' => $item])->toArray();
        $this->requirements = collect($course->requirements ?? [])->map(fn ($item) => ['id' => uniqid(), 'value' => $item])->toArray();
        $this->includes = collect($course->includes ?? [])->map(fn ($item) => ['id' => uniqid(), 'value' => $item])->toArray();
        $this->faqs = collect($course->faqs ?? [])->map(fn ($item) => array_merge($item, ['id' => uniqid()]))->toArray();
        $this->has_certificate = (bool) $course->has_certificate;
        $this->community_link = $course->community_link;
        $this->promo_video_url = $course->promo_video_url;
        $this->status = $course->status;

        $this->include_in_vip = (bool) $course->include_in_vip;
        $this->pricing_type = $course->pricing_type ?? 'one-time';
        $this->price = $course->price;
        $this->has_discount = (bool) ($course->discount_type && (float) $course->discount_value > 0);
        $this->discount_type = $course->discount_type ?? 'percentage';
        $this->discount_value = $course->discount_value;
        $this->discount_ends_at = $course->discount_ends_at?->format('Y-m-d');
        $this->subscription_monthly = $course->subscription_monthly;
        $this->subscription_quarterly = $course->subscription_quarterly;
        $this->subscription_yearly = $course->subscription_yearly;
        $this->plans = collect($course->plans ?? [])->map(fn ($item) => array_merge($item, ['id' => uniqid()]))->toArray();

        if (empty($this->plans)) {
            $this->plans = [
                ['id' => uniqid(), 'name' => 'Plan Básico', 'price' => 29, 'is_main' => false],
                ['id' => uniqid(), 'name' => 'Plan Premium', 'price' => 97, 'is_main' => true],
            ];
        }

        $this->categories = CourseCategory::whereNull('parent_id')->with('children')->get();
    }

    public function addLearningPoint()
    {
        $this->learning_points[] = ['id' => uniqid(), 'value' => ''];
    }

    public function removeLearningPoint($index)
    {
        unset($this->learning_points[$index]);
        $this->learning_points = array_values($this->learning_points);
    }

    public function addFaq()
    {
        $this->faqs[] = ['id' => uniqid(), 'question' => '', 'answer' => ''];
    }

    public function removeFaq($index)
    {
        unset($this->faqs[$index]);
        $this->faqs = array_values($this->faqs);
    }

    public function addRequirement()
    {
        $this->requirements[] = ['id' => uniqid(), 'value' => ''];
    }

    public function removeRequirement($index)
    {
        unset($this->requirements[$index]);
        $this->requirements = array_values($this->requirements);
    }

    public function addInclude()
    {
        $this->includes[] = ['id' => uniqid(), 'value' => ''];
    }

    public function removeInclude($index)
    {
        unset($this->includes[$index]);
        $this->includes = array_values($this->includes);
    }

    public function addPlan()
    {
        $this->plans[] = ['id' => uniqid(), 'name' => '', 'price' => 0, 'is_main' => false];
    }

    public function removePlan($index)
    {
        unset($this->plans[$index]);
        $this->plans = array_values($this->plans);
    }

    public function setMainPlan($index)
    {
        foreach ($this->plans as $k => $plan) {
            $this->plans[$k]['is_main'] = ($k == $index);
        }
    }

    public function updatedTitle($value)
    {
        if (! $this->course->slug_locked_at) {
            $this->slug = Course::generateSlug($value, $this->course->id);
        }
    }

    public function save($action = 'save')
    {
        $discountRequired = $this->has_discount && $this->pricing_type === 'one-time';

        $validated = $this->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'category_id' => 'required|exists:course_categories,id',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
            'level' => 'nullable|in:beginner,intermediate,advanced',
            'language' => 'nullable|string|max:100',

            'learning_points' => 'nullable|array',
            'learning_points.*.value' => 'string|max:255',
            'requirements' => 'nullable|array',
            'requirements.*.value' => 'string|max:255',
            'includes' => 'nullable|array',
            'includes.*.value' => 'string|max:255',
            'faqs' => 'nullable|array',
            'faqs.*.question' => 'required_with:faqs|string|max:255',
            'faqs.*.answer' => 'required_with:faqs|string',

            'price' => 'nullable|numeric|min:0',
            'discount_type' => 'nullable|in:percentage,fixed',
            'discount_value' => $discountRequired
                ? ($this->discount_type === 'fixed'
                    ? 'required|numeric|min:0.01|lt:price'
                    : 'required|numeric|min:0.01|max:100')
                : 'nullable|numeric|min:0',
            'discount_ends_at' => $discountRequired ? 'required|date' : 'nullable|date',
            'pricing_type' => 'in:one-time,subscription,plans',
            'include_in_vip' => 'boolean',
            'subscription_monthly' => 'nullable|numeric|min:0',
            'subscription_quarterly' => 'nullable|numeric|min:0',
            'subscription_yearly' => 'nullable|numeric|min:0',

            'plans' => 'nullable|array',
            'plans.*.name' => 'required_with:plans|string|max:100',
            'plans.*.price' => 'required_with:plans|numeric|min:0',
            'plans.*.is_main' => 'boolean',

            'has_certificate' => 'boolean',
            'community_link' => 'nullable|url|max:500',
            'promo_video_url' => 'nullable|url|max:500',
        ]);

        if (! $this->course->slug_locked_at && trim($this->slug) !== '') {
            $validated['slug'] = Course::generateSlug(trim($this->slug), $this->course->id);
        } elseif (! $this->course->slug_locked_at) {
            $validated['slug'] = Course::generateSlug($this->title, $this->course->id);
        }

        // Clean arrays
        $validated['learning_points'] = collect($this->learning_points ?? [])->pluck('value')->filter()->values()->toArray();
        $validated['requirements'] = collect($this->requirements ?? [])->pluck('value')->filter()->values()->toArray();
        $validated['includes'] = collect($this->includes ?? [])->pluck('value')->filter()->values()->toArray();

        $validated['faqs'] = collect($this->faqs ?? [])
            ->filter(fn ($faq) => ! empty($faq['question']) && ! empty($faq['answer']))
            ->map(fn ($faq) => ['question' => $faq['question'], 'answer' => $faq['answer']])
            ->values()
            ->toArray();

        $validated['plans'] = collect($this->plans ?? [])
            ->filter(fn ($plan) => ! empty($plan['name']) && isset($plan['price']))
            ->map(fn ($plan) => [
                'name' => $plan['name'],
                'price' => floatval($plan['price']),
                'is_main' => (bool) ($plan['is_main'] ?? false),
            ])
            ->values()
            ->toArray();

        $hasMain = false;
        foreach ($validated['plans'] as &$plan) {
            if ($plan['is_main'] && $hasMain) {
                $plan['is_main'] = false;
            } elseif ($plan['is_main']) {
                $hasMain = true;
            }
        }

        $validated['has_certificate'] = (bool) $this->has_certificate;
        $validated['include_in_vip'] = (bool) $this->include_in_vip;
        $validated['community_link'] = $this->community_link ?: null;

        // Discount: only stored for one-time pricing with the toggle enabled.
        // sale_price keeps the computed final price so legacy consumers keep working;
        // the model accessor nullifies it automatically once the discount expires.
        if ($discountRequired && (float) $this->discount_value > 0 && $this->discount_ends_at) {
            $validated['discount_type'] = $this->discount_type;
            $validated['discount_value'] = (float) $this->discount_value;
            $validated['discount_ends_at'] = Carbon::parse($this->discount_ends_at)->endOfDay();

            $regularPrice = (float) ($this->price ?: 0);
            $discounted = $this->discount_type === 'percentage'
                ? $regularPrice * (1 - ((float) $this->discount_value / 100))
                : $regularPrice - (float) $this->discount_value;
            $validated['sale_price'] = round(max($discounted, 0), 2);
        } else {
            $validated['discount_type'] = null;
            $validated['discount_value'] = null;
            $validated['discount_ends_at'] = null;
            $validated['sale_price'] = null;
        }

        if ($action === 'submit_for_review') {
            $validated['status'] = 'pending';
        } elseif ($action === 'publish_now') {
            if (Auth::user()->auto_publish) {
                $validated['status'] = 'published';
            } else {
                $validated['status'] = 'pending';
            }
        } elseif ($action === 'save_draft') {
            $validated['status'] = 'draft';
        } elseif (in_array($action, ['draft', 'closed'])) {
            $validated['status'] = $action;
        }

        $shouldLockSlug = $this->course->slug_locked_at !== null
            || $this->course->status === 'published'
            || (($validated['status'] ?? $this->course->status) === 'published');

        if ($shouldLockSlug && ! $this->course->slug_locked_at) {
            $validated['slug_locked_at'] = now();
        }

        $this->course->update($validated);
        $this->course->refresh();
        $this->slug = $this->course->slug;
        $this->status = $this->course->status;

        $msg = match ($action) {
            'publish_now' => '¡Curso publicado exitosamente!',
            'submit_for_review' => 'Curso enviado a revisión',
            'closed' => 'Curso cerrado correctamente',
            default => 'Cambios guardados correctamente',
        };

        // Emit an event that the frontend can listen to to show the toast
        $this->dispatch('course-saved', message: $msg, slug: $this->slug, editUrl: route('partner.courses.edit', $this->slug));
    }

    public function render()
    {
        return view('livewire.partner.courses.edit.index')
            ->extends('layouts.partner-editor')
            ->section('content');
    }
}
