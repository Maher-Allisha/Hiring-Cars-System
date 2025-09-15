<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DriverRequest extends FormRequest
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

            'identity_number'=>'required',
            'identity_copy'=>'required',
            'identity_expired_date'=>'required',
            'place_issueID'=>'required',
            'license_number'=>'required',

            'license_expired_date'=>'required',
            'employer'=>'required',
            'home_phone' => 'required|string|max:20|unique:drivers,home_phone',
            'work_phone' => 'required|string|max:20|unique:drivers,work_phone',
            'nationality'=>'required',
            'city_of_residence'=>'required',

            'birth_date'=>'required',
            'identity_photo'=>'required',
            'building_number'=>'required',

            'street_name'=>'required',
            'neighborhood'=>'required',
            'city'=>'required',
            'country'=>'required',

            'postal_code'=>'required',
            'additional_address'=>'required',
            'name'=>'required',
            'email' => 'required|email|max:255|unique:drivers,email',
            'phone_number' => 'required|string|max:20|unique:drivers,phone_number',

            'identity_id'=>'required',
            'identity_class_id'=>'required',
            'identity_type_id'=>'required',

        ];
    }

    public function messages(): array
    {
        return [
            'identity_id' => __('driver.identity_id_required'),
            'identity_class_id' => __('driver.identity_class_id_required'),
            'identity_type_id' => __('driver.identity_type_id_required'),
            'identity_number' => __('driver.identity_number_required'),
            'identity_copy' => __('driver.identity_copy_required'),
            'identity_expired_date' => __('driver.identity_expired_date_required'),
            'place_issueID' => __('driver.place_issueID_required'),
            'license_number' => __('driver.license_number_required'),
            'license_expired_date' => __('driver.license_expired_date_required'),
            'name' => __('driver.name_required'),
            'employer' => __('driver.employer_required'),
            'nationality' => __('driver.nationality_required'),
            'city_of_residence' => __('driver.city_of_residence_required'),
            'birth_date' => __('driver.birth_date_required'),
            'building_number' => __('driver.building_number_required'),
            'street_name' => __('driver.street_name_required'),
            'neighborhood' => __('driver.neighborhood_required'),
            'city' => __('driver.city_required'),
            'country' => __('driver.country_required'),
            'postal_code' => __('driver.postal_code_required'),
            'additional_address' => __('driver.additional_address_required'),
            'phone_number.required' => __('driver.phone_number_required'),
            'phone_number.unique' => __('driver.phone_number_unique'),
            'home_phone.required' => __('driver.home_phone_required'),
            'home_phone.unique' => __('driver.home_phone_unique'),
            'work_phone.required' => __('driver.work_phone_required'),
            'work_phone.unique' => __('driver.work_phone_unique'),
            'email.required' => __('driver.email_required'),
            'email.unique' => __('driver.email_unique'),
        ];
    }

}
