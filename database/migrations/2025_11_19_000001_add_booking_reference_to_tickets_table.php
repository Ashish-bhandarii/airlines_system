<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('tickets', 'booking_reference')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->uuid('booking_reference')->nullable()->after('flight_id')->index();
            });
        }

        DB::table('tickets')
            ->select('id')
            ->orderBy('id')
            ->chunkById(500, function ($tickets) {
                foreach ($tickets as $ticket) {
                    DB::table('tickets')
                        ->where('id', $ticket->id)
                        ->update([
                            'booking_reference' => (string) Str::uuid(),
                        ]);
                }
            });
    }

    public function down(): void
    {
        if (Schema::hasColumn('tickets', 'booking_reference')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->dropIndex(['booking_reference']);
                $table->dropColumn('booking_reference');
            });
        }
    }
};
