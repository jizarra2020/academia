<?php

declare(strict_types=1);

namespace App\Livewire\Admin\Achievements;

use App\Models\Achievement;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

class Index extends Component
{
    // ─── Filter ───────────────────────────────────────────────────────────────
    public string $typeFilter = 'all';

    // ─── Modal State ──────────────────────────────────────────────────────────
    public bool $showModal = false;

    // ─── Form Fields ──────────────────────────────────────────────────────────
    public ?int $editingId = null;

    public string $name = '';

    public string $description = '';

    public string $icon = '';

    public string $color = 'gold';

    public string $triggerType = 'manual';

    public ?string $triggerEvent = null;

    public ?string $triggerValue = null;

    public int $xp = 0;

    // ─── Flash ────────────────────────────────────────────────────────────────
    public ?string $successMessage = null;

    public ?string $errorMessage = null;

    // ─── Validation Rules ─────────────────────────────────────────────────────
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['required', 'string'],
            'color' => ['required', 'string'],
            'triggerType' => ['required', 'string'],
            'triggerEvent' => ['nullable', 'string'],
            'triggerValue' => ['nullable'],
            'xp' => ['nullable', 'integer'],
        ];
    }

    protected $validationAttributes = [
        'name' => 'nombre',
        'icon' => 'icono',
        'color' => 'color',
        'triggerType' => 'tipo de disparador',
        'triggerEvent' => 'evento',
        'triggerValue' => 'valor objetivo',
        'xp' => 'XP',
    ];

    // ─── Computed: Stats ──────────────────────────────────────────────────────
    public function getStatsProperty(): array
    {
        return [
            'total' => Achievement::count(),
            'awarded_count' => DB::table('user_achievements')->count(),
            'top_rare' => Achievement::withCount('users')->orderBy('users_count', 'asc')->first(),
        ];
    }

    // ─── Computed: Achievements ───────────────────────────────────────────────
    public function getAchievementsProperty()
    {
        $query = Achievement::query();

        if ($this->typeFilter !== 'all') {
            $query->where('trigger_type', $this->typeFilter);
        }

        return $query->orderBy('name')->get();
    }

    // ─── Filter ───────────────────────────────────────────────────────────────
    public function filterByType(string $type): void
    {
        $this->typeFilter = $type;
    }

    // ─── Modal: Open (Create) ─────────────────────────────────────────────────
    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    // ─── Modal: Open (Edit) ───────────────────────────────────────────────────
    public function editAchievement(int $id): void
    {
        $achievement = Achievement::findOrFail($id);

        $this->editingId = $achievement->id;
        $this->name = $achievement->name;
        $this->description = $achievement->description ?? '';
        $this->icon = $achievement->icon;
        $this->color = $achievement->color;
        $this->triggerType = $achievement->trigger_type;
        $this->triggerEvent = $achievement->trigger_event;
        $this->triggerValue = $achievement->trigger_value;
        $this->xp = (int) $achievement->xp;

        $this->showModal = true;
    }

    // ─── Modal: Close ─────────────────────────────────────────────────────────
    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    // ─── Save (Create or Update) ──────────────────────────────────────────────
    public function save(): void
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'description' => $this->description ?: null,
            'icon' => $this->icon,
            'color' => $this->color,
            'trigger_type' => $this->triggerType,
            'trigger_event' => $this->triggerEvent ?: null,
            'trigger_value' => $this->triggerValue ?: null,
            'xp' => $this->xp ?: 0,
        ];

        if ($this->editingId) {
            Achievement::findOrFail($this->editingId)->update($data);
            $this->successMessage = 'Logro actualizado correctamente.';
        } else {
            Achievement::create($data);
            $this->successMessage = 'Logro creado correctamente.';
        }

        $this->closeModal();
    }

    // ─── Delete ───────────────────────────────────────────────────────────────
    public function deleteAchievement(int $id): void
    {
        Achievement::findOrFail($id)->delete();
        $this->successMessage = 'Logro eliminado correctamente.';
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────
    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'description', 'icon', 'triggerEvent', 'triggerValue', 'errorMessage']);
        $this->color = 'gold';
        $this->triggerType = 'manual';
        $this->xp = 0;
        $this->resetValidation();
    }

    // ─── Render ───────────────────────────────────────────────────────────────
    public function render(): View
    {
        return view('livewire.admin.achievements.index')
            ->extends('layouts.admin')
            ->section('content');
    }
}
