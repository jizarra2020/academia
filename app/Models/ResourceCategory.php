<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceCategory extends Model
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

    public function parent()
    {
        return $this->belongsTo(ResourceCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ResourceCategory::class, 'parent_id');
    }
}
