<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogPost extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'excerpt',
        'tags',
        'content',
        'image_path',
        'status',
        'views',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    /**
     * Get the user that owns the blog post
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category of the blog post
     */
    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    /**
     * Get the comments for the blog post.
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * Scope for published posts
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope for pending posts
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for draft posts
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope for rejected posts
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Get the image URL attribute.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        // Check if it's already a full URL
        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        // Use Bunny CDN if active
        $bunnyActive = Setting::get('bunny_active', false);
        if ($bunnyActive) {
            $pullZone = rtrim(Setting::get('bunny_pull_zone', ''), '/');

            return $pullZone.'/'.ltrim($this->image_path, '/');
        }

        return asset('storage/'.$this->image_path);
    }
}
