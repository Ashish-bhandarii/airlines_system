<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Some DB drivers require DBAL; use raw statement for compatibility.
        $driver = config('database.default');

        if ($driver === 'mysql' || $driver === 'pgsql') {
            // Increase precision to allow large currency values: decimal(12,2) supports up to 9,999,999,999.99
            if (Schema::hasColumn('flights', 'price')) {
                DB::statement("ALTER TABLE `flights` MODIFY `price` DECIMAL(12,2) NOT NULL COMMENT 'in smallest currency units' ");
            }
        } else {
            // General fallback for other drivers: change using schema when available
            Schema::table('flights', function (Blueprint $table) {
                $table->decimal('price', 12, 2)->change();
            });
        }
    }

    public function down()
    {
        // Revert back to smaller precision - caution: data may be lost
        $driver = config('database.default');

        if ($driver === 'mysql' || $driver === 'pgsql') {
            if (Schema::hasColumn('flights', 'price')) {
                DB::statement("ALTER TABLE `flights` MODIFY `price` DOUBLE(6,2) NOT NULL COMMENT 'in USD'");
            }
        } else {
            Schema::table('flights', function (Blueprint $table) {
                $table->double('price', 6, 2)->change();
            });
        }
    }
};