<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run()
    {
        // Nepal and commonly connected countries for airline routes
        $countries = [
            'Nepal',
            'India',
            'China',
            'Thailand',
            'United Arab Emirates',
            'Qatar',
            'Malaysia',
            'Singapore',
            'Bangladesh',
            'Bhutan',
            'Sri Lanka',
            'Saudi Arabia',
            'Oman',
            'Kuwait',
            'Japan',
            'South Korea',
            'Hong Kong',
            'Turkey',
            'United Kingdom',
            'United States',
            'Australia',
            'Germany',
            'France',
            'Switzerland',
        ];

        foreach ($countries as $country) {
            Country::create([
                'name' => $country,
            ]);
        }
    }
}
