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
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->string('username');
            $table->string('password');
            $table->string('full_name');
            $table->string('id_number');
            $table->string('language');
            $table->string('group');
            $table->string('direct_manager');
            $table->string('mobile_number');
            $table->string('email');
            $table->string('job_title');
            $table->integer('maximum_discount_contracts');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
