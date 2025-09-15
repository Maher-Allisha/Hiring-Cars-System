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
            Schema::create('transponder_cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained('cars')->onDelete('CASCADE');
            $table->foreignId('branch_id')->constrained('branches')->onDelete('CASCADE');
            $table->foreignId('driver_id')->constrained('drivers')->onDelete('CASCADE');
            $table->text('note');
            $table->boolean('car_status')->default(false); // if false =0 (not received ) , if true=1 (car received)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transponder_cars');
    }
};
