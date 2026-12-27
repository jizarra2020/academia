<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CourseLesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'title',
        'type',
        'description',
        'content',
        'video_url',
        'video_path',
        'duration',
        'access_level',
        'resources',
        'position',
        'is_published',
        'download_type',
        'download_url',
        'download_resource_id',
        'download_mode',
        'article_type',
        'article_blog_id',
    ];

    protected $casts = [
        'resources' => 'array',
        'duration' => 'integer',
        'position' => 'integer',
        'is_published' => 'boolean',
    ];

    /**
     * Get the module that owns this lesson.
     */
    public function module()
    {
        return $this->belongsTo(CourseModule::class, 'module_id');
    }

    /**
     * Get the course through the module.
     */
    public function course()
    {
        return $this->hasOneThrough(Course::class, CourseModule::class, 'id', 'id', 'module_id', 'course_id');
    }

    /**
     * Get the download resource if linked to the library.
     */
    public function downloadResource()
    {
        return $this->belongsTo(Resource::class, 'download_resource_id');
    }

    /**
     * Get the blog post if linked as an article.
     */
    public function blogPost()
    {
        return $this->belongsTo(BlogPost::class, 'article_blog_id');
    }

    /**
     * Get all of the lesson's comments.
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * Get type icon based on lesson type.
     */
    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'video' => 'play-circle',
            'text' => 'document-text',
            'quiz' => 'help-circle',
            'download' => 'download',
            default => 'document',
        };
    }

    /**
     * Get type color based on lesson type.
     */
    public function getTypeColorAttribute(): string
    {
        return match ($this->type) {
            'video' => 'blue',
            'text' => 'purple',
            'quiz' => 'orange',
            'download' => 'green',
            default => 'gray',
        };
    }

    /**
     * Get access level badge.
     */
    public function getAccessBadgeAttribute(): array
    {
        return match ($this->access_level) {
            'free' => ['text' => 'Gratuito', 'color' => 'green'],
            'basic' => ['text' => 'Plan Básico', 'color' => 'gold'],
            'premium' => ['text' => 'Premium', 'color' => 'purple'],
            default => ['text' => 'Desconocido', 'color' => 'gray'],
        };
    }

    /**
     * Get formatted duration.
     */
    public function getFormattedDurationAttribute(): string
    {
        if (! $this->duration) {
            return '0:00';
        }
        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;

        return sprintf('%d:%02d', $minutes, $seconds);
    }

    /**
     * Get video URL with Bunny CDN support.
     */
    public function getVideoUrlFullAttribute(): ?string
    {
        if ($this->video_url) {
            return $this->video_url;
        }
        if (! $this->video_path) {
            return null;
        }
        if (Str::startsWith($this->video_path, ['http://', 'https://'])) {
            return $this->video_path;
        }
        $bunnyActive = Setting::get('bunny_active');
        if ($bunnyActive) {
            $pullZone = rtrim(Setting::get('bunny_pull_zone'), '/');
            if (! empty($pullZone)) {
                return $pullZone.'/'.ltrim($this->video_path, '/');
            }
        }

        return asset('storage/'.$this->video_path);
    }

    /**
     * Get video embed URL for Bunny Stream iframe.
     * video_path stores the Bunny Stream video GUID.
     * Also converts YouTube/Vimeo URLs to embed format.
     */
    public function getVideoEmbedUrlAttribute(): ?string
    {
        if ($this->video_url) {
            return $this->convertToEmbedUrl($this->video_url);
        }
        if (! $this->video_path) {
            return null;
        }
        $libraryId = Setting::get('bunny_stream_library_id');
        if (! $libraryId) {
            return null;
        }

        return "https://iframe.mediadelivery.net/embed/{$libraryId}/{$this->video_path}?autoplay=false&preload=true";
    }

    /**
     * Convert video URLs to embeddable format.
     * Supports YouTube (watch, shorts, youtu.be), Vimeo, and Google Drive.
     */
    protected function convertToEmbedUrl(string $url): string
    {
        $url = trim($url);

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|shorts\/|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
            $videoId = $matches[1];

            return $this->appendQueryParameters("https://www.youtube.com/embed/{$videoId}", [
                'enablejsapi' => 1,
                'playsinline' => 1,
                'rel' => 0,
            ]);
        }

        if (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $url, $matches)) {
            $videoId = $matches[1];

            return $this->appendQueryParameters("https://player.vimeo.com/video/{$videoId}", [
                'api' => 1,
                'player_id' => 'course-player-video-iframe',
            ]);
        }

        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            $fileId = $matches[1];

            return "https://drive.google.com/file/d/{$fileId}/preview";
        }

        return $url;
    }

    /**
     * Helper to get YouTube ID directly for Plyr.
     */
    public function getYoutubeIdAttribute(): ?string
    {
        if ($this->video_url && preg_match('/(?:youtube\.com\/(?:watch\?v=|shorts\/|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', trim($this->video_url), $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Helper to get Vimeo ID directly for Plyr.
     */
    public function getVimeoIdAttribute(): ?string
    {
        if ($this->video_url && preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', trim($this->video_url), $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Get the video provider string for conditional rendering (youtube, vimeo, bunny, html5, or other).
     */
    public function getVideoProviderAttribute(): string
    {
        if ($this->youtube_id) {
            return 'youtube';
        }
        if ($this->vimeo_id) {
            return 'vimeo';
        }
        if ($this->video_path) {
            return 'bunny';
        }
        if ($this->video_url && preg_match('/\.mp4|\.webm|\.ogg$/i', $this->video_url)) {
            return 'html5';
        }

        return 'other';
    }

    protected function appendQueryParameters(string $url, array $parameters): string
    {
        $separator = str_contains($url, '?') ? '&' : '?';

        return $url.$separator.http_build_query($parameters);
    }
}
