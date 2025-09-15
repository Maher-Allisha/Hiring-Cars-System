@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('driver.add_driver') }}" :search="''" :route="''" :import="''"/>
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <hr style="color: navy; size: 3px">

                            <form action="{{ route('dashboard.drivers.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('driver.data') }}</h4>
                                <br>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" id="identity_number" label="{{ __('driver.identity_number') }}" type="text" name="identity_number" value="" placeholder="{{ __('driver.enter_identity_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('driver.identity_copy') }}" type="file" name="identity_copy" value="" placeholder="{{ __('driver.enter_identity_copy') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('driver.identity_expired_date') }}" type="date" name="identity_expired_date" value="" placeholder="{{ __('driver.enter_identity_expired_date') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('driver.place_issueID') }}" type="text" name="place_issueID" value="" placeholder="{{ __('driver.enter_place_issue') }}"/>
                                    <x-input attribute="col-sm-4" id="license_number" label="{{ __('driver.license_number') }}" type="text" name="license_number" value="" placeholder="{{ __('driver.enter_license_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('driver.license_expired_date') }}" type="date" name="license_expired_date" value="" placeholder="{{ __('driver.enter_license_expired_date') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-select name="identity_id" :options="$identities" label="{{ __('driver.select_category') }}" />
                                    <x-select name="identity_class_id" :options="$identity_classes" label="{{ __('driver.select_identity_class') }}" />
                                    <x-select name="identity_type_id" :options="$identity_types" label="{{ __('driver.select_identity_type') }}" />
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('driver.name') }}" type="text" name="name" value="" placeholder="{{ __('driver.enter_name') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('driver.phone_number') }}" type="text" name="phone_number" value="" placeholder="{{ __('driver.enter_phone_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('driver.employer') }}" type="text" name="employer" value="" placeholder="{{ __('driver.enter_employer') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('driver.nationality') }}" type="text" name="nationality" value="" placeholder="{{ __('driver.enter_nationality') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('driver.city_of_residence') }}" type="text" name="city_of_residence" value="" placeholder="{{ __('driver.enter_city_of_residence') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('driver.birth_date') }}" type="date" name="birth_date" value="" placeholder="{{ __('driver.enter_birth_date') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('driver.home_phone') }}" type="text" name="home_phone" value="" placeholder="{{ __('driver.enter_home_phone') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('driver.work_phone') }}" type="text" name="work_phone" value="" placeholder="{{ __('driver.enter_work_phone') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('driver.email') }}" type="email" name="email" value="" placeholder="{{ __('driver.enter_email') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-6" label="{{ __('driver.identity_photo') }}" type="file" name="identity_photo" value="" placeholder="{{ __('driver.enter_identity_photo') }}"/>
                                </div>

                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('driver.address_data') }}</h4>
                                <br>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('driver.building_number') }}" type="text" name="building_number" value="" placeholder="{{ __('driver.enter_building_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('driver.street_name') }}" type="text" name="street_name" value="" placeholder="{{ __('driver.enter_street_name') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('driver.neighborhood') }}" type="text" name="neighborhood" value="" placeholder="{{ __('driver.enter_neighborhood') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('driver.city') }}" type="text" name="city" value="" placeholder="{{ __('driver.enter_city') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('driver.country') }}" type="text" name="country" value="" placeholder="{{ __('driver.enter_country') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('driver.postal_code') }}" type="text" name="postal_code" value="" placeholder="{{ __('driver.enter_postal_code') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-6" label="{{ __('driver.additional_address') }}" type="text" name="additional_address" value="" placeholder="{{ __('driver.enter_additional_address') }}"/>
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
