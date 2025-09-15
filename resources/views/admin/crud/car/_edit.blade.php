@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('car.update_car') }}" :route="''" :search="''" :import="''"/>
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <hr style="color: navy; size: 3px">
                            <form action="{{route('dashboard.cars.update',$car->id)}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('car.data') }}</h4>
                                <br>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.plate_number') }}" type="type" name="plate_number" :value="$car->plate_number" placeholder="ادخل رقم اللوحة"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.chassis_number') }}" type="type" name="vehicle_chassis_number" :value="$car->vehicle_chassis_number" placeholder="ادخل رقم الهيكل :"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.serial_number') }}" type="type" name="car_serial_number" :value="$car->car_serial_number" placeholder="ادخل  الرقم التسلسلي :"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.purchase_date') }}" type="date" name="the_date_of_purchase" :value="$car->the_date_of_purchase" placeholder="ادخل تاريخ الشراء :"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.purchase_amount') }}" type="type" name="purchase_amount" :value="$car->purchase_amount" placeholder="ادخل مبلغ الشراء :"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.color') }}" type="type" name="color" :value="$car->color" placeholder="ادخل أدخل اللون :"/>
                                </div>

                                <div class="form-group row">
                                    <x-select name="car_type_id" :options="$carTypes" label="{{ __('car.select_car_type') }}" :selectedValue="$selected_carTypes" />
                                    <x-select name="transmission_id" :options="$transmissions" label="{{ __('car.select_transmission') }}" :selectedValue="$selected_transmissions" />
                                    <x-select name="manufacturer_company_id" :options="$manufacturers" label="{{ __('car.select_manufacturer') }}" :selectedValue="$selected_manufacturers" />
                                </div>

                                <div class="form-group row">
                                    <x-select name="car_model_id" :options="$carModels" label="{{ __('car.select_model') }}" :selectedValue="$selected_carModels" />
                                    <x-select name="branch_id" :options="$branches" label="{{ __('car.select_branch') }}" :selectedValue="$selected_branches" />
                                    <x-select-2 name="investor_management_id" :options="$investorManagements" label="{{ __('car.investor_management') }}" :addNewRoute="''" :selectedValue="$selected_investorManagements" />
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.manufacturing_year') }}" type="type" name="manufacturing_year" :value="$car->manufacturing_year" placeholder="ادخل سنة الصنع :"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.counter_number') }}" type="number" name="counter_number" :value="$car->counter_number" placeholder="ادخل رقم العداد :"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.plate_type') }}" type="type" name="plate_type" :value="$car->plate_type" placeholder="ادخل نوع اللوحة :"/>
                                </div>
                                <div class="form-group row">
{{--                                    <x-input attribute="col-sm-4" label="{{ __('car.fuel_type') }}" type="type" name="fuel_type" :value="$car->fuel_type" placeholder="ادخل نوع الوقود :"/>--}}
{{--                                    <x-input attribute="col-sm-4" label="{{ __('car.oil_type') }}" type="ty    pe" name="oil_type" :value="$car->oil_type" placeholder="ادخل نوع الزيت :"/>--}}
                                </div>

                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('car.car_images') }}</h4>
                                <br>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.insurance_image') }}" type="file" name="insurance_photo" value="" placeholder="ادخل صورة التأمين :"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.form_image') }}" type="file" name="form_photo" value="" placeholder="ادخل صورة الاستمارة :"/>
                                </div>
                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('car.current_image') }}</h4>
                                <br>

                                <div class="form-group row">
                                    <label class="col-form-label col-sm-2 text-right">{{ __('car.insurance_image') }}</label>
                                    <div class="col-sm-4">
                                        @if($car->insurance_photo)
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset($car->insurance_photo) }}" alt="Identity Photo" class="img-thumbnail" style="max-width: 200px; margin-right: 10px;">
                                                <button class="btn btn-danger ml-2 delete-image-insurance-photo" data-car-id="{{ $car->id }}">Delete</button>
                                            </div>
                                        @else
                                            <p>{{ __('car.no_image') }}</p>
                                        @endif
                                    </div>

                                    <label class="col-form-label col-sm-2 text-right">{{ __('car.form_image') }}</label>
                                    <div class="col-sm-4">
                                        @if($car->form_photo)
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset($car->form_photo) }}" alt="Identity Photo" class="img-thumbnail" style="max-width: 200px; margin-right: 10px;">
                                                <button class="btn btn-danger ml-2 delete-image-form-photo" data-form-id="{{ $car->id }}">Delete</button>
                                            </div>
                                        @else
                                            <p>{{ __('car.no_image') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('car.rental_details') }}</h4>
                                <br>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.daily_price') }}" type="number" name="rent_daily" :value="$car->rent_daily" placeholder="ادخل السعر اليومي :"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.weekly_price') }}" type="number" name="rent_weekly" :value="$car->rent_weekly" placeholder="ادخل السعر الأسبوعي :"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.monthly_price') }}" type="number" name="rent_monthly" :value="$car->rent_monthly" placeholder="ادخل السعر الشهري :"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.minimum_rent') }}" type="type" name="minimum_rent" :value="$car->minimum_rent" placeholder="ادخل الحد الأدنى للايجار :"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.additional_hourly_rate') }}" type="type" name="additional_hourly_rate" :value="$car->additional_hourly_rate" placeholder="ادخل سعر الساعة الاضافية"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.full_fuel_tank') }}" type="type" name="full_fuel_tank" :value="$car->full_fuel_tank" placeholder="ادخل قيمة خزان الوقود الممتلئ :"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.additional_price_per_kilometer') }}" type="type" name="additional_price_per_kilometer" :value="$car->additional_price_per_kilometer" placeholder="ادخل سعر كلم الاضافي"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.daily_limit_for_km') }}" type="type" name="daily_limit_for_km" :value="$car->daily_limit_for_km" placeholder="ادخل الحد اليومي ل كلم"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.extra_hours') }}" type="type" name="extra_hours" :value="$car->extra_hours" placeholder="ادخل الساعات الاضافية :"/>
                                </div>

                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{__('car.other_details')}}</h4>
                                <br>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.insurance_company') }}" type="type" name="insurance_company" :value="$car->insurance_company" placeholder="ادخل شركة التأمين :"/>
                                    <x-select name="insurance_type_id" :options="$insuranceTypes" label="{{ __('car.select_insurance_type') }}" :selectedValue="$selected_insuranceTypes" />
                                    <x-select name="status" :options="getMaterialStatus()" label="{{ __('car.select_car_status') }}" :selectedValue="$car->status"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.policy_number') }}" type="type" name="policy_number" :value="$car->policy_number" placeholder="ادخل رقم البوليصة :"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.expiry_date') }}" type="date" name="expiry_date" :value="$car->expiry_date" placeholder="ادخل تاريخ الانتهاء :"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.the_form_ends') }}" type="type" name="the_form_ends" :value="$car->the_form_ends" placeholder="ادخل انتهاء الاستمارة و الفحص الدوري :"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.endurance_fees') }}" type="type" name="endurance_fees" :value="$car->endurance_fees" placeholder="ادخل رسوم التحميل :"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.operating_card_number') }}" type="type" name="operating_card_number" :value="$car->operating_card_number" placeholder="ادخل رقم كرت التشغيل :"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.release_date_of_operating_card') }}" type="date" name="release_date_of_operating_card" :value="$car->release_date_of_operating_card" placeholder="ادخل تاريخ اصدار كرت التشيل"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-4" label="{{ __('car.expiry_date_of_operating_card') }}" type="date" name="expiry_date_of_operating_card" :value="$car->expiry_date_of_operating_card" placeholder="ادخل تاريخ انتهاء كرت التشغيل"/>
                                    <x-input attribute="col-sm-4" label="{{ __('car.operating_card_image') }}" type="file" name="operating_card_image" :value="$car->operating_card_image" placeholder="ادخل صورة كرت التشغيل"/>
                                </div>
                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <div class="form-group row">
                                        <label class="col-form-label">{{ __('car.current_operating_card_image') }}</label>
                                        <div class="col-sm-4">
                                            @if($car->operating_card_image)
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ asset($car->operating_card_image) }}" alt="Identity Photo" class="img-thumbnail" style="max-width: 200px; margin-right: 10px;">
                                                    <button class="btn btn-danger ml-2 delete-image-operating-image" data-operating-id="{{ $car->id }}">Delete</button>
                                                </div>
                                            @else
                                                <p>{{__('car.no_image')}}</p>
                                            @endif
                                        </div>

                                </div>
                                <br><br>
                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
                                <br>
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{__('car.car_images')}}</h4>
                                <br>
                                <div class="form-group row">
                                    <label for="example-text-input" class="col-form-label">{{__('car.car_image')}}</label>
                                    <div class="col-sm-4">
                                        <input  name="car_photo[]" class="form-control @error('car_photo') is-invalid @enderror" type="file" multiple>
                                        @error('car_photo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="example-text-input" class="col-form-label col-sm-2 col-form-label">{{__('car.current_image')}}</label>
                                    <div class="col-sm-10">
                                        @foreach($carImages as $image)
                                            <img src="{{ asset($image->image_path)}}" alt="Image" class="img-thumbnail" style="max-width: 200px; margin-right: 10px;">
                                            <button class="btn btn-danger delete-image" data-image-id="{{ $image->id }}">Delete</button>
                                        @endforeach
                                    </div>
                                </div>
                                @include('admin.crud.technical-car._technical-status-edit')
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">{{__('car.press_to_update')}}</button>
                                </div>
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
            $('.delete-image').on('click', function(){
                var imageId = $(this).data('image-id');
                if(confirm("Are you sure you want to delete this image?")) {
                    $.ajax({
                        url: "{{ route('dashboard.items.deleteImage') }}",
                        method: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            image_id: imageId
                        },
                        success: function(response){
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                 }
            });
        });
    </script>
    <script>
        $(document).ready(function(){
            $('.delete-image-insurance-photo').on('click', function(event){
                var carId = $(this).data('car-id');
                if(confirm("Are you sure you want to delete this image?")) {
                    $.ajax({
                        url: "{{ route('dashboard.cars.insurance_photo') }}", // Adjust this route if necessary
                        method: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            car_id: carId
                        },
                        success: function(response){
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            alert('An error occurred while deleting the image.');
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function(){
            $('.delete-image-form-photo').on('click', function(event){
                var carId = $(this).data('form-id');
                if(confirm("Are you sure you want to delete this image?")) {
                    $.ajax({
                        url: "{{ route('dashboard.cars.form_photo') }}", // Adjust this route if necessary
                        method: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            car_id: carId
                        },
                        success: function(response){
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function(){
            $('.delete-image-operating-image').on('click', function(event){
                var carId = $(this).data('operating-id');
                if(confirm("Are you sure you want to delete this image?")) {
                    $.ajax({
                        url: "{{ route('dashboard.cars.operating_image') }}", // Adjust this route if necessary
                        method: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            car_id: carId
                        },
                        success: function(response){
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        });
    </script>
@endsection
