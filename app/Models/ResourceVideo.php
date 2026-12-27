<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceVideo extends Model
{
    protected $fillable = [
        'resource_id',
        'title',
        'url',
        'video_id',
        'library_id',
    ];

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    /**
     * Check if this is a BunnyNet uploaded video
     */
    public function isBunnyVideo(): bool
    {
        return ! empty($this->video_id) && ! empty($this->library_id);
    }

    /**
     * Get the embed URL for the video player
     */
    public function getEmbedUrlAttribute(): string
    {
        // If it's a BunnyNet video
        if ($this->isBunnyVideo()) {
            return "https://iframe.mediadelivery.net/embed/{$this->library_id}/{$this->video_id}?autoplay=false";
        }

        // If it's an external URL, try to convert to embed format
        return $this->convertToEmbedUrl($this->url);
    }

    /**
     * Convert video URL to embeddable format
     */
    protected function convertToEmbedUrl(?string $url): string
    {
        if (! $url) {
            return '';
        }

        // YouTube
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return "https://www.youtube.com/embed/{$matches[1]}";
        }

        // Vimeo
        if (preg_match('/vimeo\.com\/(\d+)/', $url, $matches)) {
            return "https://player.vimeo.com/video/{$matches[1]}";
        }

        // Google Drive
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return "https://drive.google.com/file/d/{$matches[1]}/preview";
        }

        // Direct video URL (MP4, etc.) - return as is for video tag
        return $url;
    }

    /**
     * Check if video is a direct file (MP4, etc.)
     */
    public function isDirectVideo(): bool
    {
        if ($this->isBunnyVideo()) {
            return false;
        }

        $url = strtolower($this->url ?? '');

        return str_ends_with($url, '.mp4') || str_ends_with($url, '.webm') || str_ends_with($url, '.ogg');
    }
}
