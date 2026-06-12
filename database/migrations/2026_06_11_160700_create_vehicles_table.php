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
    Schema::create('vehicles', function (Blueprint $table) {
       
                $table->id();

            $table->string('registration_no')->unique();

            $table->string('vehicle_type');

            $table->string('brand');

            $table->string('model');

            $table->integer('capacity')->nullable();

            $table->string('fuel_type');

            $table->enum('status', [
            'Available',
            'In Service',
            'Under Maintenance'
            ])->default('Available');

            $table->timestamps();


    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
