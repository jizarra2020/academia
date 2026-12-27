<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CoursePackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'subtitle',
        'description',
        'image_path',
        'duration',
        'level',
        'language',
        'requirements',
        'learning_points',
        'faqs',
        'includes',
        'price',
        'sale_price',
        'pricing_type',
        'include_in_vip',
        'subscription_monthly',
        'subscription_quarterly',
        'subscription_yearly',
        'plans',
        'is_free',
        'is_vip',
        'status',
        'is_active',
        'community_link',
        'promo_video_url',
        'promo_video_path',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'subscription_monthly' => 'decimal:2',
        'subscription_quarterly' => 'decimal:2',
        'subscription_yearly' => 'decimal:2',
        'requirements' => 'array',
        'learning_points' => 'array',
        'faqs' => 'array',
        'includes' => 'array',
        'plans' => 'array',
        'is_active' => 'boolean',
        'include_in_vip' => 'boolean',
        'is_free' => 'boolean',
        'is_vip' => 'boolean',
    ];

    /**
     * Boot the model to auto-generate slug.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($package) {
            if (empty($package->slug)) {
                $package->slug = static::generateSlug($package->title);
            }
        });

        static::updating(function ($package) {
            if ($package->isDirty('title') && ! $package->isDirty('slug')) {
                $package->slug = static::generateSlug($package->title, $package->id);
            }
        });
    }

    /**
     * Generate a unique URL-friendly slug with Spanish transliteration.
     */
    public static function generateSlug(string $title, ?int $excludeId = null): string
    {
        $transliteration = [
            'á' => 'a', 'à' => 'a', 'ä' => 'a', 'â' => 'a', 'ã' => 'a',
            'é' => 'e', 'è' => 'e', 'ë' => 'e', 'ê' => 'e',
            'í' => 'i', 'ì' => 'i', 'ï' => 'i', 'î' => 'i',
            'ó' => 'o', 'ò' => 'o', 'ö' => 'o', 'ô' => 'o', 'õ' => 'o',
            'ú' => 'u', 'ù' => 'u', 'ü' => 'u', 'û' => 'u',
            'ñ' => 'n', 'ç' => 'c',
            'Á' => 'a', 'À' => 'a', 'Ä' => 'a', 'Â' => 'a', 'Ã' => 'a',
            'É' => 'e', 'È' => 'e', 'Ë' => 'e', 'Ê' => 'e',
            'Í' => 'i', 'Ì' => 'i', 'Ï' => 'i', 'Î' => 'i',
            'Ó' => 'o', 'Ò' => 'o', 'Ö' => 'o', 'Ô' => 'o', 'Õ' => 'o',
            'Ú' => 'u', 'Ù' => 'u', 'Ü' => 'u', 'Û' => 'u',
            'Ñ' => 'n', 'Ç' => 'c',
        ];

        $slug = Str::slug(strtr($title, $transliteration));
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

    // ==========================================
    // Relationships
    // ==========================================

    /**
     * Package belongs to a partner (user).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Package category.
     */
    public function category()
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    /**
     * Courses included in this package.
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_package_course')
            ->withPivot('position')
            ->orderByPivot('position');
    }

    // ==========================================
    // Scopes
    // ==========================================

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->where('is_active', true);
    }

    // ==========================================
    // Accessors
    // ==========================================

    /**
     * Get the image URL (BunnyCDN or local).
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
     * Get the effective selling price.
     */
    public function getDisplayPriceAttribute(): float
    {
        if ($this->sale_price && $this->sale_price > 0) {
            return (float) $this->sale_price;
        }

        return (float) $this->price;
    }

    /**
     * Sum of individual course prices for comparison.
     */
    public function getTotalOriginalPriceAttribute(): float
    {
        return (float) $this->courses->sum('display_price');
    }

    /**
     * Discount percentage vs buying courses individually.
     */
    public function getDiscountPercentAttribute(): int
    {
        $original = $this->total_original_price;

        if ($original <= 0) {
            return 0;
        }

        $saving = $original - $this->display_price;

        if ($saving <= 0) {
            return 0;
        }

        return (int) round(($saving / $original) * 100);
    }

    /**
     * Status badge for UI display.
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'published' => ['text' => 'Publicado', 'bg' => 'bg-green-500', 'text_color' => 'text-white'],
            'pending' => ['text' => 'En Revisión', 'bg' => 'bg-blue-500', 'text_color' => 'text-white'],
            'draft' => ['text' => 'Borrador', 'bg' => 'bg-yellow-500', 'text_color' => 'text-black'],
            'rejected' => ['text' => 'Rechazado', 'bg' => 'bg-red-500', 'text_color' => 'text-white'],
            default => ['text' => 'Desconocido', 'bg' => 'bg-gray-500', 'text_color' => 'text-white'],
        };
    }
}
