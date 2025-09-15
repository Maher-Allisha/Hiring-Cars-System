@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('car.show_car') }}" :route="''" :search="''" :import="''"/>
            <x-alert />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <hr style="color: navy; size: 3px">
                            <form>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('car.details') }}</h4>
                                <br>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.plate_number') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->plate_number }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.vehicle_chassis_number') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->vehicle_chassis_number }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.serial_number') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->car_serial_number }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.date_of_purchase') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->the_date_of_purchase }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.purchase_amount') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->purchase_amount }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.color') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->color }}</span></p>
                                    </div>
                                </div>


                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.car_type') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->carType->name }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.transmission') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->transmission->name }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.manufacturer') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->ManufacturerCompany->name }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.model') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->carModel->name }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.manufacturing_year') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->manufacturing_year }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.counter_number') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->counter_number }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.branch') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->branch->name }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.plate_type') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->plate_type }}</span></p>
                                    </div>
                                </div>

{{--                                <div class="row mt-3">--}}
{{--                                    <div class="col-md-6">--}}
{{--                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.fuel_type') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->fuel_type }}</span></p>--}}
{{--                                    </div>--}}
{{--                                    <div class="col-md-6">--}}
{{--                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.oil_type') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->oil_type }}</span></p>--}}
{{--                                    </div>--}}
{{--                                </div>--}}


                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.investor_management') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->investorManagement->name }}</span></p>
                                    </div>
                                </div>

                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('car.rental_details') }}</h4>
                                <br>


                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.daily_price') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->rent_daily }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.weekly_price') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->rent_weekly }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.monthly_price') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->rent_monthly }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.minimum_rent') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->minimum_rent }}</span></p>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.additional_km_price') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->additional_price_per_kilometer }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.daily_km_limit') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->daily_limit_for_km }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.extra_hours') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->extra_hours }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.extra_hourly_rate') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->additional_hourly_rate }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.full_fuel_tank_value') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->full_fuel_tank }}</span></p>
                                    </div>
                                </div>


                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('car.other_details') }}</h4>
                                <br>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.insurance_company') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->insurance_company }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.insurance_type') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->insuranceType->name }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.additional_km_price') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->additional_price_per_kilometer }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.daily_km_limit') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->daily_limit_for_km }}</span></p>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.policy_number') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->policy_number }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.expiry_date') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->expiry_date }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.form_and_inspection_expiry') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->the_form_ends }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.endurance_fees') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->endurance_fees }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.operating_card_number') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->operating_card_number }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.operating_card_issue_date') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->release_date_of_operating_card }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('car.operating_card_expiry_date') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->expiry_date_of_operating_card }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{__('car.car_status')}}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $car->getMaterialAttribute($car->status) }}</span></p>
                                    </div>
                                </div>


                                <br>
                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('car.car_images') }}</h4>
                                <br>
                                <div class="form-group row">
                                    <x-show-image label="{{ __('car.form_photo') }}" :path="$car->form_photo" />
                                    <x-show-image label="{{ __('car.operating_card_image') }}" :path="$car->operating_card_image" />
                                </div>
                                <div class="form-group row">
                                    <x-show-image label="{{ __('car.insurance_photo') }}" :path="$car->insurance_photo" />
                                </div>
                                <br>
                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <div class="form-group row">
                                    <x-show-images label="{{ __('car.other_images') }}" :paths="$carImages" />
                                </div>

                                @include('admin.crud.technical-car._technical-status-show')

                                <div class="text-center">
                                    <a href="{{ route('dashboard.cars.index') }}" class="btn btn-primary waves-effect waves-light">{{ __('car.back_to_table') }}</a>
                                </div>

                            </form>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>
        <!-- container-fluid -->

    </div>
@endsection
