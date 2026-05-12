<?php

namespace Database\Seeders;

use App\Models\PricingRule;
use App\Models\PricingSetting;
use App\Models\SeasonalPricing;
use Illuminate\Database\Seeder;

class PricingRulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Clear existing rules
        PricingRule::truncate();
        PricingSetting::truncate();
        SeasonalPricing::truncate();

        // ========================================
        // PRICING SETTINGS
        // ========================================
        
        PricingSetting::setValue('dynamic_pricing_enabled', 'true', 'boolean', 'Enable or disable dynamic pricing globally');
        PricingSetting::setValue('surge_threshold', '5', 'integer', 'Number of bookings in last hour to trigger surge pricing');
        PricingSetting::setValue('surge_multiplier', '1.20', 'number', 'Price multiplier when surge pricing is active');
        PricingSetting::setValue('min_economy_price', '2000', 'number', 'Minimum price for economy class (NPR)');
        PricingSetting::setValue('max_economy_price', '50000', 'number', 'Maximum price for economy class (NPR)');
        PricingSetting::setValue('min_business_price', '5000', 'number', 'Minimum price for business class (NPR)');
        PricingSetting::setValue('max_business_price', '100000', 'number', 'Maximum price for business class (NPR)');
        PricingSetting::setValue('business_class_multiplier', '1.5', 'number', 'Default multiplier for business class over economy');

        // ========================================
        // OCCUPANCY-BASED PRICING RULES
        // ========================================
        
        PricingRule::create([
            'name' => 'Empty Flight Discount',
            'type' => 'occupancy',
            'multiplier' => 0.85,
            'conditions' => ['min_occupancy' => 0, 'max_occupancy' => 20],
            'priority' => 100,
            'is_active' => true,
            'description' => '15% discount when flight is less than 20% full',
        ]);

        PricingRule::create([
            'name' => 'Low Demand',
            'type' => 'occupancy',
            'multiplier' => 0.95,
            'conditions' => ['min_occupancy' => 20, 'max_occupancy' => 40],
            'priority' => 90,
            'is_active' => true,
            'description' => '5% discount when flight is 20-40% full',
        ]);

        PricingRule::create([
            'name' => 'Moderate Demand',
            'type' => 'occupancy',
            'multiplier' => 1.05,
            'conditions' => ['min_occupancy' => 40, 'max_occupancy' => 60],
            'priority' => 80,
            'is_active' => true,
            'description' => '5% increase when flight is 40-60% full',
        ]);

        PricingRule::create([
            'name' => 'High Demand',
            'type' => 'occupancy',
            'multiplier' => 1.20,
            'conditions' => ['min_occupancy' => 60, 'max_occupancy' => 80],
            'priority' => 70,
            'is_active' => true,
            'description' => '20% increase when flight is 60-80% full',
        ]);

        PricingRule::create([
            'name' => 'Very High Demand',
            'type' => 'occupancy',
            'multiplier' => 1.35,
            'conditions' => ['min_occupancy' => 80, 'max_occupancy' => 95],
            'priority' => 60,
            'is_active' => true,
            'description' => '35% increase when flight is 80-95% full',
        ]);

        PricingRule::create([
            'name' => 'Almost Full Premium',
            'type' => 'occupancy',
            'multiplier' => 1.50,
            'conditions' => ['min_occupancy' => 95, 'max_occupancy' => 100],
            'priority' => 50,
            'is_active' => true,
            'description' => '50% increase when flight is almost full',
        ]);

        // ========================================
        // TIME TO DEPARTURE PRICING RULES
        // ========================================
        
        PricingRule::create([
            'name' => 'Last Minute Booking',
            'type' => 'time_to_departure',
            'multiplier' => 1.45,
            'conditions' => ['min_days' => 0, 'max_days' => 1],
            'priority' => 100,
            'is_active' => true,
            'description' => '45% increase for bookings within 24 hours of departure',
        ]);

        PricingRule::create([
            'name' => 'Short Notice',
            'type' => 'time_to_departure',
            'multiplier' => 1.25,
            'conditions' => ['min_days' => 1, 'max_days' => 3],
            'priority' => 90,
            'is_active' => true,
            'description' => '25% increase for bookings 1-3 days before departure',
        ]);

        PricingRule::create([
            'name' => 'Week Before',
            'type' => 'time_to_departure',
            'multiplier' => 1.10,
            'conditions' => ['min_days' => 3, 'max_days' => 7],
            'priority' => 80,
            'is_active' => true,
            'description' => '10% increase for bookings 3-7 days before departure',
        ]);

        PricingRule::create([
            'name' => 'Standard Booking',
            'type' => 'time_to_departure',
            'multiplier' => 1.00,
            'conditions' => ['min_days' => 7, 'max_days' => 21],
            'priority' => 70,
            'is_active' => true,
            'description' => 'Standard price for bookings 1-3 weeks before departure',
        ]);

        PricingRule::create([
            'name' => 'Early Bird Discount',
            'type' => 'time_to_departure',
            'multiplier' => 0.92,
            'conditions' => ['min_days' => 21, 'max_days' => 45],
            'priority' => 60,
            'is_active' => true,
            'description' => '8% discount for bookings 3-6 weeks in advance',
        ]);

        PricingRule::create([
            'name' => 'Advance Booking Discount',
            'type' => 'time_to_departure',
            'multiplier' => 0.85,
            'conditions' => ['min_days' => 45, 'max_days' => 365],
            'priority' => 50,
            'is_active' => true,
            'description' => '15% discount for bookings more than 6 weeks in advance',
        ]);

        // ========================================
        // DAY OF WEEK PRICING RULES
        // ========================================
        
        PricingRule::create([
            'name' => 'Weekend Premium',
            'type' => 'day_of_week',
            'multiplier' => 1.15,
            'conditions' => ['days' => [0, 6]], // Sunday, Saturday
            'priority' => 100,
            'is_active' => true,
            'description' => '15% increase for weekend flights',
        ]);

        PricingRule::create([
            'name' => 'Friday Premium',
            'type' => 'day_of_week',
            'multiplier' => 1.10,
            'conditions' => ['days' => [5]], // Friday
            'priority' => 90,
            'is_active' => true,
            'description' => '10% increase for Friday flights',
        ]);

        PricingRule::create([
            'name' => 'Mid-Week Discount',
            'type' => 'day_of_week',
            'multiplier' => 0.95,
            'conditions' => ['days' => [2, 3]], // Tuesday, Wednesday
            'priority' => 80,
            'is_active' => true,
            'description' => '5% discount for Tuesday and Wednesday flights',
        ]);

        // ========================================
        // TIME OF DAY PRICING RULES
        // ========================================
        
        PricingRule::create([
            'name' => 'Early Morning',
            'type' => 'time_of_day',
            'multiplier' => 0.90,
            'conditions' => ['start_hour' => 5, 'end_hour' => 6],
            'priority' => 100,
            'is_active' => true,
            'description' => '10% discount for very early morning flights (5-6 AM)',
        ]);

        PricingRule::create([
            'name' => 'Morning Rush',
            'type' => 'time_of_day',
            'multiplier' => 1.15,
            'conditions' => ['start_hour' => 7, 'end_hour' => 9],
            'priority' => 90,
            'is_active' => true,
            'description' => '15% increase for morning rush hour (7-9 AM)',
        ]);

        PricingRule::create([
            'name' => 'Business Hours',
            'type' => 'time_of_day',
            'multiplier' => 1.05,
            'conditions' => ['start_hour' => 10, 'end_hour' => 16],
            'priority' => 80,
            'is_active' => true,
            'description' => '5% increase for business hour flights (10 AM - 4 PM)',
        ]);

        PricingRule::create([
            'name' => 'Evening Rush',
            'type' => 'time_of_day',
            'multiplier' => 1.15,
            'conditions' => ['start_hour' => 17, 'end_hour' => 20],
            'priority' => 70,
            'is_active' => true,
            'description' => '15% increase for evening rush hour (5-8 PM)',
        ]);

        PricingRule::create([
            'name' => 'Late Night',
            'type' => 'time_of_day',
            'multiplier' => 0.88,
            'conditions' => ['start_hour' => 21, 'end_hour' => 23],
            'priority' => 60,
            'is_active' => true,
            'description' => '12% discount for late night flights (9-11 PM)',
        ]);

        // ========================================
        // SEASONAL PRICING (Nepal specific)
        // ========================================
        
        // Dashain (October - approximate dates, should be updated yearly)
        SeasonalPricing::create([
            'name' => 'Dashain Festival 2025',
            'start_date' => '2025-10-01',
            'end_date' => '2025-10-15',
            'multiplier' => 1.40,
            'is_active' => true,
        ]);

        // Tihar (November)
        SeasonalPricing::create([
            'name' => 'Tihar Festival 2025',
            'start_date' => '2025-10-29',
            'end_date' => '2025-11-03',
            'multiplier' => 1.30,
            'is_active' => true,
        ]);

        // New Year
        SeasonalPricing::create([
            'name' => 'New Year 2025-2026',
            'start_date' => '2025-12-24',
            'end_date' => '2026-01-02',
            'multiplier' => 1.35,
            'is_active' => true,
        ]);

        // Summer Peak (Tourist Season)
        SeasonalPricing::create([
            'name' => 'Summer Peak Season',
            'start_date' => '2025-06-01',
            'end_date' => '2025-08-31',
            'multiplier' => 1.15,
            'is_active' => true,
        ]);

        // Holi
        SeasonalPricing::create([
            'name' => 'Holi Festival 2026',
            'start_date' => '2026-03-12',
            'end_date' => '2026-03-15',
            'multiplier' => 1.20,
            'is_active' => true,
        ]);

        // Off-season discount (Monsoon)
        SeasonalPricing::create([
            'name' => 'Monsoon Season Discount',
            'start_date' => '2025-07-01',
            'end_date' => '2025-08-15',
            'multiplier' => 0.90,
            'is_active' => true,
        ]);

        $this->command->info('Pricing rules seeded successfully!');
        $this->command->info('- ' . PricingRule::count() . ' pricing rules created');
        $this->command->info('- ' . PricingSetting::count() . ' pricing settings created');
        $this->command->info('- ' . SeasonalPricing::count() . ' seasonal pricing periods created');
    }
}
