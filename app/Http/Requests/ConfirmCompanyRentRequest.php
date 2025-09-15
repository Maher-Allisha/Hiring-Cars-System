<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmCompanyRentRequest extends FormRequest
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
            'exit_time'=>'required',
            'advanced_amount'=>'required',
            'payment_type'=>'required',
            'optional_payment_way'=>'required',
            'notes'=>'sometimes',
        ];
    }

    public function messages(): array
    {
        return [
            'exit_time' => __('car.exit_time'),
            'advanced_amount' => __('car.advanced_amount'),
            'payment_type' => __('car.payment_type'),
            'optional_payment_way' => __('car.optional_payment_way'),
            'notes' => __('car.notes'),
        ];
    }

}
