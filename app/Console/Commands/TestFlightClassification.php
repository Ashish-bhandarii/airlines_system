<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Flight;
use App\Models\Country;
use App\Services\FlightClassificationService;

class TestFlightClassification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'flights:test-classification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the flight classification system (domestic/international)';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('=== Flight Classification System Test ===');
        $this->newLine();

        // Test 1: Check if countries exist
        $this->info('1. Checking Countries...');
        $countryCount = Country::count();
        
        if ($countryCount === 0) {
            $this->error('   ✗ No countries found in database!');
            $this->warn('   Run: php artisan db:seed --class=CountrySeeder');
            return 1;
        }
        
        $this->line("   ✓ Found {$countryCount} countries");
        $nepal = Country::where('name', 'Nepal')->first();
        
        if ($nepal) {
            $this->line("   ✓ Nepal found (ID: {$nepal->id})");
        } else {
            $this->error('   ✗ Nepal not found in countries!');
        }
        
        $this->newLine();

        // Test 2: Check cities with countries
        $this->info('2. Checking City-Country Relationships...');
        $citiesWithCountries = \App\Models\City::whereNotNull('country_id')->count();
        $totalCities = \App\Models\City::count();
        
        $this->line("   ✓ {$citiesWithCountries}/{$totalCities} cities linked to countries");
        
        if ($citiesWithCountries === 0) {
            $this->error('   ✗ No cities linked to countries!');
            $this->warn('   Run: php artisan migrate');
            return 1;
        }
        
        // Show sample cities
        $nepalCities = \App\Models\City::where('country_id', $nepal?->id)->take(5)->get();
        if ($nepalCities->count() > 0) {
            $this->line('   Nepal cities: ' . $nepalCities->pluck('name')->join(', '));
        }
        
        $this->newLine();

        // Test 3: Check flights
        $this->info('3. Checking Flights...');
        $totalFlights = Flight::count();
        
        if ($totalFlights === 0) {
            $this->warn('   ⚠ No flights in database');
            $this->warn('   Run: php artisan db:seed --class=FlightSeeder');
            return 0;
        }
        
        $this->line("   ✓ Found {$totalFlights} flights");
        $this->newLine();

        // Test 4: Flight Classification
        $this->info('4. Testing Flight Classification...');
        
        $stats = FlightClassificationService::getFlightStatistics();
        
        $this->table(
            ['Metric', 'Count', 'Percentage'],
            [
                ['Total Flights', $stats['total'], '100%'],
                ['Domestic Flights', $stats['domestic'], $stats['domestic_percentage'] . '%'],
                ['International Flights', $stats['international'], $stats['international_percentage'] . '%'],
                ['Unknown Type', $stats['unknown'], '-'],
            ]
        );
        
        $this->newLine();

        // Test 5: Sample Flight Details
        $this->info('5. Sample Flight Details...');
        
        $sampleFlight = Flight::with(['origin.city.country', 'destination.city.country'])->first();
        
        if ($sampleFlight) {
            $originCountry = $sampleFlight->origin?->city?->country?->name ?? 'Unknown';
            $destCountry = $sampleFlight->destination?->city?->country?->name ?? 'Unknown';
            
            $this->table(
                ['Field', 'Value'],
                [
                    ['Flight ID', $sampleFlight->id],
                    ['Origin', $sampleFlight->origin?->name . ' (' . ($sampleFlight->origin?->city?->name ?? 'N/A') . ')'],
                    ['Origin Country', $originCountry],
                    ['Destination', $sampleFlight->destination?->name . ' (' . ($sampleFlight->destination?->city?->name ?? 'N/A') . ')'],
                    ['Destination Country', $destCountry],
                    ['Flight Type', $sampleFlight->getFlightType()],
                    ['Is Domestic?', $sampleFlight->isDomestic() ? 'Yes' : 'No'],
                    ['Is International?', $sampleFlight->isInternational() ? 'Yes' : 'No'],
                ]
            );
        }
        
        $this->newLine();

        // Test 6: Popular Destinations
        if ($stats['international'] > 0) {
            $this->info('6. Popular International Destinations...');
            
            $popular = FlightClassificationService::getPopularInternationalDestinations(5);
            
            $tableData = [];
            foreach ($popular as $country => $data) {
                $tableData[] = [$country, $data['count']];
            }
            
            if (count($tableData) > 0) {
                $this->table(['Country', 'Flights'], $tableData);
            }
        }
        
        $this->newLine();
        
        // Final Summary
        if ($stats['unknown'] > 0) {
            $this->warn("⚠ Warning: {$stats['unknown']} flights have unknown type.");
            $this->warn('  This means their airports are not linked to cities with countries.');
            $this->warn('  Run: php artisan migrate to fix this.');
        } else {
            $this->info('✓ All flights successfully classified!');
        }
        
        $this->newLine();
        $this->info('=== Test Complete ===');

        return 0;
    }
}
