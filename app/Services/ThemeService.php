<?php

namespace App\Services;

use App\Models\Theme;
use Illuminate\Support\Facades\Cache;

class ThemeService
{
    /**
     * Cache key for active theme configuration
     */
    public const CACHE_KEY = 'active_theme_config';

    /**
     * Preset original inmutable de Academia Clásica.
     * Funciona como fallback absoluto para el sistema.
     */
    public const CLASSIC_PRESET = [
        'bg_main' => '#060600',
        'card_bg' => '#000000',
        'card_border' => '#1f2937',
        'btn_primary_bg' => '#ffc800',
        'btn_primary_text' => '#000000',
        'btn_primary_hover_bg' => '#e6b400',
        'btn_primary_hover_text' => '#000000',
        'filter_bg' => '#000000',
        'filter_border' => '#374151',
        'filter_text' => '#d1d5db',
        'filter_active_bg' => '#ffc800',
        'filter_active_text' => '#000000',
        'header_bg' => '#000000',
        'header_border' => '#1f2937',
        'sidebar_bg' => '#000000',
        'sidebar_border' => '#1f2937',
        'sidebar_grad_start' => '#D1A51A',
        'sidebar_grad_mid' => '#FFE71D',
        'sidebar_grad_end' => '#DFB619',
        'sidebar_grad_text' => '#000000',
        'search_bg' => '#000000',
        'search_border' => '#374151',
        'search_focus_border' => '#ffc800',
        'btn_access_text' => '#ffffff',
        'btn_access_hover_text' => '#ffc800',
        'text_title' => '#ffffff',
        'text_body' => '#d1d5db',
        'text_muted' => '#9ca3af',
        'link_color' => '#ffc800',
        'link_hover' => '#ffd700',
        'border_color' => '#1f2937',
        'input_border' => '#374151',
        'input_focus_border' => '#ffc800',
    ];

    /**
     * Preset predeterminado de Academia Moderna.
     */
    public const MODERN_PRESET = [
        'bg_main' => '#0b1329',
        'card_bg' => '#111c44',
        'card_border' => '#1e293b',
        'btn_primary_bg' => '#3b82f6',
        'btn_primary_text' => '#ffffff',
        'btn_primary_hover_bg' => '#2563eb',
        'btn_primary_hover_text' => '#ffffff',
        'filter_bg' => '#111c44',
        'filter_border' => '#2a3b68',
        'filter_text' => '#94a3b8',
        'filter_active_bg' => '#3b82f6',
        'filter_active_text' => '#ffffff',
        'header_bg' => '#0a1128',
        'header_border' => '#1e293b',
        'sidebar_bg' => '#0a1128',
        'sidebar_border' => '#1e293b',
        'sidebar_grad_start' => '#2563eb',
        'sidebar_grad_mid' => '#38bdf8',
        'sidebar_grad_end' => '#06b6d4',
        'sidebar_grad_text' => '#ffffff',
        'search_bg' => '#111c44',
        'search_border' => '#2a3b68',
        'search_focus_border' => '#38bdf8',
        'btn_access_text' => '#ffffff',
        'btn_access_hover_text' => '#38bdf8',
        'text_title' => '#f8fafc',
        'text_body' => '#cbd5e1',
        'text_muted' => '#94a3b8',
        'link_color' => '#38bdf8',
        'link_hover' => '#60a5fa',
        'border_color' => '#1e293b',
        'input_border' => '#2a3b68',
        'input_focus_border' => '#3b82f6',
    ];

    /**
     * Preset predeterminado de Academia Oscura.
     */
    public const DARK_PRESET = [
        'bg_main' => '#09090b',
        'card_bg' => '#121215',
        'card_border' => '#27272a',
        'btn_primary_bg' => '#e11d48',
        'btn_primary_text' => '#ffffff',
        'btn_primary_hover_bg' => '#be123c',
        'btn_primary_hover_text' => '#ffffff',
        'filter_bg' => '#121215',
        'filter_border' => '#27272a',
        'filter_text' => '#a1a1aa',
        'filter_active_bg' => '#e11d48',
        'filter_active_text' => '#ffffff',
        'header_bg' => '#09090b',
        'header_border' => '#27272a',
        'sidebar_bg' => '#09090b',
        'sidebar_border' => '#27272a',
        'sidebar_grad_start' => '#be123c',
        'sidebar_grad_mid' => '#fb7185',
        'sidebar_grad_end' => '#e11d48',
        'sidebar_grad_text' => '#ffffff',
        'search_bg' => '#121215',
        'search_border' => '#27272a',
        'search_focus_border' => '#fb7185',
        'btn_access_text' => '#ffffff',
        'btn_access_hover_text' => '#fb7185',
        'text_title' => '#ffffff',
        'text_body' => '#d4d4d8',
        'text_muted' => '#71717a',
        'link_color' => '#fb7185',
        'link_hover' => '#fda4af',
        'border_color' => '#27272a',
        'input_border' => '#27272a',
        'input_focus_border' => '#e11d48',
    ];

