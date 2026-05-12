<?php

namespace Database\Seeders;

use App\Models\Airport;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            UserSeeder::class,
            AirlineSeeder::class,
            CountrySeeder::class,  // Add countries first
            CitySeeder::class,      // Then cities (references countries)
            AirportSeeder::class,
            FlightSeeder::class,
            DynamicPricingSeeder::class,
        ]);
    }
}
