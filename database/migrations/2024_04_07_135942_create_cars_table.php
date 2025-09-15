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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_model_id')->constrained('car_models')->onDelete('CASCADE');
            $table->foreignId('car_type_id')->constrained('car_types')->onDelete('CASCADE');
            $table->foreignId('manufacturer_company_id')->constrained('manufacturer_companies')->onDelete('CASCADE');
            $table->foreignId('transmission_id')->constrained('transmissions')->onDelete('CASCADE');
            $table->foreignId('insurance_type_id')->constrained('insurance_types')->onDelete('CASCADE');
            $table->foreignId('branch_id')->constrained('branches')->onDelete('CASCADE');
            $table->foreignId('investor_management_id')->constrained('investor_management')->onDelete('CASCADE');

            $table->string('plate_number',100);
            $table->string('vehicle_chassis_number',100);
            $table->string('car_serial_number',100);
            $table->date('the_date_of_purchase');
            $table->string('purchase_amount',100);
            $table->string('color',100);
            $table->string('manufacturing_year',100);
            $table->integer('counter_number');
//            $table->string('branch',100);
            $table->string('plate_type',100);
//            $table->string('fuel_type',100);
//            $table->string('oil_type',100);
            $table->string('insurance_photo',100);
            $table->string('form_photo',100);
            $table->double('rent_daily');
            $table->double('rent_weekly');
            $table->double('rent_monthly');
            $table->string('minimum_rent',100);
            $table->string('additional_price_per_kilometer',100);
            $table->string('daily_limit_for_km',100);
            $table->string('extra_hours',100);
            $table->string('additional_hourly_rate',100);
            $table->string('full_fuel_tank',100);
            $table->string('insurance_company',100);
            $table->string('policy_number',100);
            $table->date('expiry_date');
            $table->string('the_form_ends',100);
            $table->string('endurance_fees',100);
            $table->string('operating_card_number',100);
            $table->date('release_date_of_operating_card');
            $table->date('expiry_date_of_operating_card');
            $table->string('operating_card_image',100);
            $table->string('status',100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
