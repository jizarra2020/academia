<?php

namespace App\Livewire\Partner\Courses\Edit;

use App\Mail\CourseMarketingMail;
use App\Models\Course;
use App\Models\CourseEmailCampaign;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Marketing extends Component
{
    public Course $course;

    public $showModal = false;

    // Form fields
    public $subject = '';

    public $content = '';

    public $recipientType = 'all';

    public $selectedStudents = [];

    public function mount(Course $course)
    {
        $this->course = $course;
    }

    public function getCampaignsProperty()
    {
        return CourseEmailCampaign::forCourse($this->course->id)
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
        return view('livewire.partner.courses.edit.marketing', [
            'campaigns' => $this->campaigns,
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
        $this->subject = '';
        $this->content = '';
        $this->recipientType = 'all';
        $this->selectedStudents = [];
    }

    public function toggleStudentSelection($id)
    {
        if (in_array($id, $this->selectedStudents)) {
            $this->selectedStudents = array_diff($this->selectedStudents, [$id]);
        } else {
            $this->selectedStudents[] = $id;
        }
    }

    public function sendCampaign()
    {
        $this->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'recipientType' => 'required|in:all,specific',
            'selectedStudents' => 'required_if:recipientType,specific',
        ]);

        $recipients = $this->getRecipients();

        if ($recipients->isEmpty()) {
            $this->dispatch('notifyError', 'No hay destinatarios válidos para enviar el email');

            return;
        }

        $campaign = CourseEmailCampaign::create([
            'course_id' => $this->course->id,
            'user_id' => auth()->id(),
            'subject' => $this->subject,
            'content' => $this->content,
            'recipient_type' => $this->recipientType,
            'recipient_ids' => $this->recipientType === 'specific' ? $this->selectedStudents : null,
            'recipients_count' => $recipients->count(),
            'sent_at' => now(),
        ]);

        $this->sendMarketingEmails($campaign, $recipients);

        $this->dispatch('notify', "Campaña enviada a {$recipients->count()} estudiante(s)");
        $this->closeModal();
    }

    public function deleteCampaign($id)
    {
        $campaign = CourseEmailCampaign::where('course_id', $this->course->id)->find($id);
        if ($campaign) {
            $campaign->delete();
            $this->dispatch('notify', 'Registro de campaña eliminado');
        }
    }

    protected function getRecipients()
    {
        if ($this->recipientType === 'all') {
            return $this->course->enrolledStudents;
        }

        return $this->course->enrolledStudents()
            ->whereIn('users.id', $this->selectedStudents)
            ->get();
    }

    protected function sendMarketingEmails(CourseEmailCampaign $campaign, $recipients)
    {
        foreach ($recipients as $student) {
            Mail::to($student->email)->queue(
                new CourseMarketingMail($this->course, $campaign, $student)
            );
        }
    }
}
