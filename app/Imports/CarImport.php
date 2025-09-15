<?php

namespace App\Imports;

use App\Models\Car;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class CarImport  implements ToModel, WithHeadingRow
{

    public function model(array $row)
    {
        return new Car([
            'car_model_id' => $row['car_model_id'],
            'car_type_id' => $row['car_type_id'],
            'manufacturer_company_id' => $row['manufacturer_company_id'],
            'transmission_id' => $row['transmission_id'],
            'insurance_type_id' => $row['insurance_type_id'],
            'branch_id' => $row['branch_id'],
            'investor_management_id' => $row['investor_management_id'],
            'plate_number' => $row['plate_number'],
            'vehicle_chassis_number' => $row['vehicle_chassis_number'],
            'car_serial_number' => $row['car_serial_number'],
            'the_date_of_purchase' => $row['the_date_of_purchase'],
            'purchase_amount' => $row['purchase_amount'],
            'color' => $row['color'],
            'manufacturing_year' => $row['manufacturing_year'],
            'counter_number' => $row['counter_number'],
            'plate_type' => $row['plate_type'],
            'fuel_type' => $row['fuel_type'],
            'oil_type' => $row['oil_type'],
            'rent_daily' => $row['rent_daily'],
            'rent_weekly' => $row['rent_weekly'],
            'rent_monthly' => $row['rent_monthly'],
            'minimum_rent' => $row['minimum_rent'],
            'price_before_tax' => $row['price_before_tax'],
            'price_after_tax' => $row['price_after_tax'],
            'additional_price_per_kilometer' => $row['additional_price_per_kilometer'],
            'daily_limit_for_km' => $row['daily_limit_for_km'],
            'extra_hours' => $row['extra_hours'],
            'additional_hourly_rate' => $row['additional_hourly_rate'],
            'full_fuel_tank' => $row['full_fuel_tank'],
            'insurance_company' => $row['insurance_company'],
            'policy_number' => $row['policy_number'],
            'expiry_date' => $row['expiry_date'],
            'the_form_ends' => $row['the_form_ends'],
            'endurance_fees' => $row['endurance_fees'],
            'operating_card_number' => $row['operating_card_number'],
            'release_date_of_operating_card' => $row['release_date_of_operating_card'],
            'expiry_date_of_operating_card' => $row['expiry_date_of_operating_card'],
            'status' => $row['status'],

        ]);
    }

}
