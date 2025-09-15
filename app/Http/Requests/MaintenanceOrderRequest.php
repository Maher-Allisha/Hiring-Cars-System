<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaintenanceOrderRequest extends FormRequest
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
            'driver_id' => 'required|exists:drivers,id',
            'workshop_branch_id' => 'required|exists:workshop_branches,id',
            'workshop_type_id' => 'required|exists:workshop_types,id',
            'maintenanceItems' => 'required|array|min:1',
            'maintenanceItems.*' => 'exists:maintenance_items,id',
            'code' => 'required',
            'current_date' => 'required|date',
            'exit_counter' => 'required|numeric', // Ensure this is numeric if it's a number
            'category' => 'nullable|in:maintenance,service,accident',
            'replay_date' => 'required|date|after_or_equal:current_date',
            'notes' => 'nullable|string',
            'documents.*' => 'nullable|mimes:pdf,doc,docx,jpeg,png,jpg',
        ];
    }

    public function messages()
    {
        return [
            'car_id.required' => __('maintenance-order.car_id.required'),
            'car_id.exists' => __('maintenance-order.car_id.exists'),

            'driver_id.required' => __('maintenance-order.driver_id.required'),
            'driver_id.exists' => __('maintenance-order.driver_id.exists'),

            'workshop_branch_id.required' => __('maintenance-order.workshop_branch_id.required'),
            'workshop_branch_id.exists' => __('maintenance-order.workshop_branch_id.exists'),

            'workshop_type_id.required' => __('maintenance-order.workshop_type_id.required'),
            'workshop_type_id.exists' => __('maintenance-order.workshop_type_id.exists'),

            'maintenanceItems.required' => __('maintenance-order.maintenanceItems.required'),
            'maintenanceItems.array' => __('maintenance-order.maintenanceItems.array'),
            'maintenanceItems.*.exists' => __('maintenance-order.maintenanceItems.exists'),

            'code.required' => __('maintenance-order.code.required'),

            'current_date.required' => __('maintenance-order.current_date.required'),
            'current_date.date' => __('maintenance-order.current_date.date'),

            'exit_counter.required' => __('maintenance-order.exit_counter.required'),
            'exit_counter.numeric' => __('maintenance-order.exit_counter.numeric'),

            'category.in' => __('maintenance-order.category.in'),

            'replay_date.date' => __('maintenance-order.replay_date.date'),
            'replay_date.after_or_equal' => __('maintenance-order.replay_date.after_or_equal'),
            'replay_date.required' => __('maintenance-order.replay_date.after_or_equal'),

            'notes.string' => __('maintenance-order.notes.string'),

            'documents.*.mimes' => __('maintenance-order.documents.mimes'),
        ];
    }

}
