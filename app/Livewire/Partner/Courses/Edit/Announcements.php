<?php

namespace App\Livewire\Partner\Courses\Edit;

use App\Mail\CourseAnnouncementMail;
use App\Models\Course;
use App\Models\CourseAnnouncement;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Announcements extends Component
{
    public Course $course;

    public $showModal = false;

    // Form fields
    public $title = '';

    public $content = '';

    public $notifyStudents = true;

    public $recipientType = 'all';

    public $recipientId = '';

    public function mount(Course $course)
    {
        $this->course = $course;
    }

    public function getAnnouncementsProperty()
    {
        return CourseAnnouncement::forCourse($this->course->id)
            ->with('user')
            ->latest('sent_at')
            ->get();
    }

    public function getEnrolledStudentsProperty()
    {
        return $this->course->enrolledStudents;
    }

    public function render()
    {
        return view('livewire.partner.courses.edit.announcements', [
            'announcements' => $this->announcements,
            'enrolledStudents' => $this->enrolledStudents,
        ]);
    }

    public function openModal()
    {
        $this->resetModal();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetModal();
    }

    public function resetModal()
    {
        $this->title = '';
        $this->content = '';
        $this->notifyStudents = true;
        $this->recipientType = 'all';
        $this->recipientId = '';
    }

    public function createAnnouncement()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'recipientType' => 'required|in:all,specific',
            'recipientId' => 'required_if:recipientType,specific',
        ]);

        $announcement = CourseAnnouncement::create([
            'course_id' => $this->course->id,
            'user_id' => auth()->id(),
            'title' => $this->title,
            'content' => $this->content,
            'notify_students' => $this->notifyStudents,
            'sent_at' => now(),
        ]);

        if ($this->notifyStudents) {
            $this->sendEmailNotifications($announcement);
        }

        $this->dispatch('notify', 'Anuncio publicado exitosamente');
        $this->closeModal();
    }

    public function deleteAnnouncement($id)
    {
        $announcement = CourseAnnouncement::where('course_id', $this->course->id)->find($id);
        if ($announcement) {
            $announcement->delete();
            $this->dispatch('notify', 'Anuncio eliminado correctamente');
        }
    }

    protected function sendEmailNotifications(CourseAnnouncement $announcement)
    {
        if ($this->recipientType === 'all') {
            $students = $this->course->enrolledStudents;

            foreach ($students as $student) {
                Mail::to($student->email)->queue(
                    new CourseAnnouncementMail($this->course, $announcement, $student)
                );
            }
        } else {
            $student = User::find($this->recipientId);

            if ($student && $this->course->enrolledStudents()->where('user_id', $student->id)->exists()) {
                Mail::to($student->email)->queue(
                    new CourseAnnouncementMail($this->course, $announcement, $student)
                );
            }
        }
    }
}
