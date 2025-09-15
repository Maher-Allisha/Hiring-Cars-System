<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MaintenancePurchase>
 */
class MaintenancePurchaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'supplier_id'=>fake()->numberBetween(1,5),
            'tax_number'=>fake()->numberBetween(1,10),
            'supplier_phone'=>fake()->phoneNumber,
            'supplier_address'=>fake()->address,
            'type_of_Purchase'=>'type'.fake()->biasedNumberBetween(1,5),
        ];
    }
}
