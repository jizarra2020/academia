<?php

namespace App\Models;

use App\Support\CurrencyManager;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'subtitle',
        'slug',
        'slug_locked_at',
        'description',
        'duration',
        'level',
        'language',
        'requirements',
        'learning_points',
        'faqs',
        'includes',
        'price',
        'sale_price',
        'discount_type',
        'discount_value',
        'discount_ends_at',
        'pricing_type',
        'include_in_vip',
        'subscription_monthly',
        'subscription_quarterly',
        'subscription_yearly',
        'plans',
        'status',
        'is_featured',
        'image_path',
        'thumbnail',
        'promo_video_url',
        'promo_video_path',
        'bunny_collection_id',
        'is_vip',
        'is_free',
        'has_certificate',
        'community_link',
        'rating',
        'students_count',
        'last_updated_content',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'discount_ends_at' => 'datetime',
        'subscription_monthly' => 'decimal:2',
        'subscription_quarterly' => 'decimal:2',
        'subscription_yearly' => 'decimal:2',
        'rating' => 'decimal:2',
        'is_vip' => 'boolean',
        'is_free' => 'boolean',
        'is_featured' => 'boolean',
        'has_certificate' => 'boolean',
        'include_in_vip' => 'boolean',
        'students_count' => 'integer',
        'learning_points' => 'array',
        'faqs' => 'array',
        'plans' => 'array',
        'requirements' => 'array',
        'includes' => 'array',
        'last_updated_content' => 'datetime',
        'slug_locked_at' => 'datetime',
    ];

    /**
     * Boot the model to auto-generate slug on creation.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($course) {
            if (empty($course->slug)) {
                $course->slug = static::generateSlug($course->title);
            }
        });

        static::updating(function ($course) {
            if ($course->slug_locked_at && $course->isDirty('slug')) {
                $course->slug = $course->getOriginal('slug');

                return;
            }

            if ($course->isDirty('slug') && ! $course->slug_locked_at) {
                $course->slug = static::generateSlug($course->slug, $course->id);

                return;
            }

            if ($course->isDirty('title') && ! $course->isDirty('slug') && ! $course->slug_locked_at) {
                $course->slug = static::generateSlug($course->title, $course->id);
            }
        });
    }

    /**
     * Generate a URL-friendly slug, handling special characters.
     * ñ → n, á → a, é → e, í → i, ó → o, ú → u, ü → u
     */
    public static function generateSlug(string $title, ?int $excludeId = null): string
    {
        // Transliteration map for Spanish and common special characters
        $transliteration = [
            'á' => 'a', 'à' => 'a', 'ä' => 'a', 'â' => 'a', 'ã' => 'a',
            'é' => 'e', 'è' => 'e', 'ë' => 'e', 'ê' => 'e',
            'í' => 'i', 'ì' => 'i', 'ï' => 'i', 'î' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ö' => 'o', 'ô' => 'o', 'õ' => 'o',
            'ú' => 'u', 'ù' => 'u', 'ü' => 'u', 'û' => 'u',
            'ñ' => 'n',
            'ç' => 'c',
            'Á' => 'a', 'À' => 'a', 'Ä' => 'a', 'Â' => 'a', 'Ã' => 'a',
            'É' => 'e', 'È' => 'e', 'Ë' => 'e', 'Ê' => 'e',
            'Í' => 'i', 'Ì' => 'i', 'Ï' => 'i', 'Î' => 'i',
            'Ó' => 'o', 'Ò' => 'o', 'Ö' => 'o', 'Ô' => 'o', 'Õ' => 'o',
            'Ú' => 'u', 'Ù' => 'u', 'Ü' => 'u', 'Û' => 'u',
            'Ñ' => 'n',
            'Ç' => 'c',
        ];

        // Apply transliteration
        $slug = strtr($title, $transliteration);

        // Convert to lowercase and create slug
        $slug = Str::slug($slug);

        // Ensure uniqueness
        $originalSlug = $slug;
        $counter = 1;
        $query = static::where('slug', $slug);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        while ($query->exists()) {
            $slug = $originalSlug.'-'.$counter;
            $counter++;
            $query = static::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }

        return $slug;
    }

    /**
     * Get the thumbnail URL with Bunny CDN support.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        $path = $this->thumbnail ?? $this->image_path;

        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $bunnyActive = Setting::get('bunny_active');
        if ($bunnyActive) {
            $pullZone = rtrim(Setting::get('bunny_pull_zone'), '/');
            if (! empty($pullZone)) {
                return $pullZone.'/'.ltrim($path, '/');
            }
        }

        return asset('storage/'.$path);
    }

    /**
     * Get image URL (supports BunnyCDN or local storage).
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://'])) {
            return $this->image_path;
        }

        $bunnyActive = Setting::get('bunny_active');
        $pullZone = rtrim(Setting::get('bunny_pull_zone'), '/');

        if ($bunnyActive && $pullZone) {
            return $pullZone.'/'.ltrim($this->image_path, '/');
        }

        return asset('storage/'.$this->image_path);
    }

    /**
     * Determine if the course has an active (non-expired) discount.
     */
    public function hasActiveDiscount(): bool
    {
        return $this->pricing_type === 'one-time'
            && ! $this->is_free
            && in_array($this->discount_type, ['percentage', 'fixed'], true)
            && (float) $this->discount_value > 0
            && (float) $this->price > 0
            && $this->discount_ends_at
            && $this->discount_ends_at->isFuture();
    }

    /**
     * Final price with the active discount applied (null if no active discount).
     */
    public function getDiscountedPriceAttribute(): ?float
    {
        if (! $this->hasActiveDiscount()) {
            return null;
        }

        $price = (float) $this->price;

        $discounted = $this->discount_type === 'percentage'
            ? $price * (1 - ((float) $this->discount_value / 100))
            : $price - (float) $this->discount_value;

        return round(max($discounted, 0), 2);
    }

    /**
     * Discount expressed as a percentage (also for fixed-amount discounts), for display.
     */
    public function getDiscountPercentAttribute(): ?int
    {
        if (! $this->hasActiveDiscount()) {
            return null;
        }

        if ($this->discount_type === 'percentage') {
            return (int) round((float) $this->discount_value);
        }

        return (int) round(((float) $this->discount_value / (float) $this->price) * 100);
    }

    /**
     * sale_price is derived from the discount when one is configured, so every
     * consumer (cart, checkout, listings) automatically stops charging the
     * discounted price the moment the discount expires. Courses without
     * discount fields keep their stored sale_price (legacy behavior).
     */
    public function getSalePriceAttribute($value)
    {
        if ($this->discount_type && (float) $this->discount_value > 0) {
            return $this->discounted_price;
        }

        return $value;
    }

    /**
     * Get display price based on pricing type.
     * Returns the appropriate price to show in listings.
     */
    public function getDisplayPriceAttribute()
    {
        // If it's free, return 0
        if ($this->is_free) {
            return 0;
        }

        switch ($this->pricing_type) {
            case 'plans':
                // Get the main plan price or the first plan
                if ($this->plans && is_array($this->plans)) {
                    $mainPlan = collect($this->plans)->firstWhere('is_main', true);
                    if ($mainPlan) {
                        return $mainPlan['price'] ?? 0;
                    }

                    // If no main plan, get the first one
                    return $this->plans[0]['price'] ?? 0;
                }

                return 0;

            case 'subscription':
                // Return monthly subscription price
                return $this->subscription_monthly ?? 0;

            default: // 'one-time'
                // Return sale price if available, otherwise regular price
                return $this->sale_price ?? $this->price;
        }
    }

    /**
     * Get formatted display price with currency symbol.
     */
    public function getFormattedPriceAttribute(): string
    {
        if ($this->is_free || $this->display_price == 0) {
            return 'Gratis';
        }

        $price = CurrencyManager::formatConverted($this->display_price);

        // Add pricing type indicator
        if ($this->pricing_type === 'subscription') {
            $price .= '/mes';
        } elseif ($this->pricing_type === 'plans') {
            $price = 'Desde '.$price;
        }

        return $price;
    }

    /**
     * Get dynamically calculated includes list based on course data.
     */
    public function getIncludesListAttribute(): array
    {
        $includes = [];

        // 1. Video duration - calculated from lessons
        $totalSeconds = $this->modules->flatMap->lessons->sum('duration') ?? 0;
        if ($totalSeconds > 0) {
            $hours = floor($totalSeconds / 3600);
            $minutes = floor(($totalSeconds % 3600) / 60);
            if ($hours > 0) {
                $durationText = $hours.' hora'.($hours > 1 ? 's' : '');
                if ($minutes > 0) {
                    $durationText .= ' '.$minutes.' min';
                }
            } else {
                $durationText = $minutes.' minutos';
            }
            $includes[] = ['icon' => 'video', 'text' => $durationText.' de video bajo demanda'];
        } elseif ($this->duration) {
            // Fallback to manual duration field
            $includes[] = ['icon' => 'video', 'text' => $this->duration];
        }

        // 2. Access type based on pricing
        if ($this->is_free) {
            $includes[] = ['icon' => 'infinity', 'text' => 'Acceso gratuito al contenido'];
        } elseif ($this->pricing_type === 'subscription') {
            $includes[] = ['icon' => 'sync', 'text' => 'Acceso mientras mantengas tu suscripción'];
        } else {
            $includes[] = ['icon' => 'infinity', 'text' => 'Acceso de por vida al curso'];
        }

        // 3. Certificate - based on has_certificate field
        if ($this->has_certificate) {
            $includes[] = ['icon' => 'certificate', 'text' => 'Certificado de finalización'];
        }

        // 4. Downloadable resources - check if any lesson has resources
        $hasResources = $this->modules->flatMap->lessons->filter(fn ($lesson) => ! empty($lesson->resources))->count() > 0;
        if ($hasResources) {
            $includes[] = ['icon' => 'file-download', 'text' => 'Recursos descargables'];
        }

        // 5. Mobile access - always shown
        $includes[] = ['icon' => 'mobile-alt', 'text' => 'Acceso en dispositivos móviles y TV'];

        // 6. Community - only if instructor set a community link
        if (! empty($this->community_link)) {
            $includes[] = ['icon' => 'users', 'text' => 'Comunidad privada de estudiantes'];
        }

        $existingIncludeTexts = collect($includes)
            ->pluck('text')
            ->map(fn ($text) => mb_strtolower(trim((string) $text)))
            ->all();

        foreach ($this->includes ?? [] as $manualInclude) {
            $normalizedManualInclude = trim((string) $manualInclude);

            if ($normalizedManualInclude === '') {
                continue;
            }

            $normalizedLookupValue = mb_strtolower($normalizedManualInclude);

            if (in_array($normalizedLookupValue, $existingIncludeTexts, true)) {
                continue;
            }

            $includes[] = ['icon' => 'gift', 'text' => $normalizedManualInclude];
            $existingIncludeTexts[] = $normalizedLookupValue;
        }

        return $includes;
    }

    /**
     * Get status badge color based on status.
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'published' => ['text' => 'Publicado', 'bg' => 'bg-green-500', 'text_color' => 'text-white'],
            'pending' => ['text' => 'En Revisión', 'bg' => 'bg-blue-500', 'text_color' => 'text-white'],
            'draft' => ['text' => 'Borrador', 'bg' => 'bg-yellow-500', 'text_color' => 'text-black'],
            'rejected' => ['text' => 'Rechazado', 'bg' => 'bg-red-500', 'text_color' => 'text-white'],
            'closed' => ['text' => 'Cerrado', 'bg' => 'bg-gray-500', 'text_color' => 'text-white'],
            default => ['text' => 'Desconocido', 'bg' => 'bg-gray-500', 'text_color' => 'text-white'],
        };
    }

    /**
     * Determine whether a user may view the course details.
     */
    public function canBeViewedBy(?User $user): bool
    {
        if ($this->status === 'published') {
            return true;
        }

        if ($this->status !== 'closed' || ! $user) {
            return false;
        }

        if ($user->hasAnyRole(['super-admin', 'admin']) || $this->user_id === $user->id) {
            return true;
        }

        return $this->enrolledStudents()
            ->where('user_id', $user->id)
            ->exists();
    }

    /**
     * Scope to filter by status.
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to filter by user (partner).
     */
    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Relationship: Course belongs to a user (partner).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: Course belongs to a category.
     */
    public function category()
    {
        return $this->belongsTo(CourseCategory::class);
    }

    /**
     * Relationship: Students enrolled in this course.
     */
    public function enrolledStudents()
    {
        return $this->belongsToMany(User::class, 'course_user')
            ->withPivot('enrolled_at', 'purchased_plan_index', 'access_origin', 'granted_by', 'manual_granted_at')
            ->withTimestamps();
    }

    public function manualAccessStudents()
    {
        return $this->belongsToMany(User::class, 'course_user')
            ->wherePivot('access_origin', 'manual')
            ->withPivot([
                'enrolled_at',
                'completed_at',
                'progress',
                'purchased_plan_index',
                'access_origin',
                'granted_by',
                'manual_granted_at',
            ])
            ->withTimestamps();
    }

    /**
     * Relationship: Course modules (curriculum structure).
     */
    public function modules()
    {
        return $this->hasMany(CourseModule::class)->orderBy('position');
    }

    /**
     * Relationship: All lessons through modules (for counting).
     */
    public function lessons()
    {
        return $this->hasManyThrough(CourseLesson::class, CourseModule::class, 'course_id', 'module_id');
    }

    /**
     * Relationship: All comments and reviews for this course.
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * Relationship: Course reviews (comments with ratings).
     */
    public function reviews(): MorphMany
    {
        return $this->comments()
            ->root()
            ->whereNotNull('rating')
            ->where('status', 'approved')
            ->latest();
    }

    /**
     * Relationship: Packages this course belongs to.
     */
    public function packages()
    {
        return $this->belongsToMany(CoursePackage::class, 'course_package_course')
            ->withPivot('position');
    }

    /**
     * Relationship: Course enrollments.
     */
    public function enrollments()
    {
        return $this->belongsToMany(User::class, 'course_user')
            ->withPivot('enrolled_at', 'completed_at', 'progress', 'purchased_plan_index', 'access_origin', 'granted_by', 'manual_granted_at')
            ->withTimestamps();
    }

    /**
     * Relationship: Course announcements.
     */
    public function announcements()
    {
        return $this->hasMany(CourseAnnouncement::class)->orderBy('created_at', 'desc');
    }

    /**
     * Relationship: Course email campaigns.
     */
    public function emailCampaigns()
    {
        return $this->hasMany(CourseEmailCampaign::class)->orderBy('created_at', 'desc');
    }

    /**
     * Check if a user can access a specific lesson based on their purchased plan.
     *
     * @param  User|null  $user
     * @param  CourseLesson  $lesson
     * @return array ['can_access' => bool, 'required_plan' => array|null, 'user_plan' => array|null]
     */
    public function canUserAccessLesson($user, $lesson): array
    {
        // If pricing is not "plans", allow access (one-time or subscription)
        if ($this->pricing_type !== 'plans') {
            return ['can_access' => true, 'required_plan' => null, 'user_plan' => null];
        }

        // If user is not logged in
        if (! $user) {
            return ['can_access' => false, 'required_plan' => $this->getMainPlan(), 'user_plan' => null];
        }

        // Get user's enrollment for this course
        $enrollment = $this->enrolledStudents()->where('user_id', $user->id)->first();

        if (! $enrollment) {
            return ['can_access' => false, 'required_plan' => $this->getMainPlan(), 'user_plan' => null];
        }

        $purchasedPlanIndex = $enrollment->pivot->purchased_plan_index;

        // If no plan index (might be old enrollment or free), grant full access
        if ($purchasedPlanIndex === null) {
            return ['can_access' => true, 'required_plan' => null, 'user_plan' => null];
        }

        $plans = $this->plans ?? [];
        $purchasedPlan = $plans[$purchasedPlanIndex] ?? null;

        // If user has the main plan, grant full access
        if ($purchasedPlan && ($purchasedPlan['is_main'] ?? false)) {
            return ['can_access' => true, 'required_plan' => null, 'user_plan' => $purchasedPlan];
        }

        // Get lesson's required plan from access_level (e.g., "plan_0", "plan_1")
        $lessonAccessLevel = $lesson->access_level ?? 'basic';

        // If lesson is basic/free, grant access
        if ($lessonAccessLevel === 'basic' || $lessonAccessLevel === 'free') {
            return ['can_access' => true, 'required_plan' => null, 'user_plan' => $purchasedPlan];
        }

        // Parse required plan index from access_level (e.g., "plan_1" => 1)
        $requiredPlanIndex = null;
        if (preg_match('/^plan_(\d+)$/', $lessonAccessLevel, $matches)) {
            $requiredPlanIndex = (int) $matches[1];
        }

        // If we couldn't parse the plan index, deny access
        if ($requiredPlanIndex === null) {
            return ['can_access' => false, 'required_plan' => $this->getMainPlan(), 'user_plan' => $purchasedPlan];
        }

        $requiredPlan = $plans[$requiredPlanIndex] ?? null;
        $purchasedPrice = (float) ($purchasedPlan['price'] ?? 0);
        $requiredPrice = (float) ($requiredPlan['price'] ?? 0);

        // User can access if their plan price >= required plan price
        $canAccess = $purchasedPrice >= $requiredPrice;

        return [
            'can_access' => $canAccess,
            'required_plan' => $canAccess ? null : $requiredPlan,
            'user_plan' => $purchasedPlan,
            'main_plan' => $this->getMainPlan(),
        ];
    }

    /**
     * Get the main plan (unlocks all lessons).
     */
    public function getMainPlan(): ?array
    {
        if (! $this->plans || ! is_array($this->plans)) {
            return null;
        }

        foreach ($this->plans as $index => $plan) {
            if ($plan['is_main'] ?? false) {
                return array_merge($plan, ['index' => $index]);
            }
        }

        // If no main plan, return the highest priced one
        $maxPrice = 0;
        $maxPlan = null;
        foreach ($this->plans as $index => $plan) {
            if (($plan['price'] ?? 0) > $maxPrice) {
                $maxPrice = $plan['price'];
                $maxPlan = array_merge($plan, ['index' => $index]);
            }
        }

        return $maxPlan;
    }

    /**
     * Get promo video URL (supports both direct URL and file path).
     */
    public function getPromoVideoUrlFullAttribute(): ?string
    {
        if ($this->promo_video_url) {
            return $this->promo_video_url;
        }

        if (! $this->promo_video_path) {
            return null;
        }

        $bunnyActive = Setting::get('bunny_active');
        if ($bunnyActive) {
            $pullZone = rtrim(Setting::get('bunny_pull_zone'), '/');
            if (! empty($pullZone)) {
                return $pullZone.'/'.ltrim($this->promo_video_path, '/');
            }
        }

        return asset('storage/'.$this->promo_video_path);
    }
}
