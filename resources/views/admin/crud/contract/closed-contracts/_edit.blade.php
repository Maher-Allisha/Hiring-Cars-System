{{--@extends('admin.layouts.app')--}}

{{--@section('content')--}}
{{--    <div class="content">--}}
{{--        <div class="container-fluid">--}}
{{--            <x-nav title="تعديل العقد المتنازع – المعلق" :route="''" :search="''" :import="''"/>--}}
{{--            <!-- end page-title -->--}}
{{--            <div class="row">--}}
{{--                <div class="col-12">--}}
{{--                    <div class="card m-b-30">--}}
{{--                        <div class="card-body">--}}
{{--                            <form action="{{ route('dashboard.update_closure_contracts', $closedContract->id) }}" method="POST" enctype="multipart/form-data">--}}
{{--                                @csrf--}}
{{--                                @method('PUT')--}}
{{--                                <x-input attribute="col-sm-10" label="اسم الموظف" type="text" name="employee_name" :value="$closedContract->employee_name" placeholder="ادخل اسم الموظف"/>--}}
{{--                                <x-input attribute="col-sm-10" label="نوع الاتصال" type="text" name="communication_type" :value="$closedContract->communication_type" placeholder="ادخل نوع الاتصال"/>--}}
{{--                                <x-input attribute="col-sm-10" label="تاريخ الاتصال" type="date" name="communication_date" :value="$closedContract->communication_date" placeholder="ادخل تاريخ الاتصال"/>--}}
{{--                                <x-input attribute="col-sm-10" label="تاريخ الدفعة" type="date" name="payment_date" :value="$closedContract->payment_date" placeholder="ادخل تاريخ الدفعة"/>--}}
{{--                                <x-textarea attribute="col-sm-10" label="رد العميل" :value="$closedContract->customer_response" name="customer_response"  placeholder="ادخل رد العميل"/>--}}

{{--                                <!-- Checkbox for 'Add paid box' -->--}}
{{--                                <div class="form-group row">--}}
{{--                                    <label class="col-sm-10 col-form-label">إذا كان مدفوعا قم بتحديد العلامة</label>--}}
{{--                                    <div class="col-sm-10">--}}
{{--                                        <input type="checkbox" name="paid" value="1" {{ $closedContract->paid ? 'checked' : '' }}>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                                <!-- Checkbox that triggers the appearance of additional fields -->--}}
{{--                                <div class="form-group row">--}}
{{--                                    <label class="col-sm-10 col-form-label">هل تريد إضافة مبلغ وتفاصيل المخالفة؟</label>--}}
{{--                                    <div class="col-sm-10">--}}
{{--                                        <input type="checkbox" id="show_additional_fields_checkbox" {{ $closedContract->payment_type || $closedContract->payment_amount ? 'checked' : '' }}>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                                <!-- Additional fields that will be conditionally shown -->--}}
{{--                                <div id="additional_fields" style="{{ $closedContract->payment_type || $closedContract->payment_amount ? '' : 'display: none;' }}">--}}
{{--                                    <div class="form-group row">--}}
{{--                                        <label class="col-sm-10 col-form-label">نوع المخالفة أو الغرامة</label>--}}
{{--                                        <div class="col-sm-10">--}}
{{--                                            <select name="payment_type" class="form-control">--}}
{{--                                                <option value="Traffic violations" {{ $closedContract->payment_type === 'Traffic violations' ? 'selected' : '' }}>مخالفات مرورية</option>--}}
{{--                                                <option value="fines" {{ $closedContract->payment_type === 'fines' ? 'selected' : '' }}>غرامات</option>--}}
{{--                                            </select>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <x-input attribute="col-sm-10" label="مبلغ الدفعة" type="number" name="payment_amount" :value="$closedContract->payment_amount" placeholder="ادخل مبلغ الدفعة"/>--}}
{{--                                </div>--}}

