<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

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
            'discount_list_id'=>1,
            'phone_number'=>fake()->numberBetween(1,99999999),
            'home_phone'=>fake()->numberBetween(1,9999999999),
            'work_phone'=>fake()->numberBetween(1,99999),
            'email' => fake()->unique()->safeEmail(),
            'identity_number'=>rand(1000000000,9999999999),
            'identity_copy'=>'identity_copy',
            'identity_expired_date'=>fake()->date,
            'identity_expired_date_writing'=>fake()->name,
            'place_issue_id'=>'place_issue_id',
            'license_number'=>rand(1000000000,9999999999),
            'license_expired_date'=>fake()->date,
            'license_expired_date_writing'=>fake()->name,
            'name'=>'agent'.fake()->numberBetween(1,10),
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
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
