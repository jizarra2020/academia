<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'seller_id',
        'type',
        'item_id',
        'item_type',
        'amount',
        'platform_fee',
        'seller_earnings',
        'currency',
        'status',
        'payment_method',
        'payment_reference',
        'receipt_path',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'seller_earnings' => 'decimal:2',
        'metadata' => 'array',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function item()
    {
        return $this->morphTo();
    }

    // Scopes
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
    }

    public function scopeForSeller($query, $sellerId)
    {
        return $query->where('seller_id', $sellerId);
    }

    // Helper Methods
    public static function calculateFees($amount, $feePercentage = 30)
    {
        $platformFee = round($amount * ($feePercentage / 100), 2);
        $sellerEarnings = round($amount - $platformFee, 2);

        return [
            'platform_fee' => $platformFee,
            'seller_earnings' => $sellerEarnings,
        ];
    }

    /**
     * Get simple item type from class name
     * Converts 'App\Models\Course' to 'course'
     */
    public function getSimpleItemTypeAttribute()
    {
        if (! $this->item_type) {
            return null;
        }

        // If already simple type, return as is
        if (! str_contains($this->item_type, '\\')) {
            return $this->item_type;
        }

        // Extract class name from full path and lowercase it
        $className = class_basename($this->item_type);

        return strtolower($className);
    }

    /**
     * Get item name for display
     */
    public function getItemNameAttribute()
    {
        if (! $this->item_type || ! $this->item_id) {
            return 'Producto';
        }

        try {
            $item = $this->item;
            if ($item) {
                return $item->title ?? $item->name ?? 'Producto';
            }
        } catch (\Exception $e) {
            // If model doesn't exist, return type
        }

        return ucfirst($this->simple_item_type ?? 'Producto');
    }
}
