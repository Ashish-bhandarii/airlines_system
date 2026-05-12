<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Refund policies - configurable refund percentages based on cancellation time
        if (!Schema::hasTable('refund_policies')) {
            Schema::create('refund_policies', function (Blueprint $table) {
                $table->id();
                $table->string('name'); // e.g., "Full Refund", "75% Refund", etc.
                $table->integer('min_hours_before_departure'); // Minimum hours before departure for this tier
                $table->integer('max_hours_before_departure')->nullable(); // Maximum hours (null = no limit)
                $table->decimal('refund_percentage', 5, 2); // e.g., 100.00, 75.00, 50.00
                $table->decimal('processing_fee', 10, 2)->default(0); // Fixed processing fee deducted
                $table->string('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('priority')->default(0); // Higher priority = checked first
                $table->timestamps();
            });
        }

        // Refund records - track all refunds issued
        if (!Schema::hasTable('refunds')) {
            Schema::create('refunds', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ticket_id')->constrained()->onDelete('cascade');
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('flight_id')->constrained()->onDelete('cascade');
                $table->foreignId('refund_policy_id')->nullable()->constrained()->onDelete('set null');
                $table->string('booking_reference')->nullable();
                $table->decimal('original_amount', 12, 2); // Original ticket price
                $table->decimal('refund_percentage', 5, 2); // Percentage refunded
                $table->decimal('processing_fee', 10, 2)->default(0);
                $table->decimal('refund_amount', 12, 2); // Actual refund amount
                $table->decimal('forfeited_amount', 12, 2)->default(0); // Amount not refunded
                $table->integer('hours_before_departure'); // How many hours before departure
                $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
                $table->string('payment_method')->nullable(); // Original payment method
                $table->string('refund_method')->nullable(); // How refund was processed
                $table->string('refund_transaction_id')->nullable(); // External refund transaction ID
                $table->text('notes')->nullable();
                $table->timestamp('processed_at')->nullable();
                $table->timestamps();
                
                $table->index(['user_id', 'status']);
                $table->index(['booking_reference']);
            });
        }

        // Add refund tracking columns to tickets table
        if (!Schema::hasColumn('tickets', 'amount_paid')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->decimal('amount_paid', 12, 2)->nullable()->after('status');
                $table->boolean('is_refunded')->default(false)->after('amount_paid');
                $table->decimal('refund_amount', 12, 2)->nullable()->after('is_refunded');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['amount_paid', 'is_refunded', 'refund_amount']);
        });
        
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('refund_policies');
    }
};
