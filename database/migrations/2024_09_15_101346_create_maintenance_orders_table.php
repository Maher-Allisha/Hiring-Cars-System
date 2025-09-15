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
        Schema::create('maintenance_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained('cars')->onDelete('cascade');
            // for the plate_number and exit_counter(this from 'VehicleRent')
            $table->foreignId('driver_id')->constrained('drivers')->onDelete('cascade'); // for the driver name
            $table->foreignId('workshop_branch_id')->constrained('workshop_branches')->onDelete('cascade'); // for the workshop branch name
            $table->foreignId('workshop_type_id')->constrained('workshop_types')->onDelete('cascade'); // for the workshop type name


            $table->string('code')->unique();
            $table->string('exit_counter'); // عداد الخروج نحصل عليه من خلال العلاقات
            $table->date('current_date');
            $table->enum('category', ['maintenance', 'service', 'accident'])->nullable();
            $table->date('replay_date');
            $table->string('notes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_orders');
    }
};
