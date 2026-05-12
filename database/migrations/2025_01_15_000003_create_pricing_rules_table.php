<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // occupancy, time_to_departure, day_of_week, seasonal, surge
            $table->decimal('multiplier', 5, 2)->default(1.00); // Price multiplier (e.g., 1.25 = 25% increase)
            $table->json('conditions')->nullable(); // JSON conditions for the rule
            $table->integer('priority')->default(0); // Higher priority rules are applied first
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Table for flight-specific pricing overrides
        Schema::create('flight_pricing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flight_id')->constrained()->onDelete('cascade');
            $table->decimal('base_economy_price', 10, 2)->nullable();
            $table->decimal('base_business_price', 10, 2)->nullable();
            $table->decimal('min_economy_price', 10, 2)->nullable();
            $table->decimal('max_economy_price', 10, 2)->nullable();
            $table->decimal('min_business_price', 10, 2)->nullable();
            $table->decimal('max_business_price', 10, 2)->nullable();
            $table->boolean('dynamic_pricing_enabled')->default(true);
            $table->decimal('manual_multiplier', 5, 2)->default(1.00); // Manual override multiplier
            $table->timestamps();
        });

        // Table for seasonal pricing periods
        Schema::create('seasonal_pricing', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Dashain Festival", "Summer Peak"
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('multiplier', 5, 2)->default(1.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Table for dynamic pricing settings
        Schema::create('pricing_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value');
            $table->string('type')->default('string'); // string, number, boolean, json
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pricing_settings');
        Schema::dropIfExists('seasonal_pricing');
        Schema::dropIfExists('flight_pricing');
        Schema::dropIfExists('pricing_rules');
    }
};
