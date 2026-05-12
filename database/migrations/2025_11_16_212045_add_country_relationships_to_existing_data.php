<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Country;
use App\Models\City;

return new class extends Migration
{
    /**
     * Run the migrations to link existing cities to countries.
     * This migration will map cities to their countries based on city names.
     */
    public function up()
    {
        // City to country mappings based on existing data
        $cityCountryMap = [
            // Nepal cities
            'Kathmandu' => 'Nepal',
            'Pokhara' => 'Nepal',
            'Bharatpur' => 'Nepal',
            'Bhairahawa' => 'Nepal',
            'Nepalgunj' => 'Nepal',
            'Biratnagar' => 'Nepal',
            'Bhadrapur' => 'Nepal',
            'Dhangadhi' => 'Nepal',
            'Jomsom' => 'Nepal',
            'Lukla' => 'Nepal',
            'Simara' => 'Nepal',
            'Janakpur' => 'Nepal',
            'Tumlingtar' => 'Nepal',
            'Lamidanda' => 'Nepal',
            'Phaplu' => 'Nepal',
            
            // India
            'New Delhi' => 'India',
            'Mumbai' => 'India',
            'Bangalore' => 'India',
            'Kolkata' => 'India',
            'Varanasi' => 'India',
            
            // UAE
            'Dubai' => 'United Arab Emirates',
            'Abu Dhabi' => 'United Arab Emirates',
            'Sharjah' => 'United Arab Emirates',
            
            // Qatar
            'Doha' => 'Qatar',
            
            // Thailand
            'Bangkok' => 'Thailand',
            
            // Malaysia
            'Kuala Lumpur' => 'Malaysia',
            
            // Singapore
            'Singapore' => 'Singapore',
            
            // Hong Kong
            'Hong Kong' => 'Hong Kong',
            
            // China
            'Beijing' => 'China',
            'Shanghai' => 'China',
            'Guangzhou' => 'China',
            'Lhasa' => 'China',
            
            // Bangladesh
            'Dhaka' => 'Bangladesh',
            
            // Bhutan
            'Paro' => 'Bhutan',
            
            // Sri Lanka
            'Colombo' => 'Sri Lanka',
            
            // Japan
            'Tokyo' => 'Japan',
            
            // South Korea
            'Seoul' => 'South Korea',
            
            // Saudi Arabia
            'Riyadh' => 'Saudi Arabia',
            'Jeddah' => 'Saudi Arabia',
            
            // Oman
            'Muscat' => 'Oman',
            
            // Kuwait
            'Kuwait City' => 'Kuwait',
            
            // Turkey
            'Istanbul' => 'Turkey',
            
            // UK
            'London' => 'United Kingdom',
            
            // Germany
            'Frankfurt' => 'Germany',
            
            // France
            'Paris' => 'France',
        ];

        // Update each city with its country
        foreach ($cityCountryMap as $cityName => $countryName) {
            $country = Country::where('name', $countryName)->first();
            
            if ($country) {
                City::where('name', 'LIKE', "%{$cityName}%")
                    ->update(['country_id' => $country->id]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Set all country_id to null for cities
        City::query()->update(['country_id' => null]);
    }
};
