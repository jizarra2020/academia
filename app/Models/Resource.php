<?php

namespace App\Models;

use App\Services\FileUploadService;
use App\Support\CurrencyManager;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Resource extends Model
{
    use HasFactory;

    // Status constants
    const STATUS_DRAFT = 'draft';

    const STATUS_PENDING = 'pending';

    const STATUS_ACTIVE = 'active';

    const STATUS_REJECTED = 'rejected';

    const STATUS_HIDDEN = 'hidden';

    public static function getStatuses(): array
    {
        return [
            self::STATUS_DRAFT => 'Borrador',
            self::STATUS_PENDING => 'En Revisión',
            self::STATUS_ACTIVE => 'Publicado',
            self::STATUS_REJECTED => 'Rechazado',
            self::STATUS_HIDDEN => 'Oculto',
        ];
    }

    protected $guarded = ['id'];

    // Note: is_vip column is deprecated - VIP access is determined by plan type, not resource flag

    protected $casts = [
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'slug_locked_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($resource) {
            if (empty($resource->slug)) {
                $resource->slug = static::generateSlug($resource->title);
            }
        });

        static::updating(function ($resource) {
            // Eliminar imagen anterior si fue cambiada
            if ($resource->isDirty('image_path')) {
                $oldImage = $resource->getOriginal('image_path');
                if ($oldImage) {
                    $shouldDelete = true;
                    // Si es un borrador, no borrar la imagen si el padre todavía la está usando
                    if ($resource->parent_id) {
                        $parent = static::find($resource->parent_id);
                        if ($parent && $parent->image_path === $oldImage) {
                            $shouldDelete = false;
                        }
                    }
                    if ($shouldDelete) {
                        $fileService = new FileUploadService;
                        $fileService->delete($oldImage);
                    }
                }
            }

            if ($resource->slug_locked_at && $resource->isDirty('slug')) {
                $resource->slug = $resource->getOriginal('slug');

                return;
            }

            if ($resource->isDirty('slug') && ! $resource->slug_locked_at) {
                $resource->slug = static::generateSlug($resource->slug, $resource->id);

                return;
            }

            if ($resource->isDirty('title') && ! $resource->isDirty('slug') && ! $resource->slug_locked_at) {
                $resource->slug = static::generateSlug($resource->title, $resource->id);
            }
        });

        static::deleting(function ($resource) {
            $fileService = new FileUploadService;
            // Delete main image if it exists
            if ($resource->image_path) {
                $shouldDelete = true;
                if ($resource->parent_id) {
                    $parent = static::find($resource->parent_id);
                    if ($parent && $parent->image_path === $resource->image_path) {
                        $shouldDelete = false;
                    }
                }
                if ($shouldDelete) {
                    $fileService->delete($resource->image_path);
                }
            }
            // Delete all related files to trigger their deleting events
            foreach ($resource->files as $file) {
                $file->delete();
            }
        });
    }

    public static function generateSlug(string $value, ?int $excludeId = null): string
    {
        $slug = Str::slug($value);
        $originalSlug = $slug !== '' ? $slug : 'recurso';
        $slug = $originalSlug;
        $counter = 1;

        $query = static::query()->where('slug', $slug);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        while ($query->exists()) {
            $slug = $originalSlug.'-'.$counter;
            $counter++;

            $query = static::query()->where('slug', $slug);

            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }

        return $slug;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function type()
    {
        return $this->belongsTo(ResourceType::class, 'resource_type_id');
    }

    public function category()
    {
        return $this->belongsTo(ResourceCategory::class, 'resource_category_id');
    }

    public function usage()
    {
        return $this->belongsTo(ResourceUsage::class, 'resource_usage_id');
    }

    public function license()
    {
        return $this->belongsTo(ResourceLicense::class, 'resource_license_id');
    }

    public function specValues()
    {
        return $this->hasMany(ResourceSpecValue::class);
    }

    public function files()
    {
        return $this->hasMany(ResourceFile::class);
    }

    public function passwords()
    {
        return $this->hasMany(ResourcePassword::class);
    }

    public function videos()
    {
        return $this->hasMany(ResourceVideo::class);
    }

    public function changelogs()
    {
        return $this->hasMany(ResourceChangelog::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get the image URL accessor.
     */
    public function getImageUrlAttribute()
    {
        if (! $this->image_path) {
            return null;
        }

        // Check if it's already a full URL
        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        $bunnyActive = Setting::get('bunny_active');
        if ($bunnyActive) {
            $pullZone = rtrim(Setting::get('bunny_pull_zone', ''), '/');

            return $pullZone.'/'.ltrim($this->image_path, '/');
        }

        return Storage::url($this->image_path);
    }

    // Helper to get a specific spec value by spec name/label if needed
    public function getSpecValue($label)
    {
        // $this->specValues should be eager loaded with 'spec'
        $specVal = $this->specValues->first(function ($item) use ($label) {
            return $item->spec && $item->spec->label === $label;
        });

        return $specVal ? $specVal->value : null;
    }

    public function getSpecValueById($specId)
    {
        $specVal = $this->specValues->where('resource_spec_id', $specId)->first();

        return $specVal ? $specVal->value : null;
    }

    public function getSpecUrlValueById($specId)
    {
        $specVal = $this->specValues->where('resource_spec_id', $specId)->first();

        return $specVal ? $specVal->url_value : null;
    }

    public function getFormattedPriceAttribute(): string
    {
        if ((float) ($this->price ?? 0) <= 0) {
            return 'Gratis';
        }

        return CurrencyManager::formatConverted($this->price);
    }

    public function getFormattedRegularPriceAttribute(): string
    {
        if ((float) ($this->regular_price ?? 0) <= 0) {
            return 'Gratis';
        }

        return CurrencyManager::formatConverted($this->regular_price);
    }

    /**
     * Get the admin who reviewed this resource
     */
    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // ===== Status Helper Methods =====

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isHidden(): bool
    {
        return $this->status === self::STATUS_HIDDEN;
    }

    /**
     * Check if resource can be submitted for review (draft or rejected)
     */
    public function canBeSubmitted(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_REJECTED]);
    }

    /**
     * Check if resource can request an update review (active)
     */
    public function canRequestUpdate(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Get the status label in Spanish
     */
    public function getStatusLabelAttribute(): string
    {
        return self::getStatuses()[$this->status] ?? $this->status;
    }

    /**
     * Get the submit button text based on current status
     */
    public function getSubmitButtonTextAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'Publicar',
            self::STATUS_REJECTED => 'Volver a enviar',
            self::STATUS_ACTIVE => 'Publicar actualización',
            self::STATUS_PENDING => 'En revisión',
            self::STATUS_HIDDEN => 'Solicitar reactivación',
            default => 'Guardar'
        };
    }

    public function parent()
    {
        return $this->belongsTo(Resource::class, 'parent_id');
    }

    public function draft()
    {
        return $this->hasOne(Resource::class, 'parent_id')->where('status', '!=', 'active');
    }
}
