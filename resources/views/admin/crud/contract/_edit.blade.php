@extends('admin.layouts.app')

@section('content')

    <style>
        .custom-select-width {
            width: 100%;
        }
    </style>
    <div class="content">
        <div class="container-fluid">
            <x-nav title="تعديل عقد تأجير" :search="''" :route="''" :import="''" />

            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.contracts.update', $contractRent->id)}}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <!-- Contract ID Field -->


{{--                                            <div class="form-group row">--}}
{{--                                                <label for="contract_id" class="col-form-label col-sm-2">رقم العقد : </label>--}}
{{--                                                <div class="col-sm-4">--}}
{{--                                                    <select id="vehicle_rent_id" name="vehicle_rent_id" class="single-select" style="width: 100%;">--}}
{{--                                                        <option value="" selected disabled>اختر رقم العقد</option>--}}
{{--                                                        @foreach($rentIDs as $rentID)--}}
{{--                                                            <option value="{{$rentID->id}}" {{ $selectRentId == $rentID->id ? 'selected' : '' }}>{{$rentID->id}}</option>--}}
{{--                                                        @endforeach--}}
{{--                                                    </select>--}}
{{--                                                    @error('vehicle_rent_id')--}}
{{--                                                    <span class="invalid-feedback" role="alert">--}}
{{--                                                    <strong>{{ $message }}</strong>--}}
{{--                                                </span>--}}
{{--                                                    @enderror--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                            <div style="width: 100%;">--}}
{{--                                                <hr style="border-color: darkblue; border-width: 2px; width: 100%; margin-top: 5vh;">--}}
{{--                                            </div>--}}
                                            <!-- Existing Fields in Pairs -->
                                            <div class="form-group row">
                                                <label for="agent_name" class="col-form-label col-sm-2">اسم العميل : </label>
                                                <div class="col-sm-2">
                                                    <span id="agent_name_span">{{  is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->user->name : $contractRent->vehicleRent->user->name}}</span>
{{--                                                    <input id="agent_name" name="agent_name" type="hidden">--}}
                                                </div>

                                                <label for="car_type" class="col-form-label col-sm-2">نوع المركبة : </label>
                                                <div class="col-sm-2">
                                                    <span id="car_type_span">{{   is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->carType->name : $contractRent->vehicleRent->car->carType->name }}</span>
{{--                                                    <input id="car_type" name="car_type" type="hidden">--}}
                                                </div>

                                                <label for="car_serial_number" class="col-form-label col-sm-2">الرقم التسلسلي : </label>
                                                <div class="col-sm-2">
                                                    <span id="car_serial_number_span">{{  is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->car_serial_number : $contractRent->vehicleRent->car->car_serial_number}}</span>
{{--                                                    <input id="car_serial_number" name="car_serial_number" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">

                                                <label for="plate_number" class="col-form-label col-sm-2">رقم اللوحة : </label>
                                                <div class="col-sm-2">
                                                    <span id="plate_number_span">{{  is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->plate_number : $contractRent->vehicleRent->car->plate_number}}</span>
{{--                                                    <input id="plate_number" name="plate_number" type="hidden">--}}
                                                </div>

                                                <label for="start_rent_date" class="col-form-label col-sm-2">تاريخ الابرام : </label>
                                                <div class="col-sm-2">
                                                    <span id="start_rent_date_span">{{ $contractRent->start_rent_date}}</span>
{{--                                                    <input id="start_rent_date" name="start_rent_date" type="hidden">--}}
                                                </div>

                                                <label for="expired_rent_date" class="col-form-label col-sm-2">تاريخ الاعادة : </label>
                                                <div class="col-sm-2">
                                                    <span id="expired_rent_date_span">{{ $contractRent->expired_rent_date}}</span>
{{--                                                    <input id="expired_rent_date" name="expired_rent_date" type="hidden">--}}
                                                </div>

                                            </div>

                                            <div class="form-group row">
                                                <label for="driver_name" class="col-form-label col-sm-2">اسم السائق : </label>
                                                <div class="col-sm-2">
                                                    <span id="driver_name_span">{{  is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->driver->name : $contractRent->vehicleRent->driver->name}}</span>
{{--                                                    <input id="driver_name" name="driver_name" type="hidden">--}}
                                                </div>

                                                <label for="payment_mechanism" class="col-form-label col-sm-2">آلية الدفع : </label>
                                                <div class="col-sm-2">
                                                    <span id="payment_mechanism_span">{{  is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->payment_mechanism : $contractRent->vehicleRent->payment_mechanism}}</span>
{{--                                                    <input id="payment_mechanism" name="payment_mechanism" type="hidden">--}}
                                                </div>

                                                <label for="first_payment" class="col-form-label col-sm-2">الدفعة الأولى : </label>
                                                <div class="col-sm-2">
                                                    <span id="first_payment_span">{{   is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->advanced_amount : $contractRent->vehicleRent->advanced_amount}}</span>
{{--                                                    <input id="first_payment" name="first_payment" type="hidden">--}}
                                                </div>

                                            </div>

                                            <div class="form-group row">
                                                <label for="number_of_installments" class="col-form-label col-sm-2">عدد الأقساط : </label>
                                                <div class="col-sm-2">
                                                    <span id="number_of_installments_span">{{  is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->number_of_installments : $contractRent->vehicleRent->number_of_installments}}</span>
{{--                                                    <input id="number_of_installments" name="number_of_installments" type="hidden">--}}
                                                </div>

                                                <label for="instalment_amount" class="col-form-label col-sm-2">مبلغ القسط : </label>
                                                <div class="col-sm-2">
                                                    <span id="instalment_amount_span">{{  is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->instalment_amount : $contractRent->vehicleRent->instalment_amount}}</span>
{{--                                                    <input id="instalment_amount" name="instalment_amount" type="hidden">--}}
                                                </div>

                                                <label for="fuel_type" class="col-form-label col-sm-2">نوع الوقود : </label>
                                                <div class="col-sm-2">
                                                    <span id="fuel_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->fuel_type : $contractRent->vehicleRent->car->vehicleCheckRecord->fuel_type}}</span>
{{--                                                    <input id="fuel_type" name="fuel_type" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="meter_reading" class="col-form-label col-sm-2">قراءة العداد : </label>
                                                <div class="col-sm-2">
                                                    <span id="meter_reading_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->meter_reading : $contractRent->vehicleRent->car->vehicleCheckRecord->meter_reading}}</span>
{{--                                                    <input id="meter_reading" name="meter_reading" type="hidden">--}}
                                                </div>

                                                <label for="oil_type" class="col-form-label col-sm-2">نوع الزيت : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->oil_type : $contractRent->vehicleRent->car->vehicleCheckRecord->oil_type}}</span>
{{--                                                    <input id="oil_type" name="oil_type" type="hidden">--}}
                                                </div>

                                                <label for="reflective_triangle_availability" class="col-form-label col-sm-2">توفر مثلث عاكس : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->reflective_triangle_availability : $contractRent->vehicleRent->car->vehicleCheckRecord->reflective_triangle_availability}}</span>
{{--                                                    <input id="reflective_triangle_availability" name="reflective_triangle_availability" type="hidden">--}}
                                                </div>

                                            </div>

                                            <div class="form-group row">

                                                <label for="fire_extinguisher_availability" class="col-form-label col-sm-2">توفر طفاية حريق : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->fire_extinguisher_availability : $contractRent->vehicleRent->car->vehicleCheckRecord->fire_extinguisher_availability}}</span>
{{--                                                    <input id="fire_extinguisher_availability" name="fire_extinguisher_availability" type="hidden">--}}
                                                </div>

                                                <label for="interior_screen_status" class="col-form-label col-sm-2">حالة الشاشة الداخلية : </label>
                                                <div class="col-sm-2">
                                                <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->interior_screen_status : $contractRent->vehicleRent->car->vehicleCheckRecord->interior_screen_status}}</span>
{{--                                                    <input id="interior_screen_status" name="interior_screen_status" type="hidden">--}}
                                                </div>

                                                <label for="interior_upholstery_status" class="col-form-label col-sm-2">حالة التنجيد الداخلي : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->interior_upholstery_status : $contractRent->vehicleRent->car->vehicleCheckRecord->interior_upholstery_status}}</span>
{{--                                                    <input id="interior_upholstery_status" name="interior_upholstery_status" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="tire_status" class="col-form-label col-sm-2">حالة الإطارات : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->tire_status : $contractRent->vehicleRent->car->vehicleCheckRecord->tire_status}}</span>
{{--                                                    <input id="tire_status" name="tire_status" type="hidden">--}}
                                                </div>

                                                <label for="first_aid_kit_status" class="col-form-label col-sm-2">حالة حقيبة الإسعافات الأولية : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->first_aid_kit_status : $contractRent->vehicleRent->car->vehicleCheckRecord->first_aid_kit_status}}</span>
{{--                                                    <input id="first_aid_kit_status" name="first_aid_kit_status" type="hidden">--}}
                                                </div>

                                                <label for="amount_of_fuel_available" class="col-form-label col-sm-2">كمية الوقود المتوفرة : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->amount_of_fuel_available : $contractRent->vehicleRent->car->vehicleCheckRecord->amount_of_fuel_available}}</span>
{{--                                                    <input id="amount_of_fuel_available" name="amount_of_fuel_available" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="recall_date" class="col-form-label col-sm-2">تاريخ الاستدعاء : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->recall_date : $contractRent->vehicleRent->car->vehicleCheckRecord->recall_date}}</span>
{{--                                                    <input id="recall_date" name="recall_date" type="hidden">--}}
                                                </div>

                                                <label for="oil_change_date" class="col-form-label col-sm-2">تاريخ تغيير الزيت : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->oil_change_date : $contractRent->vehicleRent->car->vehicleCheckRecord->oil_change_date}}</span>
{{--                                                    <input id="oil_change_date" name="oil_change_date" type="hidden">--}}
                                                </div>

                                                <label for="air_status" class="col-form-label col-sm-2">حالة الهواء : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->air_status : $contractRent->vehicleRent->car->vehicleCheckRecord->air_status}}</span>
{{--                                                    <input id="air_status" name="air_status" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="radio_recorder_status" class="col-form-label col-sm-2">حالة المسجل/الراديو : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->radio_recorder_status : $contractRent->vehicleRent->car->vehicleCheckRecord->radio_recorder_status}}</span>
{{--                                                    <input id="radio_recorder_status" name="radio_recorder_status" type="hidden">--}}
                                                </div>

                                                <label for="speedometer_status" class="col-form-label col-sm-2">حالة عداد السرعة : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->speedometer_status : $contractRent->vehicleRent->car->vehicleCheckRecord->speedometer_status}}</span>
{{--                                                    <input id="speedometer_status" name="speedometer_status" type="hidden">--}}
                                                </div>

                                                <label for="cover_equipment" class="col-form-label col-sm-2">معدات الغطاء : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->cover_equipment : $contractRent->vehicleRent->car->vehicleCheckRecord->cover_equipment}}</span>
{{--                                                    <input id="cover_equipment" name="cover_equipment" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">

                                                <label for="spare_wheel_status" class="col-form-label col-sm-2">حالة العجلة الاحتياطية : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->spare_wheel_status : $contractRent->vehicleRent->car->vehicleCheckRecord->spare_wheel_status}}</span>
{{--                                                    <input id="spare_wheel_status" name="spare_wheel_status" type="hidden">--}}
                                                </div>

                                                <label for="key_status" class="col-form-label col-sm-2">حالة المفتاح : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->key_status : $contractRent->vehicleRent->car->vehicleCheckRecord->key_status}}</span>
{{--                                                    <input id="key_status" name="key_status" type="hidden">--}}
                                                </div>

                                                <label for="technical_status" class="col-form-label col-sm-2">الحالة الفنية : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->technical_status : $contractRent->vehicleRent->car->vehicleCheckRecord->technical_status}}</span>
{{--                                                    <input id="technical_status" name="technical_status" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="note_one" class="col-form-label col-sm-2">ملاحظة 1 : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->note_one : $contractRent->vehicleRent->car->vehicleCheckRecord->note_one}}</span>
{{--                                                    <input id="note_one" name="note_one" type="hidden">--}}
                                                </div>

                                                <label for="note_two" class="col-form-label col-sm-2">ملاحظة 2 : </label>
                                                <div class="col-sm-2">
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->note_two : $contractRent->vehicleRent->car->vehicleCheckRecord->note_two}}</span>
{{--                                                    <input id="note_two" name="note_two" type="hidden">--}}
                                                </div>
                                            </div>

