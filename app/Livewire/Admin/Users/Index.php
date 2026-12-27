<?php

namespace App\Livewire\Admin\Users;

use App\Models\Course;
use App\Models\PartnerProfile;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    // ─── Filters ────────────────────────────────────────────────────────────
    public string $search = '';

    public string $roleFilter = '';

    public bool $verificationPending = false;

    // ─── User Modal ──────────────────────────────────────────────────────────
    public bool $showUserModal = false;

    public ?int $editingUserId = null;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $country = '';

    public string $location = '';

    public string $status = 'active';

    public string $affiliateStatus = '';

    public ?int $planId = null;

    public array $selectedCourses = [];

    public bool $isVerified = false;

    public bool $autoPublish = false;

    public bool $roleAdmin = false;

    public bool $rolePartner = false;

    public string $password = '';

    public string $passwordConfirmation = '';

    // ─── Verification Modal ──────────────────────────────────────────────────
    public bool $showVerificationModal = false;

    public ?int $verificationUserId = null;

    public bool $showRejectionForm = false;

    public string $rejectionComment = '';

    // ─── Flash ───────────────────────────────────────────────────────────────
    public ?string $successMessage = null;

    public ?string $errorMessage = null;

    // ─── Lifecycle ───────────────────────────────────────────────────────────
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    // ─── Computed ────────────────────────────────────────────────────────────
    #[Computed]
    public function users()
    {
        $query = User::query()->with(['roles', 'partnerProfile']);

        if (! auth()->user()->hasRole('super-admin')) {
            $query->whereDoesntHave('roles', fn ($q) => $q->where('name', 'super-admin'));
        }

        if ($this->search !== '') {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($this->roleFilter !== '') {
            $query->role($this->roleFilter);
        }

        if ($this->verificationPending) {
            $query->whereHas('partnerProfile', fn ($q) => $q->where('verification_status', 'pending'));
        }

        return $query->orderBy('created_at', 'desc')->paginate(15);
    }

    #[Computed]
    public function stats(): array
    {
        return [
            'total' => User::count(),
            'active' => User::where('status', 'active')->count(),
            'partners' => User::role('partner')->count(),
            'suspended' => User::where('status', 'suspended')->count(),
            'pending_verifications' => PartnerProfile::where('verification_status', 'pending')->count(),
        ];
    }

    #[Computed]
    public function plans()
    {
        return Plan::where('is_active', true)->get();
    }

    #[Computed]
    public function courses()
    {
        return Course::where('status', 'published')->get();
    }

    #[Computed]
    public function verificationUser(): ?User
    {
        if (! $this->verificationUserId) {
            return null;
        }

        return User::with('partnerProfile')->find($this->verificationUserId);
    }

    // ─── Filters ─────────────────────────────────────────────────────────────
    public function filterVerificationPending(): void
    {
        $this->verificationPending = ! $this->verificationPending;
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->roleFilter = '';
        $this->verificationPending = false;
        $this->resetPage();
    }

    // ─── User Modal ───────────────────────────────────────────────────────────
    public function openCreateModal(): void
    {
        $this->resetUserForm();
        $this->editingUserId = null;
        $this->showUserModal = true;
    }

    public function editUser(int $id): void
    {
        $user = User::with(['enrolledCourses', 'roles'])->findOrFail($id);
        $this->editingUserId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
        $this->country = $user->country ?? '';
        $this->location = $user->location ?? '';
        $this->status = $user->status ?? 'active';
        $this->affiliateStatus = $user->affiliate_status ?? '';
        $this->planId = $user->plan_id;
        $this->selectedCourses = $user->enrolledCourses->pluck('id')->map(fn ($id) => (string) $id)->toArray();
        $this->isVerified = (bool) $user->email_verified_at;
        $this->autoPublish = (bool) $user->auto_publish;
        $this->roleAdmin = $user->hasRole('admin');
        $this->rolePartner = $user->hasRole('partner');
        $this->password = '';
        $this->passwordConfirmation = '';
        $this->showUserModal = true;
    }

    public function closeUserModal(): void
    {
        $this->showUserModal = false;
        $this->resetUserForm();
    }

    public function saveUser(): void
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', $this->editingUserId
                ? Rule::unique('users')->ignore($this->editingUserId)
                : Rule::unique('users'),
            ],
            'phone' => 'nullable|string|max:30',
            'location' => 'nullable|string|max:100',
            'status' => 'nullable|string|in:active,suspended,banned',
            'planId' => 'nullable|exists:plans,id',
            'selectedCourses' => 'nullable|array',
            'selectedCourses.*' => 'exists:courses,id',
            'password' => $this->editingUserId ? 'nullable|string|min:8|same:passwordConfirmation' : 'nullable|string|min:8|same:passwordConfirmation',
        ];

        $this->validate($rules);

        if ($this->editingUserId) {
            $this->updateUser();
        } else {
            $this->createUser();
        }
    }

    private function createUser(): void
    {
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone ?: null,
            'location' => $this->location ?: null,
            'country' => $this->country ?: null,
            'password' => Hash::make($this->password ?: 'password'),
            'email_verified_at' => $this->isVerified ? now() : null,
            'status' => 'active',
            'plan_id' => $this->planId ?: null,
            'affiliate_status' => $this->affiliateStatus ?: null,
            'auto_publish' => $this->autoPublish,
        ]);

        $this->syncRoles($user);
        $user->enrolledCourses()->sync($this->selectedCourses);

        $this->successMessage = 'Usuario creado correctamente.';
        $this->closeUserModal();
        unset($this->users, $this->stats);
    }

    private function updateUser(): void
    {
        $user = User::findOrFail($this->editingUserId);

        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone ?: null,
            'location' => $this->location ?: null,
            'country' => $this->country ?: null,
            'status' => $this->status,
            'plan_id' => $this->planId ?: null,
            'affiliate_status' => $this->affiliateStatus ?: null,
            'auto_publish' => $this->autoPublish,
        ]);

        if ($this->password) {
            $user->update(['password' => Hash::make($this->password)]);
        }

        if ($this->isVerified && ! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        } elseif (! $this->isVerified) {
            $user->forceFill(['email_verified_at' => null])->save();
        }

        if (! $user->hasRole('super-admin')) {
            $this->syncRoles($user);
        }

        $user->enrolledCourses()->sync($this->selectedCourses);

        $this->successMessage = 'Usuario actualizado correctamente.';
        $this->closeUserModal();
        unset($this->users, $this->stats);
    }

    private function syncRoles(User $user): void
    {
        $roles = [];

        if ($this->roleAdmin && auth()->user()->hasRole('super-admin')) {
            $roles[] = 'admin';
        }

        if ($this->rolePartner) {
            $roles[] = 'partner';
        }

        if (empty($roles)) {
            $roles[] = 'student';
        }

        $user->syncRoles($roles);
    }

    public function deleteUser(int $id): void
    {
        $user = User::findOrFail($id);

        if ($user->hasRole('super-admin')) {
            $this->errorMessage = 'No puedes eliminar a un super-admin.';

            return;
        }

        $user->delete();
        $this->successMessage = 'Usuario eliminado correctamente.';
        unset($this->users, $this->stats);
    }

    // ─── Verification Modal ───────────────────────────────────────────────────
    public function openVerificationModal(int $userId): void
    {
        $this->verificationUserId = $userId;
        $this->showRejectionForm = false;
        $this->rejectionComment = '';
        $this->showVerificationModal = true;
        unset($this->verificationUser);
    }

    public function closeVerificationModal(): void
    {
        $this->showVerificationModal = false;
        $this->verificationUserId = null;
        $this->showRejectionForm = false;
        $this->rejectionComment = '';
        unset($this->verificationUser);
    }

    public function approveVerification(): void
    {
        $user = User::with('partnerProfile')->findOrFail($this->verificationUserId);

        if (! $user->partnerProfile) {
            $this->errorMessage = 'Perfil de partner no encontrado.';

            return;
        }

        $user->partnerProfile->update(['verification_status' => 'verified']);
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->successMessage = 'Verificación aprobada correctamente.';
        $this->closeVerificationModal();
        unset($this->users, $this->stats);
    }

    public function showRejectionForm(): void
    {
        $this->showRejectionForm = true;
    }

    public function cancelRejection(): void
    {
        $this->showRejectionForm = false;
        $this->rejectionComment = '';
    }

    public function confirmRejection(): void
    {
        $this->validate(['rejectionComment' => 'required|string|min:5'], [
            'rejectionComment.required' => 'Por favor indica un motivo para el rechazo.',
        ]);

        $user = User::with('partnerProfile')->findOrFail($this->verificationUserId);

        if (! $user->partnerProfile) {
            $this->errorMessage = 'Perfil de partner no encontrado.';

            return;
        }

        $user->partnerProfile->update(['verification_status' => 'rejected']);

        $this->successMessage = 'Solicitud rechazada correctamente.';
        $this->closeVerificationModal();
        unset($this->users, $this->stats);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────
    private function resetUserForm(): void
    {
        $this->editingUserId = null;
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->country = '';
        $this->location = '';
        $this->status = 'active';
        $this->affiliateStatus = '';
        $this->planId = null;
        $this->selectedCourses = [];
        $this->isVerified = false;
        $this->autoPublish = false;
        $this->roleAdmin = false;
        $this->rolePartner = false;
        $this->password = '';
        $this->passwordConfirmation = '';
        $this->resetValidation();
    }

    // ─── Render ───────────────────────────────────────────────────────────────
    public function render(): View
    {
        return view('livewire.admin.users.index')
            ->extends('layouts.admin')
            ->section('content');
    }
}
