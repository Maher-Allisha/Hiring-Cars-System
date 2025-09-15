@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('user.add_user') }}" :search="''" :route="''" :import="''"/>
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <hr style="color: navy; size: 3px">

                            <form action="{{route('dashboard.users.store')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('user.data') }}</h4>
                                <br>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" id="identity_number" label="{{ __('user.identity_number') }}" type="number" name="identity_number" value="" placeholder="{{ __('user.enter_identity_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.identity_copy') }}" type="type" name="identity_copy" value="" placeholder="{{ __('user.enter_identity_copy') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.identity_expired_date') }}" type="date" name="identity_expired_date" value="" placeholder="{{ __('user.enter_identity_expired_date') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.identity_expired_date_writing') }}" type="type" name="identity_expired_date_writing" value="" placeholder="{{ __('user.identity_expired_date_writing') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.place_issue_ID') }}" type="type" name="place_issue_ID" value="" placeholder="{{ __('user.enter_place_issue_ID') }}"/>
                                    <x-input attribute="col-sm-4" id="license_number" label="{{ __('user.license_number') }}" type="number" name="license_number" value="" placeholder="{{ __('user.enter_license_number') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.license_expired_date') }}" type="date" name="license_expired_date" value="" placeholder="{{ __('user.enter_license_expired_date') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.license_expired_date_writing') }}" type="type" name="license_expired_date_writing" value="" placeholder="{{ __('user.enter_license_expired_date_writing') }}"/>
                                    <x-select name="identity_id" :options="$identities" label="{{ __('user.category') }}" />
                                </div>

                                <div class="form-group row">
                                    <x-select name="identity_class_id" :options="$identity_classes" label="{{ __('user.choose_identity_class') }}" />
                                    <x-select name="identity_type_id" :options="$identity_types" label="{{ __('user.choose_identity_type') }}" />
                                    <x-select name="discount_list_id" :options="$discount_lists" label="{{ __('user.choose_discount_list') }}" />
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.name') }}" type="type" name="name" value="" placeholder="{{ __('user.enter_name') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.phone_number') }}" type="type" name="phone_number" value="" placeholder="{{ __('user.enter_phone_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.employer') }}" type="type" name="employer" value="" placeholder="{{ __('user.enter_employer') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.nationality') }}" type="type" name="nationality" value="" placeholder="{{ __('user.enter_nationality') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.city_of_residence') }}" type="type" name="city_of_residence" value="" placeholder="{{ __('user.enter_city_of_residence') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.birth_date') }}" type="date" name="birth_date" value="" placeholder="{{ __('user.enter_birth_date') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.home_phone') }}" type="type" name="home_phone" value="" placeholder="{{ __('user.enter_home_phone') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.work_phone') }}" type="type" name="work_phone" value="" placeholder="{{ __('user.enter_work_phone') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.email') }}" type="type" name="email" value="" placeholder="{{ __('user.enter_email') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.identity_photo') }}" type="file" name="identity_photo" value="" placeholder="{{ __('user.enter_identity_photo') }}"/>
                                </div>

                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('user.address_data') }}</h4>
                                <br>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.building_number') }}" type="type" name="building_number" value="" placeholder="{{ __('user.enter_building_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.street_name') }}" type="type" name="street_name" value="" placeholder="{{ __('user.enter_street_name') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.neighborhood') }}" type="type" name="neighborhood" value="" placeholder="{{ __('user.enter_neighborhood') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.city') }}" type="type" name="city" value="" placeholder="{{ __('user.enter_city') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.country') }}" type="type" name="country" value="" placeholder="{{ __('user.enter_country') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.postal_code') }}" type="type" name="postal_code" value="" placeholder="{{ __('user.enter_postal_code') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.additional_address') }}" type="type" name="additional_address" value="" placeholder="{{ __('user.enter_additional_address') }}"/>
                                </div>

                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('user.client_documents') }}</h4>
                                <br>

                                <div class="form-group row">
                                    <x-multi-file-input :router="''" :value="''" :edit="getAction()" attribute="col-sm-6" label="{{ __('user.accident_reports') }}" type="file" name="accident_reports"/>
                                    <x-multi-file-input :router="''" :value="''" :edit="getAction()" attribute="col-sm-6" label="{{ __('user.rent_contract') }}" type="file" name="rent_contract"/>
                                </div>
                                <div class="form-group row">
                                    <x-multi-file-input :router="''" :value="''" :edit="getAction()" attribute="col-sm-6" label="{{ __('user.traffic_estimates') }}" type="file" name="traffic_estimates"/>
                                    <x-multi-file-input :router="''" :value="''" :edit="getAction()" attribute="col-sm-6" label="{{ __('user.others') }}" type="file" name="others"/>
                                </div>

                                <x-button :attribute="getAction()" :item="$item" />
                            </form>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>
        <!-- container-fluid -->

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Function to validate an input field according to our rules

            const messages = {
                onlyDigits: "{{ __('user.only_digits') }}",
                moreThanTen: "{{ __('user.more_than_ten') }}",
                lessThanTen: "{{ __('user.less_than_ten') }}"
            };
            function validateNumberField(event) {
                const input = event.target;
                const value = input.value.trim();
                let errorMessage = '';

                // Rule 2: Check that the input contains only digits (no symbols or letters)
                if (!/^\d+$/.test(value)) {
                    errorMessage = messages.onlyDigits;
                }
                // Rule 3 & 4: The number must be exactly 10 digits long.
                else if (value.length > 10) {
                    errorMessage = messages.moreThanTen;
                }
                else if (value.length < 10) {
                    errorMessage = messages.lessThanTen;
                }

                // Find an existing error message container or create one
                let errorElement = input.parentNode.querySelector('.validation-error');
                if (errorMessage !== '') {
                    if (!errorElement) {
                        errorElement = document.createElement('span');
                        errorElement.classList.add('validation-error');
                        errorElement.style.color = 'red';
                        // Insert the error message after the input field
                        input.parentNode.appendChild(errorElement);
                    }
                    errorElement.textContent = errorMessage;
                    // Set focus back to the input field to ensure user corrects the error.
                    input.focus();
                } else {
                    // If there is no error, remove any existing error message.
                    if (errorElement) {
                        errorElement.remove();
                    }
                }
            }

            // Attach the blur event listener to both the identity_number and license_number fields.
            const identityField = document.getElementById('identity_number');
            const licenseField = document.getElementById('license_number');

            if (identityField) {
                identityField.addEventListener('blur', validateNumberField);
            }
            if (licenseField) {
                licenseField.addEventListener('blur', validateNumberField);
            }
        });
    </script>

@endsection
