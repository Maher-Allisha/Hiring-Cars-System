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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('identity_id')->constrained('identities')->onDelete('CASCADE');
            $table->foreignId('identity_class_id')->constrained('identity_classes')->onDelete('CASCADE');
            $table->foreignId('identity_type_id')->constrained('identity_types')->onDelete('CASCADE');


            $table->string('identity_number',100);
            $table->string('identity_copy',100);
            $table->date('identity_expired_date');
            $table->string('place_issueID',100);
            $table->string('license_number',100);
            $table->date('license_expired_date');
            $table->string('employer',100);
            $table->string('home_phone',100)->unique();
            $table->string('work_phone',100)->unique();
            $table->string('nationality',100);
            $table->string('city_of_residence',100);
            $table->date('birth_date');
            $table->string('identity_photo',100);
            // address data
            $table->string('building_number',100);
            $table->string('street_name',100);
            $table->string('neighborhood',100);
            $table->string('city',100);
            $table->string('country',100);
            $table->string('postal_code',100);
            $table->string('additional_address',100);

            $table->string('name',100);
            $table->string('email',100)->unique();
            $table->string('phone_number',100)->unique();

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
        Schema::dropIfExists('drivers');
    }
};