    /**
     * Preset predeterminado de Academia Elegante.
     */
    public const ELEGANT_PRESET = [
        'bg_main' => '#071512',
        'card_bg' => '#0c221e',
        'card_border' => '#163b34',
        'btn_primary_bg' => '#10b981',
        'btn_primary_text' => '#000000',
        'btn_primary_hover_bg' => '#059669',
        'btn_primary_hover_text' => '#ffffff',
        'filter_bg' => '#0c221e',
        'filter_border' => '#163b34',
        'filter_text' => '#a7f3d0',
        'filter_active_bg' => '#10b981',
        'filter_active_text' => '#000000',
        'header_bg' => '#05100e',
        'header_border' => '#163b34',
        'sidebar_bg' => '#05100e',
        'sidebar_border' => '#163b34',
        'sidebar_grad_start' => '#059669',
        'sidebar_grad_mid' => '#34d399',
        'sidebar_grad_end' => '#10b981',
        'sidebar_grad_text' => '#000000',
        'search_bg' => '#0c221e',
        'search_border' => '#163b34',
        'search_focus_border' => '#34d399',
        'btn_access_text' => '#ffffff',
        'btn_access_hover_text' => '#34d399',
        'text_title' => '#f0fdf4',
        'text_body' => '#d1fae5',
        'text_muted' => '#6ee7b7',
        'link_color' => '#34d399',
        'link_hover' => '#6ee7b7',
        'border_color' => '#163b34',
        'input_border' => '#163b34',
        'input_focus_border' => '#10b981',
    ];

