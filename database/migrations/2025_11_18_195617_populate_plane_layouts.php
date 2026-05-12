<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Set default layout for all planes that don't have one
        DB::table('planes')->whereNull('layout')->update([
            'layout' => '3-3', // Standard 6-seat wide layout (3 seats left, 3 seats right)
        ]);
    }

    public function down()
    {
        DB::table('planes')->update([
            'layout' => null,
        ]);
    }
};
