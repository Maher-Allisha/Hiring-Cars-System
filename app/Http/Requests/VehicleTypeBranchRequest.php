<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleTypeBranchRequest extends FormRequest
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
            'car_type_id' => ['required', 'exists:car_types,id'],
            'branch_id' => ['required', 'array'],
            'branch_id.*' => ['exists:branches,id'], // Ensure each value in the array exists in the branches table.
        ];
    }

    public function messages(): array
    {

        return [
            'car_type_id.required' => __('reports.vehicle_type_required'),
            'car_type_id.exists' => __('reports.vehicle_type_invalid'),
            'branch_id.required' => __('reports.branch_required'),
            'branch_id.array' => __('reports.branch_must_be_array'),
            'branch_id.*.exists' => __('reports.branch_invalid'),
        ];

    }
}
