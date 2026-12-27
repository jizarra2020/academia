<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CourseCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'image_path',
    ];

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

    public function parent()
    {
        return $this->belongsTo(CourseCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(CourseCategory::class, 'parent_id');
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'category_id');
    }

    public function packages()
    {
        return $this->hasMany(CoursePackage::class, 'category_id');
    }
}
