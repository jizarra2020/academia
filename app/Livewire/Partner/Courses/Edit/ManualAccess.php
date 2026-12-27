<?php

namespace App\Livewire\Partner\Courses\Edit;

use App\Models\Course;
use App\Models\User;
use App\Services\CourseManualAccessService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ManualAccess extends Component
{
    public Course $course;

    // State for modal
    public $showModal = false;

    public $search = '';

    public $searchResults = [];

    public $selectedUsers = [];

    // Email Notification State
    public $sendNotification = true;

    public $emailSubject = '';

    public $emailMessage = '';

    public function mount(Course $course)
    {
        $this->course = $course;
    }

    public function getEnrollmentsProperty()
    {
        return $this->course->enrollments()->with('sponsor')->orderByPivot('enrolled_at', 'desc')->get()->map(function ($student) {
            $enrolledAt = Carbon::parse($student->pivot->enrolled_at);
            $manualGrantedAt = $student->pivot->manual_granted_at
                ? Carbon::parse($student->pivot->manual_granted_at)
                : null;

            return [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'enrolled_at' => $enrolledAt->toIso8601String(),
                'enrolled_at_label' => $enrolledAt->translatedFormat('d M Y H:i'),
                'manual_granted_at' => $manualGrantedAt?->toIso8601String(),
                'manual_granted_at_label' => $manualGrantedAt?->translatedFormat('d M Y H:i'),
                'status' => $student->pivot->completed_at ? 'Completado' : 'Activo',
                'origin' => match ($student->pivot->access_origin) {
                    'manual' => 'Inscripción manual',
                    'purchase' => 'Compra directa',
                    'package' => 'Paquete de cursos',
                    'free' => 'Inscripción gratuita',
                    default => 'Acceso existente',
                },
                'origin_key' => $student->pivot->access_origin,
                'can_revoke' => $student->pivot->access_origin === 'manual',
                'sponsor_name' => $student->sponsor?->name,
            ];
        })->values();
    }

    public function render()
    {
        return view('livewire.partner.courses.edit.manual-access', [
            'enrollmentRows' => $this->enrollments,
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
        $this->search = '';
        $this->searchResults = [];
        $this->selectedUsers = [];
        $this->sendNotification = true;
        $this->emailSubject = '';
        $this->emailMessage = '';
    }

    public function updatedSearch($value)
    {
        if (strlen($value) < 2) {
            $this->searchResults = [];

            return;
        }

        $service = app(CourseManualAccessService::class);
        $this->searchResults = $service->searchAffiliates(
            course: $this->course,
            partner: Auth::user(),
            email: $value
        );
    }

    public function selectUser($id, $name, $email, $alreadyHasAccess = false)
    {
        if ($alreadyHasAccess) {
            return;
        }

        // Check if already selected
        $exists = collect($this->selectedUsers)->contains('id', $id);
        if (! $exists) {
            $this->selectedUsers[] = [
                'id' => $id,
                'name' => $name,
                'email' => $email,
            ];
        }

        $this->search = '';
        $this->searchResults = [];
    }

    public function removeUser($index)
    {
        unset($this->selectedUsers[$index]);
        $this->selectedUsers = array_values($this->selectedUsers);
    }

    public function grantAccess()
    {
        if (empty($this->selectedUsers)) {
            $this->dispatch('notifyError', 'Selecciona al menos un estudiante.');

            return;
        }

        $service = app(CourseManualAccessService::class);
        $userIds = collect($this->selectedUsers)->pluck('id')->toArray();

        $result = $service->grantManualAccess(
            course: $this->course,
            partner: Auth::user(),
            userIds: $userIds,
            sendNotification: $this->sendNotification,
            emailSubject: $this->emailSubject ?: null,
            emailMessage: $this->emailMessage ?: null,
        );

        if ($result['granted_count'] > 0) {
            $message = $service->buildGrantSummary($result, $this->sendNotification);
            $this->dispatch('notify', 'Acceso manual concedido: '.$message);
            $this->closeModal();
        } else {
            $this->dispatch('notifyError', 'No se concedió acceso a ningún usuario (es posible que ya lo tuvieran).');
        }
    }

    public function revokeAccess($userId)
    {
        $service = app(CourseManualAccessService::class);
        $user = User::findOrFail($userId);

        $result = $service->revokeManualAccess($this->course, $user);

        if ($result['revoked']) {
            $this->dispatch('notify', 'Acceso revocado correctamente.');
        } else {
            $this->dispatch('notifyError', $result['message']);
        }
    }
}
