<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleRentNumberRequest extends FormRequest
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
                'car_id' => 'required|exists:cars,id',
                'start_date' => 'required|date',
                'expired_date' => 'required|date|after_or_equal:start_date',
        ];
    }

    public function messages(): array
    {
        return [
            'car_id.required' => 'The car field is required.',
            'car_id.exists' => 'The selected car is invalid.',
            'start_date.required' => 'The start date is required.',
            'start_date.date' => 'The start date must be a valid date.',
            'expired_date.required' => 'The expired date is required.',
            'expired_date.date' => 'The expired date must be a valid date.',
            'expired_date.after_or_equal' => 'The expired date must be on or after the start date.',
        ];
    }
}
