<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'multiplier',
        'conditions',
        'priority',
        'is_active',
        'description',
    ];

    protected $casts = [
        'multiplier' => 'decimal:2',
        'conditions' => 'array',
        'is_active' => 'boolean',
        'priority' => 'integer',
    ];

    /**
     * Scope to get only active rules
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by priority (highest first)
     */
    public function scopeByPriority($query)
    {
        return $query->orderBy('priority', 'desc');
    }

    /**
     * Get rules by type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Available rule types
     */
    public static function getTypes()
    {
        return [
            'occupancy' => 'Occupancy-Based Pricing',
            'time_to_departure' => 'Time to Departure',
            'day_of_week' => 'Day of Week',
            'time_of_day' => 'Time of Day',
            'surge' => 'Surge Pricing',
        ];
    }
}
