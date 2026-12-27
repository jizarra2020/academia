<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class DownloadToken extends Model
{
    protected $fillable = [
        'token',
        'resource_file_id',
        'resource_id',
        'user_id',
        'ip_address',
        'expires_at',
        'used_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    /**
     * Generar un nuevo token de descarga
     */
    public static function generateFor(ResourceFile $file, ?int $userId = null, ?string $ipAddress = null): self
    {
        // Limpiar tokens expirados antes de crear uno nuevo
        self::cleanExpired();

        return self::create([
            'token' => Str::random(64),
            'resource_file_id' => $file->id,
            'resource_id' => $file->resource_id,
            'user_id' => $userId,
            'ip_address' => $ipAddress,
            'expires_at' => now()->addMinutes(30),
        ]);
    }

    /**
     * Buscar y validar un token
     */
    public static function findValid(string $token): ?self
    {
        return self::where('token', $token)
            ->where('expires_at', '>', now())
            ->whereNull('used_at')
            ->first();
    }

    /**
     * Marcar el token como usado (para conteo)
     */
    public function markAsUsed(): void
    {
        $this->update(['used_at' => now()]);
    }

    /**
     * Limpiar tokens antiguos (más de 24 horas)
     * Mantiene los del día de hoy para el conteo diario
     */
    public static function cleanExpired(): void
    {
        self::where('created_at', '<', now()->subDay())->delete();
    }

    /**
     * Verificar si el token es válido
     */
    public function isValid(): bool
    {
        return $this->expires_at->isFuture() && is_null($this->used_at);
    }

    // Relaciones
    public function resourceFile(): BelongsTo
    {
        return $this->belongsTo(ResourceFile::class);
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
