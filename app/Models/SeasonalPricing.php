<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeasonalPricing extends Model
{
    use HasFactory;

    protected $table = 'seasonal_pricing';

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'multiplier',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'multiplier' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Scope to get only active seasonal pricing
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get seasonal pricing applicable for a given date
     */
    public function scopeForDate($query, $date)
    {
        return $query->where('start_date', '<=', $date)
                     ->where('end_date', '>=', $date);
    }
}