{{--                                            <div style="width: 100%; text-align: center;">--}}
{{--                                                <hr style="border-color: darkblue; border-width: 2px; width: 50%; margin-top: 5vh; text-align: center;">--}}
{{--                                            </div>--}}

                                            <div style="width: 100%; text-align: center;">
                                                <hr style="border-color: darkblue; border-width: 2px; width: 100%; margin-top: 5vh; text-align: center;">
                                            </div>

                                            @if($customerFollowUps)
                                                @foreach($customerFollowUps as $index => $customerFollowUp)
                                                    <label class="col-sm-10 col-form-label" style="color: black; size: 20px;">
                                                        متابعة العميل رقم {{ $loop->iteration }}
                                                    </label>

                                                    <div class="form-group row">

                                                        <label for="spare_wheel_status" class="col-form-label col-sm-2">اسم الموظف :</label>
                                                        <div class="col-sm-2">
                                                            <p>{{$customerFollowUp->employee_name}}</p>
                                                        </div>

                                                        <label for="key_status" class="col-form-label col-sm-2">نوع الاتصال :</label>
                                                        <div class="col-sm-2">
                                                            <p>{{$customerFollowUp->communication_type}}</p>
                                                        </div>

                                                        <label for="technical_status" class="col-form-label col-sm-2">تاريخ الاتصال :</label>
                                                        <div class="col-sm-2">
                                                            <p>{{$customerFollowUp->communication_date}}</p>
                                                        </div>

                                                        <label for="technical_status" class="col-form-label col-sm-2">تاريخ الدفعة :</label>
                                                        <div class="col-sm-2">
                                                            <p>{{$customerFollowUp->payment_date}}</p>
                                                        </div>
                                                    </div>

                                                    <div style="width: 100%; text-align: center;">
                                                        <hr style="border-color: darkblue; border-width: 2px; width: 50%; margin-top: 5vh; text-align: center;">
                                                    </div>

                                                    <div class="form-group row">
                                                        <label for="notes" class="col-form-label col-sm-3">الملاحظات :</label>
                                                        <div class="col-sm-3">
                                                            <p>{{$customerFollowUp->notes}}</p>
                                                        </div>

                                                        <label for="customer_response" class="col-form-label col-sm-3">ادخل رد العميل :</label>
                                                        <div class="col-sm-3">
                                                            <p>{{$customerFollowUp->customer_response}}</p>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <div class="col-sm-4">
                                                            @if($customerFollowUp->paid == 1)
                                                                <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">
                                                                    <div class="form-check">
                                                                        <input  type="checkbox" class="form-check-input custom-checkbox" id="paid" name="paid" value="1" style="width: 18px; height: 24px;"
                                                                                {{ $customerFollowUp->paid == 1 ? 'checked' : '' }}>
                                                                    </div>
                                                                    <label for="paid" class="col-form-label" style="margin-right: 25px;">إذا كان مدفوعا ستكون العلامة محددة</label>
                                                                </div>
                                                            @endif
                                                        </div>

                                                        <div class="col-sm-4">
                                                            @if( !is_null($customerFollowUp->payment_amount) || !is_null($customerFollowUp->payment_type) )
                                                                <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">
                                                                    <div class="form-check">
                                                                        <input  type="checkbox" class="form-check-input custom-checkbox" id="show_additional_fields_checkbox" name="" style="width: 18px; height: 24px;"
                                                                                {{ !is_null($customerFollowUp->payment_amount) || !is_null($customerFollowUp->payment_type) ? 'checked' : '' }}>
                                                                    </div>
                                                                    <label for="show_additional_fields_checkbox" class="col-form-label" style="margin-right: 25px;">هل تريد إضافة مبلغ وتفاصيل المخالفة؟</label>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>


                                                    <!-- Additional fields that will be conditionally shown -->
                                                    <div id="additional_fields" style="{{ !is_null($customerFollowUp->payment_amount) || !is_null($customerFollowUp->payment_type) ? '' : 'display: none;' }}">
                                                        <div class="form-group row">
                                                            <label class="col-sm-2 col-form-label">نوع المخالفة أو الغرامة</label>
                                                            <div class="col-sm-2">
                                                                <p>{{ $customerFollowUp->payment_type}}</p>
                                                            </div>
                                                            <label for="driver_name" class="col-form-label col-sm-2">مبلغ الدفعة :</label>
                                                            <div class="col-sm-2">
                                                                <p>{{ $customerFollowUp->payment_amount}}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div style="width: 100%; text-align: center;">
                                                        <hr style="border-color: darkblue; border-width: 2px; width: 100%; margin-top: 5vh; text-align: center;">
                                                    </div>
                                                @endforeach
                                            @endif

