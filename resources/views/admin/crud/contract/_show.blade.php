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
                                        <form action="" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <!-- Contract ID Field -->


                                            <div class="form-group row">
                                                <div class="col-sm-4">
                                                    <label for="contract_id" class="col-form-label">رقم العقد : </label>
                                                    <p style="font-size: 30px;">
                                                        {{ is_null($contractRent->vehicle_rent_id) ? $contractRent->company_rent_id :  $contractRent->vehicle_rent_id }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div style="width: 100%;">
                                                <hr style="border-color: darkblue; border-width: 2px; width: 100%; margin-top: 5vh;">
                                            </div>
                                            <!-- Existing Fields in Pairs -->
                                            <div class="form-group row">
                                                <label for="agent_name" class="col-form-label col-sm-2">اسم العميل : </label>
                                                <div class="col-sm-2">
                                                    <span id="agent_name_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->user->name : $contractRent->vehicleRent->user->name}}</span>
                                                    {{--                                                    <input id="agent_name" name="agent_name" type="hidden">--}}
                                                </div>

                                                <label for="car_type" class="col-form-label col-sm-2">نوع المركبة : </label>
                                                <div class="col-sm-2">
                                                    <span id="car_type_span">{{  is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->carType->name : $contractRent->vehicleRent->car->carType->name }}</span>
                                                    {{--                                                    <input id="car_type" name="car_type" type="hidden">--}}
                                                </div>

                                                <label for="car_serial_number" class="col-form-label col-sm-2">الرقم التسلسلي : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="car_serial_number_span">{{ $contractRent->vehicleRent->car->car_serial_number}}</span>--}}
                                                    <span id="car_serial_number_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->car_serial_number : $contractRent->vehicleRent->car->car_serial_number}}</span>
                                                    {{--                                                    <input id="car_serial_number" name="car_serial_number" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">

                                                <label for="plate_number" class="col-form-label col-sm-2">رقم اللوحة : </label>
                                                <div class="col-sm-2">
                                                    <span id="plate_number_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->plate_number : $contractRent->vehicleRent->car->plate_number}}</span>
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
{{--                                                    <span id="driver_name_span">{{ $contractRent->vehicleRent->driver->name}}</span>--}}
                                                    <span id="driver_name_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->driver->name : $contractRent->vehicleRent->driver->name}}</span>
                                                    {{--                                                    <input id="driver_name" name="driver_name" type="hidden">--}}
                                                </div>

                                                <label for="payment_mechanism" class="col-form-label col-sm-2">آلية الدفع : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="payment_mechanism_span">{{ $contractRent->vehicleRent->payment_mechanism}}</span>--}}
                                                    <span id="payment_mechanism_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->payment_mechanism : $contractRent->vehicleRent->payment_mechanism}}</span>
                                                    {{--                                                    <input id="payment_mechanism" name="payment_mechanism" type="hidden">--}}
                                                </div>

                                                <label for="first_payment" class="col-form-label col-sm-2">الدفعة الأولى : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="first_payment_span">{{ $contractRent->vehicleRent->first_payment}}</span>--}}
                                                    <span id="first_payment_span">{{  is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->advanced_amount : $contractRent->vehicleRent->advanced_amount}}</span>
                                                    {{--                                                    <input id="first_payment" name="first_payment" type="hidden">--}}
                                                </div>

                                            </div>

                                            <div class="form-group row">
                                                <label for="number_of_installments" class="col-form-label col-sm-2">عدد الأقساط : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="number_of_installments_span">{{ $contractRent->vehicleRent->number_of_installments}}</span>--}}
                                                    <span id="number_of_installments_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->number_of_installments : $contractRent->vehicleRent->number_of_installments}}</span>
                                                    {{--                                                    <input id="number_of_installments" name="number_of_installments" type="hidden">--}}
                                                </div>

                                                <label for="instalment_amount" class="col-form-label col-sm-2">مبلغ القسط : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="instalment_amount_span">{{ $contractRent->vehicleRent->instalment_amount}}</span>--}}
                                                    <span id="instalment_amount_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->instalment_amount : $contractRent->vehicleRent->instalment_amount}}</span>
                                                    {{--                                                    <input id="instalment_amount" name="instalment_amount" type="hidden">--}}
                                                </div>

                                                <label for="fuel_type" class="col-form-label col-sm-2">نوع الوقود : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="fuel_type_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->fuel_type}}</span>--}}
                                                    <span id="fuel_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->fuel_type : $contractRent->vehicleRent->car->vehicleCheckRecord->fuel_type}}</span>
                                                    {{--                                                    <input id="fuel_type" name="fuel_type" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="meter_reading" class="col-form-label col-sm-2">قراءة العداد : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="meter_reading_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->meter_reading}}</span>--}}
                                                    <span id="meter_reading_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->meter_reading : $contractRent->vehicleRent->car->vehicleCheckRecord->meter_reading}}</span>
                                                    {{--                                                    <input id="meter_reading" name="meter_reading" type="hidden">--}}
                                                </div>

                                                <label for="oil_type" class="col-form-label col-sm-2">نوع الزيت : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="oil_type_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->oil_type}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->oil_type : $contractRent->vehicleRent->car->vehicleCheckRecord->oil_type}}</span>
                                                    {{--                                                    <input id="oil_type" name="oil_type" type="hidden">--}}
                                                </div>

                                                <label for="reflective_triangle_availability" class="col-form-label col-sm-2">توفر مثلث عاكس : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="reflective_triangle_availability_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->reflective_triangle_availability}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->reflective_triangle_availability : $contractRent->vehicleRent->car->vehicleCheckRecord->reflective_triangle_availability}}</span>
                                                    {{--                                                    <input id="reflective_triangle_availability" name="reflective_triangle_availability" type="hidden">--}}
                                                </div>

                                            </div>

                                            <div class="form-group row">

                                                <label for="fire_extinguisher_availability" class="col-form-label col-sm-2">توفر طفاية حريق : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="fire_extinguisher_availability_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->fire_extinguisher_availability}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->fire_extinguisher_availability : $contractRent->vehicleRent->car->vehicleCheckRecord->fire_extinguisher_availability}}</span>
                                                    {{--                                                    <input id="fire_extinguisher_availability" name="fire_extinguisher_availability" type="hidden">--}}
                                                </div>

                                                <label for="interior_screen_status" class="col-form-label col-sm-2">حالة الشاشة الداخلية : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="interior_screen_status_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->interior_screen_status}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->interior_screen_status : $contractRent->vehicleRent->car->vehicleCheckRecord->interior_screen_status}}</span>
                                                    {{--                                                    <input id="interior_screen_status" name="interior_screen_status" type="hidden">--}}
                                                </div>

                                                <label for="interior_upholstery_status" class="col-form-label col-sm-2">حالة التنجيد الداخلي : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="interior_upholstery_status_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->interior_upholstery_status}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->interior_upholstery_status : $contractRent->vehicleRent->car->vehicleCheckRecord->interior_upholstery_status}}</span>
                                                    {{--                                                    <input id="interior_upholstery_status" name="interior_upholstery_status" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="tire_status" class="col-form-label col-sm-2">حالة الإطارات : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="tire_status_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->tire_status}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->tire_status : $contractRent->vehicleRent->car->vehicleCheckRecord->tire_status}}</span>
                                                    {{--                                                    <input id="tire_status" name="tire_status" type="hidden">--}}
                                                </div>

                                                <label for="first_aid_kit_status" class="col-form-label col-sm-2">حالة حقيبة الإسعافات الأولية : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="first_aid_kit_status_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->first_aid_kit_status}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->first_aid_kit_status : $contractRent->vehicleRent->car->vehicleCheckRecord->first_aid_kit_status}}</span>
                                                    {{--                                                    <input id="first_aid_kit_status" name="first_aid_kit_status" type="hidden">--}}
                                                </div>

                                                <label for="amount_of_fuel_available" class="col-form-label col-sm-2">كمية الوقود المتوفرة : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="amount_of_fuel_available_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->amount_of_fuel_available}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->amount_of_fuel_available : $contractRent->vehicleRent->car->vehicleCheckRecord->amount_of_fuel_available}}</span>
                                                    {{--                                                    <input id="amount_of_fuel_available" name="amount_of_fuel_available" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="recall_date" class="col-form-label col-sm-2">تاريخ الاستدعاء : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="recall_date_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->recall_date}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->recall_date : $contractRent->vehicleRent->car->vehicleCheckRecord->recall_date}}</span>
                                                    {{--                                                    <input id="recall_date" name="recall_date" type="hidden">--}}
                                                </div>

                                                <label for="oil_change_date" class="col-form-label col-sm-2">تاريخ تغيير الزيت : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="oil_change_date_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->oil_change_date}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->oil_change_date : $contractRent->vehicleRent->car->vehicleCheckRecord->oil_change_date}}</span>
                                                    {{--                                                    <input id="oil_change_date" name="oil_change_date" type="hidden">--}}
                                                </div>

                                                <label for="air_status" class="col-form-label col-sm-2">حالة الهواء : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="air_status_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->air_status}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->air_status : $contractRent->vehicleRent->car->vehicleCheckRecord->air_status}}</span>
                                                    {{--                                                    <input id="air_status" name="air_status" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="radio_recorder_status" class="col-form-label col-sm-2">حالة المسجل/الراديو : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="radio_recorder_status_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->radio_recorder_status}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->radio_recorder_status : $contractRent->vehicleRent->car->vehicleCheckRecord->radio_recorder_status}}</span>
                                                    {{--                                                    <input id="radio_recorder_status" name="radio_recorder_status" type="hidden">--}}
                                                </div>

                                                <label for="speedometer_status" class="col-form-label col-sm-2">حالة عداد السرعة : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="speedometer_status_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->speedometer_status}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->speedometer_status : $contractRent->vehicleRent->car->vehicleCheckRecord->speedometer_status}}</span>
                                                    {{--                                                    <input id="speedometer_status" name="speedometer_status" type="hidden">--}}
                                                </div>

                                                <label for="cover_equipment" class="col-form-label col-sm-2">معدات الغطاء : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="cover_equipment_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->cover_equipment}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->cover_equipment : $contractRent->vehicleRent->car->vehicleCheckRecord->cover_equipment}}</span>
                                                    {{--                                                    <input id="cover_equipment" name="cover_equipment" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">

                                                <label for="spare_wheel_status" class="col-form-label col-sm-2">حالة العجلة الاحتياطية : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="spare_wheel_status_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->spare_wheel_status}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->spare_wheel_status : $contractRent->vehicleRent->car->vehicleCheckRecord->spare_wheel_status}}</span>
                                                    {{--                                                    <input id="spare_wheel_status" name="spare_wheel_status" type="hidden">--}}
                                                </div>

                                                <label for="key_status" class="col-form-label col-sm-2">حالة المفتاح : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="key_status_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->key_status}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->key_status : $contractRent->vehicleRent->car->vehicleCheckRecord->key_status}}</span>
                                                    {{--                                                    <input id="key_status" name="key_status" type="hidden">--}}
                                                </div>

                                                <label for="technical_status" class="col-form-label col-sm-2">الحالة الفنية : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="technical_status_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->technical_status}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->technical_status : $contractRent->vehicleRent->car->vehicleCheckRecord->technical_status}}</span>
                                                    {{--                                                    <input id="technical_status" name="technical_status" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label for="note_one" class="col-form-label col-sm-2">ملاحظة 1 : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="note_one_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->note_one}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->note_one : $contractRent->vehicleRent->car->vehicleCheckRecord->note_one}}</span>
                                                    {{--                                                    <input id="note_one" name="note_one" type="hidden">--}}
                                                </div>

                                                <label for="note_two" class="col-form-label col-sm-2">ملاحظة 2 : </label>
                                                <div class="col-sm-2">
{{--                                                    <span id="note_two_span">{{ $contractRent->vehicleRent->car->vehicleCheckRecord->note_two}}</span>--}}
                                                    <span id="oil_type_span">{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->vehicleCheckRecord->note_two : $contractRent->vehicleRent->car->vehicleCheckRecord->note_two}}</span>
                                                    {{--                                                    <input id="note_two" name="note_two" type="hidden">--}}
                                                </div>
                                            </div>

                                            <div style="width: 100%; text-align: center;">
                                                <hr style="border-color: darkblue; border-width: 2px; width: 50%; margin-top: 5vh; text-align: center;">
                                            </div>

                                            {{--                                            <div class="form-group row">--}}
                                            {{--                                                <label for="notes" class="col-form-label col-sm-2">الملاحظات : </label>--}}
                                            {{--                                                <div class="col-sm-10">--}}
                                            {{--                                                    <textarea id="notes" name="notes" class="form-control"></textarea>--}}
                                            {{--                                                </div>--}}
                                            {{--                                            </div>--}}

{{--                                            <div class="form-group row">--}}

{{--                                                <label for="spare_wheel_status" class="col-form-label col-sm-2">اسم الموظف :</label>--}}
{{--                                                <div class="col-sm-2">--}}
{{--                                                    <p>{{$contractRent->employee_name}}</p>--}}
{{--                                                </div>--}}

{{--                                                <label for="key_status" class="col-form-label col-sm-2">نوع الاتصال :</label>--}}
{{--                                                <div class="col-sm-2">--}}
{{--                                                    <p>{{$contractRent->communication_type}}</p>--}}
{{--                                                </div>--}}

{{--                                                <label for="technical_status" class="col-form-label col-sm-2">تاريخ الاتصال :</label>--}}
{{--                                                <div class="col-sm-2">--}}
{{--                                                    <p>{{$contractRent->communication_date}}</p>--}}
{{--                                                </div>--}}

{{--                                                <label for="technical_status" class="col-form-label col-sm-2">تاريخ الدفعة :</label>--}}
{{--                                                <div class="col-sm-2">--}}
{{--                                                    <p>{{$contractRent->payment_date}}</p>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                            <div style="width: 100%; text-align: center;">--}}
{{--                                                <hr style="border-color: darkblue; border-width: 2px; width: 50%; margin-top: 5vh; text-align: center;">--}}
{{--                                            </div>--}}

{{--                                            <div class="form-group row">--}}
{{--                                                <label for="notes" class="col-form-label col-sm-3">الملاحظات :</label>--}}
{{--                                                <div class="col-sm-3">--}}
{{--                                                    <p>{{$contractRent->notes}}</p>--}}
{{--                                                </div>--}}

{{--                                                <label for="customer_response" class="col-form-label col-sm-3">ادخل رد العميل :</label>--}}
{{--                                                <div class="col-sm-3">--}}
{{--                                                    <p>{{$contractRent->customer_response}}</p>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                            <div style="width: 100%; text-align: center;">--}}
{{--                                                <hr style="border-color: darkblue; border-width: 2px; width: 50%; margin-top: 5vh; text-align: center;">--}}
{{--                                            </div>--}}


{{--                                            <div class="form-group row">--}}
{{--                                                <div class="col-sm-4">--}}
{{--                                                    @if($contractRent->paid == 1)--}}
{{--                                                    <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">--}}
{{--                                                        <div class="form-check">--}}
{{--                                                            <input  type="checkbox" class="form-check-input custom-checkbox" id="paid" name="paid" value="1" style="width: 18px; height: 24px;"--}}
{{--                                                                    {{ $contractRent->paid == 1 ? 'checked' : '' }}>--}}
{{--                                                        </div>--}}
{{--                                                        <label for="paid" class="col-form-label" style="margin-right: 25px;">إذا كان مدفوعا ستكون العلامة محددة</label>--}}
{{--                                                    </div>--}}
{{--                                                    @endif--}}
{{--                                                </div>--}}

{{--                                                <div class="col-sm-4">--}}
{{--                                                    @if( !is_null($contractRent->payment_amount) || !is_null($contractRent->payment_type) )--}}
{{--                                                    <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">--}}
{{--                                                        <div class="form-check">--}}
{{--                                                            <input  type="checkbox" class="form-check-input custom-checkbox" id="show_additional_fields_checkbox" name="" style="width: 18px; height: 24px;"--}}
{{--                                                                    {{ !is_null($contractRent->payment_amount) || !is_null($contractRent->payment_type) ? 'checked' : '' }}>--}}
{{--                                                        </div>--}}
{{--                                                        <label for="show_additional_fields_checkbox" class="col-form-label" style="margin-right: 25px;">هل تريد إضافة مبلغ وتفاصيل المخالفة؟</label>--}}
{{--                                                    </div>--}}
{{--                                                    @endif--}}
{{--                                                </div>--}}
{{--                                            </div>--}}


{{--                                            <!-- Additional fields that will be conditionally shown -->--}}
{{--                                            <div id="additional_fields" style="{{ !is_null($contractRent->payment_amount) || !is_null($contractRent->payment_type) ? '' : 'display: none;' }}">--}}
{{--                                                <div class="form-group row">--}}
{{--                                                    <label class="col-sm-2 col-form-label">نوع المخالفة أو الغرامة</label>--}}
{{--                                                    <div class="col-sm-2">--}}
{{--                                                        <p>{{ $contractRent->payment_type}}</p>--}}
{{--                                                    </div>--}}
{{--                                                    <label for="driver_name" class="col-form-label col-sm-2">مبلغ الدفعة :</label>--}}
{{--                                                    <div class="col-sm-2">--}}
{{--                                                        <p>{{ $contractRent->payment_amount}}</p>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

                                            <!-- New Select Field for Contract Status -->
                                            <div class="form-group row">
                                                <label class="col-sm-10 col-form-label">حالة العقد الآن</label>
                                                <div class="col-sm-10">
                                                    <p>{{ $contractRent->status }}</p>
                                                </div>
                                            </div>

                                            <div style="width: 100%; text-align: center;">
                                                <hr style="border-color: darkblue; border-width: 2px; width: 100%; margin-top: 5vh; text-align: center;">
                                            </div>

                                            <!-- New Select Field for Contract Status -->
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
                                                            @if( !is_null($customerFollowUp->payment_amount_for_violations_fines) || !is_null($customerFollowUp->payment_type) )
                                                                <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">
                                                                    <div class="form-check">
                                                                        <input  type="checkbox" class="form-check-input custom-checkbox" id="show_additional_fields_checkbox" name="" style="width: 18px; height: 24px;"
                                                                                {{ !is_null($customerFollowUp->payment_amount_for_violations_fines) || !is_null($customerFollowUp->payment_type) ? 'checked' : '' }}>
                                                                    </div>
                                                                    <label for="show_additional_fields_checkbox" class="col-form-label" style="margin-right: 25px;">هل تريد إضافة مبلغ وتفاصيل المخالفة؟</label>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>


                                                <!-- Additional fields that will be conditionally shown -->
                                                    <div id="additional_fields" style="{{ !is_null($customerFollowUp->payment_amount_for_violations_fines) || !is_null($customerFollowUp->payment_type) ? '' : 'display: none;' }}">
                                                        <div class="form-group row">
                                                            <label class="col-sm-2 col-form-label">نوع المخالفة أو الغرامة</label>
                                                            <div class="col-sm-2">
                                                                <p>{{ $customerFollowUp->payment_type}}</p>
                                                            </div>
                                                            <label for="driver_name" class="col-form-label col-sm-2">مبلغ الدفعة :</label>
                                                            <div class="col-sm-2">
                                                                <p>{{ $customerFollowUp->payment_amount_for_violations_fines}}</p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <div class="col-sm-4">
                                                            @if( !is_null($customerFollowUp->payment_amount_added_last_payment) )
                                                                <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">
                                                                    <div class="form-check">
                                                                        <input  type="checkbox" class="form-check-input custom-checkbox" id="show_additional_fields_checkbox" name="" style="width: 18px; height: 24px;"
                                                                                {{ !is_null($customerFollowUp->payment_amount_added_last_payment) ? 'checked' : '' }}>
                                                                    </div>
                                                                    <label for="show_additional_fields_amount_paid" class="col-form-label" style="margin-right: 25px;">هل تريد إضافة دفعة إلى المبلغ المدفوع ؟</label>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <!-- Additional fields that will be conditionally shown -->
                                                    <div id="additional_fields" style="{{ !is_null($customerFollowUp->payment_amount_added_last_payment)  ? '' : 'display: none;' }}">
                                                        <div class="form-group row">
                                                            <label class="col-form-label">المبلغ المدفوع للآن من أصل المبلغ الكلي: </label>
                                                            <div class="col-sm-2">
                                                                <p>{{ $customerFollowUp->contract->amount_paid_for_now}}</p>
                                                            </div>
                                                            <label for="driver_name" class="col-form-label col-sm-2">مبلغ الدفعة :</label>
                                                            <div class="col-sm-2">
                                                                <p>{{ $customerFollowUp->payment_amount_added_last_payment}}</p>
                                                            </div>
                                                        </div>
                                                    </div>



                                                    <div style="width: 100%; text-align: center;">
                                                        <hr style="border-color: darkblue; border-width: 2px; width: 100%; margin-top: 5vh; text-align: center;">
                                                    </div>
                                            @endforeach
                                            @endif


                                            <div class="text-center">
                                                <a href="{{ route('dashboard.contracts.index') }}" class="btn btn-primary waves-effect waves-light">{{ __('car.back_to_table') }}</a>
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
@endsection

