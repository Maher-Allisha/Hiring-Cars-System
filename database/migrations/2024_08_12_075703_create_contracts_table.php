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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_rent_id')->nullable()->constrained('vehicle_rents')->onDelete('cascade');
            $table->foreignId('company_rent_id')->nullable()->constrained('company_rents')->onDelete('cascade');
            $table->string('agent_name');
            $table->string('car_type');
            $table->string('car_serial_number');
            $table->string('plate_number');
            $table->string('start_rent_date');
            $table->string('expired_rent_date');
            $table->text('notes')->nullable();
            // new : after confirmation
            $table->string('employee_name')->nullable();
            $table->string('communication_type')->nullable();
            $table->date('communication_date')->nullable();
            $table->date('payment_date')->nullable();
            $table->text('customer_response')->nullable();
            // new : in the same page after confirmation
            $table->boolean('paid')->default(false);
            $table->string('payment_amount')->nullable();
            $table->enum('payment_type', ['Traffic violations', 'fines'])->nullable();
            // contract status
            $table->enum('status', ['opened','suspension', 'extension', 'closure of the contract'])->nullable();
            $table->string('closure_choice')->nullable();

            $table->text('debt_notes')->nullable();  // New field for debt notes

            // new updates for ( first payment = advanced_amount ) and Traffic violations and Financial penalties
            $table->double('amount_paid_for_now')->nullable();  // New field for amount_paid_for_now
            $table->double('traffic_violations')->nullable();  // New field for traffic_violations
            $table->double('fines')->nullable();  // New field for fines

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
