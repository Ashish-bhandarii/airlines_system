<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightPricing extends Model
{
    use HasFactory;

    protected $table = 'flight_pricing';

    protected $fillable = [
        'flight_id',
        'base_economy_price',
        'base_business_price',
        'min_economy_price',
        'max_economy_price',
        'min_business_price',
        'max_business_price',
        'dynamic_pricing_enabled',
        'manual_multiplier',
    ];

    protected $casts = [
        'base_economy_price' => 'decimal:2',
        'base_business_price' => 'decimal:2',
        'min_economy_price' => 'decimal:2',
        'max_economy_price' => 'decimal:2',
        'min_business_price' => 'decimal:2',
        'max_business_price' => 'decimal:2',
        'dynamic_pricing_enabled' => 'boolean',
        'manual_multiplier' => 'decimal:2',
    ];

    /**
     * Get the flight this pricing belongs to
     */
    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }
}
