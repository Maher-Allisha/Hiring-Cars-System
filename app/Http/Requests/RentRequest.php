<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RentRequest extends FormRequest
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
            'user_id'=>'required',
            'driver_id'=>'required',
            'car_id'=>'required',
            'start_rent_date'=>'required',
            'expired_rent_date'=>'required',
            'rent_day_number'=>'required',
            'accessories'=>'required',
            // Conditional fields

//            'first_payment' => 'nullable',
            'payment_mechanism' => 'nullable',
            'number_of_installments' => 'nullable',
            'instalment_amount' => 'nullable',

            // new form car request
            'price_before_tax'=>'required',
            'price_after_tax'=>'required',
//            'is_confirmed'=>'sometimes',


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


            // for car update
            'additional_hourly_rate'=>'required',
            'additional_price_per_kilometer'=>'required',
            'extra_hours'=>'required',
            'daily_limit_for_km'=>'nullable',
            'technical_status_id'=>'required',
        ];

        // Conditionally add 'payment_type' rule only for updates
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['payment_type'] = 'required';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'هذا الحقل مطلوب ادخاله',
            'driver_id.required' => 'هذا الحقل مطلوب ادخاله',
            'car_id.required' => 'هذا الحقل مطلوب ادخاله',
            'start_rent_date.required' => 'هذا الحقل مطلوب ادخاله',
            'expired_rent_date.required' => 'هذا الحقل مطلوب ادخاله',
            'rent_day_number.required' => 'هذا الحقل مطلوب ادخاله',
            'accessories.required' => 'هذا الحقل مطلوب ادخاله',

            // Rent details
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


            'technical_status_id' => 'هذا الحقل مطلوب ادخاله',

            // Custom messages for conditional fields
            'payment_mechanism.required' => 'إذا كان الخيار "إيجار منتهي بالتمليك" مفعل، يجب إدخال آلية الدفع.',
//            'first_payment.required' => 'إذا كان الخيار "إيجار منتهي بالتمليك" مفعل، يجب إدخال الدفعة الأولى.',
            'number_of_installments.required' => 'إذا كان الخيار "إيجار منتهي بالتمليك" مفعل، يجب إدخال عدد الأقساط.',
            'instalment_amount.required' => 'إذا كان الخيار "إيجار منتهي بالتمليك" مفعل، يجب إدخال مبلغ القسط.',
            'price_before_tax' => __('car.price_before_tax_required'),
            'price_after_tax' => __('car.price_after_tax_required'),
            'exit_counter' => __('car.exit_counter'),
            // for car update
            'additional_hourly_rate' => __('car.additional_hourly_rate'),
            'additional_price_per_kilometer' => __('car.additional_price_per_kilometer'),
            'extra_hours' => __('car.extra_hours'),
            //
            'payment_type' => __('car.payment_type'),
        ];
    }


    protected function prepareForValidation()
    {
        if ($this->input('lease_to_own')) {
            $this->merge([
                'payment_mechanism' => $this->input('payment_mechanism'),
//                'first_payment' => $this->input('first_payment'),
                'number_of_installments' => $this->input('number_of_installments'),
                'instalment_amount' => $this->input('instalment_amount'),
            ]);
        }
    }


}
