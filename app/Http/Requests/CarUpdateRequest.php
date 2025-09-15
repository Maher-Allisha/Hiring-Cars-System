<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CarUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
                'car_model_id'=>'required',
                'car_type_id'=>'required',
                'manufacturer_company_id'=>'required',
                'transmission_id'=>'required',
                'insurance_type_id'=>'required',
                'branch_id'=>'required',
                'investor_management_id'=>'required',
                'plate_number'=>'required',
                'vehicle_chassis_number'=>'required',
                'car_serial_number'=>'required',
                'the_date_of_purchase'=>'required',
                'purchase_amount'=>'required',
                'color'=>'required',
                'manufacturing_year'=>'required',
                'counter_number'=>'required',
//                'branch'=>'required',
                'plate_type'=>'required',
//                'fuel_type'=>'required',
//                'oil_type'=>'required',

//                'car_photo'=>'required',
//                'insurance_photo'=>'required',
//                'form_photo'=>'required',
                'rent_daily'=>'required',
                'rent_weekly'=>'required',
                'rent_monthly'=>'required',
                'minimum_rent'=>'required',
                'additional_price_per_kilometer'=>'required',
                'daily_limit_for_km'=>'required',
                'extra_hours'=>'required',
                'additional_hourly_rate'=>'required',
                'full_fuel_tank'=>'required',
                'insurance_company'=>'required',
                'policy_number'=>'required',
                'expiry_date'=>'required',
                'the_form_ends'=>'required',
                'endurance_fees'=>'required',
                'operating_card_number'=>'required',
                'release_date_of_operating_card'=>'required',
                'expiry_date_of_operating_card'=>'required',
//                'operating_card_image'=>'required',
                'status'=>'required',

            // new
            'fuel_type'=>'required',
            'meter_reading'=>'required',
            'oil_type'=>'required',
            'reflective_triangle_availability'=>'required',
            'fire_extinguisher_availability'=>'required',
            'interior_screen_status'=>'required',
            'interior_upholstery_status'=>'required',
            'tire_status'=>'required',
            'first_aid_kit_status'=>'required',
            'amount_of_fuel_available'=>'required',
            'recall_date'=>'required',
            'oil_change_date'=>'required',
            'air_status'=>'required',
            'radio_recorder_status'=>'required',
            'speedometer_status'=>'required',
            'cover_equipment'=>'required',
            'spare_wheel_status'=>'required',
            'key_status'=>'required',
            'note_one'=>'sometimes',
            'note_two'=>'sometimes',
            'photos' => 'sometimes',
            'exit_counter'=>'required',
        ];
    }

    public function messages(): array
    {
        return [
            'car_model_id' => __('car.car_model_required'),
            'car_type_id' => __('car.car_type_required'),
            'manufacturer_company_id' => __('car.manufacturer_company_required'),
            'transmission_id' => __('car.transmission_required'),
            'insurance_type_id' => __('car.insurance_type_required'),

            'plate_number' => __('car.plate_number_required'),
            'vehicle_chassis_number' => __('car.vehicle_chassis_number_required'),
            'car_serial_number' => __('car.car_serial_number_required'),
            'the_date_of_purchase' => __('car.purchase_date_required'),
            'purchase_amount' => __('car.purchase_amount_required'),
            'color' => __('car.color_required'),
            'manufacturing_year' => __('car.manufacturing_year_required'),
            'counter_number' => __('car.counter_number_required'),
            'branch_id' => __('car.branch_required'),
            'plate_type' => __('car.plate_type_required'),
//            'fuel_type' => __('car.fuel_type_required'),
//            'oil_type' => __('car.oil_type_required'),
            'investor_management_id' => __('car.investor_management_id_required'),
            // 'car_photo' => __('car.car_photo_required'),
            // 'insurance_photo' => __('car.insurance_photo_required'),
            // 'form_photo' => __('car.form_photo_required'),
            'rent_daily' => __('car.daily_rent_required'),
            'rent_weekly' => __('car.weekly_rent_required'),
            'rent_monthly' => __('car.monthly_rent_required'),
            'minimum_rent' => __('car.minimum_rent_required'),
            'price_before_tax' => __('car.price_before_tax_required'),
            'price_after_tax' => __('car.price_after_tax_required'),
            'additional_price_per_kilometer' => __('car.additional_price_per_kilometer_required'),
            'daily_limit_for_km' => __('car.daily_limit_km_required'),
            'extra_hours' => __('car.extra_hours_required'),
            'additional_hourly_rate' => __('car.additional_hourly_rate_required'),
            'full_fuel_tank' => __('car.full_fuel_tank_required'),
            'insurance_company' => __('car.insurance_company_required'),
            'policy_number' => __('car.policy_number_required'),
            'expiry_date' => __('car.expiry_date_required'),
            'the_form_ends' => __('car.form_ends_required'),
            'endurance_fees' => __('car.endurance_fees_required'),
            'operating_card_number' => __('car.operating_card_number_required'),
            'release_date_of_operating_card' => __('car.release_date_operating_card_required'),
            'expiry_date_of_operating_card' => __('car.expiry_date_operating_card_required'),
            // 'operating_card_image' => __('car.operating_card_image_required'),
            'status' => __('car.vehicle_status_required'),

            // new

            'fuel_type.required' => 'هذا الحقل مطلوب ادخاله',
            'meter_reading.required' => 'هذا الحقل مطلوب ادخاله',
            'oil_type.required' => 'هذا الحقل مطلوب ادخاله',
            'reflective_triangle_availability.required' => 'هذا الحقل مطلوب ادخاله',
            'fire_extinguisher_availability.required' => 'هذا الحقل مطلوب ادخاله',
            'interior_screen_status.required' => 'هذا الحقل مطلوب ادخاله',
            'interior_upholstery_status.required' => 'هذا الحقل مطلوب ادخاله',
            'tire_status.required' => 'هذا الحقل مطلوب ادخاله',
            'first_aid_kit_status.required' => 'هذا الحقل مطلوب ادخاله',
            'amount_of_fuel_available.required' => 'هذا الحقل مطلوب ادخاله',
            'recall_date.required' => 'هذا الحقل مطلوب ادخاله',
            'oil_change_date.required' => 'هذا الحقل مطلوب ادخاله',
            'air_status.required' => 'هذا الحقل مطلوب ادخاله',
            'radio_recorder_status.required' => 'هذا الحقل مطلوب ادخاله',
            'speedometer_status.required' => 'هذا الحقل مطلوب ادخاله',
            'cover_equipment.required' => 'هذا الحقل مطلوب ادخاله',
            'spare_wheel_status.required' => 'هذا الحقل مطلوب ادخاله',
            'key_status.required' => 'هذا الحقل مطلوب ادخاله',
            'note_one.required' => 'هذا الحقل مطلوب ادخاله',
            'note_two.required' => 'هذا الحقل مطلوب ادخاله',
            'photos.sometimes' => 'يجب رفع الصور',
            'exit_counter' => __('car.exit_counter'),
        ];
    }

}
