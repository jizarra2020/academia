<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceChangelog extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }
}
