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
        Schema::create('pivot_purchase_billing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('billing_management_id')->constrained('billing_managements')->cascadeOnDelete();
            $table->foreignId('maintenance_purchase_id')->constrained('maintenance_purchases')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pivot_purchase_billing');
    }
};
