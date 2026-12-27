<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Service extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $appends = ['image_url', 'status_badge', 'promo_video_url_full'];

    protected $casts = [
        'includes' => 'array',
        'slug_locked_at' => 'datetime',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function relatedCourse(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'related_course_id');
    }

    public function packages(): HasMany
    {
        return $this->hasMany(ServicePackage::class)->orderBy('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(ServiceFaq::class)->orderBy('sort_order');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ServiceImage::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function reviews(): MorphMany
    {
        return $this->comments()
            ->whereNotNull('rating')
            ->whereNull('parent_id')
            ->where('status', Comment::STATUS_APPROVED)
            ->latest();
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'public');
    }

    /**
     * Get image URL (supports BunnyCDN or local storage).
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        $bunnyActive = Setting::get('bunny_active');
        $pullZone = rtrim(Setting::get('bunny_pull_zone'), '/');

        if ($bunnyActive && $pullZone) {
            return $pullZone.'/'.ltrim($this->image_path, '/');
        }

        return asset('storage/'.$this->image_path);
    }

    /**
     * Get promo video URL (supports external URLs, Bunny Stream embeds or local files).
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
        $pullZone = rtrim(Setting::get('bunny_pull_zone'), '/');

        if ($bunnyActive && $pullZone) {
            return $pullZone.'/'.ltrim($this->promo_video_path, '/');
        }

        return asset('storage/'.$this->promo_video_path);
    }

    /**
     * Get status badge for UI display.
     * User statuses: draft, public, hidden
     * Admin statuses: pending, suspended, rejected
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'public' => ['text' => 'Público', 'color' => 'green'],
            'draft' => ['text' => 'Borrador', 'color' => 'gray'],
            'hidden' => ['text' => 'Oculto', 'color' => 'yellow'],
            'pending' => ['text' => 'Pendiente', 'color' => 'orange'],
            'suspended' => ['text' => 'Suspendido', 'color' => 'red'],
            'rejected' => ['text' => 'Rechazado', 'color' => 'red'],
            default => ['text' => 'Borrador', 'color' => 'gray'],
        };
    }
}
