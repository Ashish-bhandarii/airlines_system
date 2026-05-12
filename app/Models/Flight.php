<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Flight extends Model
{
    protected $guarded = [];

    protected $with = ['airline:id,name', 'plane:id,code,capacity', 'origin:id,name', 'destination:id,name'];

    protected $casts = [
        'departure' => 'datetime',
        'arrival' => 'datetime',
        'last_priced_at' => 'datetime',
        'price' => 'decimal:2',
        'base_price' => 'decimal:2',
        'min_price' => 'decimal:2',
        'max_price' => 'decimal:2',
    ];

    public function airline()
    {
        return $this->belongsTo(Airline::class);
    }

    public function plane()
    {
        return $this->belongsTo(Plane::class, 'plane_id')->withDefault([
            'code' => 'N/A',
            "name" => "N/A"
        ]);
    }

    public function origin()
    {
        return $this->belongsTo(Airport::class, "origin_id");
    }

    public function destination()
    {
        return $this->belongsTo(Airport::class, "destination_id");
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Get the flight's pricing configuration
     */
    public function flightPricing()
    {
        return $this->hasOne(FlightPricing::class);
    }

    /**
     * Get dynamic price for this flight
     * 
     * @param string $class 'economy' or 'business'
     * @return array
     */
    public function getDynamicPrice(string $class = 'economy'): array
    {
        $pricingService = app(\App\Services\Pricing\DynamicPricingService::class);
        return $pricingService->calculatePrice($this, $class);
    }

    /**
     * Get the final dynamic price amount
     * 
     * @param string $class 'economy' or 'business'
     * @return float
     */
    public function getFinalPrice(string $class = 'economy'): float
    {
        $pricing = $this->getDynamicPrice($class);
        return $pricing['final_price'];
    }

    /**
     * Check if the flight is domestic (within Nepal)
     * 
     * @return bool
     */
    public function isDomestic()
    {
        // Load relationships if not already loaded
        $this->loadMissing(['origin.city.country', 'destination.city.country']);

        // Get country IDs from origin and destination
        $originCountryId = $this->origin?->city?->country_id;
        $destinationCountryId = $this->destination?->city?->country_id;

        // If either country is missing, cannot determine
        if (!$originCountryId || !$destinationCountryId) {
            return false;
        }

        // Check if both airports are in the same country (Nepal)
        return $originCountryId === $destinationCountryId;
    }

    /**
     * Check if the flight is international (crosses borders)
     * 
     * @return bool
     */
    public function isInternational()
    {
        // Load relationships if not already loaded
        $this->loadMissing(['origin.city.country', 'destination.city.country']);

        // Get country IDs from origin and destination
        $originCountryId = $this->origin?->city?->country_id;
        $destinationCountryId = $this->destination?->city?->country_id;

        // If either country is missing, cannot determine
        if (!$originCountryId || !$destinationCountryId) {
            return false;
        }

        // Check if airports are in different countries
        return $originCountryId !== $destinationCountryId;
    }

    /**
     * Get the flight type as a string
     * 
     * @return string
     */
    public function getFlightType()
    {
        if ($this->isDomestic()) {
            return 'Domestic';
        } elseif ($this->isInternational()) {
            return 'International';
        }
        return 'Unknown';
    }

    /**
     * Scope to filter only domestic flights
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDomestic($query)
    {
        return $query->whereHas('origin.city', function ($q) {
            $q->whereNotNull('country_id');
        })->whereHas('destination.city', function ($q) {
            $q->whereNotNull('country_id');
        })->whereHas('origin.city', function ($originQuery) {
            $originQuery->whereRaw('country_id = (SELECT country_id FROM cities WHERE cities.id = (SELECT city_id FROM airports WHERE airports.id = flights.destination_id))');
        });
    }

    /**
     * Scope to filter only international flights
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInternational($query)
    {
        return $query->whereHas('origin.city', function ($q) {
            $q->whereNotNull('country_id');
        })->whereHas('destination.city', function ($q) {
            $q->whereNotNull('country_id');
        })->whereHas('origin.city', function ($originQuery) {
            $originQuery->whereRaw('country_id != (SELECT country_id FROM cities WHERE cities.id = (SELECT city_id FROM airports WHERE airports.id = flights.destination_id))');
        });
    }
}


