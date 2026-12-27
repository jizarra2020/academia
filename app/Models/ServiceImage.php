<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ServiceImage extends Model
{
    protected $fillable = [
        'service_id',
        'image_path',
    ];

    protected $appends = [
        'image_url',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->image_path) {
                return null;
            }

            $bunnyActive = Setting::get('bunny_active');
            $pullZone = rtrim(Setting::get('bunny_pull_zone', ''), '/');

            if ($bunnyActive && $pullZone) {
                return $pullZone.'/'.ltrim($this->image_path, '/');
            }

            return Storage::url($this->image_path);
        });
    }
}
