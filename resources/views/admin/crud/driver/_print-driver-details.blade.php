<div class="content">
    <div class="container-fluid">
        <x-nav title="{{ __('driver.print_driver_info') }}" :search="''" :route="''" :import="''"/>
        <x-alert />
        <!-- end page-title -->
        <div class="row">
            <div class="col-12">
                <div class="card m-b-30">
                    <div class="card-body">
                        <hr style="color: navy; size: 3px">

                        <div id="userDetails">
                            <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('driver.data') }}</h4>
                            <br>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.identity_number') }} :" :placeholder="$driver->identity_number"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.identity_copy') }}" :placeholder="$driver->identity_copy"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.identity_expired_date') }}" :placeholder="$driver->identity_expired_date"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.place_issueID') }}" :placeholder="$driver->place_issueID"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.license_number') }}" :placeholder="$driver->license_number"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.license_expired_date') }}" :placeholder="$driver->license_expired_date"/>
                            </div>

                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.identity_class') }} :" :placeholder="$driver->identity->name"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.identity_category') }} :" :placeholder="$driver->identityClass->name"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.identity_type') }} :" :placeholder="$driver->identityType->name"/>
                            </div>

                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.name') }}" :placeholder="$driver->name"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.phone_number') }}" :placeholder="$driver->phone_number"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.employer') }} :" :placeholder="$driver->employer"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.nationality') }} :" :placeholder="$driver->nationality"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.city_of_residence') }}" :placeholder="$driver->city_of_residence"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.birth_date') }}" :placeholder="$driver->birth_date"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.home_phone') }}" :placeholder="$driver->home_phone"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.work_phone') }}" :placeholder="$driver->work_phone"/>
                            </div>

                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.email') }}" :placeholder="$driver->email"/>
                            </div>

                            <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('driver.address_info') }}</h4>
                            <br>

                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.building_number') }}" :placeholder="$driver->building_number"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.street_name') }}" :placeholder="$driver->street_name"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.neighborhood') }} :" :placeholder="$driver->neighborhood"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.city') }} :" :placeholder="$driver->city"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.country') }} :" :placeholder="$driver->country"/>
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.postal_code') }} :" :placeholder="$driver->postal_code"/>
                            </div>
                            <div class="form-group row">
                                <x-input name="''" :value="''" attribute="col-sm-10" label="{{ __('driver.additional_address') }} :" :placeholder="$driver->additional_address"/>
                                <x-show-image label="{{ __('driver.identity_photo') }} :" :path="$driver->identity_photo" />
                            </div>

                        </div>
                    </div>
                </div>
            </div> <!-- end col -->
        </div>
    </div>
    <!-- container-fluid -->

</div>
