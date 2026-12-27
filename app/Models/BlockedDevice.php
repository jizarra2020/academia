<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlockedDevice extends Model
{
    protected $fillable = [
        'fingerprint_hash',
        'ip_address',
        'reason',
        'blocked_by',
        'blocked_until',
    ];

    protected $casts = [
        'blocked_until' => 'datetime',
    ];

    /**
     * Verificar si un fingerprint está bloqueado
     */
    public static function isFingerprintBlocked(string $fingerprintHash): bool
    {
        return self::where('fingerprint_hash', $fingerprintHash)
            ->where(function ($query) {
                $query->whereNull('blocked_until')
                    ->orWhere('blocked_until', '>', now());
            })
            ->exists();
    }

    /**
     * Verificar si una IP está bloqueada
     */
    public static function isIpBlocked(string $ip): bool
    {
        return self::where('ip_address', $ip)
            ->where(function ($query) {
                $query->whereNull('blocked_until')
                    ->orWhere('blocked_until', '>', now());
            })
            ->exists();
    }

    /**
     * Verificar si el dispositivo o IP están bloqueados
     */
    public static function isBlocked(?string $fingerprintHash, ?string $ip): bool
    {
        if ($fingerprintHash && self::isFingerprintBlocked($fingerprintHash)) {
            return true;
        }

        if ($ip && self::isIpBlocked($ip)) {
            return true;
        }

        return false;
    }

    /**
     * Bloquear un fingerprint
     */
    public static function blockFingerprint(string $fingerprintHash, ?string $reason = null, ?int $blockedBy = null): self
    {
        return self::create([
            'fingerprint_hash' => $fingerprintHash,
            'reason' => $reason ?? 'Intento de multi-cuenta',
            'blocked_by' => $blockedBy,
        ]);
    }

    /**
     * Bloquear una IP
     */
    public static function blockIp(string $ip, ?string $reason = null, ?int $blockedBy = null): self
    {
        return self::create([
            'ip_address' => $ip,
            'reason' => $reason ?? 'Intento de multi-cuenta',
            'blocked_by' => $blockedBy,
        ]);
    }

    // Relación
    public function blockedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'blocked_by');
    }
}
