@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('user.edit_user') }}" :search="''" :route="''" :import="''"/>
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <hr style="color: navy; size: 3px">

                            <form action="{{route('dashboard.users.update',$user->id)}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('user.data') }}</h4>
                                <br>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" id="identity_number" label="{{ __('user.identity_number') }}" type="number" name="identity_number" :value="$user->identity_number" placeholder="{{ __('user.enter_identity_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.identity_copy') }}" type="type" name="identity_copy" :value="$user->identity_copy" placeholder="{{ __('user.enter_identity_copy') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.identity_expired_date') }}" type="date" name="identity_expired_date" :value="$user->identity_expired_date" placeholder="{{ __('user.enter_identity_expired_date') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.identity_expired_date_writing') }}" type="type" name="identity_expired_date_writing" :value="$user->identity_expired_date_writing" placeholder="{{ __('user.identity_expired_date_writing') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.place_issue_ID') }}" type="type" name="place_issue_ID" :value="$user->place_issue_ID" placeholder="{{ __('user.enter_place_issue_ID') }}"/>
                                    <x-input attribute="col-sm-4" id="license_number" label="{{ __('user.license_number') }}" type="number" name="license_number" :value="$user->license_number" placeholder="{{ __('user.enter_license_number') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.license_expired_date') }}" type="date" name="license_expired_date" :value="$user->license_expired_date" placeholder="{{ __('user.enter_license_expired_date') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.license_expired_date_writing') }}" type="type" name="license_expired_date_writing" :value="$user->license_expired_date_writing" placeholder="{{ __('user.enter_license_expired_date_writing') }}"/>
                                    <x-select name="identity_id" :options="$identities" label="{{ __('user.category') }}" :selectedValue="$selectedIdentity" />
                                </div>

                                <div class="form-group row">
                                    <x-select name="identity_class_id" :options="$identity_classes" label="{{ __('user.choose_identity_class') }}" :selectedValue="$selectedIdentityClass" />
                                    <x-select name="identity_type_id" :options="$identity_types" label="{{ __('user.choose_identity_type') }}" :selectedValue="$selectedIdentityType" />
                                    <x-select name="discount_list_id" :options="$discount_lists" label="{{ __('user.choose_discount_list') }}" :selectedValue="$selectedDiscountList" />
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.name') }}" type="type" name="name" :value="$user->name" placeholder="{{ __('user.enter_name') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.phone_number') }}" type="type" name="phone_number" :value="$user->phone_number" placeholder="{{ __('user.enter_phone_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.employer') }}" type="type" name="employer" :value="$user->employer" placeholder="{{ __('user.enter_employer') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.nationality') }}" type="type" name="nationality" :value="$user->nationality" placeholder="{{ __('user.enter_nationality') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.city_of_residence') }}" type="type" name="city_of_residence" :value="$user->city_of_residence" placeholder="{{ __('user.enter_city_of_residence') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.birth_date') }}" type="date" name="birth_date" :value="$user->birth_date" placeholder="{{ __('user.enter_birth_date') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.home_phone') }}" type="type" name="home_phone" :value="$user->home_phone" placeholder="{{ __('user.enter_home_phone') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.work_phone') }}" type="type" name="work_phone" :value="$user->work_phone" placeholder="{{ __('user.enter_work_phone') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.email') }}" type="type" name="email" :value="$user->email" placeholder="{{ __('user.enter_email') }}"/>
                                </div>

                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <br>

                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('user.address_data') }}</h4>
                                <br>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.building_number') }}" type="type" name="building_number" :value="$user->building_number" placeholder="{{ __('user.enter_building_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.street_name') }}" type="type" name="street_name" :value="$user->street_name" placeholder="{{ __('user.enter_street_name') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.neighborhood') }}" type="type" name="neighborhood" :value="$user->neighborhood" placeholder="{{ __('user.enter_neighborhood') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.city') }}" type="type" name="city" :value="$user->city" placeholder="{{ __('user.enter_city') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.country') }}" type="type" name="country" :value="$user->country" placeholder="{{ __('user.enter_country') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.postal_code') }}" type="type" name="postal_code" :value="$user->postal_code" placeholder="{{ __('user.enter_postal_code') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('user.additional_address') }}" type="type" name="additional_address" :value="$user->additional_address" placeholder="{{ __('user.enter_additional_address') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('user.identity_photo') }}" type="file" name="identity_photo" value="" placeholder="{{ __('user.enter_identity_photo') }}"/>
                                </div>

                                <div class="form-group row">
                                    <label for="identity-photo" class="col-form-label col-sm-2">{{ __('user.current_image') }}</label>
                                    <div class="col-sm-10">
                                        @if($user->identity_photo)
                                            <img src="{{ asset($user->identity_photo) }}" alt="{{ __('user.identity_photo') }}" class="img-thumbnail" style="max-width: 200px; margin-right: 10px;">
                                            <button type="button" class="btn btn-danger delete-image" data-image-id="{{ $user->id }}">{{ __('user.delete') }}</button>
                                        @else
                                            <p>{{ __('user.no_image') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('user.client_documents') }}</h4>
                                <br>


                                <div class="form-group row">
                                    <x-multi-file-input :router="$route" report="accident_reports" :value="$user" :edit="getAction()" attribute="col-sm-6" label="{{ __('user.accident_reports') }}" type="file" name="accident_reports"/>
                                    <x-multi-file-input :router="$route" report="rent_contract" :value="$user" :edit="getAction()" attribute="col-sm-6" label="{{ __('user.rent_contract') }}" type="file" name="rent_contract"/>
                                </div>

                                <div class="form-group row">
                                    <x-multi-file-input :router="$route" report="traffic_estimates" :value="$user" :edit="getAction()" attribute="col-sm-6" label="{{ __('user.traffic_estimates') }}" type="file" name="traffic_estimates"/>
                                    <x-multi-file-input :router="$route" report="others" :value="$user" :edit="getAction()" attribute="col-sm-6" label="{{ __('user.others') }}" type="file" name="others"/>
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
                var userId = $(this).data('image-id');
                if(confirm("{{ __('user.confirm_delete_image') }}")) {
                    $.ajax({
                        url: "{{ route('dashboard.users.deleteImage') }}", // Adjust this route if necessary
                        method: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            user_id: userId
                        },
                        success: function(response){
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            alert('{{ __('user.error_delete_image') }}');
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
