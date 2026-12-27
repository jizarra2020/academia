<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiModel extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'developer'];

    public function prompts()
    {
        return $this->hasMany(Prompt::class, 'ai_model_id');
    }
}
