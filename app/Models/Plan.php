<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'price',
        'discount_price',
        'billing_cycle',
        'features',
        'metadata',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'metadata' => 'array',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
    ];

    // ==========================================
    // Límites de Descargas y Prompts
    // ==========================================

    /**
     * Obtener límite de descargas diarias
     * Lee de metadata (sincronizado con ManagePlans)
     */
    public function getDailyDownloadLimit(): int
    {
        // Primero intenta metadata (ManagePlans), luego features (legacy)
        return $this->metadata['download_limit']
            ?? $this->features['daily_downloads']
            ?? 5;
    }

    /**
     * Obtener límite de prompts diarios
     */
    public function getDailyPromptLimit(): int
    {
        return $this->metadata['prompt_view_limit']
            ?? $this->features['daily_prompts']
            ?? 3;
    }

    /**
     * Verificar si tiene descargas ilimitadas (-1 = ilimitado)
     */
    public function hasUnlimitedDownloads(): bool
    {
        // VIP plans have unlimited downloads
        if ($this->type === 'vip' || $this->hasAccessToVip()) {
            return true;
        }

        return $this->getDailyDownloadLimit() === -1;
    }

    /**
     * Verificar si tiene prompts ilimitados (-1 = ilimitado)
     */
    public function hasUnlimitedPrompts(): bool
    {
        // VIP plans have unlimited prompts
        if ($this->type === 'vip' || $this->hasAccessToVip()) {
            return true;
        }

        return $this->getDailyPromptLimit() === -1;
    }

    // ==========================================
    // Permisos VIP y Premium
    // ==========================================

    /**
     * Verificar si tiene acceso a contenido VIP
     */
    public function hasAccessToVip(): bool
    {
        return $this->metadata['access_vip']
            ?? $this->features['access_premium_resources']
            ?? false;
    }

    /**
     * Verificar si puede saltar el countdown de descargas
     */
    public function canSkipCountdown(): bool
    {
        // VIPs siempre saltan countdown, o si está definido explícitamente
        if ($this->type === 'vip') {
            return true;
        }

        return $this->metadata['skip_countdown']
            ?? $this->features['skip_countdown']
            ?? false;
    }

    // ==========================================
    // Categorías Permitidas
    // ==========================================

    /**
     * Obtener categorías de recursos permitidas
     * Retorna array de IDs de categorías, vacío = todas permitidas
     */
    public function getAllowedCategories(): array
    {
        $categories = $this->metadata['allowed_categories'] ?? [];

        // Si está vacío, significa todas las categorías permitidas
        return is_array($categories) ? $categories : [];
    }

    /**
     * Verificar si tiene acceso a una categoría específica
     */
    public function hasAccessToCategory(int $categoryId): bool
    {
        // VIP plans have access to ALL categories
        if ($this->type === 'vip' || $this->hasAccessToVip()) {
            return true;
        }

        $allowed = $this->getAllowedCategories();

        // Empty array = NO premium categories (free plan behavior)
        // Only VIP or plans with explicit categories can access paid resources
        if (empty($allowed)) {
            return false;
        }

        // Verificar si la categoría o su padre está en la lista
        return in_array($categoryId, $allowed) || in_array((string) $categoryId, $allowed);
    }

    // ==========================================
    // Comisiones (Plan Instructor y VIP)
    // ==========================================

    /**
     * Obtener porcentaje de comisión del vendedor
     */
    public function getSellerCommissionPercent(string $productType = 'course'): int
    {
        // Plan VIP: comisiones por tipo de producto
        if ($this->type === 'vip') {
            $key = 'commission_'.$productType;

            return $this->metadata[$key] ?? 70;
        }

        // Plan Instructor: comisión única
        return $this->metadata['commission_percent'] ?? 70;
    }

    /**
     * Obtener límite de cursos gratuitos (para instructores)
     */
    public function getMaxFreeCourses(): int
    {
        return $this->metadata['max_free_courses'] ?? 3;
    }
}
