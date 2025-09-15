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
        Schema::create('vehicle_check_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('technical_status_id')->nullable()->constrained('technical_statuses')->onDelete('cascade');
            $table->foreignId('car_id')->nullable()->constrained('cars')->onDelete('cascade');

            $table->string('fuel_type');
            $table->string('meter_reading');
            $table->string('oil_type');
            $table->string('reflective_triangle_availability');
            $table->string('fire_extinguisher_availability');
            $table->string('interior_screen_status');
            $table->string('interior_upholstery_status');
            $table->string('tire_status');
            $table->string('first_aid_kit_status');
            $table->string('amount_of_fuel_available');
            $table->date('recall_date');
            $table->date('oil_change_date');
            $table->string('air_status');
            $table->string('radio_recorder_status');
            $table->string('speedometer_status');
            $table->string('cover_equipment');
            $table->string('spare_wheel_status');
            $table->string('key_status');
            $table->text('note_one')->nullable();
            $table->text('note_two')->nullable();
            $table->double('exit_counter');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_check_records');
    }
};
