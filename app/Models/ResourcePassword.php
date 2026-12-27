<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourcePassword extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * Get the resource that owns the password.
     */
    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }
}
