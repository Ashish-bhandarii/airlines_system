<?php

namespace App\Services;

use App\Models\Flight;
use App\Models\Country;
use Illuminate\Support\Collection;

class FlightClassificationService
{
    /**
     * Get all domestic flights
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getDomesticFlights()
    {
        return Flight::domestic()->get();
    }

    /**
     * Get all international flights
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getInternationalFlights()
    {
        return Flight::international()->get();
    }

    /**
     * Get flights grouped by type (domestic/international)
     * 
     * @return array
     */
    public static function getFlightsGroupedByType()
    {
        return [
            'domestic' => self::getDomesticFlights(),
            'international' => self::getInternationalFlights(),
        ];
    }

    /**
     * Get flight statistics
     * 
     * @return array
     */
    public static function getFlightStatistics()
    {
        $totalFlights = Flight::count();
        $domesticCount = Flight::domestic()->count();
        $internationalCount = Flight::international()->count();
        $unknownCount = $totalFlights - ($domesticCount + $internationalCount);

        return [
            'total' => $totalFlights,
            'domestic' => $domesticCount,
            'international' => $internationalCount,
            'unknown' => $unknownCount,
            'domestic_percentage' => $totalFlights > 0 ? round(($domesticCount / $totalFlights) * 100, 2) : 0,
            'international_percentage' => $totalFlights > 0 ? round(($internationalCount / $totalFlights) * 100, 2) : 0,
        ];
    }

    /**
     * Get flights from Nepal to a specific country
     * 
     * @param string $countryName
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getFlightsToCountry($countryName)
    {
        $country = Country::where('name', $countryName)->first();
        
        if (!$country) {
            return collect();
        }

        return Flight::whereHas('destination.city', function ($query) use ($country) {
            $query->where('country_id', $country->id);
        })->get();
    }

    /**
     * Get popular international destinations from Nepal
     * 
     * @param int $limit
     * @return Collection
     */
    public static function getPopularInternationalDestinations($limit = 10)
    {
        return Flight::international()
            ->with(['destination.city.country'])
            ->get()
            ->groupBy(function ($flight) {
                return $flight->destination->city->country->name ?? 'Unknown';
            })
            ->map(function ($flights) {
                return [
                    'count' => $flights->count(),
                    'flights' => $flights,
                ];
            })
            ->sortByDesc('count')
            ->take($limit);
    }

    /**
     * Check if a specific route is domestic or international
     * 
     * @param int $originAirportId
     * @param int $destinationAirportId
     * @return string 'domestic', 'international', or 'unknown'
     */
    public static function classifyRoute($originAirportId, $destinationAirportId)
    {
        $origin = \App\Models\Airport::with('city.country')->find($originAirportId);
        $destination = \App\Models\Airport::with('city.country')->find($destinationAirportId);

        if (!$origin || !$destination || 
            !$origin->city || !$destination->city || 
            !$origin->city->country_id || !$destination->city->country_id) {
            return 'unknown';
        }

        if ($origin->city->country_id === $destination->city->country_id) {
            return 'domestic';
        }

        return 'international';
    }
}
