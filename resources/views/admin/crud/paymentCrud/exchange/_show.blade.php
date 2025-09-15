@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('exchange.show_exchange') }}" :route="''" :search="''" :import="''" />
            <!-- Page title end -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <!-- Section: Receipt Details -->
                            <div class="section-header">
                                <h4 class="text-center">{{ __('exchange.details') }}</h4>
                                <hr>
                            </div>

                            <!-- Details Table -->
                            <table class="table table-bordered table-striped">
                                <tbody>
                                <!-- Date -->
                                <tr>
                                    <th>{{ __('exchange.date') }} :</th>
                                    <td>{{ $exchange->date }}</td>
                                </tr>

                                <!-- Document Type -->
                                <tr>
                                    <th>{{ __('exchange.document_type') }} :</th>
                                    <td>{{ $exchange->type_of_document }}</td>
                                </tr>

                                <!-- Employee Name -->
                                <tr>
                                    <th>{{ __('exchange.employee_name') }} :</th>
                                    <td>{{ $exchange->employee_name }}</td>
                                </tr>

                                <!-- Customer Name -->
                                <tr>
                                    <th>{{ __('exchange.customer_name') }} :</th>
                                    <td>{{ $exchange->user->name }}</td>
                                </tr>

                                <!-- Amount -->
                                <tr>
                                    <th>{{ __('exchange.amount') }} :</th>
                                    <td>{{ $exchange->amount }}</td>
                                </tr>

                                <!-- Payment Type -->
                                <tr>
                                    <th>{{ __('exchange.payment_type') }} :</th>
                                    <td>{{ $exchange->payment_type }}</td>
                                </tr>

                                <!-- Transfer Date -->
                                <tr>
                                    <th>{{ __('exchange.transfer_date') }} :</th>
                                    <td>{{ $exchange->transfer_date }}</td>
                                </tr>

                                <!-- Notes -->
                                <tr>
                                    <th>{{ __('exchange.notes') }} :</th>
                                    <td>{{ $exchange->notes }}</td>
                                </tr>

                                <!-- Pay Now or Later -->
                                <tr>
                                    <th>{{ __('exchange.pay_now_or_later') }} :</th>
                                    <td>{{ $exchange->pay_now_or_later == 'pay_now' ? __('exchange.pay_now') : __('exchange.pay_later') }}</td>
                                </tr>

                                </tbody>
                            </table>

                            <!-- Back Button -->
                            <div class="text-center mt-4">
                                <a href="{{ route('dashboard.exchanges.index') }}" class="btn btn-primary">{{ __('exchange.back_to_list') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- End row -->
        </div> <!-- End container-fluid -->
    </div> <!-- End content -->
@endsection
