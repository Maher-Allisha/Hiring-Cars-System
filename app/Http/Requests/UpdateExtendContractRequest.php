<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExtendContractRequest extends FormRequest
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
    public function rules()
    {
        return [
            // Client & Driver selection
            'user_id'   => ['required', 'integer', 'exists:users,id'],
            'driver_id' => ['required', 'integer', 'exists:drivers,id'],

            // Accessories multi-select (optional)
            'accessories'      => ['nullable', 'array'],
            'accessories.*'    => ['integer', 'exists:accessories,id'],


            'payment_mechanism' => 'nullable',
//            'first_payment' => 'nullable',
            'number_of_installments' => 'nullable',
            'instalment_amount' => 'nullable',

//            // Lease to Own checkbox. When checked, its value will be "on"
//            'lease_to_own' => ['sometimes', 'accepted'],
//
//            // Conditional fields (required if lease_to_own is "on")
//            'payment_mechanism'      => ['required_if:lease_to_own,on', 'nullable', 'string', 'max:255'],
//            'number_of_installments' => ['required_if:lease_to_own,on', 'nullable', 'integer', 'min:1'],
//            'instalment_amount'      => ['required_if:lease_to_own,on', 'nullable', 'numeric', 'min:0'],

            // Rent dates and duration
            'start_rent_date'   => ['required', 'date'],
            'expired_rent_date' => ['required', 'date', 'after:start_rent_date'],
            'rent_day_number'   => ['required', 'integer', 'min:1'],

            // Car selection: must be a valid car id and not "addNew"
            'car_id' => [
                'required',
                Rule::notIn(['addNew']),
                'integer',
                Rule::exists('cars', 'id'),
            ],

            // Pricing fields
            'price_before_tax' => ['required', 'numeric', 'min:0'],
            'price_after_tax'  => ['required', 'numeric', 'min:0'],

            // Car additional details
            'additional_hourly_rate'        => ['required'],
            'additional_price_per_kilometer'=> ['required'],
            'extra_hours'                   => ['required'],

            // Daily limit: if "open_daily_limit_for_km" is not "open", then daily_limit_for_km is required
            'open_daily_limit_for_km' => ['nullable', 'string', Rule::in(['open'])],
            'daily_limit_for_km'      => ['required_unless:open_daily_limit_for_km,open'],

            // Exit and payment details
            'exit_time'           => ['required', 'date'],
            'advanced_amount'     => ['required', 'numeric', 'min:0'],
            'payment_type'        => ['required', 'string', 'max:255'],
            'optional_payment_way'=> ['required', 'string', Rule::in(['cash', 'debit_card', 'credit_card', 'bank_transfer'])],

            // Notes (optional)
            'notes' => ['nullable', 'string'],
        ];
    }
}