{{--                                            <div class="form-group row">--}}

{{--                                                <label for="spare_wheel_status" class="col-form-label col-sm-2">اسم الموظف :</label>--}}
{{--                                                <div class="col-sm-2">--}}
{{--                                                    <span id="spare_wheel_status_span"></span>--}}
{{--                                                    <input name="employee_name" value="{{$contractRent->employee_name}}" type="text" placeholder="ادخل اسم الموظف">--}}
{{--                                                </div>--}}

{{--                                                <label for="key_status" class="col-form-label col-sm-2">نوع الاتصال :</label>--}}
{{--                                                <div class="col-sm-2">--}}
{{--                                                    <span id="key_status_span"></span>--}}
{{--                                                    <input name="communication_type" value="{{$contractRent->communication_type}}" type="text" placeholder="ادخل نوع الاتصال">--}}
{{--                                                </div>--}}

{{--                                                <label for="technical_status" class="col-form-label col-sm-2">تاريخ الاتصال :</label>--}}
{{--                                                <div class="col-sm-2">--}}
{{--                                                    <span id="technical_status_span"></span>--}}
{{--                                                    <input name="communication_date" type="date" value="{{$contractRent->communication_date}}">--}}
{{--                                                </div>--}}

{{--                                                <label for="technical_status" class="col-form-label col-sm-2">تاريخ الدفعة :</label>--}}
{{--                                                <div class="col-sm-2">--}}
{{--                                                    <span id="technical_status_span"></span>--}}
{{--                                                    <input name="payment_date" type="date" value="{{ $contractRent->payment_date }}">--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                            <div style="width: 100%; text-align: center;">--}}
{{--                                                <hr style="border-color: darkblue; border-width: 2px; width: 50%; margin-top: 5vh; text-align: center;">--}}
{{--                                            </div>--}}

