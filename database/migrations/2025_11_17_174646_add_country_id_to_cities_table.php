<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Country;

return new class extends Migration
{
    public function up()
    {
        // First, ensure countries exist
        $this->seedCountries();
        
        // Add country_id column if it doesn't exist
        if (!Schema::hasColumn('cities', 'country_id')) {
            Schema::table('cities', function (Blueprint $table) {
                $table->foreignId('country_id')->nullable()->after('id')->constrained('countries')->onDelete('cascade');
            });
        }
        
        // Assign countries to existing cities
        $this->assignCountriesToCities();
    }
    
    public function down()
    {
        Schema::table('cities', function (Blueprint $table) {
            $table->dropForeign(['country_id']);
            $table->dropColumn('country_id');
        });
    }
    
    private function seedCountries()
    {
        $countries = [
            'Nepal', 'India', 'China', 'Bangladesh', 'Pakistan', 'Sri Lanka', 
            'Bhutan', 'Maldives', 'Thailand', 'Malaysia', 'Singapore', 
            'United Arab Emirates', 'Qatar', 'Saudi Arabia', 'Japan', 
            'South Korea', 'Australia', 'United Kingdom', 'United States', 
            'Germany', 'France', 'Turkey', 'Indonesia', 'Myanmar', 'Hong Kong', 'Oman', 'Kuwait'
        ];
        
        foreach ($countries as $countryName) {
            Country::firstOrCreate(['name' => $countryName]);
        }
    }
    
    private function assignCountriesToCities()
    {
        // Get country IDs
        $nepal = Country::where('name', 'Nepal')->first();
        $india = Country::where('name', 'India')->first();
        $china = Country::where('name', 'China')->first();
        $uae = Country::where('name', 'United Arab Emirates')->first();
        $thailand = Country::where('name', 'Thailand')->first();
        $singapore = Country::where('name', 'Singapore')->first();
        $malaysia = Country::where('name', 'Malaysia')->first();
        $qatar = Country::where('name', 'Qatar')->first();
        $japan = Country::where('name', 'Japan')->first();
        $uk = Country::where('name', 'United Kingdom')->first();
        
        if (!$nepal) return; // Skip if countries not seeded yet
        
        // Nepal cities
        $nepalCities = ['Kathmandu', 'Pokhara', 'Biratnagar', 'Bharatpur', 'Lalitpur', 'Bhaktapur', 'Janakpur', 'Hetauda', 'Dharan', 'Butwal', 'Nepalgunj', 'Bhairahawa', 'Bhadrapur', 'Dhangadhi', 'Jomsom', 'Lukla', 'Simara', 'Tumlingtar'];
        DB::table('cities')->where(function($query) use ($nepalCities) {
            foreach ($nepalCities as $city) {
                $query->orWhere('name', 'LIKE', "%{$city}%");
            }
        })->update(['country_id' => $nepal->id]);
        
        // India cities
        if ($india) {
            $indiaCities = ['Delhi', 'Mumbai', 'Bangalore', 'Kolkata', 'Chennai', 'Hyderabad', 'Pune', 'Ahmedabad', 'Lucknow', 'Varanasi'];
            DB::table('cities')->where(function($query) use ($indiaCities) {
                foreach ($indiaCities as $city) {
                    $query->orWhere('name', 'LIKE', "%{$city}%");
                }
            })->update(['country_id' => $india->id]);
        }
        
        // China cities
        if ($china) {
            $chinaCities = ['Beijing', 'Shanghai', 'Guangzhou', 'Lhasa', 'Chengdu', 'Hong Kong'];
            DB::table('cities')->where(function($query) use ($chinaCities) {
                foreach ($chinaCities as $city) {
                    $query->orWhere('name', 'LIKE', "%{$city}%");
                }
            })->update(['country_id' => $china->id]);
        }
        
        // UAE cities
        if ($uae) {
            DB::table('cities')->where('name', 'LIKE', '%Dubai%')->update(['country_id' => $uae->id]);
            DB::table('cities')->where('name', 'LIKE', '%Abu Dhabi%')->update(['country_id' => $uae->id]);
            DB::table('cities')->where('name', 'LIKE', '%Sharjah%')->update(['country_id' => $uae->id]);
        }
        
        // Other countries - one by one
        if ($thailand) DB::table('cities')->where('name', 'LIKE', '%Bangkok%')->update(['country_id' => $thailand->id]);
        if ($singapore) DB::table('cities')->where('name', 'LIKE', '%Singapore%')->update(['country_id' => $singapore->id]);
        if ($malaysia) DB::table('cities')->where('name', 'LIKE', '%Kuala Lumpur%')->update(['country_id' => $malaysia->id]);
        if ($qatar) DB::table('cities')->where('name', 'LIKE', '%Doha%')->update(['country_id' => $qatar->id]);
        if ($japan) DB::table('cities')->where('name', 'LIKE', '%Tokyo%')->update(['country_id' => $japan->id]);
        if ($uk) DB::table('cities')->where('name', 'LIKE', '%London%')->update(['country_id' => $uk->id]);
        
        // For any remaining cities without country, assign to Nepal as default
        DB::table('cities')->whereNull('country_id')->update(['country_id' => $nepal->id]);
    }
};
