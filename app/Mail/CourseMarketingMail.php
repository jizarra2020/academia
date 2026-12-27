<?php

namespace App\Mail;

use App\Models\Course;
use App\Models\CourseEmailCampaign;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CourseMarketingMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Course $course,
        public CourseEmailCampaign $campaign,
        public User $student
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->campaign->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.course-marketing',
            with: [
                'courseName' => $this->course->title,
                'instructorName' => $this->course->user->name,
                'emailContent' => $this->campaign->content,
                'studentName' => $this->student->name,
                'courseUrl' => route('courses.show', $this->course->slug),
            ],
        );
    }
}
