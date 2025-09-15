@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('bill.show_invoice') }}" :route="''" :search="''" :import="''" />
            <!-- Page title end -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <!-- Section: Order Details -->
                            <div class="section-header">
                                <h4 class="text-center">{{ __('bill.invoice_details') }}</h4>
                                <hr>
                            </div>

                            <!-- Details Table -->
                            <table class="table table-bordered table-striped">
                                <tbody>
                                <!-- Car Details -->
                                <tr>
                                    <th>{{ __('bill.supplier_name') }}</th>
                                    <td>{{ $billingManagement->supplier->name }}</td>
                                </tr>

                                <!-- Driver Details -->
                                <tr>
                                    <th>{{ __('bill.invoice_number') }}</th>
                                    <td>{{ $billingManagement->invoice_number }}</td>
                                </tr>

                                <!-- Workshop Details -->
                                <tr>
                                    <th>{{ __('bill.invoice_date') }}</th>
                                    <td>{{ $billingManagement->invoice_date }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('bill.amount_before_tax') }}</th>
                                    <td>{{ $billingManagement->amount_before_tax }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('bill.tax_percentage') }}</th>
                                    <td>{{ $billingManagement->tax_percentage }}</td>
                                </tr>

                                <tr>
                                    <th>{{ __('bill.total_after_tax') }}</th>
                                    <td>{{ $billingManagement->total_after_tax }}</td>
                                </tr>

                                <tr>
                                    <th>{{ __('bill.supplier_tax_number') }}</th>
                                    <td>{{ $billingManagement->supplier_tax_number }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('bill.purchase_quantity') }}</th>
                                    <td>{{ $billingManagement->purchase_quantity }}</td>
                                </tr>

                                <!-- Documents Section -->
                                @if($billingManagement->maintenancePurchases && $billingManagement->maintenancePurchases->count() > 0)
                                    <tr>
                                        <th>{{ __('bill.attached_purchases') }}</th>
                                        <td>
                                            <ul class="list-unstyled">
                                                @foreach($billingManagement->maintenancePurchases as $maintenancePurchase)
                                                    <li>{{ $maintenancePurchase->type_of_Purchase }}</li> <br>
                                                @endforeach
                                            </ul>
                                        </td>
                                    </tr>
                                @endif
                                </tbody>
                            </table>

                            <!-- Back Button -->
                            <div class="text-center mt-4">
                                <a href="{{ route('dashboard.billingManagements.index') }}" class="btn btn-primary">{{ __('bill.back_to_list') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- End row -->
        </div> <!-- End container-fluid -->
    </div> <!-- End content -->
@endsection
