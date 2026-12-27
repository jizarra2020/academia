<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceLicense extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function resources()
    {
        return $this->hasMany(Resource::class);
    }
}
