<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminRequest extends FormRequest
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
            'username'=>'required',
            'password'=>'required',
            'full_name'=>'required',
            'id_number'=>'required',
            'language'=>'required',
            'group'=>'required',
            'direct_manager'=>'required',
            'mobile_number'=>'required',
            'email'=>'required',
            'job_title'=>'required',
            'maximum_discount_contracts'=>'required',
            'branch_id'=>'required',
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => __('admin.username_required'),
            'password.required' => __('admin.password_required'),
            'password.min' => __('admin.password_min', ['min' => 8]),
            'password.max' => __('admin.password_max', ['max' => 10]),
            'full_name.required' => __('admin.full_name_required'),
            'id_number.required' => __('admin.id_number_required'),
            'language.required' => __('admin.language_required'),
            'group.required' => __('admin.group_required'),
            'direct_manager.required' => __('admin.direct_manager_required'),
            'mobile_number.required' => __('admin.mobile_number_required'),
            'email.required' => __('admin.email_required'),
            'email.email' => __('admin.email_valid'),
            'job_title.required' => __('admin.job_title_required'),
            'maximum_discount_contracts.required' => __('admin.maximum_discount_contracts_required'),
            'branch_id.required' => __('admin.branch_id_required'),
        ];
    }
}
