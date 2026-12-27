<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceType extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function resources()
    {
        return $this->hasMany(Resource::class);
    }

    public function specs()
    {
        return $this->hasMany(ResourceSpec::class);
    }
}
