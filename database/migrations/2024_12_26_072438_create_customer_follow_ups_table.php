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
        Schema::create('customer_follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('contract_id')->constrained('contracts')->onDelete('cascade');

            $table->string('employee_name')->nullable();
            $table->string('communication_type')->nullable();
            $table->date('communication_date')->nullable();
            $table->date('payment_date')->nullable();
            $table->text('customer_response')->nullable();
            // new : in the same page after confirmation
            $table->boolean('paid')->default(false);
            $table->double('payment_amount_for_violations_fines')->nullable();
            $table->double('payment_amount_added_last_payment')->nullable();
            $table->enum('payment_type', ['Traffic violations', 'fines'])->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_follow_ups');
    }
};
