<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaintenancePurchaseRequest extends FormRequest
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
            'supplier_id'=>'required',
            'tax_number'=>'required',
            'supplier_phone'=>'required',
            'supplier_address'=>'required',
            'type_of_Purchase'=>'required',
        ];
    }
    public function messages(): array
    {
        return [
            'supplier_id.required' => __('maintenance-purchase.supplier_id_required'),
            'tax_number.required' => __('maintenance-purchase.tax_number_required'),
            'supplier_phone.required' => __('maintenance-purchase.supplier_phone_required'),
            'supplier_address.required' => __('maintenance-purchase.supplier_address_required'),
            'type_of_Purchase.required' => __('maintenance-purchase.type_of_Purchase_required'),
        ];
    }

}
