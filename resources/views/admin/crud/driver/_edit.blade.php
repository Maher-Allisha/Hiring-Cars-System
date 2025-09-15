@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav :title="__('driver.edit_driver')" :search="''" :route="''" :import="''"/>
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <hr style="color: navy; size: 3px">

                            <form action="{{route('dashboard.drivers.update', $driver->id)}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('driver.data') }}</h4>
                                <br>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" id="identity_number" :label="__('driver.identity_number')" type="text" name="identity_number" :value="$driver->identity_number" :placeholder="__('driver.enter_identity_number')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.identity_copy')" type="file" name="identity_copy" :value="$driver->identity_copy" :placeholder="__('driver.enter_identity_copy')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.identity_expired_date')" type="date" name="identity_expired_date" :value="$driver->identity_expired_date" :placeholder="__('driver.enter_identity_expired_date')"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" :label="__('driver.place_issueID')" type="text" name="place_issueID" :value="$driver->place_issueID" :placeholder="__('driver.enter_place_issueID')"/>
                                    <x-input attribute="col-sm-4" id="license_number" :label="__('driver.license_number')" type="text" name="license_number" :value="$driver->license_number" :placeholder="__('driver.enter_license_number')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.license_expired_date')" type="date" name="license_expired_date" :value="$driver->license_expired_date" :placeholder="__('driver.enter_license_expired_date')"/>
                                </div>

                                <div class="form-group row">
                                    <x-select name="identity_id" :options="$identities" :label="__('driver.select_category')" />
                                    <x-select name="identity_class_id" :options="$identity_classes" :label="__('driver.select_identity_class')" />
                                    <x-select name="identity_type_id" :options="$identity_types" :label="__('driver.select_identity_type')" />
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" :label="__('driver.name')" type="text" name="name" :value="$driver->name" :placeholder="__('driver.enter_name')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.phone_number')" type="text" name="phone_number" :value="$driver->phone_number" :placeholder="__('driver.enter_phone_number')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.employer')" type="text" name="employer" :value="$driver->employer" :placeholder="__('driver.enter_employer')"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" :label="__('driver.nationality')" type="text" name="nationality" :value="$driver->nationality" :placeholder="__('driver.enter_nationality')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.city_of_residence')" type="text" name="city_of_residence" :value="$driver->city_of_residence" :placeholder="__('driver.enter_city_of_residence')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.birth_date')" type="date" name="birth_date" :value="$driver->birth_date" :placeholder="__('driver.enter_birth_date')"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" :label="__('driver.home_phone')" type="text" name="home_phone" :value="$driver->home_phone" :placeholder="__('driver.enter_home_phone')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.work_phone')" type="text" name="work_phone" :value="$driver->work_phone" :placeholder="__('driver.enter_work_phone')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.email')" type="email" name="email" :value="$driver->email" :placeholder="__('driver.enter_email')"/>
                                </div>

                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('driver.address_data') }}</h4>
                                <br>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" :label="__('driver.building_number')" type="text" name="building_number" :value="$driver->building_number" :placeholder="__('driver.enter_building_number')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.street_name')" type="text" name="street_name" :value="$driver->street_name" :placeholder="__('driver.enter_street_name')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.neighborhood')" type="text" name="neighborhood" :value="$driver->neighborhood" :placeholder="__('driver.enter_neighborhood')"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" :label="__('driver.city')" type="text" name="city" :value="$driver->city" :placeholder="__('driver.enter_city')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.country')" type="text" name="country" :value="$driver->country" :placeholder="__('driver.enter_country')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.postal_code')" type="text" name="postal_code" :value="$driver->postal_code" :placeholder="__('driver.enter_postal_code')"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" :label="__('driver.additional_address')" type="text" name="additional_address" :value="$driver->additional_address" :placeholder="__('driver.enter_additional_address')"/>
                                    <x-input attribute="col-sm-4" :label="__('driver.identity_photo')" type="file" name="identity_photo" value="" :placeholder="__('driver.enter_identity_photo')"/>
                                </div>

                                <div class="form-group row">
                                    <div class="form-group col-sm-6">
                                        <label for="identity-photo" class="col-form-label">{{ __('driver.identity_photo') }}</label>

                                            <h5>{{ __('driver.current_image') }}</h5>
                                            @if($driver->identity_photo)
                                                <img src="{{ asset($driver->identity_photo) }}" alt="{{ __('driver.identity_photo') }}" class="img-thumbnail" style="max-width: 150px; margin-right: 10px;">
                                                <button type="button" class="btn btn-danger delete-image" data-image-id="{{ $driver->id }}">{{ __('driver.delete') }}</button>
                                            @else
                                                <p>{{ __('driver.no_image') }}</p>
                                            @endif

                                    </div>

                                    <div class="form-group col-sm-6">
                                        <label for="identity-photo" class="col-form-label">{{ __('driver.identity_copy') }}</label>

                                        <h5>{{ __('driver.current_image') }}</h5>
                                        @if($driver->identity_copy)
                                            <img src="{{ asset($driver->identity_copy) }}" alt="{{ __('driver.identity_copy') }}" class="img-thumbnail" style="max-width: 150px; margin-right: 10px;">
                                            <button type="button" class="btn btn-danger delete-image-identity-copy" data-image-id="{{ $driver->id }}">{{ __('driver.delete') }}</button>
                                        @else
                                            <p>{{ __('driver.no_image') }}</p>
                                        @endif

                                    </div>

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
        $(document).ready(function(){
            $('.delete-image').on('click', function(event){
                var driverId = $(this).data('image-id');
                if(confirm("{{ __('driver.confirm_delete_image') }}")) {
                    $.ajax({
                        url: "{{ route('dashboard.drivers.deleteImage') }}", // Adjust this route if necessary
                        method: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            driver_id: driverId
                        },
                        success: function(response){
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            alert('{{ __('driver.error_deleting_image') }}');
                        }
                    });
                }
            });

            $('.delete-image-identity-copy').on('click', function(event){
                var driverId = $(this).data('image-id');
                if(confirm("{{ __('driver.confirm_delete_image') }}")) {
                    $.ajax({
                        url: "{{ route('dashboard.drivers.deleteImageIdentityCopy') }}", // Adjust this route if necessary
                        method: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            driver_id: driverId
                        },
                        success: function(response){
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            alert('{{ __('driver.error_deleting_image') }}');
                        }
                    });
                }
            });
        });
    </script>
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
