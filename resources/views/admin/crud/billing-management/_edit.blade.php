@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('bill.edit_invoice') }}" :search="''" :route="''" :import="''" />
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{ route('dashboard.billingManagements.update', $billingManagement->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <!-- Supplier Select -->
                                            <div class="form-group row">
                                                <label for="supplier_id" class="col-form-label col-sm-10">{{ __('bill.select_supplier') }}</label>
                                                <div class="col-sm-10">
                                                    <select class="js-single-single" name="supplier_id" id="supplier_id" style="width: 100%;">
                                                        @foreach($suppliers as $supplier)
                                                            <option value="{{$supplier->id}}" {{ $supplier->id == $billingManagement->supplier_id ? 'selected' : '' }}> {{$supplier->name}} </option>
                                                        @endforeach
                                                    </select>
                                                    @error('supplier_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Maintenance Purchases Select -->
                                            <div class="form-group row">
                                                <label for="example-text-input" class="col-form-label col-sm-10">{{ __('bill.select_purchases') }}</label>
                                                <div class="col-sm-10">
                                                    <select class="js-multiple multiple-select" name="maintenancePurchases[]" multiple style="width: 100%;">
                                                        @foreach($maintenancePurchases as $maintenancePurchase)
                                                            <option value="{{$maintenancePurchase->id}}" {{ in_array($maintenancePurchase->id, $billingManagement->maintenancePurchases->pluck('id')->toArray()) ? 'selected' : '' }}>{{$maintenancePurchase->type_of_Purchase}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('maintenancePurchases')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- jQuery Select2 initialization -->
                                            <script>
                                                $(document).ready(function() {
                                                    $('.js-multiple').select2();
                                                });
                                            </script>

                                            <!-- Invoice Number -->
                                            <x-input attribute="col-sm-10" label="{{ __('bill.invoice_number') }}" type="number" name="invoice_number" value="{{ $billingManagement->invoice_number }}" placeholder="{{ __('bill.enter_invoice_number') }}"/>

                                            <!-- Invoice Date -->
                                            <x-input attribute="col-sm-10" label="{{ __('bill.invoice_date') }}" type="date" name="invoice_date" value="{{ $billingManagement->invoice_date }}" placeholder="{{ __('bill.enter_invoice_date') }}"/>

                                            <!-- Amount Before Tax -->
                                            <div class="form-group row">
                                                <label for="amount_before_tax" class="col-form-label col-sm-10">{{ __('bill.amount_before_tax') }} :</label>
                                                <div class="col-sm-10">
                                                    <input name="amount_before_tax" id="amount_before_tax"
                                                           value="{{ old('amount_before_tax', $billingManagement->amount_before_tax) }}"
                                                           class="form-control @error('amount_before_tax') is-invalid @enderror"
                                                           type="number" placeholder="{{ __('bill.amount_before_tax') }}"
                                                    >
                                                    @error('amount_before_tax')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Tax Percentage -->
                                            <div class="form-group row">
                                                <label for="tax_percentage" class="col-form-label col-sm-10">{{ __('bill.tax_percentage') }} :</label>
                                                <div class="col-sm-10">
                                                    <input name="tax_percentage" id="tax_percentage"
                                                           value="{{ old('tax_percentage', $billingManagement->tax_percentage) }}"
                                                           class="form-control @error('tax_percentage') is-invalid @enderror"
                                                           type="number" placeholder="{{ __('bill.enter_tax_percentage') }}"
                                                    >
                                                    @error('tax_percentage')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Total After Tax -->
                                            <div class="form-group row">
                                                <label for="total_after_tax" class="col-form-label col-sm-10">{{ __('bill.total_after_tax') }} : </label>
                                                    <div class="col-sm-10">
                                                    <input name="total_after_tax" id="total_after_tax"
                                                           value="{{ old('total_after_tax', $billingManagement->total_after_tax) }}" class="form-control @error('total_after_tax') is-invalid @enderror"
                                                           type="number" placeholder="{{ __('bill.enter_total_after_tax') }}" readonly>
                                                    @error('total_after_tax')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- Remaining Fields -->
                                            <div class="form-group row">
                                                <label for="example-text-input" class="col-form-label col-sm-10">{{ __('bill.supplier_tax_number') }} :</label>
                                                <div class="col-sm-10">
                                                    <input name="supplier_tax_number" id="supplier_tax_number"
                                                           value="{{ old('supplier_tax_number', $billingManagement->supplier_tax_number) }}"
                                                           class="form-control @error('supplier_tax_number') is-invalid @enderror"
                                                           type="text" placeholder="{{ __('bill.supplier_tax_number') }}"
                                                    >
                                                    @error('supplier_tax_number')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <x-input attribute="col-sm-10" label="{{ __('bill.purchase_quantity') }}" type="text" name="purchase_quantity" value="{{ old('purchase_quantity', $billingManagement->purchase_quantity) }}" placeholder="{{ __('bill.enter_purchase_quantity') }}"/>

                                            <x-button :attribute="getAction()" :item="$item" />

                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Simple Addition Script -->
    <script>
        $(document).ready(function() {
            // Function to simply add the values of amount_before_tax and tax_percentage
            function calculateTotal() {
                var amountBeforeTax = parseFloat($('#amount_before_tax').val()) || 0;
                var taxPercentage = parseFloat($('#tax_percentage').val()) || 0;
                var totalAfterTax = amountBeforeTax + taxPercentage; // Simple addition
                $('#total_after_tax').val(totalAfterTax); // Set value without any formatting
            }

            // Trigger calculation when amount or tax changes
            $('#amount_before_tax, #tax_percentage').on('input', function() {
                calculateTotal();
            });

            // Fetch tax number when supplier changes
            $('#supplier_id').change(function() {
                var supplierId = $(this).val();
                if (supplierId) {
                    $.ajax({
                        url: '{{ route('dashboard.getExitTaxNumber') }}',
                        type: 'GET',
                        data: { supplier_id: supplierId },
                        success: function(response) {
                            $('#supplier_tax_number').val(response.supplier_tax_number);
                        },
                        error: function(xhr, status, error) {
                            console.error(error);
                        }
                    });
                } else {
                    $('#supplier_tax_number').val('');
                }
            });
        });
    </script>
@endsection



{{--@extends('admin.layouts.app')--}}

{{--@section('content')--}}
{{--    <div class="content">--}}
{{--        <div class="container-fluid">--}}
{{--            <x-nav title="تعديل  فاتورة" :search="''" :route="''" :import="''" />--}}
{{--            <!-- end page-title -->--}}
{{--            <div class="row">--}}
{{--                <div class="col-12">--}}
{{--                    <div class="card m-b-30">--}}
{{--                        <div class="card-body">--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-lg-6">--}}
{{--                                    <div class="p-20">--}}
{{--                                        <form action="{{route('dashboard.billingManagements.update',$billingManagement->id)}}" method="POST" enctype="multipart/form-data">--}}
{{--                                            @csrf--}}
{{--                                            @method('PUT')--}}

{{--                                            <div class="form-group row">--}}
{{--                                                <label for="supplier_id" class="col-form-label col-sm-10"> اختر اسم المورد</label>--}}
{{--                                                <div class="col-sm-10">--}}
{{--                                                    <select class="js-single-single" name="supplier_id" style="width: 100%;">--}}
{{--                                                        @foreach($suppliers as $supplier)--}}
{{--                                                            <option value="{{$supplier->id}}" {{ $selectedSupplier == $supplier->id ? 'selected' : '' }}> {{$supplier->name}} </option>--}}
{{--                                                        @endforeach--}}

{{--                                                    </select>--}}
{{--                                                    @error('supplier_id')--}}
{{--                                                    <span class="invalid-feedback" role="alert">--}}
{{--                                                    <strong>{{ $message }}</strong>--}}
{{--                                                </span>--}}
{{--                                                    @enderror--}}
{{--                                                </div>--}}
{{--                                            </div>--}}


{{--                                            <div class="form-group row">--}}
{{--                                                <label for="example-text-input" class="col-form-label col-sm-10">اختر المشتريات</label> <!-- Adjusted label text -->--}}
{{--                                                <div class="col-sm-10">--}}
{{--                                                    <select class="js-multiple multiple-select" name="maintenancePurchases[]" multiple style="width: 100%;">--}}
{{--                                                        @foreach($maintenancePurchases as $maintenancePurchase)--}}
{{--                                                            <option value="{{$maintenancePurchase->id}}">{{$maintenancePurchase->type_of_Purchase}}</option>--}}
{{--                                                        @endforeach--}}

{{--                                                    </select>--}}
{{--                                                    @error('maintenancePurchases')--}}
{{--                                                    <span class="invalid-feedback" role="alert">--}}
{{--                                                        <strong>{{ $message }}</strong>--}}
{{--                                                    </span>--}}
{{--                                                    @enderror--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                            <script>--}}
{{--                                                $(document).ready(function() {--}}
{{--                                                    $('.js-multiple').select2();--}}
{{--                                                });--}}
{{--                                            </script>--}}

{{--                                            <x-input attribute="col-sm-10" label=" رقم الفاتورة" type="number" name="invoice_number" :value="$billingManagement->invoice_number" placeholder="ادخل رقم الفاتورة"/>--}}
{{--                                            <x-input attribute="col-sm-10" label="تاريخ الفاتورة" type="date" name="invoice_date" :value="$billingManagement->invoice_date" placeholder="ادخل تاريخ الفاتورة "/>--}}

{{--                                            <x-input attribute="col-sm-10" label="المبلغ قبل الضريبة" type="number" name="amount_before_tax" :value="$billingManagement->amount_before_tax" placeholder="ادخل المبلغ قبل الضريبة"/>--}}
{{--                                            <x-input attribute="col-sm-10" label="نسبة الضريبة" type="number" name="tax_percentage" :value="$setting_purchase_tax_rate->purchase_tax_rate" placeholder="ادخل المبلغ قبل الضريبة"/>--}}
{{--                                            <x-input attribute="col-sm-10" label="المجموع بعد الضريبة" type="number" name="total_after_tax" :value="$billingManagement->total_after_tax" placeholder="ادخل المجموع بعد الضريبة"/>--}}

{{--                                            <x-input attribute="col-sm-10" label="الرقم الضريبي للمورد" type="type" name="supplier_tax_number" :value="$billingManagement->supplier_tax_number" placeholder="ادخل الرقم الضريبي للمورد"/>--}}
{{--                                            <x-input attribute="col-sm-10" label="كمية المشتريات" type="type" name="purchase_quantity" :value="$billingManagement->purchase_quantity" placeholder="ادخل كمية المشتريات"/>--}}

{{--                                            <x-button :attribute="getAction()" :item="$item" />--}}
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
{{--@endsection--}}

