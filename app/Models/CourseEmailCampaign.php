<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseEmailCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'user_id',
        'subject',
        'content',
        'recipient_type',
        'recipient_ids',
        'recipients_count',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'recipient_ids' => 'array',
            'recipients_count' => 'integer',
            'sent_at' => 'datetime',
        ];
    }

    /**
     * Relationship: Campaign belongs to a course.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Relationship: Campaign belongs to a user (instructor).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to filter campaigns by course.
     */
    public function scopeForCourse($query, int $courseId)
    {
        return $query->where('course_id', $courseId)->orderBy('created_at', 'desc');
    }
}
