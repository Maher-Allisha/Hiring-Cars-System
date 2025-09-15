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
        Schema::create('vehicle_check_record_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_check_record_id')->constrained('vehicle_check_records')->onDelete('CASCADE');
            $table->integer('vehicle_rent_id')->nullable();
            $table->integer('company_rent_id')->nullable();
            $table->string('path');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_check_record_images');
    }
};
