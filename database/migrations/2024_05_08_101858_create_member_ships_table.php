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
        Schema::create('member_ships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('discount_list_id')->constrained('discount_lists')->onDelete('CASCADE');
            $table->string('membership_name',100);
            $table->string('income_from_rent',100);
            $table->string('additional_km',100);
            $table->string('extra_hours',100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_ships');
    }
};
