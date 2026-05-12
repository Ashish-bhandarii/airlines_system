<?php

namespace App\Console\Commands;

use App\Models\Flight;
use App\Services\DynamicPricingService;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;

class RunDynamicPricing extends Command
{
    protected $signature = 'pricing:run {flight_id? : Restrict to a single flight} {--dry-run : Only show recommendations without saving} {--window=60 : Days ahead to evaluate}';

    protected $description = 'Recalculate flight prices using the dynamic pricing engine.';

    public function handle(DynamicPricingService $pricingService): int
    {
        $query = Flight::query()
            ->where('status', true)
            ->where('departure', '>=', now())
            ->orderBy('departure');

        if ($flightId = $this->argument('flight_id')) {
            $query->whereKey($flightId);
        } else {
            $window = (int) $this->option('window');
            $query->where('departure', '<=', now()->copy()->addDays(max(1, $window)));
        }

        $flights = $query->get();

        if ($flights->isEmpty()) {
            $this->warn('No flights matched criteria.');
            return self::SUCCESS;
        }

        $rows = [];
        foreach ($flights as $flight) {
            $result = $pricingService->evaluate($flight);

            if (!$this->option('dry-run')) {
                $pricingService->apply($flight);
            }

            $rows[] = [
                'Flight' => $flight->flight_number,
                'Departure' => $flight->departure->toDateTimeString(),
                'Seats' => $flight->seats,
                'Booked' => $result->components['capacity'] - $result->components['remaining_seats'],
                'Rec Price' => number_format($result->price, 2),
                'Load' => number_format($result->components['load_factor'] * 100, 1) . '%',
                'Multiplier' => $result->components['raw_multiplier'],
            ];

            $this->outputDetail($flight, $result->components);
        }

        $this->table(['Flight', 'Departure', 'Seats', 'Booked', 'Rec Price', 'Load', 'Multiplier'], $rows);

        if ($this->option('dry-run')) {
            $this->info('Dry run complete. No prices were saved.');
        } else {
            $this->info('Dynamic pricing updates applied successfully.');
        }

        return self::SUCCESS;
    }

    protected function outputDetail(Flight $flight, array $components): void
    {
        $this->line(sprintf('> %s (%s -> %s)', $flight->flight_number, $flight->origin->name, $flight->destination->name));
        $details = Arr::only($components, [
            'load_factor',
            'historical_load',
            'dow_load',
            'expected_load',
            'inventory_pressure',
            'time_pressure',
            'dow_adjustment',
            'last_minute_adjustment',
            'emsr_adjustment',
            'raw_multiplier',
        ]);

        foreach ($details as $key => $value) {
            $this->line(sprintf('    %-24s : %s', $key, is_numeric($value) ? number_format($value, 4) : $value));
        }

        $this->newLine();
    }
}
