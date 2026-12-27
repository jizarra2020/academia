<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceFingerprint extends Model
{
    protected $fillable = [
        'user_id',
        'fingerprint_hash',
        'ip_address',
        'user_agent',
        'screen_resolution',
        'timezone',
        'language',
        'platform',
        'canvas_hash',
        'webgl_hash',
        'audio_hash',
        'fonts_hash',
        'is_registration',
    ];

    protected $casts = [
        'canvas_hash' => 'array',
        'webgl_hash' => 'array',
        'audio_hash' => 'array',
        'fonts_hash' => 'array',
        'is_registration' => 'boolean',
    ];

    /**
     * Crear fingerprint para un usuario
     */
    public static function createForUser(User $user, array $data, bool $isRegistration = false): self
    {
        return self::create([
            'user_id' => $user->id,
            'fingerprint_hash' => $data['fingerprint_hash'] ?? self::generateHash($data),
            'ip_address' => $data['ip_address'] ?? request()->ip(),
            'user_agent' => $data['user_agent'] ?? request()->userAgent(),
            'screen_resolution' => $data['screen_resolution'] ?? null,
            'timezone' => $data['timezone'] ?? null,
            'language' => $data['language'] ?? null,
            'platform' => $data['platform'] ?? null,
            'canvas_hash' => $data['canvas_hash'] ?? null,
            'webgl_hash' => $data['webgl_hash'] ?? null,
            'audio_hash' => $data['audio_hash'] ?? null,
            'fonts_hash' => $data['fonts_hash'] ?? null,
            'is_registration' => $isRegistration,
        ]);
    }

    /**
     * Generar hash único del fingerprint
     */
    public static function generateHash(array $data): string
    {
        $components = [
            $data['user_agent'] ?? request()->userAgent(),
            $data['screen_resolution'] ?? '',
            $data['timezone'] ?? '',
            $data['language'] ?? '',
            $data['platform'] ?? '',
            $data['canvas_hash'] ?? '',
            $data['webgl_hash'] ?? '',
            $data['audio_hash'] ?? '',
        ];

        return hash('sha256', implode('|', $components));
    }

    /**
     * Verificar si el fingerprint ya fue usado en un registro
     */
    public static function wasUsedForRegistration(string $fingerprintHash): bool
    {
        return self::where('fingerprint_hash', $fingerprintHash)
            ->where('is_registration', true)
            ->exists();
    }

    /**
     * Verificar si la IP ya fue usada en un registro
     */
    public static function ipUsedForRegistration(string $ip): bool
    {
        return self::where('ip_address', $ip)
            ->where('is_registration', true)
            ->exists();
    }

    /**
     * Obtener usuario que registró con este fingerprint
     */
    public static function getUserByFingerprint(string $fingerprintHash): ?User
    {
        $record = self::where('fingerprint_hash', $fingerprintHash)
            ->where('is_registration', true)
            ->first();

        return $record?->user;
    }

    /**
     * Obtener usuario que registró con esta IP
     */
    public static function getUserByIp(string $ip): ?User
    {
        $record = self::where('ip_address', $ip)
            ->where('is_registration', true)
            ->first();

        return $record?->user;
    }

    // Relación
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