    /**
     * Definición estructurada de todos los parámetros editables.
     *
     * @return array<string, array{label: string, group: string, description: string}>
     */
    public static function getFieldDefinitions(): array
    {
        return [
            // A. Estructura General
            'bg_main' => [
                'label' => 'Color de Fondo Principal',
                'group' => 'Estructura General',
                'description' => 'Fondo de la página completa.',
            ],
            'card_bg' => [
                'label' => 'Color de Tarjetas',
                'group' => 'Estructura General',
                'description' => 'Fondo de tarjetas de cursos, recursos y módulos.',
            ],
            'card_border' => [
                'label' => 'Borde de Tarjetas',
                'group' => 'Estructura General',
                'description' => 'Color del contorno de tarjetas y contenedores.',
            ],

            // B. Botón Principal
            'btn_primary_bg' => [
                'label' => 'Fondo Botón Principal',
                'group' => 'Botón Principal',
                'description' => 'Color de fondo para botones de llamada a la acción.',
            ],
            'btn_primary_text' => [
                'label' => 'Texto Botón Principal',
                'group' => 'Botón Principal',
                'description' => 'Color del texto en botones principales.',
            ],
            'btn_primary_hover_bg' => [
                'label' => 'Fondo Hover Botón Principal',
                'group' => 'Botón Principal',
                'description' => 'Fondo al pasar el cursor sobre botones principales.',
            ],
            'btn_primary_hover_text' => [
                'label' => 'Texto Hover Botón Principal',
                'group' => 'Botón Principal',
                'description' => 'Texto al pasar el cursor sobre botones principales.',
            ],

            // C. Filtros
            'filter_bg' => [
                'label' => 'Fondo Botón Filtro',
                'group' => 'Filtros y Categorías',
                'description' => 'Fondo de botones de filtro inactivos.',
            ],
            'filter_border' => [
                'label' => 'Borde Botón Filtro',
                'group' => 'Filtros y Categorías',
                'description' => 'Borde de botones de filtro inactivos.',
            ],
            'filter_text' => [
                'label' => 'Texto Botón Filtro',
                'group' => 'Filtros y Categorías',
                'description' => 'Texto de botones de filtro inactivos.',
            ],
            'filter_active_bg' => [
                'label' => 'Fondo Filtro Activo',
                'group' => 'Filtros y Categorías',
                'description' => 'Fondo del filtro o categoría seleccionada.',
            ],
            'filter_active_text' => [
                'label' => 'Texto Filtro Activo',
                'group' => 'Filtros y Categorías',
                'description' => 'Texto del filtro o categoría seleccionada.',
            ],

            // D. Cabecera
            'header_bg' => [
                'label' => 'Fondo de Cabecera',
                'group' => 'Cabecera',
                'description' => 'Color de fondo de la barra de navegación superior.',
            ],
            'header_border' => [
                'label' => 'Borde de Cabecera',
                'group' => 'Cabecera',
                'description' => 'Línea divisoria inferior de la cabecera.',
            ],

            // E. Sidebar
            'sidebar_bg' => [
                'label' => 'Fondo de Sidebar',
                'group' => 'Barra Lateral (Sidebar)',
                'description' => 'Fondo del menú lateral público.',
            ],
            'sidebar_border' => [
                'label' => 'Borde de Sidebar',
                'group' => 'Barra Lateral (Sidebar)',
                'description' => 'Borde divisorio derecho del menú lateral.',
            ],
            'sidebar_grad_start' => [
                'label' => 'Gradiente Menú (Inicio)',
                'group' => 'Barra Lateral (Sidebar)',
                'description' => 'Color inicial del degradado de títulos de sección (#D1A51A en Clásica).',
            ],
            'sidebar_grad_mid' => [
                'label' => 'Gradiente Menú (Medio)',
                'group' => 'Barra Lateral (Sidebar)',
                'description' => 'Color intermedio del degradado de títulos (#FFE71D en Clásica).',
            ],
            'sidebar_grad_end' => [
                'label' => 'Gradiente Menú (Fin)',
                'group' => 'Barra Lateral (Sidebar)',
                'description' => 'Color final del degradado de títulos (#DFB619 en Clásica).',
            ],
            'sidebar_grad_text' => [
                'label' => 'Texto Título Secciones Menú',
                'group' => 'Barra Lateral (Sidebar)',
                'description' => 'Color de texto sobre los encabezados con gradiente del menú.',
            ],

            // F. Buscador
            'search_bg' => [
                'label' => 'Fondo del Buscador',
                'group' => 'Buscador',
                'description' => 'Fondo del campo de búsqueda global.',
            ],
            'search_border' => [
                'label' => 'Borde del Buscador',
                'group' => 'Buscador',
                'description' => 'Borde normal del buscador.',
            ],
            'search_focus_border' => [
                'label' => 'Borde Buscador al Seleccionar',
                'group' => 'Buscador',
                'description' => 'Color de resalte del buscador cuando está activo.',
            ],

            // G. Botón Acceso
            'btn_access_text' => [
                'label' => 'Texto Botón "Acceder"',
                'group' => 'Acceso y Autenticación',
                'description' => 'Color del texto del botón de inicio de sesión en cabecera.',
            ],
            'btn_access_hover_text' => [
                'label' => 'Texto Hover Botón "Acceder"',
                'group' => 'Acceso y Autenticación',
                'description' => 'Color de texto al pasar el cursor sobre Acceder.',
            ],

            // H. Tipografía
            'text_title' => [
                'label' => 'Texto Títulos (H1, H2, H3)',
                'group' => 'Tipografía y Textos',
                'description' => 'Color de encabezados principales y nombres de secciones.',
            ],
            'text_body' => [
                'label' => 'Texto Principal',
                'group' => 'Tipografía y Textos',
                'description' => 'Color del cuerpo de texto y descripciones.',
            ],
            'text_muted' => [
                'label' => 'Texto Secundario',
                'group' => 'Tipografía y Textos',
                'description' => 'Color de subtítulos, fechas y metadatos complementarios.',
            ],

            // I. Enlaces
            'link_color' => [
                'label' => 'Color de Enlaces',
                'group' => 'Enlaces y Acentos',
                'description' => 'Color de hipervínculos y elementos destacados.',
            ],
            'link_hover' => [
                'label' => 'Color de Enlaces Hover',
                'group' => 'Enlaces y Acentos',
                'description' => 'Color de enlaces al pasar el cursor por encima.',
            ],

            // J. Bordes y Formularios
            'border_color' => [
                'label' => 'Color de Divisores y Bordes',
                'group' => 'Formularios y Bordes',
                'description' => 'Líneas divisorias y separadores generales.',
            ],
            'input_border' => [
                'label' => 'Borde de Campos de Formulario',
                'group' => 'Formularios y Bordes',
                'description' => 'Borde base para inputs y selects.',
            ],
            'input_focus_border' => [
                'label' => 'Borde Campos al Seleccionar',
                'group' => 'Formularios y Bordes',
                'description' => 'Borde al enfocar campos de formulario.',
            ],
        ];
    }

