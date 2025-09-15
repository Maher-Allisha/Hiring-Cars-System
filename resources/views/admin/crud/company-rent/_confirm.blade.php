@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="تأكيد التفاصيل" :search="''" :route="''" :import="''" />
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <hr style="color: navy; size: 3px">
                                        <form action="{{route('dashboard.company_rent.confirm.store')}}" method="POST" enctype="multipart/form-data">
                                            @csrf

                                            <label for="car_id" style="font-size: 18px;" class="col-form-label col-sm">تفاصيل العميل</label>
                                            <div class="form-group row  align-items-center">
                                                <!-- Client Name -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="client-name" class="col-form-label mr-2">اسم العميل:</label>
                                                    <p id="client-name" class="form-control-plaintext mb-0">{{ $user->name }}</p>
                                                </div>

                                                <!-- Identity Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="identity-number" class="col-form-label mr-2">رقم الهوية:</label>
                                                    <p id="identity-number" class="form-control-plaintext mb-0">{{ $user->identity_number }}</p>
                                                </div>

                                                <!-- Phone Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap" style="margin-left: -110px;">
                                                    <label for="phone-number" class="col-form-label mr-2">رقم الهاتف:</label>
                                                    <p id="phone-number" class="form-control-plaintext mb-0">{{ $user->phone_number }}</p>
                                                </div>
                                            </div>

                                            <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">

                                            <label for="car_id" style="font-size: 18px;" class="col-form-label col-sm">تفاصيل المركبة</label>
                                            <div class="form-group row  align-items-center">
                                                <!-- Plate Number -->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap">
                                                    <label for="plate-number" class="col-form-label mr-2">رقم اللوحة:</label>
                                                    <p id="plate-number" class="form-control-plaintext mb-0">{{ $car->plate_number }}</p>
                                                </div>

                                                <!-- Manufacturer Company Name -->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap">
                                                    <label for="manufacturer-name" class="col-form-label mr-2">اسم الشركة المصنعة:</label>
                                                    <p id="manufacturer-name" class="form-control-plaintext mb-0">{{ $car->ManufacturerCompany->name }}</p>
                                                </div>

                                                <!-- Model Name -->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap" style="margin-right: 70px;">
                                                    <label for="model-name" class="col-form-label mr-2">اسم الموديل:</label>
                                                    <p id="model-name" class="form-control-plaintext mb-0">{{ $car->carModel->name }}</p>
                                                </div>

                                                <!-- Exit Counter-->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap" style="margin-left: -350px;">
                                                    <label for="model-name" class="col-form-label mr-2">عداد الخروج :</label>
                                                    <p id="model-name" class="form-control-plaintext mb-0">{{ $car->vehicleCheckRecord->exit_counter }}</p>
                                                </div>
                                            </div>
                                            <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">

                                            <label for="car_id" style="font-size: 18px;" class="col-form-label col-sm">{{ __('vehicle_rent.financial_details') }}</label>
                                            <div class="form-group row  align-items-center">
                                                <!-- Model Name -->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap">
                                                    <label for="model-name" class="col-form-label mr-2">{{ __('vehicle_rent.price_before_tax') }}</label>
                                                    <p id="model-name" class="form-control-plaintext mb-0">{{  $data['price_before_tax'] }}</p>
                                                </div>

                                                <!-- Exit Counter-->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap" style="margin-left: 50px;">
                                                    <label for="model-name" class="col-form-label mr-2">{{ __('vehicle_rent.price_after_tax') }}</label>
                                                    <p id="model-name" class="form-control-plaintext mb-0">{{  $data['price_after_tax']  }}</p>
                                                </div>
                                            </div>

                                            <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">


                                            <div class="form-group row">
                                                <x-input attribute="col-sm-3" label="وقت الخروج :" type="date" name="exit_time" :value="''" placeholder="أدخل الوقت الخروج من فضلك"/>
                                                <x-input attribute="col-sm-3" label="المبلغ المقدم (الدفعة الأولى) :" type="number" name="advanced_amount" :value="''" placeholder="أدخل المبلغ المقدم "/>
                                                <x-input attribute="col-sm-3" label="نوع الدفع:" type="type" name="payment_type" :value="''" placeholder="أدخل  نوع الدفع"/>
                                                <div class="col-sm-3">
                                                    <label for="example-text-input" class="col-form-label col-sm-10">اختر طريقة الدفع:</label>
                                                    <select class="js-single single-select form-control @error('optional_payment_way') is-invalid @enderror" name="optional_payment_way" style="width: 100% !important;">
                                                        <option>--اختر طريقة الدفع--</option>
                                                        <option value="cash">كاش</option>
                                                        <option value="debit_card">بطاقة صرافة</option>
                                                        <option value="credit_card">بطاقة ائتمانية</option>
                                                        <option value="bank_transfer"> تحويل بنكي</option>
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
{{--                                                        <label class="btn btn-outline-primary {{ old('optional_payment_way') == 'cash' ? 'active' : '' }}">--}}
{{--                                                            <input type="radio" name="optional_payment_way" id="cash" value="cash" autocomplete="off"--}}
{{--                                                                    {{ old('optional_payment_way') == 'cash' ? 'checked' : '' }}> نقداً--}}
{{--                                                        </label>--}}
{{--                                                        <label class="btn btn-outline-primary {{ old('optional_payment_way') == 'pos' ? 'active' : '' }}">--}}
{{--                                                            <input type="radio" name="optional_payment_way" id="pos" value="pos" autocomplete="off"--}}
{{--                                                                    {{ old('optional_payment_way') == 'pos' ? 'checked' : '' }}> نقاط البيع--}}
{{--                                                        </label>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

                                                <x-textarea attribute="col-sm-10" label="الملاحظات :" type="type" name="notes" :value="''" placeholder="أدخل الملاحظات "/>
                                            </div>
                                            <div id="carDetails"></div>

                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light">إضافة تأجير شركة</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
                    </div>

@endsection


