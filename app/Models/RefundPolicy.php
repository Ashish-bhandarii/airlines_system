<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RefundPolicy extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'min_hours_before_departure',
        'max_hours_before_departure',
        'refund_percentage',
        'processing_fee',
        'description',
        'is_active',
        'priority',
    ];

    protected $casts = [
        'refund_percentage' => 'decimal:2',
        'processing_fee' => 'decimal:2',
        'is_active' => 'boolean',
        'min_hours_before_departure' => 'integer',
        'max_hours_before_departure' => 'integer',
        'priority' => 'integer',
    ];

    /**
     * Scope for active policies
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope ordered by priority
     */
    public function scopeByPriority($query)
    {
        return $query->orderBy('priority', 'desc')->orderBy('min_hours_before_departure', 'desc');
    }

    /**
     * Find the applicable refund policy for given hours before departure
     */
    public static function findForHours(int $hoursBeforeDeparture): ?self
    {
        return static::active()
            ->byPriority()
            ->where('min_hours_before_departure', '<=', $hoursBeforeDeparture)
            ->where(function ($query) use ($hoursBeforeDeparture) {
                $query->whereNull('max_hours_before_departure')
                    ->orWhere('max_hours_before_departure', '>=', $hoursBeforeDeparture);
            })
            ->first();
    }

    /**
     * Calculate refund amount for a given original amount
     */
    public function calculateRefund(float $originalAmount): array
    {
        $refundBeforeFee = ($originalAmount * $this->refund_percentage) / 100;
        $refundAmount = max(0, $refundBeforeFee - $this->processing_fee);
        $forfeitedAmount = $originalAmount - $refundAmount;

        return [
            'original_amount' => $originalAmount,
            'refund_percentage' => $this->refund_percentage,
            'refund_before_fee' => $refundBeforeFee,
            'processing_fee' => $this->processing_fee,
            'refund_amount' => round($refundAmount, 2),
            'forfeited_amount' => round($forfeitedAmount, 2),
            'policy_name' => $this->name,
            'policy_id' => $this->id,
        ];
    }

    /**
     * Get all policies formatted for display
     */
    public static function getPolicyTiers(): array
    {
        return static::active()
            ->byPriority()
            ->get()
            ->map(function ($policy) {
                return [
                    'name' => $policy->name,
                    'min_hours' => $policy->min_hours_before_departure,
                    'max_hours' => $policy->max_hours_before_departure,
                    'refund_percentage' => $policy->refund_percentage,
                    'processing_fee' => $policy->processing_fee,
                    'description' => $policy->description,
                ];
            })
            ->toArray();
    }
}
