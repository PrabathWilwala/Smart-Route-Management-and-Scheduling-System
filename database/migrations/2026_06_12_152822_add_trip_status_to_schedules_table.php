<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {

            $table->enum('trip_status', [
                'On Time',
                'Delayed',
                'Completed',
                'Cancelled'
            ])->default('On Time')->after('status');

        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {

            $table->dropColumn('trip_status');

        });
    }
};