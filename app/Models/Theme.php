<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'description',
        'settings',
        'default_settings',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'settings' => 'array',
            'default_settings' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get active theme or fallback to classic.
     */
    public static function getActive(): ?self
    {
        return static::where('is_active', true)->first();
    }
}
