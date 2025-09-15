<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BillingManagementRequest extends FormRequest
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
            'supplier_id' => 'required|exists:suppliers,id', // Ensures supplier exists
            'invoice_number' => 'required|integer|min:1', // Invoice number is an integer
            'invoice_date' => 'required|date', // Date validation for invoice_date
            'amount_before_tax' => 'required|integer|min:1', // Amount should be a positive integer
            'tax_percentage' => 'required|integer|min:0|max:100', // Percentage must be between 0-100
            'total_after_tax' => 'required|integer|min:1', // Calculated field, should still validate
            'supplier_tax_number' => 'required|string', // Tax number should be a valid string
            'purchase_quantity' => 'required|string', // Could represent quantity in various formats

            // Ensure maintenance purchases are selected and valid
            'maintenancePurchases' => 'required|array|min:1', // Must be an array with at least 1 item
            'maintenancePurchases.*' => 'exists:maintenance_purchases,id', // Ensures each item exists
        ];
    }

    /**
     * Custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'supplier_id.required' => __('bill.supplier_id_required'),
            'supplier_id.exists' => __('bill.supplier_id_exists'),

            'invoice_number.required' => __('bill.invoice_number_required'),
            'invoice_number.integer' => __('bill.invoice_number_integer'),
            'invoice_number.min' => __('bill.invoice_number_min'),

            'invoice_date.required' => __('bill.invoice_date_required'),
            'invoice_date.date' => __('bill.invoice_date_date'),

            'amount_before_tax.required' => __('bill.amount_before_tax_required'),
            'amount_before_tax.integer' => __('bill.amount_before_tax_integer'),
            'amount_before_tax.min' => __('bill.amount_before_tax_min'),

            'tax_percentage.required' => __('bill.tax_percentage_required'),
            'tax_percentage.integer' => __('bill.tax_percentage_integer'),
            'tax_percentage.min' => __('bill.tax_percentage_min'),
            'tax_percentage.max' => __('bill.tax_percentage_max'),

            'total_after_tax.required' => __('bill.total_after_tax_required'),
            'total_after_tax.integer' => __('bill.total_after_tax_integer'),
            'total_after_tax.min' => __('bill.total_after_tax_min'),

            'supplier_tax_number.required' => __('bill.supplier_tax_number_required'),
            'supplier_tax_number.string' => __('bill.supplier_tax_number_string'),

            'purchase_quantity.required' => __('bill.purchase_quantity_required'),
            'purchase_quantity.string' => __('bill.purchase_quantity_string'),

            'maintenancePurchases.required' => __('bill.maintenancePurchases_required'),
            'maintenancePurchases.array' => __('bill.maintenancePurchases_array'),
            'maintenancePurchases.min' => __('bill.maintenancePurchases_min'),
            'maintenancePurchases.*.exists' => __('bill.maintenancePurchases_exists'),
        ];
    }

}
