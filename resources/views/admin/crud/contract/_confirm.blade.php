{{--@extends('admin.layouts.app')--}}

{{--@section('content')--}}
{{--    <div class="content">--}}
{{--        <div class="container-fluid">--}}
{{--            <x-nav title="متابعة العميل" :search="''" :route="''" :import="''" />--}}
{{--            <!-- end page-title -->--}}
{{--            <div class="row">--}}
{{--                <div class="col-12">--}}
{{--                    <div class="card m-b-30">--}}
{{--                        <div class="card-body">--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-lg-6">--}}
{{--                                    <div class="p-20">--}}
{{--                                        <form action="{{ route('dashboard.save_contract', $contract_id) }}" method="POST" enctype="multipart/form-data">--}}
{{--                                            @csrf--}}
{{--                                            <x-input attribute="col-sm-10" label="اسم الموظف :" value="" type="text" name="employee_name" placeholder="ادخل اسم الموظف"/>--}}
{{--                                            <x-input attribute="col-sm-10" label="نوع الاتصال :" value="" type="text" name="communication_type" placeholder="ادخل نوع الاتصال"/>--}}
{{--                                            <x-input attribute="col-sm-10" label="تاريخ الاتصال :" value="" type="date" name="communication_date" placeholder=""/>--}}
{{--                                            <x-input attribute="col-sm-10" label="تاريخ الدفعة :" value="" type="date" name="payment_date" placeholder="" />--}}
{{--                                            <x-textarea attribute="col-sm-10" label="رد العميل :" value="" name="customer_response" placeholder="ادخل رد العميل"/>--}}

{{--                                            <!-- Checkbox for 'Paid' -->--}}
{{--                                            <div class="form-group row">--}}
{{--                                                <label class="col-sm-10 col-form-label">إذا كان مدفوعا قم بتحديد العلامة</label>--}}
{{--                                                <div class="col-sm-10">--}}
{{--                                                    <input type="checkbox" name="paid" value="1">--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                            <!-- New Checkbox that triggers the appearance of additional fields -->--}}
{{--                                            <div class="form-group row">--}}
{{--                                                <label class="col-sm-10 col-form-label">هل تريد إضافة مبلغ وتفاصيل المخالفة؟</label>--}}
{{--                                                <div class="col-sm-10">--}}
{{--                                                    <input type="checkbox" id="show_additional_fields_checkbox">--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                            <!-- Additional fields that will be conditionally shown -->--}}
{{--                                            <div id="additional_fields" style="display: none;">--}}
{{--                                                <div class="form-group row">--}}
{{--                                                    <label class="col-sm-10 col-form-label">نوع المخالفة أو الغرامة</label>--}}
{{--                                                    <div class="col-sm-10">--}}
{{--                                                        <select name="payment_type" class="form-control">--}}
{{--                                                            <option value="Traffic violations">مخالفات مرورية</option>--}}
{{--                                                            <option value="fines">غرامات</option>--}}
{{--                                                        </select>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                                <x-input attribute="col-sm-10" label="مبلغ الدفعة :" type="text" value="" name="payment_amount" placeholder="ادخل مبلغ الدفعة"/>--}}
{{--                                            </div>--}}

{{--                                            <!-- New Select Field for Contract Status -->--}}
{{--                                            <div class="form-group row">--}}
{{--                                                <label class="col-sm-10 col-form-label">إمكانية التعديل على العقد</label>--}}
{{--                                                <div class="col-sm-10">--}}
{{--                                                    <select name="status" id="contract_status" class="form-control">--}}
{{--                                                        <option value="">اختر حالة العقد</option>--}}
{{--                                                        <option value="suspension">تعليق</option>--}}
{{--                                                        <option value="extension">تمديد</option>--}}
{{--                                                        <option value="closure of the contract">إغلاق العقد</option>--}}
{{--                                                    </select>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                            <!-- Conditional Radio Button Section -->--}}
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

{{--                                            <div class="text-center">--}}
{{--                                                <button type="submit" class="btn btn-primary waves-effect waves-light">حفظ العقد</button>--}}
{{--                                            </div>--}}
{{--                                        </form>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div> <!-- end row -->--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div> <!-- end col -->--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- container-fluid -->--}}
{{--    </div>--}}

{{--    <script>--}}
{{--        document.addEventListener('DOMContentLoaded', function () {--}}
{{--            const showAdditionalFieldsCheckbox = document.getElementById('show_additional_fields_checkbox');--}}
{{--            const additionalFieldsDiv = document.getElementById('additional_fields');--}}
{{--            const debtNotesSection = document.getElementById('debt_notes_section');--}}
{{--            const contractStatusSelect = document.getElementById('contract_status');--}}
{{--            const closureOptionsDiv = document.getElementById('closure_options');--}}
{{--            const transferDebtRadio = document.getElementById('transfer_debt');--}}

{{--            // Toggle additional payment fields--}}
{{--            showAdditionalFieldsCheckbox.addEventListener('change', function () {--}}
{{--                if (this.checked) {--}}
{{--                    additionalFieldsDiv.style.display = 'block';--}}
{{--                } else {--}}
{{--                    additionalFieldsDiv.style.display = 'none';--}}
{{--                }--}}
{{--            });--}}

{{--            // Toggle closure options--}}
{{--            contractStatusSelect.addEventListener('change', function () {--}}
{{--                if (this.value === 'closure of the contract') {--}}
{{--                    closureOptionsDiv.style.display = 'block';--}}
{{--                } else {--}}
{{--                    closureOptionsDiv.style.display = 'none';--}}
{{--                    debtNotesSection.style.display = 'none'; // Hide debt notes if closure is not selected--}}
{{--                }--}}
{{--            });--}}

{{--            // Toggle debt notes textarea based on closure choice--}}
{{--            transferDebtRadio.addEventListener('change', function () {--}}
{{--                if (this.checked) {--}}
{{--                    debtNotesSection.style.display = 'block';--}}
{{--                }--}}
{{--            });--}}

{{--            // Handle the other radio option to hide the debt notes--}}
{{--            document.getElementById('pay_full').addEventListener('change', function () {--}}
{{--                if (this.checked) {--}}
{{--                    debtNotesSection.style.display = 'none';--}}
{{--                }--}}
{{--            });--}}
{{--        });--}}
{{--    </script>--}}
{{--@endsection--}}
