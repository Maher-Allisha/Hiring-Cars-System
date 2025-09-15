<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            'identity_id'=>'required',
            'identity_class_id'=>'required',
            'identity_type_id'=>'required',
            'discount_list_id'=>'required',
            'identity_number'=>'required',
            'identity_copy'=>'required',
            'identity_expired_date'=>'required',
            'place_issue_ID'=>'required',
            'license_number'=>'required',
            'license_expired_date'=>'required',
            'name'=>'required',
            'employer'=>'required',
            'nationality'=>'required',
            'city_of_residence'=>'required',
            'birth_date'=>'required',
            'building_number'=>'required',
            'street_name'=>'required',
            'neighborhood'=>'required',
            'city'=>'required',
            'country'=>'required',
            'postal_code'=>'required',
            'additional_address'=>'required',
            'phone_number'=>'required',
            'home_phone'=>'required',
            'work_phone'=>'required',
            'email'=>'required',
            'accident_reports.*'=>'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:20048',
            'rent_contract.*'=>'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:20048',
            'traffic_estimates.*'=>'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:20048',
            'others.*'=>'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:20048',

        ];
    }

    public function messages(): array
    {
        return [
            'identity_id' => __('user.identity_id_required'),
            'identity_class_id' => __('user.identity_class_id_required'),
            'identity_type_id' => __('user.identity_type_id_required'),
            'discount_list_id' => __('user.discount_list_id_required'),
            'identity_number' => __('user.identity_number_required'),
            'identity_copy' => __('user.identity_copy_required'),
            'identity_expired_date' => __('user.identity_expired_date_required'),
            'place_issue_ID' => __('user.place_issue_ID_required'),
            'license_number' => __('user.license_number_required'),
            'license_expired_date' => __('user.license_expired_date_required'),
            'name' => __('user.name_required'),
            'employer' => __('user.employer_required'),
            'nationality' => __('user.nationality_required'),
            'city_of_residence' => __('user.city_of_residence_required'),
            'birth_date' => __('user.birth_date_required'),
            'building_number' => __('user.building_number_required'),
            'street_name' => __('user.street_name_required'),
            'neighborhood' => __('user.neighborhood_required'),
            'city' => __('user.city_required'),
            'country' => __('user.country_required'),
            'postal_code' => __('user.postal_code_required'),
            'additional_address' => __('user.additional_address_required'),
            'phone_number' => __('user.phone_number_required'),
            'home_phone' => __('user.home_phone_required'),
            'work_phone' => __('user.work_phone_required'),
            'email' => __('user.email_required'),
            'password.min' => __('user.password_min'),
            'password.max' => __('user.password_max'),
        ];
    }

}
