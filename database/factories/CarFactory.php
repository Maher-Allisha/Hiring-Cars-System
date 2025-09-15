<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
                'car_model_id'=>1,
                'car_type_id'=>1,
                'manufacturer_company_id'=>1,
                'transmission_id'=>1,
                'insurance_type_id'=>1,
                'branch_id'=>1,
                'investor_management_id'=>rand(1,6),
                'plate_number'=>'plate_number',
                'vehicle_chassis_number'=>'vehicle_number'.rand(1,5),
                'car_serial_number'=>'car_serial_number',
                'the_date_of_purchase'=>fake()->date,
                'purchase_amount'=>'purchase_amount',
                'color'=>'color',
                'manufacturing_year' =>rand(2020, 2025),
                'counter_number'=>fake()->numberBetween(1,100),
                'plate_type'=>'plate_type',
//                'fuel_type'=>'fuel_type',
//                'oil_type'=>'oil_type',
                'insurance_photo'=>fake()->image,
                'form_photo'=>fake()->image,
                'rent_daily'=>rand(1,10),
                'rent_weekly'=>rand(1,10),
                'rent_monthly'=>rand(1,10),
                'minimum_rent'=>rand(1,10),
                'additional_price_per_kilometer'=>'additional_price_per_kilometer',
                'daily_limit_for_km'=>'daily_limit_for_km',
                'extra_hours'=>'extra_hours',
                'additional_hourly_rate'=>'additional_hourly_rate',
                'full_fuel_tank'=>'full_fuel_tank',
                'insurance_company'=>'insurance_company',
                'policy_number'=>'policy_number',
                'expiry_date'=>fake()->date,
                'the_form_ends'=>'the_form_ends',
                'endurance_fees'=>'endurance_fees',
                'operating_card_number'=>'operating_card_number',
                'release_date_of_operating_card'=>fake()->date,
                'expiry_date_of_operating_card'=>fake()->date,
                'operating_card_image'=>fake()->image,
                'status'=>'1',
        ];
    }
}
