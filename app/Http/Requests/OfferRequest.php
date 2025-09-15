<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OfferRequest extends FormRequest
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
            'ManufacturerCompanies' => 'required|array|min:1',
            'CarModels' => 'required|array|min:1',
            'branch_id'=>'required',

            'name'=>'required',
            'discount'=>'required',
            'start_offer_date'=>'required',
            'expire_offer_date'=>'required',
        ];
    }

    public function messages(): array
    {
        return [
            'ManufacturerCompanies.required' => __('offer.ManufacturerCompanies.required'),
            'ManufacturerCompanies.array' => __('offer.ManufacturerCompanies.array'),
            'ManufacturerCompanies.min' => __('offer.ManufacturerCompanies.min'),

            'CarModels.required' => __('offer.CarModels.required'),
            'CarModels.array' => __('offer.CarModels.array'),
            'CarModels.min' => __('offer.CarModels.min'),

            'branch_id.required' => __('offer.branch_id.required'),
            'name.required' => __('offer.name.required'),
            'discount.required' => __('offer.discount.required'),
            'start_offer_date.required' => __('offer.start_offer_date.required'),
            'expire_offer_date.required' => __('offer.expire_offer_date.required'),
        ];
    }

}
