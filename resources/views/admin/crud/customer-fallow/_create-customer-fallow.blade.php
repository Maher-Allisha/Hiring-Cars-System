@extends('admin.layouts.app')

@section('content')

    <style>
        .custom-select-width {
            width: 100%;
        }
    </style>
    <div class="content">
        <div class="container-fluid">
            <x-nav title="إضافة متابعة العميل" :search="''" :route="''" :import="''" />

            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.storeCustomerFollow')}}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <!-- Contract ID Field -->
                                            <div class="form-group row">
{{--                                                <label for="contract_id" class="col-form-label col-sm-2">رقم العقد : </label>--}}
                                                <div class="col-sm-2">
                                                    <span id="spare_wheel_status_span"></span>
                                                    <input name="contract_id"  value="{{$contract->id}}" type="text" placeholder="رقم العقد" hidden>
                                                </div>
                                            </div>

                                            <div class="form-group row">

                                                <label for="spare_wheel_status" class="col-form-label col-sm-2">اسم الموظف :</label>
                                                <div class="col-sm-2">
                                                    <span id="spare_wheel_status_span"></span>
                                                    <input name="employee_name" type="text" placeholder="ادخل اسم الموظف">
                                                </div>

                                                <label for="key_status" class="col-form-label col-sm-2">نوع الاتصال :</label>
                                                <div class="col-sm-2">
                                                    <span id="key_status_span"></span>
                                                    <input name="communication_type" type="text" placeholder="ادخل نوع الاتصال">
                                                </div>

                                                <label for="technical_status" class="col-form-label col-sm-2">تاريخ الاتصال :</label>
                                                <div class="col-sm-2">
                                                    <span id="technical_status_span"></span>
                                                    <input name="communication_date" type="date">
                                                </div>


                                            </div>

                                            <div style="width: 100%;">
                                                <hr style="border-color: darkblue; border-width: 2px; width: 100%; margin-top: 5vh;">
                                            </div>


                                            <div class="form-group row">
                                                <div class="col-sm-6">
                                                    <label for="notes" class="col-form-label">الملاحظات :</label>
                                                    <textarea id="notes" name="notes" class="form-control" rows="7"></textarea>
                                                </div>

                                                <div class="col-sm-6">
                                                    <label for="customer_response" class="col-form-label">ادخل رد العميل :</label>
                                                    <textarea id="customer_response" name="customer_response" class="form-control" rows="7"></textarea>
                                                </div>
                                            </div>

                                            <div style="width: 100%;">
                                                <hr style="border-color: darkblue; border-width: 2px; width: 100%; margin-top: 5vh;">
                                            </div>


                                            <!-- Checkbox for 'Paid' -->
                                            <div class="form-group row">
                                                <div class="col-sm-4">
                                                    <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">
                                                        <div class="form-check">
                                                            <input  type="checkbox" class="form-check-input custom-checkbox" id="paid" name="paid" value="1" style="width: 18px; height: 24px;">
                                                        </div>
                                                        <label for="paid" class="col-form-label" style="margin-right: 25px;">إذا كان مدفوعا قم بتحديد العلامة</label>
                                                    </div>
                                                </div>

                                                <div class="col-sm-4">
                                                    <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">
                                                        <div class="form-check">
                                                            <input  type="checkbox" class="form-check-input custom-checkbox" id="show_additional_fields_checkbox" name="" style="width: 18px; height: 24px;">
                                                        </div>
                                                        <label for="show_additional_fields_checkbox" class="col-form-label" style="margin-right: 25px;">هل تريد إضافة مبلغ وتفاصيل المخالفة؟</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Additional fields that will be conditionally shown -->
                                            <div id="additional_fields" style="display: none;">
                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">نوع المخالفة أو الغرامة</label>
                                                    <div class="col-sm-2">
                                                        <select name="payment_type" class="form-control">
{{--                                                            <option value="">اختر نوع المخالفة</option>--}}
                                                            <option value="Traffic violations">مخالفات مرورية</option>
                                                            <option value="fines">غرامات</option>
                                                        </select>
                                                    </div>

                                                    <label for="driver_name" class="col-form-label col-sm-2">مبلغ الدفعة :</label>
                                                    <div class="col-sm-2">
                                                        <span id="driver_name_span"></span>
                                                        <input id="payment_amount_for_violations_fines" name="payment_amount_for_violations_fines" type="number" placeholder="ادخل مبلغ الدفعة">
                                                    </div>
                                                </div>
                                            </div>



                                            <div class="form-group row">
                                                <div class="col-sm-6">
{{--                                                    <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">--}}
{{--                                                        <div class="col-sm-4">--}}
                                                            <label for="technical_status" class="col-form-label">تاريخ الدفعة :</label>
{{--                                                            <span id="technical_status_span"></span>--}}
                                                            <input name="payment_date" type="date">
{{--                                                        </div>--}}
{{--                                                    </div>--}}
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <div class="col-sm-4">
                                                    <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">
                                                        <div class="form-check">
                                                            <input  type="checkbox" class="form-check-input custom-checkbox" id="show_additional_fields_amount_paid" name="" style="width: 18px; height: 24px;">
                                                        </div>
                                                        <label for="show_additional_fields_amount_paid" class="col-form-label" style="margin-right: 25px;">هل تريد إضافة دفعة إلى المبلغ المدفوع ؟</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Additional fields amount_paid_for_now + new payment -->
                                            <div id="additional_fields_amount_paid" style="display: none;">
                                                <div class="form-group row">
                                                    <label class="col-form-label">المبلغ المدفوع للآن من أصل المبلغ الكلي: </label>
                                                    <div class="col-sm-2">
                                                        <h6 style="margin-top: 7px; ">{{ $contract->amount_paid_for_now }}</h6>
                                                    </div>

                                                    <label for="driver_name" class="col-form-label">الدفعة المراد اضافتها للدفعات السابقة</label>
                                                    <div class="col-sm-2">
                                                        <span id="driver_name_span"></span>
                                                        <input id="payment_amount_added_last_payment" name="payment_amount_added_last_payment" type="number" placeholder="ادخل مبلغ الدفعة">
                                                    </div>
                                                </div>
                                            </div>

                                            <div style="width: 100%;">
                                                <hr style="border-color: darkblue; border-width: 2px; width: 100%; margin-top: 5vh;">
                                            </div>


                                            <!-- New Select Field for Contract Status -->
{{--                                            <div class="form-group row">--}}
{{--                                                <label class="col-sm-10 col-form-label">إمكانية التعديل على العقد</label>--}}
{{--                                                <div class="col-sm-10">--}}
{{--                                                    <select name="status" id="contract_status" class="form-control">--}}
{{--                                                        <option value="">اختر حالة العقد</option>--}}
{{--                                                        <option value="opened">مفتوح</option>--}}
{{--                                                        <option value="suspension">تعليق</option>--}}
{{--                                                        <option value="extension">تمديد</option>--}}
{{--                                                        <option value="closure of the contract">إغلاق العقد</option>--}}
{{--                                                    </select>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

                                            <!-- Conditional Radio Button Section -->
{{--                                            <div id="closure_options" style="display: none;">--}}
{{--                                                <div class="form-group row">--}}
{{--                                                    <label class="col-sm-10 col-form-label">إذا اخترت إغلاق العقد، اختر أحد الخيارات التالية:</label>--}}
{{--                                                    <div class="col-sm-10">--}}
{{--                                                        <div class="form-check">--}}
{{--                                                            <input class="form-check-input" type="radio" name="closure_choice" value="Pay the full amount" id="pay_full">--}}
{{--                                                            <label class="form-check-label" for="pay_full" style="margin-right: 25px;"> <!-- Adjust margin here -->--}}
{{--                                                                دفع المبلغ الكامل--}}
{{--                                                            </label>--}}
{{--                                                        </div>--}}
{{--                                                        <div class="form-check">--}}
{{--                                                            <input class="form-check-input" type="radio" name="closure_choice" value="Transfer to debt with notes" id="transfer_debt">--}}
{{--                                                            <label class="form-check-label" for="transfer_debt" style="margin-right: 25px;"> <!-- Adjust margin here -->--}}
{{--                                                                تحويل إلى دين مع ملاحظات--}}
{{--                                                            </label>--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}

{{--                                                <!-- Textarea for Debt Notes -->--}}
{{--                                                <div id="debt_notes_section" class="form-group row" style="display: none;">--}}
{{--                                                    <x-textarea attribute="col-sm-10" label="أضف ملاحظات الدين:" :value="''" name="debt_notes" placeholder="ادخل ملاحظات الدين"/>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                            <div style="width: 100%;">--}}
{{--                                                <hr style="border-color: darkblue; border-width: 2px; width: 100%; margin-top: 5vh;">--}}
{{--                                            </div>--}}



                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light">حفظ متابعة العميل</button>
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
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const showAdditionalFieldsCheckbox = document.getElementById('show_additional_fields_checkbox');
                const showAdditionalFieldsAmountPaid = document.getElementById('show_additional_fields_amount_paid');
                const additionalFieldsDiv = document.getElementById('additional_fields');
                const additionalFieldsAmountPaidDiv = document.getElementById('additional_fields_amount_paid');
                const debtNotesSection = document.getElementById('debt_notes_section');
                const contractStatusSelect = document.getElementById('contract_status');
                const closureOptionsDiv = document.getElementById('closure_options');
                const transferDebtRadio = document.getElementById('transfer_debt');

                const paymentTypeSelect = document.querySelector('select[name="payment_type"]');
                const paymentAmountInput = document.getElementById('payment_amount_for_violations_fines');
                const paymentAmountAddedLastPaymentInput = document.getElementById('payment_amount_added_last_payment');

                // Toggle additional payment fields
                showAdditionalFieldsCheckbox.addEventListener('change', function () {
                    if (this.checked) {
                        additionalFieldsDiv.style.display = 'block';
                    } else {
                        additionalFieldsDiv.style.display = 'none';
                        // Reset the payment fields
                        paymentTypeSelect.value = ''; // Reset dropdown selection
                        paymentAmountInput.value = ''; // Clear input field
                    }
                });
                showAdditionalFieldsAmountPaid.addEventListener('change', function () {
                    if (this.checked) {
                        additionalFieldsAmountPaidDiv.style.display = 'block';
                    } else {
                        additionalFieldsAmountPaidDiv.style.display = 'none';
                        // Reset the payment fields
                        paymentAmountAddedLastPaymentInput.value = ''; // Clear input field
                    }
                });

                // Ensure checkbox resets the fields when unselected
                const resetFields = () => {
                    paymentTypeSelect.value = '';
                    paymentAmountInput.value = '';
                };

                // Optional: Call resetFields when page loads (if needed)
                resetFields();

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

