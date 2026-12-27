<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseAnnouncement extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'user_id',
        'title',
        'content',
        'notify_students',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'notify_students' => 'boolean',
            'sent_at' => 'datetime',
        ];
    }

    /**
     * Relationship: Announcement belongs to a course.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Relationship: Announcement belongs to a user (instructor).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to filter announcements by course.
     */
    public function scopeForCourse($query, int $courseId)
    {
        return $query->where('course_id', $courseId)->orderBy('created_at', 'desc');
    }
}
