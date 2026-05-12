<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->decimal('base_price', 12, 2)->nullable()->after('price');
            $table->decimal('min_price', 12, 2)->nullable()->after('base_price');
            $table->decimal('max_price', 12, 2)->nullable()->after('min_price');
            $table->timestamp('last_priced_at')->nullable()->after('max_price');
        });

        DB::table('flights')->whereNull('base_price')->update([
            'base_price' => DB::raw('price'),
            'min_price' => DB::raw('price * 0.65'),
            'max_price' => DB::raw('price * 1.8'),
        ]);
    }

    public function down()
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->dropColumn(['base_price', 'min_price', 'max_price', 'last_priced_at']);
        });
    }
};
