<div class="content">

    <div class="container-fluid">
        <x-nav title="{{ __('user.print_user_details') }}" :search="''" :route="''" :import="''"/>
        <x-alert />
        <!-- end page-title -->
        <div class="row">
            <div class="col-12">
                <div class="card m-b-30">
                    <div class="card-body">
                        <hr style="color: navy; size: 3px">

                        <div>
                            <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('user.data') }}</h4>
                            <br>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.identity_number') }} :" :placeholder="$user->identity_number"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.identity_copy') }}" :placeholder="$user->identity_copy"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.identity_expired_date') }}" :placeholder="$user->identity_expired_date"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.identity_expired_date_writing') }}" :placeholder="$user->identity_expired_date_writing"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.place_issue_ID') }}" :placeholder="$user->place_issue_ID"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.license_number') }}" :placeholder="$user->license_number"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.license_expired_date') }}" :placeholder="$user->license_expired_date"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.license_expired_date_writing') }}" :placeholder="$user->license_expired_date_writing"/>
                            </div>

                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.category') }} :" type="" name="" value="" :placeholder="$user->identity->name"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.category_identity') }} :" type="" name="" value="" :placeholder="$user->identityClass->name"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.category_type') }} :" type="" name="" value="" :placeholder="$user->identityType->name"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.discount_list') }} :" type="" name="" value="" :placeholder="$user->discountList->name"/>
                            </div>

                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.name') }}" :placeholder="$user->name"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.phone_number') }}" :placeholder="$user->phone_number"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.employer') }} :" :placeholder="$user->employer"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.nationality') }} :" :placeholder="$user->nationality"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.city_of_residence') }}" :placeholder="$user->city_of_residence"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.birth_date') }}" :placeholder="$user->birth_date"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.home_phone') }}" :placeholder="$user->home_phone"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.work_phone') }}" :placeholder="$user->work_phone"/>
                            </div>

                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.email') }}" :placeholder="$user->email"/>
                            </div>

                            <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('user.address_details') }}</h4>
                            <br>

                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.building_number') }}" :placeholder="$user->building_number"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.street_name') }}" :placeholder="$user->street_name"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.neighborhood') }} :" :placeholder="$user->neighborhood"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.city') }} :" :placeholder="$user->city"/>

                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.country') }} :" :placeholder="$user->country"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.postal_code') }} :" :placeholder="$user->postal_code"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('user.additional_address') }} :" :placeholder="$user->additional_address"/>
                                <x-show-image label="{{ __('user.identity_photo') }} :" :path="$user->identity_photo" />
                            </div>

                        </div>

                    </div>
                </div>
            </div> <!-- end col -->
        </div>
    </div>
    <!-- container-fluid -->

</div>
