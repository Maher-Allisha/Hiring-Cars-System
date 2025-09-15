@extends('admin.layouts.app')

@section('content')
    <style>
        /* Hide the default radio button */
        .hidden-radio {
            display: none;
        }

        /* Styling the label to act as the custom radio button */
        .radio-label {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 38px; /* Match input field height */
            border: 1px solid #ced4da; /* Match input field border */
            border-radius: 4px; /* Rounded corners */
            background-color: white; /* Default background color */
            color: #000; /* Default text color */
            font-size: 16px; /* Text size */
            transition: all 0.3s ease; /* Smooth transition for hover and click effects */
        }

        /* Hover effect */
        .radio-label:hover {
            cursor: pointer;
            border-color: rgba(0, 123, 255, 0.8); /* Slightly darker blue border */
        }

        /* Change color and text when the radio button is checked */
        .hidden-radio:checked + .radio-label {
            background-color: #cce5ff; /* Light blue background */
            color: #000; /* Text color remains black */
            border-color: #007bff; /* Blue border */
            font-weight: bold;
        }

        /* Optional: Align the radio container */
        #toggleDailyLimitContainer {
            width: 100%;
            display: inline-block;
        }

    </style>

    <div class="content">
        <div class="container-fluid">
            <x-nav title="تعديل تأجير شركة" :route="''" :search="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <form action="{{route('dashboard.companyRents.update', $companyRent->id)}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            <div class="form-group row">
                                                <x-select-2 name="user_id" :options="$agents" label="عميل" addNewRoute="{{ route('dashboard.users.create') }}" :selectedValue="$selectedAgent"/>
                                                <x-select-2 name="driver_id" :options="$drivers" label="سائق" addNewRoute="{{ route('dashboard.drivers.create') }}" :selectedValue="$selectedDriver" />
                                                <x-select-multi-2 name="accessories" :options="$accessories" :selectedValues="$companyRent->accessories->pluck('id')->toArray()" label="اكسسوار" addNewRoute="{{ route('dashboard.accessories.create') }}"/>
                                            </div>
                                            <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">
                                                <div class="form-check">
                                                    <input  type="checkbox" class="form-check-input custom-checkbox" id="leaseToOwn" name="lease_to_own" style="width: 18px; height: 24px;"
                                                            {{ old('lease_to_own', $companyRent->lease_to_own) ? 'checked' : '' }}>
                                                </div>
                                                <label for="leaseToOwn" class="col-form-label" style="margin-right: 25px;">إيجار منتهي بالتمليك</label>
                                            </div>

                                            <!-- Conditional Fields -->
                                            <div id="conditionalFields" style="display: none;">
                                                <div class="form-group row">
                                                    <x-input attribute="col-sm-4" label="آلية الدفع :" type="type" name="payment_mechanism" :value="$companyRent->payment_mechanism" placeholder="ادخل آلية الدفع "/>
                                                    {{--                                    <x-input attribute="col-sm-4" label="الدفعة الأولى :" type="type" name="first_payment" :value="$companyRent->first_payment" placeholder="ادخل الدفعة الأولى "/>--}}
                                                    <x-input attribute="col-sm-4" label="عدد الأقساط :" type="type" name="number_of_installments" :value="$companyRent->number_of_installments" placeholder="ادخل عدد الأقساط "/>
                                                    <x-input attribute="col-sm-4" label="مبلغ القسط :" type="type" name="instalment_amount" :value="$companyRent->instalment_amount" placeholder="ادخل مبلغ القسط "/>
                                                </div>
                                            </div>

                                            <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">

                                            <div class="form-group row">
                                                <!-- Start Date -->
                                                <div class="col-sm-4">
                                                    <label for="start_rent_date" class="col-form-label">{{ __('vehicle_rent.start_rent_date') }}:</label>
                                                    <input name="start_rent_date" id="start_rent_date"
                                                           value="{{ old('start_rent_date', $companyRent->start_rent_date) }}"
                                                           class="form-control @error('start_rent_date') is-invalid @enderror"
                                                           type="date" placeholder="{{ __('vehicle_rent.start_rent_date') }}">
                                                    @error('start_rent_date')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <!-- End Date -->
                                                <div class="col-sm-4">
                                                    <label for="expired_rent_date" class="col-form-label">{{ __('vehicle_rent.expired_rent_date') }}:</label>
                                                    <input name="expired_rent_date" id="expired_rent_date"
                                                           value="{{ old('expired_rent_date',$companyRent->expired_rent_date) }}"
                                                           class="form-control @error('expired_rent_date') is-invalid @enderror"
                                                           type="date" placeholder="{{ __('vehicle_rent.expired_rent_date') }}">
                                                    @error('expired_rent_date')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <!-- Number of Days -->
                                                <div class="col-sm-4">
                                                    <label for="rent_day_number" class="col-form-label">{{ __('vehicle_rent.rent_day_number') }}:</label>
                                                    <input name="rent_day_number" id="rent_day_number"
                                                           value="{{ old('rent_day_number',$companyRent->rent_day_number) }}"
                                                           class="form-control @error('rent_day_number') is-invalid @enderror"
                                                           type="number" placeholder="{{ __('vehicle_rent.rent_day_number') }}">
                                                    @error('rent_day_number')
                                                    <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <div class="col-sm-4">
                                                    <label for="example-text-input" class="col-form-label col-sm-10">{{ __('vehicle_rent.select_car') }}:</label> <!-- Adjusted label text -->
                                                    <select class="js-single-single" name="car_id" style="width: 100%;">
                                                        <option style="background: #0c5460" >{{__('vehicle_rent.choose_a_vehicle')}}</option>
                                                        @foreach($cars as $car)
                                                            <option value="{{$car->id}}" data-details="{{ json_encode($car) }}" {{$car->id == $companyRent->car_id ? 'selected' : ''}}>{{$car->plate_number}}</option>
                                                        @endforeach
                                                        <option style="background: #0c5460" value="addNew">إضافة سيارة</option>
                                                    </select>
                                                    @error('car_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror

                                                    <div id="carDetails"></div>
                                                </div>

                                                <div class="col-sm-4">
                                                    <label for="price_before_tax" class="col-form-label">{{ __('vehicle_rent.price_before_tax') }}:</label>
                                                    <input name="price_before_tax" id="price_before_tax"
                                                           value="{{ old('price_before_tax',$companyRent->price_before_tax) }}"
                                                           class="form-control @error('price_before_tax') is-invalid @enderror"
                                                           type="text" placeholder="{{ __('vehicle_rent.price_before_tax') }}">
                                                    @error('price_before_tax')
                                                      <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                      </span>
                                                    @enderror
                                                    <div id="priceBeforeTaxDetails"></div>
                                                </div>

                                                <div class="col-sm-4">
                                                    <label for="price_after_tax" class="col-form-label">{{ __('vehicle_rent.price_after_tax') }}:</label>
                                                    <input name="price_after_tax" id="price_after_tax"
                                                           value="{{ old('price_after_tax',$companyRent->price_after_tax) }}"
                                                           class="form-control @error('price_after_tax') is-invalid @enderror"
                                                           type="text" placeholder="{{ __('vehicle_rent.price_after_tax') }}" onfocus="this.blur()" style="background-color: #f0f0f0;">
                                                    @error('price_after_tax')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <x-input attribute="col-sm-4" id="additional_hourly_rate" label="{{ __('vehicle_rent.additional_hourly_rate') }}" type="type" name="additional_hourly_rate" :value="$companyRent->car->additional_hourly_rate" placeholder="{{ __('vehicle_rent.additional_hourly_rate') }}"/>
                                                <x-input attribute="col-sm-4" id="additional_price_per_kilometer" label="{{ __('vehicle_rent.additional_price_per_kilometer') }}" type="type" name="additional_price_per_kilometer" :value="$companyRent->car->additional_price_per_kilometer" placeholder="{{ __('vehicle_rent.additional_price_per_kilometer') }}"/>
                                                <x-input attribute="col-sm-4" id="extra_hours" label="{{ __('vehicle_rent.extra_hours') }}" type="type" name="extra_hours" :value="$companyRent->car->extra_hours" placeholder="{{ __('vehicle_rent.extra_hours') }}"/>
                                            </div>


                                            <div class="form-group row">

                                                <div class="col-sm-4">
                                                    <label for="toggleDailyLimit" class="col-form-label">
                                                        {{ __('vehicle_rent.open_daily_limit_for_km') }}
                                                    </label>
                                                    <div class="custom-radio-box" id="toggleDailyLimitContainer">
                                                        <input type="radio" name="open_daily_limit_for_km" id="toggleDailyLimit" value="open"
                                                               class="hidden-radio"
                                                                {{ old('open_daily_limit_for_km') === 'open' ? 'checked' : '' }}>
                                                        <label for="toggleDailyLimit" class="radio-label">مفتوح</label>
                                                    </div>
                                                </div>

                                                <div class="col-sm-8" id="dailyLimitField"
                                                     style="{{ old('open_daily_limit_for_km') === 'open' ? 'display:none;' : '' }}">
                                                    <label for="daily_limit_for_km" class="col-form-label">
                                                        <br>
                                                    </label>
                                                    <br>
                                                    <input name="daily_limit_for_km" id="daily_limit_for_km"
                                                           value="{{ old('daily_limit_for_km',$companyRent->car->daily_limit_for_km) }}"
                                                           class="form-control @error('daily_limit_for_km') is-invalid @enderror"
                                                           type="text" placeholder="{{ __('vehicle_rent.daily_limit_for_km') }}">
                                                    @error('daily_limit_for_km')
                                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                            </span>
                                                    @enderror
                                                </div>

                                            </div>

{{--                                            <div class="form-group row">--}}
{{--                                                <x-input attribute="col-sm-4" label="عداد الخروج :" type="number" name="exit_counter" :value="$companyRent->exit_counter" placeholder=" عداد الخروج "/>--}}
{{--                                            </div>--}}
                                        @include('admin.crud.technical-car._technical-status-edit')

                                        <!-- Red Horizontal Line -->
                                            <!-- Red Horizontal Line -->
                                            <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">

                                            <label for="car_id" style="font-size: 18px;" class="col-form-label col-sm">تفاصيل العميل</label>
                                            <div class="form-group row  align-items-center">
                                                <!-- Client Name -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="client-name" class="col-form-label mr-2">اسم العميل:</label>
                                                    <p id="client-name" class="form-control-plaintext mb-0">{{ $companyRent->user->name }}</p>
                                                </div>

                                                <!-- Identity Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="identity-number" class="col-form-label mr-2">رقم الهوية:</label>
                                                    <p id="identity-number" class="form-control-plaintext mb-0">{{ $companyRent->user->identity_number }}</p>
                                                </div>

                                                <!-- Phone Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap" style="margin-left: -110px;">
                                                    <label for="phone-number" class="col-form-label mr-2">رقم الهاتف:</label>
                                                    <p id="phone-number" class="form-control-plaintext mb-0">{{ $companyRent->user->phone_number }}</p>
                                                </div>
                                            </div>

                                            <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">

                                            <label for="car_id" style="font-size: 18px;" class="col-form-label col-sm">تفاصيل المركبة</label>
                                            <div class="form-group row  align-items-center">
                                                <!-- Plate Number -->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap">
                                                    <label for="plate-number" class="col-form-label mr-2">رقم اللوحة:</label>
                                                    <p id="plate-number" class="form-control-plaintext mb-0">{{ $companyRent->car->plate_number }}</p>
                                                </div>

                                                <!-- Manufacturer Company Name -->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap">
                                                    <label for="manufacturer-name" class="col-form-label mr-2">اسم الشركة المصنعة:</label>
                                                    <p id="manufacturer-name" class="form-control-plaintext mb-0">{{ $companyRent->car->ManufacturerCompany->name }}</p>
                                                </div>

                                                <!-- Model Name -->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap">
                                                    <label for="model-name" class="col-form-label mr-2">اسم الموديل:</label>
                                                    <p id="model-name" class="form-control-plaintext mb-0">{{ $companyRent->car->carModel->name }}</p>
                                                </div>

                                                <!-- Exit Counter-->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap" style="margin-left: -350px;">
                                                    <label for="model-name" class="col-form-label mr-2">عداد الخروج :</label>
                                                    <p id="model-name" class="form-control-plaintext mb-0">{{ $companyRent->car->vehicleCheckRecord->exit_counter }}</p>
                                                </div>
                                            </div>
                                            <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">

                                            <label for="car_id" style="font-size: 18px;" class="col-form-label col-sm">{{ __('vehicle_rent.financial_details') }}</label>
                                            <div class="form-group row  align-items-center">
                                                <!-- Model Name -->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap">
                                                    <label for="model-name" class="col-form-label mr-2">{{ __('vehicle_rent.price_before_tax') }}</label>
                                                    <p id="model-name" class="form-control-plaintext mb-0">{{ $companyRent->price_before_tax }}</p>
                                                </div>

                                                <!-- Exit Counter-->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap" style="margin-left: 50px;">
                                                    <label for="model-name" class="col-form-label mr-2">{{ __('vehicle_rent.price_after_tax') }}</label>
                                                    <p id="model-name" class="form-control-plaintext mb-0">{{ $companyRent->price_after_tax }}</p>
                                                </div>
                                            </div>

                                            <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">

                                            <div class="form-group row">
                                                <x-input attribute="col-sm-3" label="وقت الخروج :" type="date" name="exit_time" :value="$companyRent->exit_time" placeholder="أدخل الوقت الخروج من فضلك"/>
                                                <x-input attribute="col-sm-3" label="المبلغ المقدم :" type="number" name="advanced_amount" :value="$companyRent->advanced_amount" placeholder="أدخل المبلغ المقدم "/>
                                                <x-input attribute="col-sm-3" label="نوع الدفع:" type="type" name="payment_type" :value="$companyRent->payment_type" placeholder="أدخل  نوع الدفع"/>
                                                <div class="col-sm-3">
                                                    <label for="example-text-input" class="col-form-label col-sm-10">اختر طريقة الدفع:</label>
                                                    <select class="js-single single-select form-control @error('optional_payment_way') is-invalid @enderror" name="optional_payment_way" style="width: 100% !important;">
                                                        <option>--اختر طريقة الدفع--</option>
                                                        <option value="cash" {{ $companyRent->optional_payment_way === 'cash' ?  'selected' : ''  }}>كاش</option>
                                                        <option value="debit_card" {{ $companyRent->optional_payment_way === 'debit_card' ?  'selected' : ''  }}>بطاقة صرافة</option>
                                                        <option value="credit_card" {{ $companyRent->optional_payment_way === 'credit_card' ?  'selected' : ''  }}>بطاقة ائتمانية</option>
                                                        <option value="bank_transfer" {{ $companyRent->optional_payment_way === 'bank_transfer' ?  'selected' : ''  }}> تحويل بنكي</option>
                                                    </select>
                                                    @error('optional_payment_way')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                    @enderror
                                                    {{--                                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">--}}
                                                    {{--                                                        <label class="btn btn-outline-primary {{ old('optional_payment_way') == 'cash' ? 'active' : '' }}">--}}
                                                    {{--                                                            <input type="radio" name="optional_payment_way" id="cash" value="cash" autocomplete="off"--}}
                                                    {{--                                                                    {{ old('optional_payment_way') == 'cash' ? 'checked' : '' }}> نقداً--}}
                                                      {{--                                                        </label>--}}
                                                    {{--                                                        <label class="btn btn-outline-primary {{ old('optional_payment_way') == 'pos' ? 'active' : '' }}">--}}
                                                    {{--                                                            <input type="radio" name="optional_payment_way" id="pos" value="pos" autocomplete="off"--}}
                                                    {{--                                                                    {{ old('optional_payment_way') == 'pos' ? 'checked' : '' }}> نقاط البيع--}}
                                                    {{--                                                        </label>--}}
                                                    {{--                                                    </div>--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">
{{--                                                <div class="col-sm-3">--}}
{{--                                                    <label for="example-text-input" class="col-form-label col-sm-10">اختر طريقة الدفع:</label>--}}
{{--                                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">--}}
{{--                                                        <label class="btn btn-outline-primary" {{  $companyRent->optional_payment_way === 'cash' ? 'active' : '' }}>--}}
{{--                                                            <input type="radio" name="optional_payment_way" id="cash" value="cash" autocomplete="off"--}}
{{--                                                                    {{  old('optional_payment_way',$companyRent->optional_payment_way) === 'cash' ? 'checked' : '' }}>--}}
{{--                                                            نقداً--}}
{{--                                                        </label>--}}
{{--                                                        <label class="btn btn-outline-primary" {{  $companyRent->optional_payment_way === 'pos' ? 'active' : '' }}>--}}
{{--                                                            <input type="radio" name="optional_payment_way" id="pos" value="pos" autocomplete="off"--}}
{{--                                                                    {{  old('optional_payment_way',$companyRent->optional_payment_way) === 'pos' ? 'checked' : '' }}>--}}
{{--                                                            نقاط البيع--}}

{{--                                                        </label>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
                                                <x-textarea attribute="col-sm-10" label="الملاحظات :" type="type" name="notes" :value="$companyRent->notes" placeholder="أدخل الملاحظات "/>
                                            </div>

                                            <x-button :attribute="getAction()" :item="$item" />
                                        </form>
                        </div>
                    </div>
                </div> <!-- end row -->
            </div>
        </div>
    </div> <!-- end col -->

    <script>

        // $(document).ready(function () {
        //     // Toggle visibility of daily_limit_for_km input on radio button click
        //     $('#toggleDailyLimit').click(function () {
        //         $('#dailyLimitField').toggle(); // Toggle visibility
        //     });
        //
        //     // Ensure field is visible by default
        //     $('#dailyLimitField').show();
        // });

        $(document).ready(function () {
            $('#toggleDailyLimit').click(function () {
                // Toggle visibility of the input field
                $('#dailyLimitField').toggle();

                // Toggle the background color of the button
                let label = $(this).next('.radio-label');
                if ($('#dailyLimitField').is(':visible')) {
                    label.css('background-color', 'white'); // Change to white
                } else {
                    label.css('background-color', '#305d9b'); // Change to blue
                }
            });
        });

        $(document).ready(function () {
            // Initialize vehicle rates variables (fetched via AJAX later)
            let rentDaily = 0, rentWeekly = 0, rentMonthly = 0;
            let additionalHourlyRate, additionalPricePerKilometer, dailyLimitForKm, extraHours, fuelType, oilType;

            // Set the rental start date to today's date in yyyy-mm-dd format
            const today = new Date();
            const todayStr = today.toISOString().split('T')[0];
            $('#start_rent_date').val(todayStr);

            // When the user enters the number of rental days, calculate the expired date accordingly.
            $('#rent_day_number').on('input', function () {
                const rentalDays = parseInt($(this).val());
                if (!isNaN(rentalDays) && rentalDays > 0) {
                    // Create a new Date object based on the start date and add the number of days.
                    let startDate = new Date($('#start_rent_date').val());
                    let endDate = new Date(startDate);
                    endDate.setDate(startDate.getDate() + rentalDays);
                    // Format the end date as yyyy-mm-dd
                    const endDateStr = endDate.toISOString().split('T')[0];
                    $('#expired_rent_date').val(endDateStr);
                    calculatePriceBeforeTax();
                } else {
                    $('#expired_rent_date').val('');
                    $('#price_before_tax').val('');
                    $('#price_after_tax').val('');
                }
            });

            function calculateAccessoryTotal() {
                let totalAccessoryPrice = 0;
                $(".js-multiple option:selected").each(function () {
                    let accessoryPrice = parseFloat($(this).data("price")) || 0;
                    totalAccessoryPrice += accessoryPrice;
                });
                return totalAccessoryPrice;
            }

            // Calculate Price Before Tax based on the rental days.
            function calculatePriceBeforeTax() {
                const rentDays = parseInt($('#rent_day_number').val());
                if (isNaN(rentDays) || rentDays <= 0) {
                    $('#price_before_tax').val('');
                    calculatePriceAfterTax();
                    return;
                }

                // Get total price of selected accessories
                const totalAccessoryPrice = calculateAccessoryTotal();

                if (rentDays <= 0) {
                    $('#price_before_tax').val('');
                    calculatePriceAfterTax();
                    return;
                }

                const totalPriceBeforeTax = (rentDays * rentDaily) + totalAccessoryPrice;

                // Update the input field
                $('#price_before_tax').val(totalPriceBeforeTax.toFixed(2));

                // Update the price after tax
                calculatePriceAfterTax();

                /*
                   Note: The following logic decomposes the rental period into months, weeks, and days.
                   The calculation assumes a "month" is 30 days and a "week" is 7 days.
                   If you need to adjust the calculation to account for the actual number of days in each calendar month
                   (including differentiating between months with 30 days, 31 days, and February with 28/29 days), you would
                   need to iterate day by day or by month boundaries based on the start date.

                   For a simple approach that leverages the JavaScript Date arithmetic (which naturally accounts for month lengths),
                   you might consider a more dynamic calculation. However, below we keep the original structure.
                */
                // const months = Math.floor(rentDays / 30);
                // const remainingDaysAfterMonths = rentDays % 30;
                // const weeks = Math.floor(remainingDaysAfterMonths / 7);
                // const remainingDays = remainingDaysAfterMonths % 7;
                //
                // const totalPriceBeforeTax = rentDays * rentDaily;
                //     // (months * rentMonthly) +
                //     // (weeks * rentWeekly) +
                //     // (remainingDays * rentDaily);
                //
                // $('#price_before_tax').val(totalPriceBeforeTax.toFixed(2));
                // calculatePriceAfterTax();
            }

            // Calculate Price After Tax (adding a fixed 15% tax)
            function calculatePriceAfterTax() {
                const priceBeforeTax = parseFloat($('#price_before_tax').val()) || 0;
                const taxPercentage = 15; // 15% tax
                const taxAmount = (priceBeforeTax * taxPercentage) / 100;
                const priceAfterTax = priceBeforeTax + taxAmount;
                $('#price_after_tax').val(priceAfterTax.toFixed(2));
            }

            //  Automatically update calculations when rental days change
            $('#rent_day_number').on('input', calculatePriceBeforeTax);

            //  Automatically update calculations when accessories are selected/deselected
            $('.js-multiple').on('change', calculatePriceBeforeTax);

            // // Update and display additional values in the form (if fields exist)
            // function displayValues() {
            //     $('#additional_hourly_rate').val(additionalHourlyRate);
            //     $('#additional_price_per_kilometer').val(additionalPricePerKilometer);
            //     $('#daily_limit_for_km').val(dailyLimitForKm);
            //     $('#extra_hours').val(extraHours);
            //     $('#fuel_type').val(fuelType);
            //     $('#oil_type').val(oilType);
            // }

            // Fetch car details via AJAX and update rate variables
            function fetchCarDetails(carId) {
                $.ajax({
                    url: "{{ route('dashboard.cars.details') }}",
                    type: "GET",
                    data: { car_id: carId },
                    success: function (response)
                    {
                        // **Display images correctly**
                        let imageContainer = $("#image-preview");
                        imageContainer.empty(); // Clear previous images

                        if (response.error) {
                            alert(response.error);
                            return;
                        }
                        let car = response.car;
                        let vehicleCheckRecord = response.vehicleCheckRecord;


                        // if (response.images.length > 0) {
                        //     response.images.forEach(imgUrl => {
                        //         imageContainer.append(`<img src="/storage/${imgUrl}" alt="Car Image" class="img-thumbnail" style="max-width: 150px; margin: 5px;">`);
                        //     });
                        // } else {
                        //     imageContainer.append(`<p>No images available.</p>`);
                        // }

                        let technicalStatusId = vehicleCheckRecord.technical_status_id;
                        // $(".js-single").val(technicalStatusId).trigger('change');
                        $(".technical_status_id").val(technicalStatusId).trigger('change');

                        displayCarDetails(car);
                        displayPriceBeforeTaxDetails(car);
                        rentDaily = car.rent_daily;
                        rentWeekly = car.rent_weekly;
                        rentMonthly = car.rent_monthly;

                        $('#additional_hourly_rate').val(car.additional_hourly_rate);
                        $('#additional_price_per_kilometer').val(car.additional_price_per_kilometer);
                        $('#daily_limit_for_km').val(car.daily_limit_for_km);
                        $('#extra_hours').val(car.extra_hours);

                        $('#fuel_type').val(vehicleCheckRecord.fuel_type);
                        $('#oil_type').val(vehicleCheckRecord.oil_type);
                        $('#meter_reading').val(vehicleCheckRecord.meter_reading);
                        $('#reflective_triangle_availability').val(vehicleCheckRecord.reflective_triangle_availability);
                        $('#fire_extinguisher_availability').val(vehicleCheckRecord.fire_extinguisher_availability);
                        $('#interior_screen_status').val(vehicleCheckRecord.interior_screen_status);
                        $('#interior_upholstery_status').val(vehicleCheckRecord.interior_upholstery_status);
                        $('#tire_status').val(vehicleCheckRecord.tire_status);
                        $('#first_aid_kit_status').val(vehicleCheckRecord.first_aid_kit_status);
                        $('#amount_of_fuel_available').val(vehicleCheckRecord.amount_of_fuel_available);
                        $('#recall_date').val(vehicleCheckRecord.recall_date);
                        $('#oil_change_date').val(vehicleCheckRecord.oil_change_date);
                        $('#air_status').val(vehicleCheckRecord.air_status);
                        $('#radio_recorder_status').val(vehicleCheckRecord.radio_recorder_status);
                        $('#speedometer_status').val(vehicleCheckRecord.speedometer_status);
                        $('#cover_equipment').val(vehicleCheckRecord.cover_equipment);
                        $('#spare_wheel_status').val(vehicleCheckRecord.spare_wheel_status);
                        $('#key_status').val(vehicleCheckRecord.key_status);

                        $('#exit_counter').val(vehicleCheckRecord.exit_counter);
                        $('#note_one').val(vehicleCheckRecord.note_one);
                        $('#note_two').val(vehicleCheckRecord.note_two);
                        $('#technical_status_id').val(vehicleCheckRecord.technical_status_id);

                        // additionalHourlyRate = car.additional_hourly_rate;
                        // additionalPricePerKilometer = car.additional_price_per_kilometer;
                        // dailyLimitForKm = car.daily_limit_for_km;
                        // extraHours = car.extra_hours;

                        // fuelType = vehicleCheckRecord.fuel_type;
                        // oilType = vehicleCheckRecord.oil_type;
                        // meterReading = vehicleCheckRecord.meter_reading;
                        // reflectiveTriangleAvailability = vehicleCheckRecord.reflective_triangle_availability;
                        // fireExtinguisherAvailability = vehicleCheckRecord.fire_extinguisher_availability;
                        // interiorScreenStatus = vehicleCheckRecord.interior_screen_status;
                        // interiorUpholsteryStatus = vehicleCheckRecord.interior_upholstery_status;
                        // tireStatus = vehicleCheckRecord.tire_status;
                        // firstAidKitStatus = vehicleCheckRecord.first_aid_kit_status;
                        // amountOfFuelAvailable = vehicleCheckRecord.amount_of_fuel_available;
                        // recallDate = vehicleCheckRecord.recall_date;
                        // oilChangeDate = vehicleCheckRecord.oil_change_date;
                        // airStatus = vehicleCheckRecord.air_status;
                        // radioRecorderStatus = vehicleCheckRecord.radio_recorder_status;
                        // speedometerStatus = vehicleCheckRecord.speedometer_status;
                        // coverEquipment = vehicleCheckRecord.cover_equipment;
                        // spareWheelStatus = vehicleCheckRecord.spare_wheel_status;
                        // keyStatus = vehicleCheckRecord.key_status;

                        calculatePriceBeforeTax();
                        displayValues();
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            }

            // When a vehicle is selected, fetch its details.
            $('.js-single-single').on('change', function () {
                const carId = $(this).val();
                if (carId !== 'addNew') {
                    fetchCarDetails(carId);
                }
            });

            // Display car details in a dedicated div
            function displayCarDetails(carDetails) {
                const detailsHtml = `
            <p>السعر اليومي: ${carDetails.rent_daily}</p>
            <p>السعر الأسبوعي: ${carDetails.rent_weekly}</p>
            <p>السعر الشهري: ${carDetails.rent_monthly}</p>
            <p>الحد الأدنى للإيجار: ${carDetails.minimum_rent}</p>`;
                $('#carDetails').html(detailsHtml);
            }

            function displayPriceBeforeTaxDetails(priceBeforeTaxDetails) {
                function updateDetails() {
                    let detailsHtml = '<p><strong>تفاصيل الاكسسوارات:</strong></p>';
                    let totalAccessoryPrice = 0;

                    $(".js-multiple option:selected").each(function () {
                        let accessoryName = $(this).text(); // Get accessory name
                        let accessoryPrice = parseFloat($(this).data("price")) || 0; // Get accessory price
                        totalAccessoryPrice += accessoryPrice;

                        detailsHtml += `<p>${accessoryName}: ${accessoryPrice} </p>`;
                    });

                    if (totalAccessoryPrice === 0) {
                        detailsHtml += '<p>لا يوجد اكسسوارات</p>';
                    }

                    // Get rental days and calculate total rent
                    let rentalDays = parseInt($('#rent_day_number').val()) || 0;
                    let totalRentByDay = rentalDays * priceBeforeTaxDetails.rent_daily;

                    // Display the total price of accessories
                    detailsHtml += `<p><strong>إجمالي سعر الاكسسوارات:</strong> ${totalAccessoryPrice}</p>`;

                    // Display the daily rent price and total rent
                    detailsHtml += `<p><strong>السعر اليومي:</strong> ${priceBeforeTaxDetails.rent_daily}</p>`;
                    detailsHtml += `<p><strong>كلفة الإيجار:</strong> ${totalRentByDay}</p>`;

                    $('#priceBeforeTaxDetails').html(detailsHtml);
                }

                // Initial call to display details
                updateDetails();

                // Update rent details dynamically when the user changes rental days
                $('#rent_day_number').on('input', updateDetails);
                $('.js-multiple').on('change', updateDetails);
            }
        });

        {{--$(document).ready(function () {--}}
        {{--    let rentDaily = 0, rentWeekly = 0, rentMonthly = 0;--}}
        {{--    let  additionalHourlyRate , additionalPricePerKilometer , dailyLimitForKm ,  extraHours , fuelType ,  oilType ;--}}

        {{--    // Calculate Price Before Tax--}}
        {{--    function calculatePriceBeforeTax() {--}}
        {{--        const rentDays = parseInt($('#rent_day_number').val());--}}

        {{--        if (isNaN(rentDays) || rentDays <= 0) {--}}
        {{--            $('#price_before_tax').val('');--}}
        {{--            calculatePriceAfterTax(); // Ensure after-tax is cleared too--}}
        {{--            return;--}}
        {{--        }--}}

        {{--        // Decompose days into months, weeks, and days--}}
        {{--        const months = Math.floor(rentDays / 30);--}}
        {{--        const remainingDaysAfterMonths = rentDays % 30;--}}

        {{--        const weeks = Math.floor(remainingDaysAfterMonths / 7);--}}
        {{--        const remainingDays = remainingDaysAfterMonths % 7;--}}

        {{--        // Calculate total price before tax--}}
        {{--        const totalPriceBeforeTax =--}}
        {{--            (months * rentMonthly) +--}}
        {{--            (weeks * rentWeekly) +--}}
        {{--            (remainingDays * rentDaily);--}}

        {{--        // Display in the input field--}}
        {{--        $('#price_before_tax').val(totalPriceBeforeTax.toFixed(2));--}}

        {{--        // Trigger price after tax calculation--}}
        {{--        calculatePriceAfterTax();--}}
        {{--    }--}}

        {{--    function displayValues() {--}}
        {{--        // Display in the input field--}}
        {{--        $('#additional_hourly_rate').val(additionalHourlyRate);--}}
        {{--        $('#additional_price_per_kilometer').val(additionalPricePerKilometer);--}}
        {{--        $('#daily_limit_for_km').val(dailyLimitForKm);--}}
        {{--        $('#extra_hours').val(extraHours);--}}
        {{--        $('#fuel_type').val(fuelType);--}}
        {{--        $('#oil_type').val(oilType);--}}


        {{--    }--}}

        {{--    // function displayAdditionalTech() {--}}
        {{--    //     // Display in the input field--}}
        {{--    //--}}
        {{--    // }--}}

        {{--    // Calculate Price After Tax--}}
        {{--    function calculatePriceAfterTax() {--}}
        {{--        const priceBeforeTax = parseFloat($('#price_before_tax').val()) || 0;--}}
        {{--        const taxPercentage = 15; // 15% tax--}}
        {{--        const taxAmount = (priceBeforeTax * taxPercentage) / 100;--}}
        {{--        const priceAfterTax = priceBeforeTax + taxAmount;--}}

        {{--        // Update the price_after_tax field--}}
        {{--        $('#price_after_tax').val(priceAfterTax.toFixed(2)); // Keep 2 decimal points--}}
        {{--    }--}}

        {{--    // Update car details and fetch rates--}}
        {{--    function fetchCarDetails(carId) {--}}
        {{--        $.ajax({--}}
        {{--            url: "{{ route('dashboard.cars.details') }}",--}}
        {{--            type: "GET",--}}
        {{--            data: { car_id: carId },--}}
        {{--            success: function (response) {--}}
        {{--                displayCarDetails(response);--}}
        {{--                rentDaily = response.rent_daily;--}}
        {{--                rentWeekly = response.rent_weekly;--}}
        {{--                rentMonthly = response.rent_monthly;--}}
        {{--                additionalHourlyRate = response.additional_hourly_rate;--}}
        {{--                additionalPricePerKilometer = response.additional_price_per_kilometer;--}}
        {{--                dailyLimitForKm = response.daily_limit_for_km;--}}
        {{--                extraHours = response.extra_hours;--}}
        {{--                fuelType = response.fuel_type;--}}
        {{--                oilType = response.oil_type;--}}

        {{--                // Recalculate price after fetching new car details--}}
        {{--                calculatePriceBeforeTax();--}}
        {{--                displayValues();--}}
        {{--            },--}}
        {{--            error: function (xhr, status, error) {--}}
        {{--                console.error(error);--}}
        {{--            }--}}
        {{--        });--}}
        {{--    }--}}

        {{--    // Trigger calculation on change of rent days or car selection--}}
        {{--    $('#start_rent_date, #expired_rent_date').on('input', calculateDays);--}}
        {{--    $('#expired_rent_date').on('input', calculatePriceBeforeTax);--}}
        {{--    $('#start_rent_date').on('input', calculatePriceBeforeTax);--}}
        {{--    $('.js-single-single').on('change', function () {--}}
        {{--        const carId = $(this).val();--}}
        {{--        if (carId !== 'addNew') {--}}
        {{--            fetchCarDetails(carId);--}}
        {{--        }--}}
        {{--    });--}}

        {{--    // Calculate Days--}}
        {{--    function calculateDays() {--}}
        {{--        const startDate = $('#start_rent_date').val();--}}
        {{--        const endDate = $('#expired_rent_date').val();--}}

        {{--        if (startDate && endDate) {--}}
        {{--            const start = new Date(startDate);--}}
        {{--            const end = new Date(endDate);--}}

        {{--            const diffTime = end - start;--}}
        {{--            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));--}}

        {{--            if (diffDays >= 0) {--}}
        {{--                $('#rent_day_number').val(diffDays);--}}
        {{--            } else {--}}
        {{--                $('#rent_day_number').val('');--}}
        {{--                alert("The end date cannot be earlier than the start date.");--}}
        {{--            }--}}

        {{--            // Trigger price calculation after updating rent days--}}
        {{--            calculatePriceBeforeTax();--}}
        {{--        } else {--}}
        {{--            $('#rent_day_number').val('');--}}
        {{--        }--}}
        {{--    }--}}

        {{--    // Display Car Details--}}
        {{--    function displayCarDetails(carDetails) {--}}
        {{--        const detailsHtml = `--}}
        {{--        <p>السعر اليومي: ${carDetails.rent_daily}</p>--}}
        {{--        <p>السعر الأسبوعي: ${carDetails.rent_weekly}</p>--}}
        {{--        <p>السعر الشهري: ${carDetails.rent_monthly}</p>--}}
        {{--        <p>الحد الأدنى للإيجار: ${carDetails.minimum_rent}</p>`;--}}
        {{--        $('#carDetails').html(detailsHtml);--}}
        {{--    }--}}
        {{--});--}}

        $(document).ready(function () {
            $('.js-single-single').select2();

            // Handle the lease-to-own checkbox
            $('#leaseToOwn').change(function() {
                if ($(this).is(':checked')) {
                    $('#conditionalFields').show();
                } else {
                    $('#conditionalFields').hide();
                    $('#conditionalFields').find('input').val('');
                }
            });

            // Check if conditional fields have values on page load
            if ($('input[name="payment_mechanism"]').val() || $('input[name="first_payment"]').val() || $('input[name="number_of_installments"]').val() || $('input[name="instalment_amount"]').val()) {
                $('#leaseToOwn').prop('checked', true);
                $('#conditionalFields').show();
            }


            // // Handle the lease-to-own checkbox
            // $('#leaseToOwn').change(function () {
            //     toggleConditionalFields();
            // });
            //
            // // Check the old checkbox state and toggle fields on page load
            // if ($('#leaseToOwn').is(':checked')) {
            //     $('#conditionalFields').show();
            // }

            $(".js-single-single").change(function () {
                var selectedValue = $(this).val();
                if (selectedValue === "addNew") {
                    window.location.href = "{{ route('dashboard.cars.create') }}";
                }
            });
        });

        function toggleConditionalFields() {
            if ($('#leaseToOwn').is(':checked')) {
                $('#conditionalFields').show();
            } else {
                $('#conditionalFields').hide();
                $('#conditionalFields').find('input').val('');
            }
        }
    </script>
@endsection

@section('scripts')
    <script src="{{asset('assets/js/select2.min.js')}}"></script>
@endsection
