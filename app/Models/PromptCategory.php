<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromptCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    public function prompts()
    {
        return $this->hasMany(Prompt::class, 'category_id');
    }
}
