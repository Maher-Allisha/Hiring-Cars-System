<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Driver>
 */
class DriverFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'identity_id'=>1,
            'identity_class_id'=>1,
            'identity_type_id'=>1,
            'phone_number'=>fake()->numberBetween(1,99999999),
            'home_phone'=>fake()->numberBetween(1,9999999999),
            'work_phone'=>fake()->numberBetween(1,99999),
            'email'=>'maher@'.fake()->email(),
            'identity_number'=>'identity_number',
            'identity_copy'=>'identity_copy',
            'identity_expired_date'=>fake()->date,
            'place_issueID'=>'place_issue_id',
            'license_number'=>'license_number',
            'license_expired_date'=>fake()->date,
            'name'=>'driver'.fake()->numberBetween(1,10),
            'employer'=>'employer',
            'nationality'=>'nationality',
            'city_of_residence'=>'city_of_residence',
            'birth_date'=>fake()->date,
            'identity_photo'=>'identity_photo',
            'building_number'=>'building_number',
            'street_name'=>'street_name',
            'neighborhood'=>'neighborhood',
            'city'=>'city',
            'country'=>'country',
            'postal_code'=>'postal_code',
            'additional_address'=>'additional_address',
        ];
    }
}
