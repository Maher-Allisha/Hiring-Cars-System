@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('dept-receipt.show_receipt') }}" :route="''" :search="''" :import="''" />
            <!-- Page title end -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <!-- Section: Receipt Details -->
                            <div class="section-header">
                                <h4 class="text-center">{{ __('dept-receipt.receipt_details') }}</h4>
                                <hr>
                            </div>

                            <!-- Details Table -->
                            <table class="table table-bordered table-striped">
                                <tbody>
                                <!-- Date -->
                                <tr>
                                    <th>{{ __('dept-receipt.date') }} :</th>
                                    <td>{{ $debtCollection->date }}</td>
                                </tr>

                                <!-- Document Type -->
                                <tr>
                                    <th>{{ __('dept-receipt.document_type') }} :</th>
                                    <td>{{ $debtCollection->type_of_document }}</td>
                                </tr>

                                <!-- Employee Name -->
                                <tr>
                                    <th>{{ __('dept-receipt.employee_name') }} :</th>
                                    <td>{{ $debtCollection->employee_name }}</td>
                                </tr>

                                <!-- Customer Name -->
                                <tr>
                                    <th>{{ __('dept-receipt.customer_name') }} :</th>
                                    <td>{{ $debtCollection->user->name }}</td>
                                </tr>

                                <!-- Amount -->
                                <tr>
                                    <th>{{ __('dept-receipt.amount') }} :</th>
                                    <td>{{ $debtCollection->amount }}</td>
                                </tr>

                                <!-- Payment Type -->
                                <tr>
                                    <th>{{ __('dept-receipt.payment_type') }} :</th>
                                    <td>{{ $debtCollection->payment_type }}</td>
                                </tr>

                                <!-- Transfer Date -->
                                <tr>
                                    <th>{{ __('dept-receipt.transfer_date') }} :</th>
                                    <td>{{ $debtCollection->transfer_date }}</td>
                                </tr>

                                <!-- Notes -->
                                <tr>
                                    <th>{{ __('dept-receipt.notes') }} :</th>
                                    <td>{{ $debtCollection->notes }}</td>
                                </tr>

                                <!-- Pay Now or Later -->
                                <tr>
                                    <th>{{ __('dept-receipt.pay_now_or_later') }} :</th>
                                    <td>{{ $debtCollection->pay_now_or_later == 'pay_now' ? __('dept-receipt.pay_now') : __('dept-receipt.pay_later') }}</td>
                                </tr>

                                </tbody>
                            </table>

                            <!-- Back Button -->
                            <div class="text-center mt-4">
                                <a href="{{ route('dashboard.debtCollections.index') }}" class="btn btn-primary">{{ __('dept-receipt.back_to_list') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- End row -->
        </div> <!-- End container-fluid -->
    </div> <!-- End content -->
@endsection
