@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('car.add_car') }}" :search="''" :route="''"  :import="''"/>
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <hr style="color: navy; size: 3px">

                            <form action="{{route('dashboard.cars.store')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('car.data') }}</h4>
                                <br>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.plate_number') }}" type="type" name="plate_number" value="" placeholder="{{ __('car.enter_plate_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.chassis_number') }}" type="type" name="vehicle_chassis_number" value="" placeholder="{{ __('car.enter_chassis_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.serial_number') }}" type="type" name="car_serial_number" value="" placeholder="{{ __('car.enter_serial_number') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.purchase_date') }}" type="date" name="the_date_of_purchase" value="" placeholder="{{ __('car.enter_purchase_date') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.purchase_amount') }}" type="type" name="purchase_amount" value="" placeholder="{{ __('car.enter_purchase_amount') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.color') }}" type="type" name="color" value="" placeholder="{{ __('car.enter_color') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-select name="car_type_id" :options="$carTypes" label="{{ __('car.select_car_type') }}" />
                                    <x-select name="transmission_id" :options="$transmissions" label="{{ __('car.select_transmission') }}" />
                                    <x-select name="manufacturer_company_id" :options="$manufacturers" label="{{ __('car.select_manufacturer') }}" />
                                </div>
                                <div class="form-group row">
                                    <x-select name="car_model_id" :options="$carModels" label="{{ __('car.select_model') }}" />
                                    <x-select name="branch_id" :options="$branches" label="{{ __('car.select_branch') }}" />
                                    <x-select-2 name="investor_management_id" :options="$investorManagements" label="{{ __('car.investor_management') }}" :addNewRoute="''" :selectedValue="''" />
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.manufacturing_year') }}" type="type" name="manufacturing_year" value="" placeholder="{{ __('car.enter_manufacturing_year') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.counter_number') }}" type="number" name="counter_number" value="" placeholder="{{ __('car.enter_counter_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.plate_type') }}" type="type" name="plate_type" value="" placeholder="{{ __('car.enter_plate_type') }}"/>
                                </div>
                                <div class="form-group row">
{{--                                    <x-input attribute="col-sm-4" label="{{ __('car.fuel_type') }}" type="type" name="fuel_type" value="" placeholder="{{ __('car.enter_fuel_type') }}"/>--}}
{{--                                    <x-input attribute="col-sm-4" label="{{ __('car.oil_type') }}" type="type" name="oil_type" value="" placeholder="{{ __('car.enter_oil_type') }}"/>--}}
                                </div>
{{--                                <div class="form-group row">--}}
{{--                                    <x-select-2 name="investor_management_id" :options="$investorManagements" label="{{ __('car.investor_management') }}" :addNewRoute="''" :selectedValue="''" />--}}
{{--                                </div>--}}
                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('car.car_images') }}</h4>
                                <br>

                                <div class="form-group row">
                                    <div class="form-group col-sm-4">
                                    <label for="example-text-input" class="col-form-label">{{ __('car.car_images') }}</label>
                                        <input value="{{old('car_photo')}}" name="car_photo[]" class="form-control @error('car_photo') is-invalid @enderror" type="file" multiple>
                                        @error('car_photo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                    <x-input attribute="col-sm-4" label="{{ __('car.insurance_image') }}" type="file" name="insurance_photo" value="" placeholder="{{ __('car.enter_insurance_image') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.form_image') }}" type="file" name="form_photo" value="" placeholder="{{ __('car.enter_form_image') }}"/>
                                </div>

                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('car.rental_details') }}</h4>
                                <br>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.daily_price') }}" type="number" name="rent_daily" value="" placeholder="{{ __('car.enter_daily_price') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.weekly_price') }}" type="number" name="rent_weekly" value="" placeholder="{{ __('car.enter_weekly_price') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.monthly_price') }}" type="number" name="rent_monthly" value="" placeholder="{{ __('car.enter_monthly_price') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.minimum_rent') }}" type="type" name="minimum_rent" value="" placeholder="{{ __('car.enter_minimum_rent') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.additional_hourly_rate') }}" type="type" name="additional_hourly_rate" value="" placeholder="{{ __('car.enter_additional_hourly_rate') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.full_fuel_tank') }}" type="type" name="full_fuel_tank" value="" placeholder="{{ __('car.enter_full_fuel_tank') }}"/>

                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.additional_price_per_kilometer') }}" type="type" name="additional_price_per_kilometer" value="" placeholder="{{ __('car.enter_additional_price_per_kilometer') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.daily_limit_for_km') }}" type="type" name="daily_limit_for_km" value="" placeholder="{{ __('car.enter_daily_limit_for_km') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.extra_hours') }}" type="type" name="extra_hours" value="" placeholder="{{ __('car.enter_extra_hours') }}"/>
                                </div>

                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('car.other_details') }}</h4>
                                <br>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.insurance_company') }}" type="type" name="insurance_company" value="" placeholder="{{ __('car.enter_insurance_company') }}"/>
                                    <x-select name="insurance_type_id" :options="$insuranceTypes" label="{{ __('car.select_insurance_type') }}" />
                                    <x-select name="status" :options="getMaterialStatus()" label="{{ __('car.select_car_status') }}" />
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.policy_number') }}" type="type" name="policy_number" value="" placeholder="{{ __('car.enter_policy_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.expiry_date') }}" type="date" name="expiry_date" value="" placeholder="{{ __('car.enter_expiry_date') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.the_form_ends') }}" type="type" name="the_form_ends" value="" placeholder="{{ __('car.enter_the_form_ends') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.endurance_fees') }}" type="type" name="endurance_fees" value="" placeholder="{{ __('car.enter_endurance_fees') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.operating_card_number') }}" type="type" name="operating_card_number" value="" placeholder="{{ __('car.enter_operating_card_number') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.release_date_of_operating_card') }}" type="date" name="release_date_of_operating_card" value="" placeholder="{{ __('car.enter_release_date_of_operating_card') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.expiry_date_of_operating_card') }}" type="date" name="expiry_date_of_operating_card" value="" placeholder="{{ __('car.enter_expiry_date_of_operating_card') }}"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.operating_card_image') }}" type="file" name="operating_card_image" value="" placeholder="{{ __('car.enter_operating_card_image') }}"/>
                                </div>

                                @include('admin.crud.technical-car._technical-status-add')

                                <x-button :attribute="getAction()" :item="$item" />
                            </form>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>
        <!-- container-fluid -->

    </div>
@endsection
