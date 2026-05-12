<?php

namespace Database\Seeders;

use App\Models\RefundPolicy;
use Illuminate\Database\Seeder;

class RefundPoliciesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $policies = [
            // Full refund tier - more than 7 days before departure
            [
                'name' => 'Full Refund',
                'min_hours_before_departure' => 168, // 7 days
                'max_hours_before_departure' => null, // No upper limit
                'refund_percentage' => 100.00,
                'processing_fee' => 200.00, // Rs 200 processing fee
                'description' => 'Cancel 7+ days before departure for a full refund (minus Rs 200 processing fee)',
                'is_active' => true,
                'priority' => 100,
            ],
            // 75% refund tier - 3 to 7 days before departure
            [
                'name' => '75% Refund',
                'min_hours_before_departure' => 72, // 3 days
                'max_hours_before_departure' => 167, // Just under 7 days
                'refund_percentage' => 75.00,
                'processing_fee' => 200.00,
                'description' => 'Cancel 3-7 days before departure for 75% refund',
                'is_active' => true,
                'priority' => 90,
            ],
            // 50% refund tier - 1 to 3 days before departure
            [
                'name' => '50% Refund',
                'min_hours_before_departure' => 24, // 1 day (minimum cancellation time)
                'max_hours_before_departure' => 71, // Just under 3 days
                'refund_percentage' => 50.00,
                'processing_fee' => 200.00,
                'description' => 'Cancel 1-3 days before departure for 50% refund',
                'is_active' => true,
                'priority' => 80,
            ],
        ];

        foreach ($policies as $policy) {
            RefundPolicy::updateOrCreate(
                ['name' => $policy['name']],
                $policy
            );
        }

        $this->command->info('Refund policies seeded successfully!');
        $this->command->info('- 7+ days before: 100% refund (- Rs 200 fee)');
        $this->command->info('- 3-7 days before: 75% refund (- Rs 200 fee)');
        $this->command->info('- 1-3 days before: 50% refund (- Rs 200 fee)');
        $this->command->info('- Less than 24 hours: No cancellation allowed');
    }
}
