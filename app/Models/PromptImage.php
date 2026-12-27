<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromptImage extends Model
{
    protected $fillable = [
        'prompt_id',
        'image_path',
    ];

    public function prompt()
    {
        return $this->belongsTo(Prompt::class);
    }
}
