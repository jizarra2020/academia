<?php

namespace App\Models;

use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, TwoFactorAuthenticatable;

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'surname',
        'email',
        'username',
        'username_changed',
        'password',
        'bio',
        'phone',
        'phone_code',
        'country',
        'location',
        'profile_photo_path',
        'status',
        'auto_publish',
        'plan_id',
        'email_verified_at',
        'affiliate_status',
        'affiliate_level_id',
        'sponsor_id',
        'referral_code',
        'google_id',
        'facebook_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Boot the model to generate referral code on creation.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {

            if (empty($user->referral_code)) {
                $user->referral_code = static::generateUniqueReferralCode();
            }

            if (is_null($user->sponsor_id)) {
                $defaultSponsorId = Setting::get('default_sponsor_id', 6);
                if (static::count() > 0 && static::where('id', $defaultSponsorId)->exists()) {
                    $user->sponsor_id = $defaultSponsorId;
                }
            }
        });
    }

    /**
     * Genera un código de referido único de 8 caracteres
     */
    public static function generateUniqueReferralCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (static::where('referral_code', $code)->exists());

        return $code;
    }

    /**
     * Patrocinador del usuario (quien lo refirió)
     */
    public function sponsor()
    {
        return $this->belongsTo(User::class, 'sponsor_id');
    }

    /**
     * Usuarios referidos por este usuario
     */
    public function referrals()
    {
        return $this->hasMany(User::class, 'sponsor_id');
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function affiliateLevel()
    {
        return $this->belongsTo(AffiliateLevel::class);
    }

    public function achievements()
    {
        return $this->belongsToMany(Achievement::class, 'user_achievements')->withPivot('awarded_at');
    }

    public function getRoleAttribute()
    {
        return $this->getRoleNames()->first() ?? 'user';
    }

    public function currentPlan()
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'course_user')
            ->withPivot('enrolled_at', 'progress', 'completed_at', 'last_accessed_at', 'last_lesson_id', 'purchased_plan_index', 'access_origin', 'granted_by', 'manual_granted_at')
            ->withTimestamps();
    }

    public function completedCourseLessons()
    {
        return $this->belongsToMany(CourseLesson::class, 'lesson_user', 'user_id', 'lesson_id')
            ->withPivot('course_id', 'completed_at')
            ->withTimestamps();
    }

    public function getProfilePhotoUrlAttribute()
    {
        if (! $this->profile_photo_path) {
            return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&color=FCD34D&background=1F2937';
        }

        if (Str::startsWith($this->profile_photo_path, ['http://', 'https://'])) {
            return $this->profile_photo_path;
        }

        $bunnyActive = Setting::get('bunny_active');
        if ($bunnyActive) {
            $pullZone = rtrim(Setting::get('bunny_pull_zone'), '/');
            if (! empty($pullZone)) {
                return $pullZone.'/'.ltrim($this->profile_photo_path, '/');
            }

            return Storage::disk('bunny')->url($this->profile_photo_path);
        }

        return asset('storage/'.$this->profile_photo_path);
    }

    /**
     * Obtener el enlace de referido del usuario
     */
    public function getReferralLinkAttribute(): string
    {
        return url('/ref/'.$this->referral_code);
    }

    /**
     * Obtener la URL del perfil público usando username o ID
     */
    public function getProfileUrlAttribute(): string
    {
        if ($this->username) {
            return route('profile.public', $this->username);
        }

        return route('profile.public', $this->id);
    }

    /**
     * Courses created by this user as an instructor
     */
    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    /**
     * Transactions where this user is the seller (instructor/partner)
     */
    public function transactionsAsSeller()
    {
        return $this->hasMany(Transaction::class, 'seller_id');
    }

    public function partnerProfile()
    {
        return $this->hasOne(PartnerProfile::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function resources()
    {
        return $this->hasMany(Resource::class);
    }

    public function prompts()
    {
        return $this->hasMany(Prompt::class);
    }

    public function posts()
    {
        return $this->hasMany(BlogPost::class);
    }

    /**
     * Follow relationship - Users following this user
     */
    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'followed_id', 'follower_id')->withTimestamps();
    }

    /**
     * Follow relationship - Users this user is following
     */
    public function following()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'followed_id')->withTimestamps();
    }

    /**
     * Check if this user is following another user
     */
    public function isFollowing(User $user)
    {
        return $this->following()->where('followed_id', $user->id)->exists();
    }

    // Rate Limiting Methods
    // ==========================================

    /**
     * Obtener el plan actual del usuario (con fallback a plan gratuito)
     */
    public function getActivePlan(): ?Plan
    {

        if ($this->currentPlan) {
            return $this->currentPlan;
        }

        return Plan::where('id', 1)
            ->orWhere(function ($q) {
                $q->where('type', 'subscription')
                    ->where('price', 0);
            })
            ->first();
    }

    /**
     * Contar descargas realizadas hoy
     */
    public function getTodayDownloadCount(): int
    {
        return DownloadToken::where('user_id', $this->id)
            ->whereDate('created_at', today())
            ->count();
    }

    /**
     * Obtener límite diario de descargas
     */
    public function getDailyDownloadLimit(): int
    {
        $plan = $this->getActivePlan();

        return $plan ? $plan->getDailyDownloadLimit() : 5;
    }

    /**
     * Verificar si tiene descargas ilimitadas
     */
    public function hasUnlimitedDownloads(): bool
    {
        $plan = $this->getActivePlan();

        return $plan ? $plan->hasUnlimitedDownloads() : false;
    }

    /**
     * Obtener descargas restantes hoy
     */
    public function getRemainingDownloads(): int
    {
        if ($this->hasUnlimitedDownloads()) {
            return -1;
        }

        $limit = $this->getDailyDownloadLimit();
        $used = $this->getTodayDownloadCount();

        return max(0, $limit - $used);
    }

    /**
     * Verificar si puede descargar
     */
    public function canDownload(): bool
    {
        if ($this->hasUnlimitedDownloads()) {
            return true;
        }

        return $this->getRemainingDownloads() > 0;
    }

    /**
     * Obtener tiempo hasta reset (medianoche)
     */
    public function getTimeUntilDownloadReset(): array
    {
        $now = now();
        $midnight = $now->copy()->addDay()->startOfDay();
        $diff = $now->diff($midnight);

        return [
            'hours' => $diff->h,
            'minutes' => $diff->i,
            'seconds' => $diff->s,
            'total_seconds' => $midnight->diffInSeconds($now),
        ];
    }

    /**
     * Verificar si puede saltar el countdown
     */
    public function canSkipCountdown(): bool
    {
        $plan = $this->getActivePlan();

        return $plan ? $plan->canSkipCountdown() : false;
    }

    // ==========================================
    // Prompt Rate Limiting
    // ==========================================

    /**
     * Contar prompts copiados hoy
     */
    public function getTodayPromptCount(): int
    {
        return PromptAccess::getTodayCopyCount($this->id);
    }

    /**
     * Obtener límite diario de prompts (copias únicas)
     */
    public function getDailyPromptLimit(): int
    {
        $plan = $this->getActivePlan();

        return $plan ? $plan->getDailyPromptLimit() : 3;
    }

    /**
     * Verificar si tiene prompts ilimitados
     */
    public function hasUnlimitedPrompts(): bool
    {
        $plan = $this->getActivePlan();

        return $plan ? $plan->hasUnlimitedPrompts() : false;
    }

    /**
     * Obtener prompts restantes hoy
     */
    public function getRemainingPrompts(): int
    {
        if ($this->hasUnlimitedPrompts()) {
            return -1; // -1 = ilimitado
        }

        $limit = $this->getDailyPromptLimit();
        $used = PromptAccess::getTodayUniquePromptsCopied($this->id);

        return max(0, $limit - $used);
    }

    /**
     * Verificar si puede copiar un prompt (nuevo)
     */
    public function canCopyPrompt(int $promptId): bool
    {
        if ($this->hasUnlimitedPrompts()) {
            return true;
        }

        if (PromptAccess::hasAccessedToday($this->id, $promptId, 'copy')) {
            return true;
        }

        return $this->getRemainingPrompts() > 0;
    }

    /**
     * Verificar si ya copió este prompt específico hoy
     */
    public function hasAlreadyCopiedPrompt(int $promptId): bool
    {
        return PromptAccess::hasAccessedToday($this->id, $promptId, 'copy');
    }

    // ==========================================
    // Acceso VIP y Categorías
    // ==========================================

    /**
     * Verificar si tiene acceso a contenido VIP
     */
    public function hasAccessToVip(): bool
    {
        $plan = $this->getActivePlan();

        return $plan ? $plan->hasAccessToVip() : false;
    }

    /**
     * Verificar si tiene acceso a una categoría de recursos
     */
    public function hasAccessToCategory(int $categoryId): bool
    {
        $plan = $this->getActivePlan();

        // Sin plan = solo categorías sin restricción
        if (! $plan) {
            return true; // Por defecto permitir
        }

        return $plan->hasAccessToCategory($categoryId);
    }

    /**
     * Verificar si puede descargar un recurso específico
     *
     * Lógica:
     * - Recursos GRATIS: Solo aplica límite diario
     * - Recursos DE PAGO: Requiere compra individual O plan con categoría incluida
     * - Recursos VIP: Requiere plan con access_vip
     */
    public function canDownloadResource(\App\Models\Resource $resource): array
    {
        // 1. Verificar límite diario (aplica a todos)
        if (! $this->canDownload()) {
            return [
                'allowed' => false,
                'reason' => 'limit_reached',
                'message' => 'Has alcanzado tu límite de descargas diarias.',
            ];
        }

        // 2. Si el recurso es GRATIS, solo aplica el límite (ya verificado arriba)
        $isPaid = $resource->regular_price > 0;

        if (! $isPaid) {
            // Recurso gratis - permitido (límite ya verificado)
            return [
                'allowed' => true,
                'reason' => null,
                'message' => null,
            ];
        }

        // 3. Recurso de PAGO - verificar acceso
        // Nota: Ya no se usa is_vip del recurso. El acceso VIP se determina por el tipo de plan.
        // Planes VIP tienen acceso a todas las categorías via hasAccessToCategory()

        // 3b. Verificar si compró el recurso individualmente
        $hasPurchased = $this->hasPurchasedResource($resource->id);
        if ($hasPurchased) {
            return [
                'allowed' => true,
                'reason' => null,
                'message' => null,
            ];
        }

        // 3c. Verificar si el recurso está vinculado a un curso (como enrollment) y el usuario tiene acceso
        $courseLessons = CourseLesson::where('download_resource_id', $resource->id)
            ->where(function ($q) {
                $q->where('download_mode', 'enrollment')
                    ->orWhereNull('download_mode')
                    ->orWhere('download_mode', '!=', 'recommendation');
            })->get();

        foreach ($courseLessons as $lesson) {
            $course = $lesson->course;
            if ($course) {
                // Permitir si es admin, dueño del curso, o estudiante inscrito
                if ($this->hasRole('admin') || $this->hasRole('super-admin') || $course->user_id === $this->id) {
                    return ['allowed' => true, 'reason' => null, 'message' => null];
                }

                if ($this->enrolledCourses()->where('courses.id', $course->id)->exists()) {
                    return ['allowed' => true, 'reason' => null, 'message' => null];
                }
            }
        }

        // 3d. Verificar si tiene plan con la categoría incluida
        $categoryId = $resource->resource_category_id; // Note: Resource model uses resource_category_id
        if ($categoryId) {
            $category = ResourceCategory::find($categoryId);

            if ($category) {
                // Check both the direct category AND its parent if it exists
                // This allows subcategories to be covered by parent category permissions
                $categoriesToCheck = [$categoryId];

                if ($category->parent_id) {
                    $categoriesToCheck[] = $category->parent_id;
                }

                foreach ($categoriesToCheck as $catId) {
                    if ($this->hasAccessToCategory($catId)) {
                        // La categoría está incluida en el plan
                        return [
                            'allowed' => true,
                            'reason' => null,
                            'message' => null,
                        ];
                    }
                }
            }
        }

        // 4. No tiene acceso - debe comprar o mejorar plan
        return [
            'allowed' => false,
            'reason' => 'purchase_required',
            'message' => 'Este recurso es de pago. Puedes comprarlo o mejorar tu plan para incluir esta categoría.',
        ];
    }

    /**
     * Verificar si el usuario ha comprado un recurso específico
     */
    public function hasPurchasedResource(int $resourceId): bool
    {
        return Transaction::where('user_id', $this->id)
            ->where('item_type', 'resource')
            ->where('item_id', $resourceId)
            ->where('status', 'completed')
            ->exists();
    }
}
