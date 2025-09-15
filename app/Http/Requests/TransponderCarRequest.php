<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransponderCarRequest extends FormRequest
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
            'note' => 'required|string|max:255',
            'car_status' => 'nullable',
            'car_id' => 'required|integer|exists:cars,id',
            'branch_id' => 'required|integer|exists:branches,id',
            'driver_id' => 'required|integer|exists:drivers,id',


            'fuel_type' => 'required|string|max:255',
            'meter_reading' => 'required|string|min:0',
            'oil_type' => 'required|string|max:255',
            'reflective_triangle_availability' => 'required|string',
            'fire_extinguisher_availability' => 'required|string',
            'interior_screen_status' => 'required|string|max:255',
            'interior_upholstery_status' => 'required|string|max:255',
            'tire_status' => 'required|string|max:255',
            'first_aid_kit_status' => 'required|string',
            'amount_of_fuel_available' => 'required|string|min:0',
            'recall_date' => 'required|date',
            'oil_change_date' => 'required|date',
            'air_status' => 'required|string|max:255',
            'radio_recorder_status' => 'required|string|max:255',
            'speedometer_status' => 'required|string|max:255',
            'cover_equipment' => 'required|string|max:255',
            'spare_wheel_status' => 'required|string|max:255',
            'key_status' => 'required|string|max:255',
            'technical_status_id' => 'required',
            'note_one' => 'required|max:255',
            'note_two' => 'required|max:255',
        ];
    }

    /**
     * Get the custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'note.required' => __('transponder.note_required'),
            'note.max' => __('transponder.note_max'),

            'car_id.required' => __('transponder.car_id_required'),
            'car_id.integer' => __('transponder.car_id_integer'),
            'car_id.exists' => __('transponder.car_id_exists'),

            'branch_id.required' => __('transponder.branch_id_required'),
            'branch_id.integer' => __('transponder.branch_id_integer'),
            'branch_id.exists' => __('transponder.branch_id_exists'),

            'driver_id.required' => __('transponder.driver_id_required'),
            'driver_id.integer' => __('transponder.driver_id_integer'),
            'driver_id.exists' => __('transponder.driver_id_exists'),

            'fuel_type.required' => __('transponder.fuel_type_required'),
            'fuel_type.string' => __('transponder.fuel_type_string'),
            'fuel_type.max' => __('transponder.fuel_type_max'),

            'meter_reading.required' => __('transponder.meter_reading_required'),
            'meter_reading.string' => __('transponder.meter_reading_string'),
            'meter_reading.min' => __('transponder.meter_reading_min'),

            'oil_type.required' => __('transponder.oil_type_required'),
            'oil_type.max' => __('transponder.oil_type_max'),

            'reflective_triangle_availability.required' => __('transponder.reflective_triangle_availability_required'),
            'reflective_triangle_availability.string' => __('transponder.reflective_triangle_availability_string'),

            'fire_extinguisher_availability.required' => __('transponder.fire_extinguisher_availability_required'),
            'fire_extinguisher_availability.string' => __('transponder.fire_extinguisher_availability_string'),

            'interior_screen_status.required' => __('transponder.interior_screen_status_required'),
            'interior_screen_status.max' => __('transponder.interior_screen_status_max'),

            'interior_upholstery_status.required' => __('transponder.interior_upholstery_status_required'),

            'tire_status.required' => __('transponder.tire_status_required'),

            'first_aid_kit_status.required' => __('transponder.first_aid_kit_status_required'),
            'first_aid_kit_status.string' => __('transponder.first_aid_kit_status_string'),

            'amount_of_fuel_available.required' => __('transponder.amount_of_fuel_available_required'),
            'amount_of_fuel_available.string' => __('transponder.amount_of_fuel_available_string'),

            'recall_date.date' => __('transponder.recall_date_date'),
            'oil_change_date.date' => __('transponder.oil_change_date_date'),

            'air_status.max' => __('transponder.air_status_max'),
            'radio_recorder_status.max' => __('transponder.radio_recorder_status_max'),
            'speedometer_status.max' => __('transponder.speedometer_status_max'),
            'cover_equipment.max' => __('transponder.cover_equipment_max'),
            'spare_wheel_status.max' => __('transponder.spare_wheel_status_max'),
            'key_status.max' => __('transponder.key_status_max'),
            'technical_status_id.required' => __('transponder.technical_status_id'),

            'note_one.max' => __('transponder.note_one_max'),
            'note_one.required' => __('transponder.note_one_required'),

            'note_two.max' => __('transponder.note_two_max'),
            'note_two.required' => __('transponder.note_two_required'),
        ];
    }

}