{{--                                            <div class="form-group row">--}}
{{--                                                <div class="col-sm-6">--}}
{{--                                                    <label for="notes" class="col-form-label">الملاحظات :</label>--}}
{{--                                                    <textarea id="notes" name="notes" class="form-control" rows="7">{{$contractRent->notes}}</textarea>--}}
{{--                                                </div>--}}

{{--                                                <div class="col-sm-6">--}}
{{--                                                    <label for="customer_response" class="col-form-label">ادخل رد العميل :</label>--}}
{{--                                                    <textarea id="customer_response" name="customer_response" class="form-control" rows="7">{{$contractRent->customer_response}}</textarea>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                            <div style="width: 100%; text-align: center;">--}}
{{--                                                <hr style="border-color: darkblue; border-width: 2px; width: 50%; margin-top: 5vh; text-align: center;">--}}
{{--                                            </div>--}}

{{--                                            <div class="form-group row">--}}
{{--                                                <div class="col-sm-4">--}}
{{--                                                    <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">--}}
{{--                                                        <div class="form-check">--}}
{{--                                                            <input  type="checkbox" class="form-check-input custom-checkbox" id="paid" name="paid" value="1" style="width: 18px; height: 24px;"--}}
{{--                                                                {{ $contractRent->paid == 1 ? 'checked' : '' }}>--}}
{{--                                                        </div>--}}
{{--                                                        <label for="paid" class="col-form-label" style="margin-right: 25px;">إذا كان مدفوعا قم بتحديد العلامة</label>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

{{--                                                <div class="col-sm-4">--}}
{{--                                                    <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">--}}
{{--                                                        <div class="form-check">--}}
{{--                                                            <input  type="checkbox" class="form-check-input custom-checkbox" id="show_additional_fields_checkbox" name="" style="width: 18px; height: 24px;"--}}
{{--                                                                {{ !is_null($contractRent->payment_amount) || !is_null($contractRent->payment_type) ? 'checked' : '' }}>--}}
{{--                                                        </div>--}}
{{--                                                        <label for="show_additional_fields_checkbox" class="col-form-label" style="margin-right: 25px;">هل تريد إضافة مبلغ وتفاصيل المخالفة؟</label>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                            <!-- Additional fields that will be conditionally shown -->--}}
{{--                                            <div id="additional_fields" style="{{ !is_null($contractRent->payment_amount) || !is_null($contractRent->payment_type) ? '' : 'display: none;' }}">--}}
{{--                                                <div class="form-group row">--}}
{{--                                                    <label class="col-sm-2 col-form-label">نوع المخالفة أو الغرامة</label>--}}
{{--                                                    <div class="col-sm-2">--}}
{{--                                                        <select name="payment_type" class="form-control">--}}
{{--                                                            <option value="">اختر نوع المخالفة</option>--}}
{{--                                                            <option value="Traffic violations" {{ $contractRent->payment_type == 'Traffic violations' ? 'selected' : '' }}>مخالفات مرورية</option>--}}
{{--                                                            <option value="fines" {{ $contractRent->payment_type == 'fines' ? 'selected' : '' }}>غرامات</option>--}}
{{--                                                        </select>--}}
{{--                                                    </div>--}}

{{--                                                    <label for="driver_name" class="col-form-label col-sm-2">مبلغ الدفعة :</label>--}}
{{--                                                    <div class="col-sm-2">--}}
{{--                                                        <span id="driver_name_span"></span>--}}
{{--                                                        <input id="payment_amount" value="{{$contractRent->payment_amount}}" name="payment_amount" type="text" placeholder="ادخل مبلغ الدفعة">--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                            <div style="width: 100%; text-align: center;">--}}
{{--                                                <hr style="border-color: darkblue; border-width: 2px; width: 50%; margin-top: 5vh; text-align: center;">--}}
{{--                                            </div>--}}

                                            <!-- New Select Field for Contract Status -->
                                            <div class="form-group row">
                                                <label class="col-sm-10 col-form-label">إمكانية التعديل على العقد</label>
                                                <div class="col-sm-10">
                                                    <select name="status" id="contract_status" class="form-control">
                                                        <option value="">اختر حالة العقد</option>
                                                        @if( $contractRent->status == 'suspension' || $contractRent->status == 'extension' || $contractRent->status == 'closure of the contract' )
                                                        <option value="opened" {{ $contractRent->status == 'opened' ? 'selected' : '' }} >مفتوح</option>
                                                        @endif
                                                        <option value="suspension" {{ $contractRent->status == 'suspension' ? 'selected' : '' }} >تعليق</option>
                                                        <option value="extension" {{ $contractRent->status == 'extension' ? 'selected' : '' }} >تمديد</option>
                                                        <option value="closure of the contract" {{ $contractRent->status == 'closure of the contract' ? 'selected' : '' }} >إغلاق العقد</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Conditional Radio Button Section -->
                                            <div id="closure_options" style="{{ $contractRent->status == 'closure of the contract' ? '' : 'display: none;' }}">
                                                <div class="form-group row">
                                                    <label class="col-sm-10 col-form-label">إذا اخترت إغلاق العقد، اختر أحد الخيارات التالية:</label>
                                                    <div class="col-sm-10">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="closure_choice" value="Pay the full amount" id="pay_full" {{ $contractRent->closure_choice == 'Pay the full amount' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="pay_full" style="margin-right: 25px;"> <!-- Adjust margin here -->
                                                                دفع المبلغ الكامل
                                                            </label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="closure_choice" value="Transfer to debt with notes" id="transfer_debt" {{ $contractRent->closure_choice == 'Transfer to debt with notes' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="transfer_debt" style="margin-right: 25px;"> <!-- Adjust margin here -->
                                                                تحويل إلى دين مع ملاحظات
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Textarea for Debt Notes -->
                                                <div id="debt_notes_section" class="form-group row" style="{{ $contractRent->closure_choice == 'Transfer to debt with notes' ? '' : 'display: none;' }}">
                                                    <x-textarea attribute="col-sm-10" label="أضف ملاحظات الدين:" :value="$contractRent->debt_notes" name="debt_notes" placeholder="ادخل ملاحظات الدين"/>
                                                </div>
                                            </div>


                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light">تعديل العقد</button>
                                            </div>
                                        </form>

                                    </div>
                                </div> <!-- end row -->

                            </div>
                        </div>
                    </div> <!-- end col -->
                </div>
            </div>
            <!-- container-fluid -->
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <script>
            $(document).ready(function() {
                $('#vehicle_rent_id').on('change', function() {
                    var contractId = $(this).val();

                    if (contractId) {
                        $.ajax({
                            url: '{{ url("dashboard/contracts/get-contract-data") }}/' + contractId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                // Populate fields with the data from the response
                                $('#agent_name_span').text(data.user_name);
                                $('#agent_name').val(data.user_name);

                                $('#car_type_span').text(data.car_type);
                                $('#car_type').val(data.car_type);

                                $('#car_serial_number_span').text(data.car_serial_number);
                                $('#car_serial_number').val(data.car_serial_number);

                                $('#plate_number_span').text(data.plate_number);
                                $('#plate_number').val(data.plate_number);

                                $('#start_rent_date_span').text(data.start_rent_date);
                                $('#start_rent_date').val(data.start_rent_date);

                                $('#expired_rent_date_span').text(data.expired_rent_date);
                                $('#expired_rent_date').val(data.expired_rent_date);

                                $('#driver_name_span').text(data.driver_name);
                                $('#driver_name').val(data.driver_name);

                                $('#payment_mechanism_span').text(data.payment_mechanism);
                                $('#payment_mechanism').val(data.payment_mechanism);

                                $('#first_payment_span').text(data.first_payment);
                                $('#first_payment').val(data.first_payment);

                                $('#number_of_installments_span').text(data.number_of_installments);
                                $('#number_of_installments').val(data.number_of_installments);

                                $('#instalment_amount_span').text(data.instalment_amount);
                                $('#instalment_amount').val(data.instalment_amount);

                                $('#fuel_type_span').text(data.fuel_type);
                                $('#fuel_type').val(data.fuel_type);

                                $('#meter_reading_span').text(data.meter_reading);
                                $('#meter_reading').val(data.meter_reading);

                                $('#oil_type_span').text(data.oil_type);
                                $('#oil_type').val(data.oil_type);

                                $('#reflective_triangle_availability_span').text(data.reflective_triangle_availability);
                                $('#reflective_triangle_availability').val(data.reflective_triangle_availability);

                                $('#fire_extinguisher_availability_span').text(data.fire_extinguisher_availability);
                                $('#fire_extinguisher_availability').val(data.fire_extinguisher_availability);

                                $('#interior_screen_status_span').text(data.interior_screen_status);
                                $('#interior_screen_status').val(data.interior_screen_status);

                                $('#interior_upholstery_status_span').text(data.interior_upholstery_status);
                                $('#interior_upholstery_status').val(data.interior_upholstery_status);

                                $('#tire_status_span').text(data.tire_status);
                                $('#tire_status').val(data.tire_status);

                                $('#first_aid_kit_status_span').text(data.first_aid_kit_status);
                                $('#first_aid_kit_status').val(data.first_aid_kit_status);

                                $('#amount_of_fuel_available_span').text(data.amount_of_fuel_available);
                                $('#amount_of_fuel_available').val(data.amount_of_fuel_available);

                                $('#recall_date_span').text(data.recall_date);
                                $('#recall_date').val(data.recall_date);

                                $('#oil_change_date_span').text(data.oil_change_date);
                                $('#oil_change_date').val(data.oil_change_date);

                                $('#air_status_span').text(data.air_status);
                                $('#air_status').val(data.air_status);

                                $('#radio_recorder_status_span').text(data.radio_recorder_status);
                                $('#radio_recorder_status').val(data.radio_recorder_status);

                                $('#speedometer_status_span').text(data.speedometer_status);
                                $('#speedometer_status').val(data.speedometer_status);

                                $('#cover_equipment_span').text(data.cover_equipment);
                                $('#cover_equipment').val(data.cover_equipment);

                                $('#spare_wheel_status_span').text(data.spare_wheel_status);
                                $('#spare_wheel_status').val(data.spare_wheel_status);

                                $('#key_status_span').text(data.key_status);
                                $('#key_status').val(data.key_status);

                                $('#technical_status_span').text(data.technical_status);
                                $('#technical_status').val(data.technical_status);

                                $('#note_one_span').text(data.note_one);
                                $('#note_one').val(data.note_one);

                                $('#note_two_span').text(data.note_two);
                                $('#note_two').val(data.note_two);

                                $('#notes').text(data.notes);
                            }
                        });
                    }
                    else {
                        // Clear all fields if no contract is selected
                        $('#agent_name_span').text('');
                        $('#agent_name').val('');

                        $('#car_type_span').text('');
                        $('#car_type').val('');

                        $('#car_serial_number_span').text('');
                        $('#car_serial_number').val('');

                        $('#plate_number_span').text('');
                        $('#plate_number').val('');

                        $('#start_rent_date_span').text('');
                        $('#start_rent_date').val('');

                        $('#expired_rent_date_span').text('');
                        $('#expired_rent_date').val('');

                        $('#driver_name_span').text('');
                        $('#driver_name').val('');

                        $('#payment_mechanism_span').text('');
                        $('#payment_mechanism').val('');

                        $('#first_payment_span').text('');
                        $('#first_payment').val('');

                        $('#number_of_installments_span').text('');
                        $('#number_of_installments').val('');

                        $('#instalment_amount_span').text('');
                        $('#instalment_amount').val('');

                        $('#fuel_type_span').text('');
                        $('#fuel_type').val('');

                        $('#meter_reading_span').text('');
                        $('#meter_reading').val('');

                        $('#oil_type_span').text('');
                        $('#oil_type').val('');

                        $('#reflective_triangle_availability_span').text('');
                        $('#reflective_triangle_availability').val('');

                        $('#fire_extinguisher_availability_span').text('');
                        $('#fire_extinguisher_availability').val('');

                        $('#interior_screen_status_span').text('');
                        $('#interior_screen_status').val('');

                        $('#interior_upholstery_status_span').text('');
                        $('#interior_upholstery_status').val('');

                        $('#tire_status_span').text('');
                        $('#tire_status').val('');

                        $('#first_aid_kit_status_span').text('');
                        $('#first_aid_kit_status').val('');

                        $('#amount_of_fuel_available_span').text('');
                        $('#amount_of_fuel_available').val('');

                        $('#recall_date_span').text('');
                        $('#recall_date').val('');

                        $('#oil_change_date_span').text('');
                        $('#oil_change_date').val('');

                        $('#air_status_span').text('');
                        $('#air_status').val('');

                        $('#radio_recorder_status_span').text('');
                        $('#radio_recorder_status').val('');

                        $('#speedometer_status_span').text('');
                        $('#speedometer_status').val('');

                        $('#cover_equipment_span').text('');
                        $('#cover_equipment').val('');

                        $('#spare_wheel_status_span').text('');
                        $('#spare_wheel_status').val('');

                        $('#key_status_span').text('');
                        $('#key_status').val('');

                        $('#technical_status_span').text('');
                        $('#technical_status').val('');

                        $('#note_one_span').text('');
                        $('#note_one').val('');

                        $('#note_two_span').text('');
                        $('#note_two').val('');

                        $('#notes').text('');
                    }
                });
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // const showAdditionalFieldsCheckbox = document.getElementById('show_additional_fields_checkbox');
                const additionalFieldsDiv = document.getElementById('additional_fields');
                const debtNotesSection = document.getElementById('debt_notes_section');
                const contractStatusSelect = document.getElementById('contract_status');
                const closureOptionsDiv = document.getElementById('closure_options');
                const transferDebtRadio = document.getElementById('transfer_debt');

                // const paymentTypeSelect = document.querySelector('select[name="payment_type"]');
                // const paymentAmountInput = document.getElementById('payment_amount');

                // showAdditionalFieldsCheckbox.addEventListener('change', function () {
                //     if (this.checked) {
                //         additionalFieldsDiv.style.display = 'block';
                //     }
                //     else {
                //         additionalFieldsDiv.style.display = 'none';
                //         // Reset the payment fields
                //         paymentTypeSelect.value = ''; // Reset dropdown selection
                //         paymentAmountInput.value = ''; // Clear input field
                //     }
                // });

                // Ensure checkbox resets the fields when unselected
                // const resetFields = () => {
                //     paymentTypeSelect.value = '';
                //     paymentAmountInput.value = '';
                // };

                // Optional: Call resetFields when page loads (if needed)
                // resetFields();

                // Toggle closure options
                contractStatusSelect.addEventListener('change', function () {
                    if (this.value === 'closure of the contract') {
                        closureOptionsDiv.style.display = 'block';
                    } else {
                        closureOptionsDiv.style.display = 'none';
                        debtNotesSection.style.display = 'none'; // Hide debt notes if closure is not selected
                    }
                });

                // Toggle debt notes textarea based on closure choice
                transferDebtRadio.addEventListener('change', function () {
                    if (this.checked) {
                        debtNotesSection.style.display = 'block';
                    }
                });

                // Handle the other radio option to hide the debt notes
                document.getElementById('pay_full').addEventListener('change', function () {
                    if (this.checked) {
                        debtNotesSection.style.display = 'none';
                    }
                });
            });
        </script>
@endsection

