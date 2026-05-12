<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run()
    {
        // Get Nepal country ID
        $nepal = Country::where('name', 'Nepal')->first();
        
        if (!$nepal) {
            // If Nepal doesn't exist, create it
            $nepal = Country::create(['name' => 'Nepal']);
        }

        // Major cities in Nepal with domestic airports
        $nepalCities = [
            'Kathmandu',      // Tribhuvan International Airport
            'Pokhara',        // Pokhara Airport
            'Bharatpur',      // Bharatpur Airport
            'Bhairahawa',     // Gautam Buddha Airport
            'Nepalgunj',      // Nepalgunj Airport
            'Biratnagar',     // Biratnagar Airport
            'Bhadrapur',      // Chandragadhi Airport
            'Dhangadhi',      // Dhangadhi Airport
            'Jomsom',         // Jomsom Airport
            'Lukla',          // Tenzing-Hillary Airport
            'Simara',         // Simara Airport
            'Janakpur',       // Janakpur Airport
            'Tumlingtar',     // Tumlingtar Airport
            'Lamidanda',      // Lamidanda Airport
            'Phaplu',         // Phaplu Airport
        ];

        foreach ($nepalCities as $cityName) {
            City::create([
                'name' => $cityName,
                'country_id' => $nepal->id,
            ]);
        }

        // International cities commonly connected to Nepal
        $internationalCities = [
            ['name' => 'New Delhi', 'country' => 'India'],
            ['name' => 'Mumbai', 'country' => 'India'],
            ['name' => 'Bangalore', 'country' => 'India'],
            ['name' => 'Kolkata', 'country' => 'India'],
            ['name' => 'Varanasi', 'country' => 'India'],
            ['name' => 'Dubai', 'country' => 'United Arab Emirates'],
            ['name' => 'Abu Dhabi', 'country' => 'United Arab Emirates'],
            ['name' => 'Doha', 'country' => 'Qatar'],
            ['name' => 'Bangkok', 'country' => 'Thailand'],
            ['name' => 'Kuala Lumpur', 'country' => 'Malaysia'],
            ['name' => 'Singapore', 'country' => 'Singapore'],
            ['name' => 'Hong Kong', 'country' => 'Hong Kong'],
            ['name' => 'Beijing', 'country' => 'China'],
            ['name' => 'Shanghai', 'country' => 'China'],
            ['name' => 'Guangzhou', 'country' => 'China'],
            ['name' => 'Lhasa', 'country' => 'China'],
            ['name' => 'Dhaka', 'country' => 'Bangladesh'],
            ['name' => 'Paro', 'country' => 'Bhutan'],
            ['name' => 'Colombo', 'country' => 'Sri Lanka'],
            ['name' => 'Tokyo', 'country' => 'Japan'],
            ['name' => 'Seoul', 'country' => 'South Korea'],
            ['name' => 'Riyadh', 'country' => 'Saudi Arabia'],
            ['name' => 'Jeddah', 'country' => 'Saudi Arabia'],
            ['name' => 'Muscat', 'country' => 'Oman'],
            ['name' => 'Kuwait City', 'country' => 'Kuwait'],
            ['name' => 'Istanbul', 'country' => 'Turkey'],
            ['name' => 'London', 'country' => 'United Kingdom'],
            ['name' => 'Frankfurt', 'country' => 'Germany'],
            ['name' => 'Paris', 'country' => 'France'],
        ];

        foreach ($internationalCities as $cityData) {
            $country = Country::where('name', $cityData['country'])->first();
            
            if ($country) {
                City::create([
                    'name' => $cityData['name'],
                    'country_id' => $country->id,
                ]);
            }
        }
    }
}
