@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('receipt.show_receipt') }}" :route="''" :search="''" :import="''" />
            <!-- Page title end -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <!-- Section: Receipt Details -->
                            <div class="section-header">
                                <h4 class="text-center">{{ __('receipt.receipt_details') }}</h4>
                                <hr>
                            </div>



                                <div class="form-group row">

                                    <label for="spare_wheel_status" class="col-form-label col-sm-2">اسم الموظف :</label>
                                    <div class="col-sm-2">
                                        <p>{{$receipt->employee_name}}</p>
                                    </div>

                                    <label for="key_status" class="col-form-label col-sm-2">نوع الاتصال :</label>
                                    <div class="col-sm-2">
                                        <p>{{$receipt->communication_type}}</p>
                                    </div>

                                    <label for="technical_status" class="col-form-label col-sm-2">تاريخ الاتصال :</label>
                                    <div class="col-sm-2">
                                        <p>{{$receipt->communication_date}}</p>
                                    </div>

                                    <label for="technical_status" class="col-form-label col-sm-2">تاريخ الدفعة :</label>
                                    <div class="col-sm-2">
                                        <p>{{$receipt->payment_date}}</p>
                                    </div>
                                </div>

                                <div style="width: 100%; text-align: center;">
                                    <hr style="border-color: darkblue; border-width: 2px; width: 50%; margin-top: 5vh; text-align: center;">
                                </div>

                                <div class="form-group row">
                                    <label for="notes" class="col-form-label col-sm-3">الملاحظات :</label>
                                    <div class="col-sm-3">
                                        <p>{{$receipt->notes}}</p>
                                    </div>

                                    <label for="customer_response" class="col-form-label col-sm-3">ادخل رد العميل :</label>
                                    <div class="col-sm-3">
                                        <p>{{$receipt->customer_response}}</p>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-4">
                                        @if($receipt->paid == 1)
                                            <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">
                                                <div class="form-check">
                                                    <input  type="checkbox" class="form-check-input custom-checkbox" id="paid" name="paid" value="1" style="width: 18px; height: 24px;"
                                                            {{ $receipt->paid == 1 ? 'checked' : '' }}>
                                                </div>
                                                <label for="paid" class="col-form-label" style="margin-right: 25px;">إذا كان مدفوعا ستكون العلامة محددة</label>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-sm-4">
                                        @if( !is_null($receipt->payment_amount) || !is_null($receipt->payment_type) )
                                            <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">
                                                <div class="form-check">
                                                    <input  type="checkbox" class="form-check-input custom-checkbox" id="show_additional_fields_checkbox" name="" style="width: 18px; height: 24px;"
                                                            {{ !is_null($receipt->payment_amount) || !is_null($receipt->payment_type) ? 'checked' : '' }}>
                                                </div>
                                                <label for="show_additional_fields_checkbox" class="col-form-label" style="margin-right: 25px;">هل تريد إضافة مبلغ وتفاصيل المخالفة؟</label>
                                            </div>
                                        @endif
                                    </div>
                                </div>


                                <!-- Additional fields that will be conditionally shown -->
                                <div id="additional_fields" style="{{ !is_null($receipt->payment_amount) || !is_null($receipt->payment_type) ? '' : 'display: none;' }}">
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">نوع المخالفة أو الغرامة</label>
                                        <div class="col-sm-2">
                                            <p>{{ $receipt->payment_type}}</p>
                                        </div>
                                        <label for="driver_name" class="col-form-label col-sm-2">مبلغ الدفعة :</label>
                                        <div class="col-sm-2">
                                            <p>{{ $receipt->payment_amount}}</p>
                                        </div>
                                    </div>
                                </div>
                                <div style="width: 100%; text-align: center;">
                                    <hr style="border-color: darkblue; border-width: 2px; width: 100%; margin-top: 5vh; text-align: center;">
                                </div>


                            <!-- Back Button -->
                            <div class="text-center mt-4">
                                <a href="{{ route('dashboard.receipts.index') }}" class="btn btn-primary">{{ __('receipt.back_to_list') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- End row -->
        </div> <!-- End container-fluid -->
    </div> <!-- End content -->
@endsection
