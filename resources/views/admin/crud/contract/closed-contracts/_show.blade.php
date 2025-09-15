{{--@extends('admin.layouts.app')--}}

{{--@section('content')--}}
{{--    <div class="content">--}}
{{--        <div class="container-fluid">--}}
{{--            <x-nav title="عرض العقد المتنازع – المعلق" :route="''" :search="''" :import="''"/>--}}
{{--            <!-- end page-title -->--}}
{{--            <div class="row">--}}
{{--                <div class="col-12">--}}
{{--                    <div class="card m-b-30">--}}
{{--                        <div class="card-body">--}}
{{--                            <!-- Employee Name -->--}}
{{--                            <div class="form-group row">--}}
{{--                                <label class="col-sm-2 col-form-label">اسم الموظف:</label>--}}
{{--                                <div class="col-sm-10">--}}
{{--                                    <p class="form-control-plaintext">{{ $closedContract->employee_name }}</p>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <!-- Communication Type -->--}}
{{--                            <div class="form-group row">--}}
{{--                                <label class="col-sm-2 col-form-label">نوع الاتصال:</label>--}}
{{--                                <div class="col-sm-10">--}}
{{--                                    <p class="form-control-plaintext">{{ $closedContract->communication_type }}</p>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <!-- Communication Date -->--}}
{{--                            <div class="form-group row">--}}
{{--                                <label class="col-sm-2 col-form-label">تاريخ الاتصال:</label>--}}
{{--                                <div class="col-sm-10">--}}
{{--                                    <p class="form-control-plaintext">{{ $closedContract->communication_date }}</p>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <!-- Payment Date -->--}}
{{--                            <div class="form-group row">--}}
{{--                                <label class="col-sm-2 col-form-label">تاريخ الدفعة:</label>--}}
{{--                                <div class="col-sm-10">--}}
{{--                                    <p class="form-control-plaintext">{{ $closedContract->payment_date }}</p>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <!-- Customer Response -->--}}
{{--                            <div class="form-group row">--}}
{{--                                <label class="col-sm-2 col-form-label">رد العميل:</label>--}}
{{--                                <div class="col-sm-10">--}}
{{--                                    <p class="form-control-plaintext">{{ $closedContract->customer_response }}</p>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <!-- Paid Checkbox -->--}}
{{--                            <div class="form-group row">--}}
{{--                                <label class="col-sm-2 col-form-label">مدفوع:</label>--}}
{{--                                <div class="col-sm-10">--}}
{{--                                    <p class="form-control-plaintext">{{ $closedContract->paid ? 'نعم' : 'لا' }}</p>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <!-- Additional Fields based on Payment Type -->--}}
{{--                            @if($closedContract->payment_type || $closedContract->payment_amount)--}}
{{--                                <div class="form-group row">--}}
{{--                                    <label class="col-sm-2 col-form-label">نوع المخالفة أو الغرامة:</label>--}}
{{--                                    <div class="col-sm-10">--}}
{{--                                        <p class="form-control-plaintext">{{ $closedContract->payment_type }}</p>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="form-group row">--}}
{{--                                    <label class="col-sm-2 col-form-label">مبلغ الدفعة:</label>--}}
{{--                                    <div class="col-sm-10">--}}
{{--                                        <p class="form-control-plaintext">{{ $closedContract->payment_amount }}</p>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            @endif--}}

{{--                        <!-- Contract Status -->--}}
{{--                            <div class="form-group row">--}}
{{--                                <label class="col-sm-2 col-form-label">حالة العقد:</label>--}}
{{--                                <div class="col-sm-10">--}}
{{--                                    <p class="form-control-plaintext">{{ $closedContract->status }}</p>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <!-- Closure Options -->--}}
{{--                            @if($closedContract->status === 'closure of the contract')--}}
{{--                                <div class="form-group row">--}}
{{--                                    <label class="col-sm-2 col-form-label">اختيار إغلاق العقد:</label>--}}
{{--                                    <div class="col-sm-10">--}}
{{--                                        <p class="form-control-plaintext">{{ $closedContract->closure_choice }}</p>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                @if($closedContract->closure_choice === 'Transfer to debt with notes')--}}
{{--                                    <div class="form-group row">--}}
{{--                                        <label class="col-sm-2 col-form-label">ملاحظات الدين:</label>--}}
{{--                                        <div class="col-sm-10">--}}
{{--                                            <p class="form-control-plaintext">{{ $closedContract->debt_notes }}</p>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                @endif--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div> <!-- end col -->--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- container-fluid -->--}}
{{--    </div>--}}
{{--@endsection--}}
