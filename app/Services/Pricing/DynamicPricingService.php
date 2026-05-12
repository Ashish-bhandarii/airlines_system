<?php

namespace App\Services\Pricing;

use App\Models\Flight;
use App\Models\FlightPricing;
use App\Models\PricingRule;
use App\Models\PricingSetting;
use App\Models\SeasonalPricing;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DynamicPricingService
{
    /**
     * Cache duration in minutes
     */
    protected int $cacheDuration = 5;

    /**
     * Calculate dynamic price for a flight
     *
     * @param Flight $flight
     * @param string $class 'economy' or 'business'
     * @return array
     */
    public function calculatePrice(Flight $flight, string $class = 'economy'): array
    {
        $cacheKey = "flight_price_{$flight->id}_{$class}";
        
        // Check if dynamic pricing is globally enabled
        if (!$this->isDynamicPricingEnabled()) {
            return $this->getStaticPrice($flight, $class);
        }

        // Get or calculate price
        return Cache::remember($cacheKey, $this->cacheDuration * 60, function () use ($flight, $class) {
            return $this->computeDynamicPrice($flight, $class);
        });
    }

    /**
     * Force recalculate price (bypass cache)
     */
    public function recalculatePrice(Flight $flight, string $class = 'economy'): array
    {
        $cacheKey = "flight_price_{$flight->id}_{$class}";
        Cache::forget($cacheKey);
        
        return $this->calculatePrice($flight, $class);
    }

    /**
     * Get static (non-dynamic) price
     */
    protected function getStaticPrice(Flight $flight, string $class): array
    {
        $basePrice = $this->getBasePrice($flight, $class);
        
        return [
            'base_price' => $basePrice,
            'final_price' => $basePrice,
            'multiplier' => 1.00,
            'breakdown' => [],
            'is_dynamic' => false,
        ];
    }

    /**
     * Compute the dynamic price with all factors
     */
    protected function computeDynamicPrice(Flight $flight, string $class): array
    {
        $basePrice = $this->getBasePrice($flight, $class);
        $flightPricing = $flight->flightPricing;
        
        // Check if dynamic pricing is enabled for this specific flight
        if ($flightPricing && !$flightPricing->dynamic_pricing_enabled) {
            $manualMultiplier = $flightPricing->manual_multiplier ?? 1.00;
            return [
                'base_price' => $basePrice,
                'final_price' => round($basePrice * $manualMultiplier, 2),
                'multiplier' => $manualMultiplier,
                'breakdown' => $manualMultiplier != 1.00 ? [['name' => 'Manual Adjustment', 'multiplier' => $manualMultiplier]] : [],
                'is_dynamic' => false,
            ];
        }

        $totalMultiplier = 1.00;
        $breakdown = [];

        // 1. Occupancy-based pricing
        $occupancyResult = $this->calculateOccupancyMultiplier($flight);
        if ($occupancyResult['multiplier'] != 1.00) {
            $totalMultiplier *= $occupancyResult['multiplier'];
            $breakdown[] = $occupancyResult;
        }

        // 2. Time to departure pricing
        $timeResult = $this->calculateTimeToDepatureMultiplier($flight);
        if ($timeResult['multiplier'] != 1.00) {
            $totalMultiplier *= $timeResult['multiplier'];
            $breakdown[] = $timeResult;
        }

        // 3. Day of week pricing
        $dayResult = $this->calculateDayOfWeekMultiplier($flight);
        if ($dayResult['multiplier'] != 1.00) {
            $totalMultiplier *= $dayResult['multiplier'];
            $breakdown[] = $dayResult;
        }

        // 4. Time of day pricing
        $timeOfDayResult = $this->calculateTimeOfDayMultiplier($flight);
        if ($timeOfDayResult['multiplier'] != 1.00) {
            $totalMultiplier *= $timeOfDayResult['multiplier'];
            $breakdown[] = $timeOfDayResult;
        }

        // 5. Seasonal pricing
        $seasonalResult = $this->calculateSeasonalMultiplier($flight);
        if ($seasonalResult['multiplier'] != 1.00) {
            $totalMultiplier *= $seasonalResult['multiplier'];
            $breakdown[] = $seasonalResult;
        }

        // 6. Surge pricing (high demand detection)
        $surgeResult = $this->calculateSurgeMultiplier($flight);
        if ($surgeResult['multiplier'] != 1.00) {
            $totalMultiplier *= $surgeResult['multiplier'];
            $breakdown[] = $surgeResult;
        }

        // 7. Manual multiplier from flight pricing
        if ($flightPricing && $flightPricing->manual_multiplier != 1.00) {
            $totalMultiplier *= $flightPricing->manual_multiplier;
            $breakdown[] = [
                'name' => 'Manual Adjustment',
                'multiplier' => $flightPricing->manual_multiplier,
            ];
        }

        // Calculate final price
        $calculatedPrice = round($basePrice * $totalMultiplier, 2);
        
        // Apply min/max bounds
        $finalPrice = $this->applyPriceBounds($calculatedPrice, $flight, $class);

        return [
            'base_price' => $basePrice,
            'final_price' => $finalPrice,
            'calculated_price' => $calculatedPrice,
            'multiplier' => round($totalMultiplier, 4),
            'breakdown' => $breakdown,
            'is_dynamic' => true,
            'bounds_applied' => $calculatedPrice != $finalPrice,
        ];
    }

    /**
     * Get base price for flight and class
     */
    protected function getBasePrice(Flight $flight, string $class): float
    {
        $flightPricing = $flight->flightPricing;
        
        if ($class === 'business') {
            // Priority: flight_pricing > flight.business_price > flight.price * 1.5
            if ($flightPricing && $flightPricing->base_business_price) {
                return (float) $flightPricing->base_business_price;
            }
            return (float) ($flight->business_price ?? ($flight->price * 1.5));
        }
        
        // Economy class
        if ($flightPricing && $flightPricing->base_economy_price) {
            return (float) $flightPricing->base_economy_price;
        }
        return (float) ($flight->economy_price ?? $flight->price);
    }

    /**
     * Calculate occupancy-based multiplier
     * Higher occupancy = Higher prices
     */
    protected function calculateOccupancyMultiplier(Flight $flight): array
    {
        $flight->loadMissing('plane');
        $capacity = $flight->plane->capacity ?? 100;
        $booked = $capacity - ($flight->remain_seats ?? $capacity);
        $occupancyRate = ($booked / $capacity) * 100;

        $rules = PricingRule::active()
            ->ofType('occupancy')
            ->byPriority()
            ->get();

        foreach ($rules as $rule) {
            $conditions = $rule->conditions ?? [];
            $minOccupancy = $conditions['min_occupancy'] ?? 0;
            $maxOccupancy = $conditions['max_occupancy'] ?? 100;

            if ($occupancyRate >= $minOccupancy && $occupancyRate <= $maxOccupancy) {
                return [
                    'name' => $rule->name,
                    'type' => 'occupancy',
                    'multiplier' => (float) $rule->multiplier,
                    'occupancy_rate' => round($occupancyRate, 1),
                ];
            }
        }

        // Default occupancy-based pricing if no rules match
        return $this->getDefaultOccupancyMultiplier($occupancyRate);
    }

    /**
     * Default occupancy multiplier when no rules are defined
     */
    protected function getDefaultOccupancyMultiplier(float $occupancyRate): array
    {
        $multiplier = 1.00;
        $name = 'Normal Demand';

        if ($occupancyRate >= 90) {
            $multiplier = 1.40; // 40% increase for almost full flights
            $name = 'Very High Demand';
        } elseif ($occupancyRate >= 75) {
            $multiplier = 1.25; // 25% increase
            $name = 'High Demand';
        } elseif ($occupancyRate >= 50) {
            $multiplier = 1.10; // 10% increase
            $name = 'Moderate Demand';
        } elseif ($occupancyRate < 25) {
            $multiplier = 0.90; // 10% discount for low occupancy
            $name = 'Low Demand Discount';
        }

        return [
            'name' => $name,
            'type' => 'occupancy',
            'multiplier' => $multiplier,
            'occupancy_rate' => round($occupancyRate, 1),
        ];
    }

    /**
     * Calculate time-to-departure multiplier
     * Last-minute bookings cost more, early birds may get discounts
     */
    protected function calculateTimeToDepatureMultiplier(Flight $flight): array
    {
        $departure = Carbon::parse($flight->departure);
        $now = Carbon::now();
        $hoursUntilDeparture = $now->diffInHours($departure, false);
        
        // Flight has already departed
        if ($hoursUntilDeparture < 0) {
            return ['name' => 'N/A', 'type' => 'time_to_departure', 'multiplier' => 1.00];
        }

        $daysUntilDeparture = $hoursUntilDeparture / 24;

        $rules = PricingRule::active()
            ->ofType('time_to_departure')
            ->byPriority()
            ->get();

        foreach ($rules as $rule) {
            $conditions = $rule->conditions ?? [];
            $minDays = $conditions['min_days'] ?? 0;
            $maxDays = $conditions['max_days'] ?? 365;

            if ($daysUntilDeparture >= $minDays && $daysUntilDeparture <= $maxDays) {
                return [
                    'name' => $rule->name,
                    'type' => 'time_to_departure',
                    'multiplier' => (float) $rule->multiplier,
                    'days_until_departure' => round($daysUntilDeparture, 1),
                ];
            }
        }

        // Default time-based pricing
        return $this->getDefaultTimeMultiplier($daysUntilDeparture);
    }

    /**
     * Default time-to-departure multiplier
     */
    protected function getDefaultTimeMultiplier(float $daysUntilDeparture): array
    {
        $multiplier = 1.00;
        $name = 'Standard Booking';

        if ($daysUntilDeparture <= 1) {
            $multiplier = 1.50; // 50% increase for last-minute (within 24 hours)
            $name = 'Last Minute Booking';
        } elseif ($daysUntilDeparture <= 3) {
            $multiplier = 1.30; // 30% increase
            $name = 'Late Booking';
        } elseif ($daysUntilDeparture <= 7) {
            $multiplier = 1.15; // 15% increase
            $name = 'Short Notice';
        } elseif ($daysUntilDeparture >= 30) {
            $multiplier = 0.95; // 5% early bird discount
            $name = 'Early Bird Discount';
        } elseif ($daysUntilDeparture >= 60) {
            $multiplier = 0.90; // 10% discount for very early bookings
            $name = 'Advance Booking Discount';
        }

        return [
            'name' => $name,
            'type' => 'time_to_departure',
            'multiplier' => $multiplier,
            'days_until_departure' => round($daysUntilDeparture, 1),
        ];
    }

    /**
     * Calculate day-of-week multiplier
     */
    protected function calculateDayOfWeekMultiplier(Flight $flight): array
    {
        $departure = Carbon::parse($flight->departure);
        $dayOfWeek = $departure->dayOfWeek; // 0 = Sunday, 6 = Saturday
        $dayName = $departure->format('l');

        $rules = PricingRule::active()
            ->ofType('day_of_week')
            ->byPriority()
            ->get();

        foreach ($rules as $rule) {
            $conditions = $rule->conditions ?? [];
            $days = $conditions['days'] ?? [];

            if (in_array($dayOfWeek, $days)) {
                return [
                    'name' => $rule->name,
                    'type' => 'day_of_week',
                    'multiplier' => (float) $rule->multiplier,
                    'day' => $dayName,
                ];
            }
        }

        // Default: weekends are more expensive
        if (in_array($dayOfWeek, [0, 5, 6])) { // Friday, Saturday, Sunday
            return [
                'name' => 'Weekend Premium',
                'type' => 'day_of_week',
                'multiplier' => 1.10,
                'day' => $dayName,
            ];
        }

        return ['name' => 'Weekday', 'type' => 'day_of_week', 'multiplier' => 1.00, 'day' => $dayName];
    }

    /**
     * Calculate time-of-day multiplier
     */
    protected function calculateTimeOfDayMultiplier(Flight $flight): array
    {
        $departure = Carbon::parse($flight->departure);
        $hour = (int) $departure->format('H');

        $rules = PricingRule::active()
            ->ofType('time_of_day')
            ->byPriority()
            ->get();

        foreach ($rules as $rule) {
            $conditions = $rule->conditions ?? [];
            $startHour = $conditions['start_hour'] ?? 0;
            $endHour = $conditions['end_hour'] ?? 23;

            if ($hour >= $startHour && $hour <= $endHour) {
                return [
                    'name' => $rule->name,
                    'type' => 'time_of_day',
                    'multiplier' => (float) $rule->multiplier,
                    'hour' => $hour,
                ];
            }
        }

        // Default time-of-day pricing
        if ($hour >= 6 && $hour <= 9) {
            return [
                'name' => 'Morning Peak',
                'type' => 'time_of_day',
                'multiplier' => 1.15,
                'hour' => $hour,
            ];
        } elseif ($hour >= 17 && $hour <= 20) {
            return [
                'name' => 'Evening Peak',
                'type' => 'time_of_day',
                'multiplier' => 1.15,
                'hour' => $hour,
            ];
        }

        return ['name' => 'Off-Peak', 'type' => 'time_of_day', 'multiplier' => 1.00, 'hour' => $hour];
    }

    /**
     * Calculate seasonal multiplier
     */
    protected function calculateSeasonalMultiplier(Flight $flight): array
    {
        $departure = Carbon::parse($flight->departure)->toDateString();

        $seasonal = SeasonalPricing::active()
            ->forDate($departure)
            ->orderBy('multiplier', 'desc')
            ->first();

        if ($seasonal) {
            return [
                'name' => $seasonal->name,
                'type' => 'seasonal',
                'multiplier' => (float) $seasonal->multiplier,
            ];
        }

        return ['name' => 'Regular Season', 'type' => 'seasonal', 'multiplier' => 1.00];
    }

    /**
     * Calculate surge pricing based on booking velocity
     */
    protected function calculateSurgeMultiplier(Flight $flight): array
    {
        // Check bookings in the last hour
        $recentBookings = $flight->tickets()
            ->where('created_at', '>=', now()->subHour())
            ->count();

        $surgeThreshold = PricingSetting::getValue('surge_threshold', 5);
        $surgeMultiplier = PricingSetting::getValue('surge_multiplier', 1.20);

        if ($recentBookings >= $surgeThreshold) {
            return [
                'name' => 'High Demand Surge',
                'type' => 'surge',
                'multiplier' => (float) $surgeMultiplier,
                'recent_bookings' => $recentBookings,
            ];
        }

        return ['name' => 'Normal', 'type' => 'surge', 'multiplier' => 1.00];
    }

    /**
     * Apply minimum and maximum price bounds
     */
    protected function applyPriceBounds(float $price, Flight $flight, string $class): float
    {
        $flightPricing = $flight->flightPricing;
        
        if ($class === 'business') {
            $minPrice = $flightPricing->min_business_price ?? PricingSetting::getValue('min_business_price', 0);
            $maxPrice = $flightPricing->max_business_price ?? PricingSetting::getValue('max_business_price', 999999);
        } else {
            $minPrice = $flightPricing->min_economy_price ?? PricingSetting::getValue('min_economy_price', 0);
            $maxPrice = $flightPricing->max_economy_price ?? PricingSetting::getValue('max_economy_price', 999999);
        }

        if ($minPrice && $price < $minPrice) {
            return (float) $minPrice;
        }

        if ($maxPrice && $price > $maxPrice) {
            return (float) $maxPrice;
        }

        return $price;
    }

    /**
     * Check if dynamic pricing is globally enabled
     */
    public function isDynamicPricingEnabled(): bool
    {
        return PricingSetting::getValue('dynamic_pricing_enabled', true);
    }

    /**
     * Clear price cache for a flight
     */
    public function clearCache(Flight $flight): void
    {
        Cache::forget("flight_price_{$flight->id}_economy");
        Cache::forget("flight_price_{$flight->id}_business");
    }

    /**
     * Clear all pricing caches
     */
    public function clearAllCache(): void
    {
        Cache::flush(); // Be careful with this in production
    }

    /**
     * Get pricing breakdown for display
     */
    public function getPricingBreakdown(Flight $flight, string $class = 'economy'): array
    {
        $pricing = $this->calculatePrice($flight, $class);
        
        $breakdown = [];
        foreach ($pricing['breakdown'] ?? [] as $factor) {
            $type = $factor['type'] ?? 'unknown';
            $breakdown[$type] = [
                'multiplier' => $factor['multiplier'] ?? 1,
                'value' => $this->getFactorValue($factor),
            ];
        }
        
        return [
            'base_price' => $pricing['base_price'],
            'final_price' => $pricing['final_price'],
            'total_multiplier' => $pricing['multiplier'] ?? 1,
            'savings' => $pricing['base_price'] - $pricing['final_price'],
            'percentage_change' => round((($pricing['multiplier'] ?? 1) - 1) * 100, 1),
            'breakdown' => $breakdown,
            'applied_rules' => $pricing['breakdown'] ?? [],
            'is_dynamic' => $pricing['is_dynamic'] ?? false,
        ];
    }

    /**
     * Get human-readable value from a pricing factor
     */
    protected function getFactorValue(array $factor): string
    {
        if (isset($factor['occupancy'])) {
            return round($factor['occupancy']) . '%';
        }
        if (isset($factor['days_until'])) {
            return $factor['days_until'] . ' days';
        }
        if (isset($factor['day_of_week'])) {
            return $factor['day_of_week'];
        }
        if (isset($factor['departure_hour'])) {
            return $factor['departure_hour'] . ':00';
        }
        if (isset($factor['season'])) {
            return $factor['season'];
        }
        if (isset($factor['recent_bookings'])) {
            return $factor['recent_bookings'] . '/hour';
        }
        return $factor['name'] ?? '-';
    }

    /**
     * Simulate pricing with overrides for testing
     */
    public function simulatePricing(Flight $flight, string $class = 'economy', array $overrides = []): array
    {
        $basePrice = $this->getBasePrice($flight, $class);
        $flightPricing = $flight->flightPricing;
        
        $totalMultiplier = 1.00;
        $breakdown = [];

        // 1. Occupancy-based pricing (with override)
        if (isset($overrides['occupancy'])) {
            $occupancyResult = $this->calculateOccupancyMultiplierSimulated($flight, $overrides['occupancy']);
        } else {
            $occupancyResult = $this->calculateOccupancyMultiplier($flight);
        }
        $totalMultiplier *= $occupancyResult['multiplier'];
        $breakdown['occupancy'] = [
            'multiplier' => $occupancyResult['multiplier'],
            'value' => ($overrides['occupancy'] ?? $occupancyResult['occupancy'] ?? 0) . '%',
        ];

        // 2. Time to departure pricing (with override)
        if (isset($overrides['days_until_departure'])) {
            $timeResult = $this->calculateTimeToDepatureMultiplierSimulated($overrides['days_until_departure']);
        } else {
            $timeResult = $this->calculateTimeToDepatureMultiplier($flight);
        }
        $totalMultiplier *= $timeResult['multiplier'];
        $breakdown['time_to_departure'] = [
            'multiplier' => $timeResult['multiplier'],
            'value' => ($overrides['days_until_departure'] ?? $timeResult['days_until'] ?? 0) . ' days',
        ];

        // 3. Day of week pricing
        $dayResult = $this->calculateDayOfWeekMultiplier($flight);
        $totalMultiplier *= $dayResult['multiplier'];
        $breakdown['day_of_week'] = [
            'multiplier' => $dayResult['multiplier'],
            'value' => $dayResult['day_of_week'] ?? '-',
        ];

        // 4. Time of day pricing
        $timeOfDayResult = $this->calculateTimeOfDayMultiplier($flight);
        $totalMultiplier *= $timeOfDayResult['multiplier'];
        $breakdown['time_of_day'] = [
            'multiplier' => $timeOfDayResult['multiplier'],
            'value' => ($timeOfDayResult['departure_hour'] ?? 0) . ':00',
        ];

        // 5. Seasonal pricing
        $seasonalResult = $this->calculateSeasonalMultiplier($flight);
        $totalMultiplier *= $seasonalResult['multiplier'];
        $breakdown['seasonal'] = [
            'multiplier' => $seasonalResult['multiplier'],
            'value' => $seasonalResult['season'] ?? 'Regular',
        ];

        // 6. Surge pricing
        $surgeResult = $this->calculateSurgeMultiplier($flight);
        $totalMultiplier *= $surgeResult['multiplier'];
        $breakdown['surge'] = [
            'multiplier' => $surgeResult['multiplier'],
            'value' => ($surgeResult['recent_bookings'] ?? 0) . '/hour',
        ];

        // Calculate final price
        $calculatedPrice = round($basePrice * $totalMultiplier, 2);
        $finalPrice = $this->applyPriceBounds($calculatedPrice, $flight, $class);

        return [
            'base_price' => $basePrice,
            'final_price' => $finalPrice,
            'total_multiplier' => round($totalMultiplier, 4),
            'breakdown' => $breakdown,
            'applied_rules' => [],
            'is_simulated' => true,
        ];
    }

    /**
     * Simulated occupancy multiplier
     */
    protected function calculateOccupancyMultiplierSimulated(Flight $flight, int $occupancyRate): array
    {
        $rules = PricingRule::active()
            ->ofType('occupancy')
            ->byPriority()
            ->get();

        foreach ($rules as $rule) {
            $conditions = $rule->conditions ?? [];
            $min = $conditions['min_percentage'] ?? 0;
            $max = $conditions['max_percentage'] ?? 100;
            
            if ($occupancyRate >= $min && $occupancyRate <= $max) {
                return [
                    'name' => $rule->name,
                    'type' => 'occupancy',
                    'multiplier' => (float) $rule->multiplier,
                    'occupancy' => $occupancyRate,
                ];
            }
        }

        return ['name' => 'Normal', 'type' => 'occupancy', 'multiplier' => 1.00, 'occupancy' => $occupancyRate];
    }

    /**
     * Simulated time to departure multiplier
     */
    protected function calculateTimeToDepatureMultiplierSimulated(int $daysUntil): array
    {
        $rules = PricingRule::active()
            ->ofType('time_to_departure')
            ->byPriority()
            ->get();

        foreach ($rules as $rule) {
            $conditions = $rule->conditions ?? [];
            $minDays = $conditions['min_days'] ?? 0;
            $maxDays = $conditions['max_days'] ?? PHP_INT_MAX;
            
            if ($daysUntil >= $minDays && $daysUntil <= $maxDays) {
                return [
                    'name' => $rule->name,
                    'type' => 'time_to_departure',
                    'multiplier' => (float) $rule->multiplier,
                    'days_until' => $daysUntil,
                ];
            }
        }

        return ['name' => 'Normal', 'type' => 'time_to_departure', 'multiplier' => 1.00, 'days_until' => $daysUntil];
    }
}
