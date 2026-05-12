<?php

namespace App\Services;

use App\DataTransferObjects\DynamicPriceResult;
use App\Models\Flight;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DynamicPricingService
{
	public function __construct(
		private readonly ?Carbon $now = null
	) {
		$this->now = $now ?? now();
	}

	public function evaluate(Flight $flight): DynamicPriceResult
	{
		$flight->loadMissing('plane');

		$basePrice = (float) ($flight->base_price ?? $flight->price);
		$minPrice = (float) ($flight->min_price ?? round($basePrice * 0.65, 2));
		$maxPrice = (float) ($flight->max_price ?? round($basePrice * 1.8, 2));

		$capacity = $this->resolveCapacity($flight);
		if ($capacity <= 0) {
			return new \App\DataTransferObjects\DynamicPriceResult(
				price: $basePrice,
				basePrice: $basePrice,
				minPrice: $minPrice,
				maxPrice: $maxPrice,
				components: [
					'note' => 'Capacity not configured, fallback to base price',
				]
			);
		}

		[$confirmedSeats, $loadFactor] = $this->currentLoadFactor($flight, $capacity);
		$remainingSeats = max(0, $capacity - $confirmedSeats);

		$departure = $flight->departure instanceof Carbon
			? $flight->departure->copy()
			: Carbon::parse($flight->departure);

		$hoursToDeparture = max(0.0, $this->now->floatDiffInHours($departure, false));
		$daysToDeparture = $hoursToDeparture / 24;

		$historicalLoad = $this->historicalLoadFactor($flight);
		$dowLoad = $this->dayOfWeekLoadFactor($flight, $departure, $historicalLoad);

		$bookingWindow = 45; // days
		$progress = 1 - min(1.0, $daysToDeparture / $bookingWindow);
		$expectedLoad = min(0.95, max(0.35, $historicalLoad) * ($progress + 0.15));

		$inventoryPressure = ($loadFactor - $expectedLoad) * 0.55;
		$timePressure = ($progress - 0.5) * 0.25;
		$dowAdjustment = ($dowLoad - $loadFactor) * -0.2;

		$lastMinuteAdjustment = 0.0;
		if ($daysToDeparture <= 3) {
			if ($loadFactor >= 0.9) {
				$lastMinuteAdjustment += 0.3; // protect last seats for high fares
			} elseif ($loadFactor < 0.6) {
				$lastMinuteAdjustment -= 0.25; // stimulate demand
			}
		} elseif ($daysToDeparture <= 10 && $loadFactor < 0.45) {
			$lastMinuteAdjustment -= 0.15;
		}

		$emsrAdjustment = $this->emsrAdjustment($remainingSeats, $capacity, $daysToDeparture);

		$rawMultiplier = 1 + $inventoryPressure + $timePressure + $dowAdjustment + $lastMinuteAdjustment + $emsrAdjustment;
		$rawMultiplier = max(0.5, min(2.2, $rawMultiplier));

		$recommended = round($basePrice * $rawMultiplier, 2);
		$recommended = max($minPrice, min($maxPrice, $recommended));

		return new \App\DataTransferObjects\DynamicPriceResult(
			price: $recommended,
			basePrice: $basePrice,
			minPrice: $minPrice,
			maxPrice: $maxPrice,
			components: [
				'load_factor' => round($loadFactor, 4),
				'historical_load' => round($historicalLoad, 4),
				'dow_load' => round($dowLoad, 4),
				'expected_load' => round($expectedLoad, 4),
				'progress' => round($progress, 4),
				'inventory_pressure' => round($inventoryPressure, 4),
				'time_pressure' => round($timePressure, 4),
				'dow_adjustment' => round($dowAdjustment, 4),
				'last_minute_adjustment' => round($lastMinuteAdjustment, 4),
				'emsr_adjustment' => round($emsrAdjustment, 4),
				'raw_multiplier' => round($rawMultiplier, 4),
				'remaining_seats' => $remainingSeats,
				'capacity' => $capacity,
				'days_to_departure' => round($daysToDeparture, 2),
				'hours_to_departure' => round($hoursToDeparture, 1),
			]
		);
	}

	public function apply(Flight $flight): DynamicPriceResult
	{
		$result = $this->evaluate($flight);

		$flight->forceFill([
			'base_price' => $flight->base_price ?? $result->basePrice,
			'price' => $result->price,
			'min_price' => $flight->min_price ?? $result->minPrice,
			'max_price' => $flight->max_price ?? $result->maxPrice,
			'last_priced_at' => $this->now,
		])->save();

		return $result;
	}

	private function resolveCapacity(Flight $flight): int
	{
		if (!empty($flight->seats)) {
			return (int) $flight->seats;
		}

		if ($flight->plane && !empty($flight->plane->capacity)) {
			return (int) $flight->plane->capacity;
		}

		return 0;
	}

	private function currentLoadFactor(Flight $flight, int $capacity): array
	{
		$confirmedSeats = Ticket::query()
			->where('flight_id', $flight->id)
			->where('status', 1)
			->count();

		$loadFactor = 0.0;
		if ($capacity > 0) {
			$loadFactor = min(1.0, $confirmedSeats / $capacity);
		}

		return [$confirmedSeats, $loadFactor];
	}

	private function historicalLoadFactor(Flight $flight): float
	{
		$start = $this->now->copy()->subDays(180);

		$history = Flight::query()
			->select(['id', 'seats', 'plane_id', 'departure'])
			->with('plane:id,capacity')
			->where('id', '!=', $flight->id)
			->where('origin_id', $flight->origin_id)
			->where('destination_id', $flight->destination_id)
			->whereBetween('departure', [$start, $this->now])
			->orderByDesc('departure')
			->limit(40)
			->get();

		$loadFactors = $this->loadFactorsForFlights($history);
		if ($loadFactors->isEmpty()) {
			return 0.72; // default baseline
		}

		return min(0.98, max(0.4, $loadFactors->avg()));
	}

	private function dayOfWeekLoadFactor(Flight $flight, Carbon $departure, float $fallback): float
	{
		$targetDow = $departure->dayOfWeek;
		$start = $this->now->copy()->subDays(180);

		$byDow = Flight::query()
			->select(['id', 'seats', 'plane_id', 'departure'])
			->with('plane:id,capacity')
			->where('id', '!=', $flight->id)
			->where('origin_id', $flight->origin_id)
			->where('destination_id', $flight->destination_id)
			->whereBetween('departure', [$start, $this->now])
			->get()
			->filter(fn($f) => $f->departure instanceof Carbon
				? $f->departure->dayOfWeek === $targetDow
				: Carbon::parse($f->departure)->dayOfWeek === $targetDow);

		if ($byDow->isEmpty()) {
			return $fallback;
		}

		$loadFactors = $this->loadFactorsForFlights($byDow->take(30));

		return $loadFactors->isEmpty() ? $fallback : min(0.99, max(0.35, $loadFactors->avg()));
	}

	private function loadFactorsForFlights(Collection $flights): Collection
	{
		if ($flights->isEmpty()) {
			return collect();
		}

		$flightIds = $flights->pluck('id');

		$bookings = Ticket::query()
			->selectRaw('flight_id, COUNT(*) as seats')
			->whereIn('flight_id', $flightIds)
			->where('status', 1)
			->groupBy('flight_id')
			->pluck('seats', 'flight_id');

		return $flights->map(function ($historyFlight) use ($bookings) {
			$capacity = (int) ($historyFlight->seats ?: ($historyFlight->plane->capacity ?? 0));
			if ($capacity <= 0) {
				return null;
			}

			$booked = (int) ($bookings[$historyFlight->id] ?? 0);

			return min(1.0, $booked / $capacity);
		})->filter(fn($value) => $value !== null);
	}

	private function emsrAdjustment(int $remainingSeats, int $capacity, float $daysToDeparture): float
	{
		if ($capacity <= 0) {
			return 0.0;
		}

		$loadFactor = 1 - ($remainingSeats / $capacity);
		$businessShare = 0.18; // assumed proportion of high-yield demand
		$timeScale = min(1.0, max(0.3, $daysToDeparture / 14));
		$protectedSeats = (int) round($capacity * $businessShare * $timeScale);

		if ($remainingSeats <= max(2, $protectedSeats)) {
			return 0.18; // hold back inventory for late high-value bookings
		}

		if ($remainingSeats >= $capacity * 0.5 && $daysToDeparture <= 7) {
			return -0.2; // deep discount to clear excess seats
		}

		if ($loadFactor >= 0.85 && $daysToDeparture > 7) {
			return 0.1; // steady premium when trending full early
		}

		return 0.0;
	}
}
