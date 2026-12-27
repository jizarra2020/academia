<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Comment extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'user_id',
        'commentable_type',
        'commentable_id',
        'content',
        'rating',
        'status',
        'parent_id',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(CommentLike::class);
    }

    public function isLikedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->likes()->where('user_id', $user->id)->exists();
    }

    public function isReply(): bool
    {
        return ! is_null($this->parent_id);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeWithReviews($query)
    {
        return $query->whereNotNull('rating');
    }

    public function scopeWithoutReviews($query)
    {
        return $query->whereNull('rating');
    }

    public function scopeOfType($query, $type)
    {
        $typeMap = [
            'course' => 'App\\Models\\Course',
            'blog' => 'App\\Models\\BlogPost',
            'service' => 'App\\Models\\Service',
            'prompt' => 'App\\Models\\Prompt',
            'resource' => 'App\\Models\\Resource',
            'lesson' => 'App\\Models\\CourseLesson',
        ];

        if (isset($typeMap[$type])) {
            return $query->where('commentable_type', $typeMap[$type]);
        }

        return $query;
    }

    public function isReview(): bool
    {
        return $this->rating !== null;
    }

    public function commentableLabel(): string
    {
        return match ($this->commentable_type) {
            Course::class => 'Curso',
            BlogPost::class => 'Blog',
            Service::class => 'Servicio',
            Prompt::class => 'Prompt',
            Resource::class => 'Recurso',
            CourseLesson::class => 'Lección',
            default => 'Contenido',
        };
    }

    public static function blockedWords(): array
    {
        $raw = (string) Setting::get('comments_blocked_words', '');

        return collect(preg_split('/[\r\n,;]+/', $raw) ?: [])
            ->map(fn (string $word) => trim(mb_strtolower($word)))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public static function containsBlockedWord(string $content): bool
    {
        $normalizedContent = mb_strtolower($content);

        foreach (self::blockedWords() as $word) {
            if ($word !== '' && str_contains($normalizedContent, $word)) {
                return true;
            }
        }

        return false;
    }

    public static function moderationStatusFor(string $content): string
    {
        return self::containsBlockedWord($content)
            ? self::STATUS_PENDING
            : self::STATUS_APPROVED;
    }
}
