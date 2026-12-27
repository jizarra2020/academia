<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResourceSpecValue extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    public function spec()
    {
        return $this->belongsTo(ResourceSpec::class, 'resource_spec_id');
    }
}
