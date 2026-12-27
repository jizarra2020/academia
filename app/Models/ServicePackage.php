<?php

namespace App\Models;

use App\Support\CurrencyManager;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicePackage extends Model
{
    use HasFactory;

    public const BILLING_TYPE_ONE_TIME = 'one_time';

    public const BILLING_TYPE_RECURRING = 'recurring';

    protected $guarded = ['id'];

    protected $appends = [
        'billing_period_label',
        'billing_period_short_label',
        'formatted_price_with_billing',
    ];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'billing_interval_count' => 'integer',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get formatted price for display.
     */
    public function getFormattedPriceAttribute(): string
    {
        return CurrencyManager::formatConverted($this->price);
    }

    public function getBillingPeriodLabelAttribute(): string
    {
        if ($this->billing_type !== self::BILLING_TYPE_RECURRING) {
            return 'Pago único';
        }

        return 'Cada '.$this->getBillingIntervalDisplay();
    }

    public function getBillingPeriodShortLabelAttribute(): string
    {
        if ($this->billing_type !== self::BILLING_TYPE_RECURRING) {
            return 'Pago único';
        }

        return '/ '.$this->getBillingIntervalDisplay();
    }

    public function getFormattedPriceWithBillingAttribute(): string
    {
        return $this->formatted_price.' '.$this->billing_period_short_label;
    }

    protected function getBillingIntervalDisplay(): string
    {
        $count = max(1, (int) ($this->billing_interval_count ?: 1));

        $units = [
            'day' => ['día', 'días'],
            'month' => ['mes', 'meses'],
            'year' => ['año', 'años'],
        ];

        $unit = $this->billing_interval_unit;
        $labels = $units[$unit] ?? ['periodo', 'periodos'];

        if ($count === 1) {
            return match ($unit) {
                'day' => 'día',
                'month' => 'mes',
                'year' => 'año',
                default => 'periodo',
            };
        }

        return $count.' '.$labels[1];
    }
}
