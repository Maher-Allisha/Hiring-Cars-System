<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExchangeRequest extends FormRequest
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
            'date'=>'required',
            'type_of_document'=>'required',
            'employee_name'=>'required',
            'user_id'=>'required',
            'amount'=>'required',
            'payment_type'=>'required',
            'transfer_date'=>'required',
            'notes'=>'required',
            'pay_now_or_later'=>'required',
        ];
    }

    public function messages(): array
    {
        return [
            'date' => __('exchange.date_required'),
            'type_of_document' => __('exchange.type_of_document_required'),
            'employee_name' => __('exchange.employee_name_required'),
            'user_id' => __('exchange.user_id_required'),
            'amount' => __('exchange.amount_required'),
            'payment_type' => __('exchange.payment_type_required'),
            'transfer_date' => __('exchange.transfer_date_required'),
            'notes' => __('exchange.notes_required'),
            'pay_now_or_later' => __('exchange.pay_now_or_later_required'),
        ];
    }

}
