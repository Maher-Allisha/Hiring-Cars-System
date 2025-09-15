<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveContract extends FormRequest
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
            'employee_name' => 'required',
            'communication_type' => 'required',
            'communication_date' => 'required',
            'payment_date' => 'required',
            'customer_response' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'employee_name' => 'هذا الحقل مطلوب رجاء',
            'communication_type' => 'هذا الحقل مطلوب رجاء',
            'communication_date' => 'هذا الحقل مطلوب رجاء',
            'payment_date' => 'هذا الحقل مطلوب رجاء',
            'customer_response' => 'هذا الحقل مطلوب رجاء',
        ];
    }
}
