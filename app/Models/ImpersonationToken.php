<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ImpersonationToken extends Model
{
    protected $fillable = [
        'admin_id',
        'target_user_id',
        'token',
        'expires_at',
        'used',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used' => 'boolean',
    ];

    /**
     * Generate a new impersonation token
     */
    public static function generate(int $adminId, int $targetUserId): self
    {
        // Delete any existing unused tokens for this admin/target combination
        self::where('admin_id', $adminId)
            ->where('target_user_id', $targetUserId)
            ->where('used', false)
            ->delete();

        // Clean up expired tokens
        self::where('expires_at', '<', now())->delete();

        return self::create([
            'admin_id' => $adminId,
            'target_user_id' => $targetUserId,
            'token' => Str::random(64),
            'expires_at' => now()->addMinutes(5), // Token expires in 5 minutes
            'used' => false,
        ]);
    }

    /**
     * Find a valid token
     */
    public static function findValid(string $token): ?self
    {
        return self::where('token', $token)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();
    }

    /**
     * Mark token as used
     */
    public function markAsUsed(): void
    {
        $this->update(['used' => true]);
    }

    /**
     * Relationships
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function targetUser()
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }
}
