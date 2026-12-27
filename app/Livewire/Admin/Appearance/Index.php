<?php

namespace App\Livewire\Admin\Appearance;

use App\Models\Theme;
use App\Services\ThemeService;
use Livewire\Component;

class Index extends Component
{
    /**
     * Slug del tema actualmente seleccionado para edición.
     */
    public string $selectedSlug = 'academy-classic';

    /**
     * Diccionario de colores en edición para el tema seleccionado.
     *
     * @var array<string, string>
     */
    public array $colors = [];

    /**
     * Pestaña de grupo de colores activa para filtrar los campos.
     */
    public string $activeGroup = 'all';

    /**
     * Control de visibilidad del modal de confirmación de restablecimiento.
     */
    public bool $showResetModal = false;

    /**
     * Mensaje de éxito/notificación.
     */
    public ?string $feedbackMessage = null;

    /**
     * Tipo de notificación (success, error, info).
     */
    public string $feedbackType = 'success';

    /**
     * Inicializar el componente.
     */
    public function mount(): void
    {
        $activeTheme = Theme::where('is_active', true)->first();
        if ($activeTheme) {
            $this->selectedSlug = $activeTheme->slug;
        }

        $this->loadThemeData();
    }

    /**
     * Cargar los datos del tema seleccionado.
     */
    public function loadThemeData(): void
    {
        $theme = Theme::where('slug', $this->selectedSlug)->first();

        if ($theme) {
            $defaults = $theme->default_settings ?? ThemeService::CLASSIC_PRESET;
            $currentSettings = $theme->settings ?? $defaults;
            $this->colors = array_merge($defaults, $currentSettings);
        } else {
            $this->colors = ThemeService::CLASSIC_PRESET;
        }

        $this->resetValidation();
        $this->feedbackMessage = null;
    }

    /**
     * Cambiar la plantilla en edición.
     */
    public function selectTheme(string $slug): void
    {
        $this->selectedSlug = $slug;
        $this->loadThemeData();
    }

    /**
     * Activar la plantilla seleccionada en el portal público.
     */
    public function activateTheme(): void
    {
        $theme = Theme::where('slug', $this->selectedSlug)->first();

        if (! $theme) {
            $this->feedbackMessage = 'No se encontró la plantilla solicitada.';
            $this->feedbackType = 'error';

            return;
        }

        Theme::query()->update(['is_active' => false]);
        $theme->update(['is_active' => true]);

        ThemeService::clearCache();

        $this->feedbackMessage = "¡Plantilla \"{$theme->name}\" activada exitosamente para el portal público!";
        $this->feedbackType = 'success';
    }

    /**
     * Guardar los cambios de personalización de la plantilla actual.
     */
    public function save(): void
    {
        $this->resetValidation();
        $errors = [];

        foreach ($this->colors as $key => $value) {
            if (! ThemeService::isValidHex($value)) {
                $fieldDef = ThemeService::getFieldDefinitions()[$key] ?? null;
                $label = $fieldDef['label'] ?? $key;
                $errors["colors.{$key}"] = "El valor para \"{$label}\" debe ser un código HEX válido (ej. #ffc800).";
            }
        }

        if (! empty($errors)) {
            foreach ($errors as $field => $message) {
                $this->addError($field, $message);
            }
            $this->feedbackMessage = 'Por favor corrige los códigos de color inválidos antes de guardar.';
            $this->feedbackType = 'error';

            return;
        }

        $theme = Theme::where('slug', $this->selectedSlug)->first();

        if ($theme) {
            $theme->update([
                'settings' => $this->colors,
            ]);

            ThemeService::clearCache();

            $this->feedbackMessage = "¡Configuración de \"{$theme->name}\" guardada correctamente!";
            $this->feedbackType = 'success';
        }
    }

    /**
     * Abrir modal de confirmación para restablecer a valores de fábrica.
     */
    public function confirmReset(): void
    {
        $this->showResetModal = true;
    }

    /**
     * Cancelar restablecimiento.
     */
    public function cancelReset(): void
    {
        $this->showResetModal = false;
    }

    /**
     * Restablecer la plantilla seleccionada a sus valores de fábrica.
     */
    public function resetToDefaults(): void
    {
        $theme = Theme::where('slug', $this->selectedSlug)->first();

        if ($theme) {
            $defaultSettings = $theme->default_settings ?? ThemeService::CLASSIC_PRESET;

            $theme->update([
                'settings' => $defaultSettings,
            ]);

            $this->colors = $defaultSettings;

            ThemeService::clearCache();

            $this->showResetModal = false;
            $this->feedbackMessage = "¡Plantilla \"{$theme->name}\" restablecida a sus valores predeterminados!";
            $this->feedbackType = 'success';
        }
    }

    /**
     * Actualizar dinámicamente un color.
     */
    public function updateColor(string $key, string $value): void
    {
        $this->colors[$key] = $value;
    }

    /**
     * Renderizar la vista administrativa.
     */
    public function render()
    {
        $themes = Theme::orderBy('id')->get();
        $selectedTheme = $themes->firstWhere('slug', $this->selectedSlug) ?? $themes->first();
        $fields = ThemeService::getFieldDefinitions();

        // Obtener grupos únicos para pestañas/filtros
        $groups = ['all' => 'Todos'];
        foreach ($fields as $field) {
            $groups[$field['group']] = $field['group'];
        }

        return view('admin.appearance.index', [
            'themes' => $themes,
            'selectedTheme' => $selectedTheme,
            'fields' => $fields,
            'groups' => $groups,
        ])->extends('layouts.admin')->section('content');
    }
}