    /**
     * Obtiene la configuración del tema activo con fallback garantizado a Academia Clásica.
     *
     * @return array<string, string>
     */
    public static function getActiveThemeSettings(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function (): array {
            try {
                $activeTheme = Theme::where('is_active', true)->first();

                if (! $activeTheme) {
                    $activeTheme = Theme::where('slug', 'academy-classic')->first();
                }

                if ($activeTheme && ! empty($activeTheme->settings)) {
                    return array_merge(self::CLASSIC_PRESET, $activeTheme->settings);
                }
            } catch (\Throwable $e) {
                // Si la tabla no existe o hay un error de conexión, usamos el fallback clásico.
            }

            return self::CLASSIC_PRESET;
        });
    }

    /**
     * Limpia la caché del tema activo.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Genera la etiqueta <style> con las variables CSS del tema activo.
     */
    public static function renderCssVariables(): string
    {
        $s = self::getActiveThemeSettings();

        return <<<CSS
<style id="theme-appearance-variables">
:root {
    --color-dark-bg: {$s['bg_main']} !important;
    --color-dark-card: {$s['card_bg']} !important;
    --color-dark-border: {$s['card_border']} !important;
    --color-gold-400: {$s['btn_primary_bg']} !important;
    --color-gold-500: {$s['btn_primary_hover_bg']} !important;

    /* Variables temáticas semánticas */
    --theme-bg-main: {$s['bg_main']};
    --theme-card-bg: {$s['card_bg']};
    --theme-card-border: {$s['card_border']};
    --theme-primary-bg: {$s['btn_primary_bg']};
    --theme-primary-text: {$s['btn_primary_text']};
    --theme-primary-hover-bg: {$s['btn_primary_hover_bg']};
    --theme-primary-hover-text: {$s['btn_primary_hover_text']};
    --theme-header-bg: {$s['header_bg']};
    --theme-header-border: {$s['header_border']};
    --theme-sidebar-bg: {$s['sidebar_bg']};
    --theme-sidebar-border: {$s['sidebar_border']};
    --theme-sidebar-grad-start: {$s['sidebar_grad_start']};
    --theme-sidebar-grad-mid: {$s['sidebar_grad_mid']};
    --theme-sidebar-grad-end: {$s['sidebar_grad_end']};
    --theme-sidebar-grad-text: {$s['sidebar_grad_text']};
    --theme-search-bg: {$s['search_bg']};
    --theme-search-border: {$s['search_border']};
    --theme-search-focus-border: {$s['search_focus_border']};
    --theme-filter-bg: {$s['filter_bg']};
    --theme-filter-border: {$s['filter_border']};
    --theme-filter-text: {$s['filter_text']};
    --theme-filter-active-bg: {$s['filter_active_bg']};
    --theme-filter-active-text: {$s['filter_active_text']};
    --theme-btn-access-text: {$s['btn_access_text']};
    --theme-btn-access-hover-text: {$s['btn_access_hover_text']};
    --theme-text-title: {$s['text_title']};
    --theme-text-body: {$s['text_body']};
    --theme-text-muted: {$s['text_muted']};
    --theme-link-color: {$s['link_color']};
    --theme-link-hover: {$s['link_hover']};
    --theme-border-color: {$s['border_color']};
    --theme-input-border: {$s['input_border']};
    --theme-input-focus-border: {$s['input_focus_border']};
}

/* Aplicación de variables a elementos clave */
body.bg-dark-bg {
    background-color: var(--theme-bg-main) !important;
    color: var(--theme-text-body);
}

.theme-header {
    background-color: var(--theme-header-bg) !important;
    border-color: var(--theme-header-border) !important;
}

.theme-sidebar {
    background-color: var(--theme-sidebar-bg) !important;
    border-color: var(--theme-sidebar-border) !important;
}

.theme-sidebar-section-header {
    background: linear-gradient(45deg, var(--theme-sidebar-grad-start), var(--theme-sidebar-grad-mid), var(--theme-sidebar-grad-end)) !important;
    color: var(--theme-sidebar-grad-text) !important;
}

.theme-card {
    background-color: var(--theme-card-bg) !important;
    border-color: var(--theme-card-border) !important;
}

.theme-btn-primary {
    background-color: var(--theme-primary-bg) !important;
    color: var(--theme-primary-text) !important;
}

.theme-btn-primary:hover {
    background-color: var(--theme-primary-hover-bg) !important;
    color: var(--theme-primary-hover-text) !important;
}
</style>
CSS;
    }

    /**
     * Valida que un valor sea un código hexadecimal válido (#RGB o #RRGGBB).
     */
    public static function isValidHex(?string $hex): bool
    {
        if (! $hex) {
            return false;
        }

        return (bool) preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', trim($hex));
    }
}
