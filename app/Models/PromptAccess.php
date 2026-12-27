<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromptAccess extends Model
{
    protected $fillable = [
        'user_id',
        'prompt_id',
        'action',
        'ip_address',
    ];

    /**
     * Registrar un acceso (vista o copia)
     */
    public static function record(int $userId, int $promptId, string $action = 'view'): self
    {
        return self::create([
            'user_id' => $userId,
            'prompt_id' => $promptId,
            'action' => $action,
            'ip_address' => request()->ip(),
        ]);
    }

    /**
     * Contar accesos "copy" del usuario hoy
     */
    public static function getTodayCopyCount(int $userId): int
    {
        return self::where('user_id', $userId)
            ->where('action', 'copy')
            ->whereDate('created_at', today())
            ->count();
    }

    /**
     * Verificar si el usuario ya copió este prompt hoy
     */
    public static function hasAccessedToday(int $userId, int $promptId, string $action = 'copy'): bool
    {
        return self::where('user_id', $userId)
            ->where('prompt_id', $promptId)
            ->where('action', $action)
            ->whereDate('created_at', today())
            ->exists();
    }

    /**
     * Obtener prompts únicos accedidos hoy
     */
    public static function getTodayUniquePromptsCopied(int $userId): int
    {
        return self::where('user_id', $userId)
            ->where('action', 'copy')
            ->whereDate('created_at', today())
            ->distinct('prompt_id')
            ->count('prompt_id');
    }

    // Relaciones
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function prompt(): BelongsTo
    {
        return $this->belongsTo(Prompt::class);
    }
}
