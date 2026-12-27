<?php

namespace App\Models;

use App\Support\CurrencyManager;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Prompt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ai_model_id',
        'category_id',
        'title',
        'slug',
        'description',
        'prompt_text',
        'instructions',
        'parameters',
        'price',
        'status',
        'image_path',
        'usage_count',
        // Note: is_vip column removed - VIP access is determined by plan type
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'usage_count' => 'integer',
        'parameters' => 'array',
    ];

    /**
     * Boot the model to auto-generate slug on creation.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($prompt) {
            if (empty($prompt->slug)) {
                $prompt->slug = static::generateSlug($prompt->title);
            }
        });

        static::updating(function ($prompt) {
            if ($prompt->isDirty('title') && ! $prompt->isDirty('slug')) {
                $prompt->slug = static::generateSlug($prompt->title, $prompt->id);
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
     * Generate URL for any file path (handling CDN).
     */
    public function fileUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $bunnyActive = Setting::get('bunny_active');
        if ($bunnyActive) {
            $pullZone = rtrim(Setting::get('bunny_pull_zone', ''), '/');

            return $pullZone.'/'.ltrim($path, '/');
        }

        return Storage::url($path);
    }

    /**
     * Get the image URL accessor.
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
        if ($bunnyActive) {
            $pullZone = rtrim(Setting::get('bunny_pull_zone', ''), '/');

            return $pullZone.'/'.ltrim($this->image_path, '/');
        }

        return Storage::url($this->image_path);
    }

    /**
     * Get status badge info.
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'active', 'published' => ['text' => 'Publicado', 'color' => 'green'],
            'pending' => ['text' => 'En Revisión', 'color' => 'yellow'],
            'draft' => ['text' => 'Borrador', 'color' => 'gray'],
            'rejected', 'suspended' => ['text' => 'Rechazado', 'color' => 'red'],
            default => ['text' => ucfirst($this->status), 'color' => 'gray'],
        };
    }

    /**
     * Get pricing display.
     */
    public function getPriceDisplayAttribute(): string
    {
        if ($this->price <= 0) {
            return 'Gratis';
        }

        return CurrencyManager::formatConverted($this->price);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function aiModel()
    {
        return $this->belongsTo(AiModel::class, 'ai_model_id');
    }

    /**
     * Alias for aiModel() - backwards compatibility.
     */
    public function model()
    {
        return $this->aiModel();
    }

    public function category()
    {
        return $this->belongsTo(PromptCategory::class, 'category_id');
    }

    public function images()
    {
        return $this->hasMany(PromptImage::class);
    }

    /**
     * Get the comments for the prompt.
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * Scope for current user's prompts.
     */
    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
