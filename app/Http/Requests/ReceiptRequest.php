<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReceiptRequest extends FormRequest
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
            'employee_name'=>'required',
            'communication_type'=>'required',
            'communication_date'=>'required',
            'payment_date'=>'required',
            'customer_response'=>'required',
            'paid'=>'required',
            'payment_amount'=>'required',
            'payment_type'=>'required',
//            'date'=>'required',
//            'type_of_document'=>'required',
//            'employee_name'=>'required',
//            'user_id'=>'required',
//            'amount'=>'required',
//            'payment_type'=>'required',
//            'transfer_date'=>'required',
//            'notes'=>'required',
//            'pay_now_or_later'=>'required',
        ];
    }

    public function messages(): array
    {
        return [
            'employee_name' => __('receipt.employee_name'),
            'communication_type' => __('receipt.communication_type'),
            'communication_date' => __('receipt.communication_date'),
            'payment_date' => __('receipt.payment_date'),
            'customer_response' => __('receipt.customer_response'),
            'paid' => __('receipt.paid'),
            'payment_amount' => __('receipt.payment_amount'),
            'payment_type' => __('receipt.payment_type'),
//            'date' => __('receipt.date_required'),
//            'type_of_document' => __('receipt.type_of_document_required'),
//            'employee_name' => __('receipt.employee_name_required'),
//            'user_id' => __('receipt.user_id_required'),
//            'amount' => __('receipt.amount_required'),
//            'payment_type' => __('receipt.payment_type_required'),
//            'transfer_date' => __('receipt.transfer_date_required'),
//            'notes' => __('receipt.notes_required'),
//            'pay_now_or_later' => __('receipt.pay_now_or_later_required'),
        ];
    }

}
