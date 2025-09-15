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
        Schema::create('maintenance_purchases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('supplier_id');  // Define the supplier_id column
            $table->foreign('supplier_id')              // Define the foreign key constraint
            ->references('id')                    // Reference the 'id' column
            ->on('suppliers')                     // On the 'suppliers' table
            ->onDelete('cascade');

            $table->string('tax_number');
            $table->string('supplier_phone');
            $table->string('supplier_address');
            $table->string('type_of_Purchase');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maintenance_purchases', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);  // Drop the foreign key
        });

        Schema::dropIfExists('maintenance_purchases');
    }
};
