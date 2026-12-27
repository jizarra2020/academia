<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'position',
    ];

    protected $casts = [
        'position' => 'integer',
    ];

    /**
     * Get the course that owns this module.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get all lessons in this module.
     */
    public function lessons()
    {
        return $this->hasMany(CourseLesson::class, 'module_id')->orderBy('position');
    }

    /**
     * Get the lessons count.
     */
    public function getLessonsCountAttribute(): int
    {
        return $this->lessons()->count();
    }
}
