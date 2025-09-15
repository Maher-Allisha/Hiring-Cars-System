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
        Schema::create('vehicle_rents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('CASCADE');
            $table->foreignId('driver_id')->constrained('drivers')->onDelete('CASCADE');
            $table->foreignId('car_id')->constrained('cars')->onDelete('CASCADE');
            $table->date('start_rent_date');
            $table->date('expired_rent_date');
            $table->string('rent_day_number',100);
            // new to owner car after renting 5 years
            $table->string('payment_mechanism',100)->nullable();
//            $table->string('first_payment',100)->nullable();
            $table->string('number_of_installments',100)->nullable();
            $table->string('instalment_amount',100)->nullable();
            // new for confirmation
//            $table->string('exit_counter',100)->nullable();
            $table->date('exit_time')->nullable();
            $table->integer('advanced_amount')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('optional_payment_way')->nullable();
            $table->text('notes')->nullable();
            //end confirmation
            // taken from car table to here
            $table->string('price_before_tax');
            $table->string('price_after_tax');
//            $table->integer('is_confirmed')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_rents');
    }
};