{{--                                <!-- Contract Status Select Field -->--}}
{{--                                <div class="form-group row">--}}
{{--                                    <label class="col-sm-10 col-form-label">إمكانية التعديل على العقد</label>--}}
{{--                                    <div class="col-sm-10">--}}
{{--                                        <select name="status" id="contract_status" class="form-control">--}}
{{--                                            <option value="">اختر حالة العقد</option>--}}
{{--                                            <option value="suspension" {{ $closedContract->status === 'suspension' ? 'selected' : '' }}>تعليق</option>--}}
{{--                                            <option value="extension" {{ $closedContract->status === 'extension' ? 'selected' : '' }}>تمديد</option>--}}
{{--                                            <option value="closure of the contract" {{ $closedContract->status === 'closure of the contract' ? 'selected' : '' }}>إغلاق العقد</option>--}}
{{--                                        </select>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                                <!-- Conditional Radio Button Section -->--}}
{{--                                <div id="closure_options" style="{{ $closedContract->status === 'closure of the contract' ? '' : 'display: none;' }}">--}}
{{--                                    <div class="form-group row">--}}
{{--                                        <label class="col-sm-10 col-form-label">إذا اخترت إغلاق العقد، اختر أحد الخيارات التالية:</label>--}}
{{--                                        <div class="col-sm-10">--}}
{{--                                            <div class="form-check form-check-inline">--}}
{{--                                                <input class="form-check-input" type="radio" name="closure_choice" value="Pay the full amount" id="pay_full" {{ $closedContract->closure_choice === 'Pay the full amount' ? 'checked' : '' }}>--}}
{{--                                                <label class="form-check-label" for="pay_full" style="margin-right: 10px;">دفع المبلغ الكامل</label>--}}
{{--                                            </div>--}}
{{--                                            <div class="form-check form-check-inline">--}}
{{--                                                <input class="form-check-input" type="radio" name="closure_choice" value="Transfer to debt with notes" id="transfer_debt" {{ $closedContract->closure_choice === 'Transfer to debt with notes' ? 'checked' : '' }}>--}}
{{--                                                <label class="form-check-label" for="transfer_debt" style="margin-right: 10px;">تحويل إلى دين مع ملاحظات</label>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}

{{--                                    <!-- Textarea for Debt Notes -->--}}
{{--                                    <div id="debt_notes_section" class="form-group row" style="{{ $closedContract->closure_choice === 'Transfer to debt with notes' ? '' : 'display: none;' }}">--}}
{{--                                        <x-textarea attribute="col-sm-10" label="أضف ملاحظات الدين" :value="$closedContract->debt_notes" name="debt_notes" placeholder="ادخل ملاحظات الدين"/>--}}
{{--                                    </div>--}}
{{--                                </div>--}}



{{--                                <div class="text-center">--}}
{{--                                    <button type="submit" class="btn btn-primary waves-effect waves-light">حفظ العقد</button>--}}
{{--                                </div>--}}
{{--                            </form>--}}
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
{{--            const contractStatusSelect = document.getElementById('contract_status');--}}
{{--            const closureOptionsDiv = document.getElementById('closure_options');--}}
{{--            const debtNotesSection = document.getElementById('debt_notes_section');--}}

{{--            showAdditionalFieldsCheckbox.addEventListener('change', function () {--}}
{{--                additionalFieldsDiv.style.display = this.checked ? 'block' : 'none';--}}
{{--            });--}}

{{--            contractStatusSelect.addEventListener('change', function () {--}}
{{--                closureOptionsDiv.style.display = this.value === 'closure of the contract' ? 'block' : 'none';--}}
{{--            });--}}

{{--            document.querySelectorAll('input[name="closure_choice"]').forEach(function (radio) {--}}
{{--                radio.addEventListener('change', function () {--}}
{{--                    debtNotesSection.style.display = this.value === 'Transfer to debt with notes' ? 'block' : 'none';--}}
{{--                });--}}
{{--            });--}}
{{--        });--}}
{{--    </script>--}}
{{--@endsection--}}
