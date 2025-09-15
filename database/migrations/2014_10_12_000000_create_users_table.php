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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('identity_id')->constrained('identities')->onDelete('CASCADE');
            $table->foreignId('identity_class_id')->constrained('identity_classes')->onDelete('CASCADE');
            $table->foreignId('identity_type_id')->constrained('identity_types')->onDelete('CASCADE');
            $table->foreignId('discount_list_id')->constrained('discount_lists')->onDelete('CASCADE');
            $table->double('identity_number');
            $table->string('identity_copy',100);
            $table->date('identity_expired_date');
            $table->string('identity_expired_date_writing');
            $table->string('place_issue_ID',100);
            $table->double('license_number');
            $table->date('license_expired_date');
            $table->string('license_expired_date_writing');
            $table->string('name',100);
            $table->string('phone_number',100)->unique();
            $table->string('employer',100);
            $table->string('nationality',100);
            $table->string('city_of_residence',100);
            $table->date('birth_date');
            $table->string('home_phone',100)->unique();
            $table->string('work_phone',100)->unique();
            $table->string('email',100)->unique();
            $table->text('identity_photo');
            // address data
            $table->string('building_number',100);
            $table->string('street_name',100);
            $table->string('neighborhood',100);
            $table->string('city',100);
            $table->string('country',100);
            $table->string('postal_code',100);
            $table->string('additional_address',100);
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
