@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('debt-exchange.show_debt_exchange') }}" :route="''" :search="''" :import="''" />
            <!-- Page title end -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <!-- Section: Receipt Details -->
                            <div class="section-header">
                                <h4 class="text-center">{{ __('debt-exchange.debt_exchange_details') }}</h4>
                                <hr>
                            </div>

                            <!-- Details Table -->
                            <table class="table table-bordered table-striped">
                                <tbody>
                                <!-- Date -->
                                <tr>
                                    <th>{{ __('debt-exchange.date') }} :</th>
                                    <td>{{ $debtExchange->date }}</td>
                                </tr>

                                <!-- Document Type -->
                                <tr>
                                    <th>{{ __('debt-exchange.document_type') }} :</th>
                                    <td>{{ $debtExchange->type_of_document }}</td>
                                </tr>

                                <!-- Employee Name -->
                                <tr>
                                    <th>{{ __('debt-exchange.employee_name') }} :</th>
                                    <td>{{ $debtExchange->employee_name }}</td>
                                </tr>

                                <!-- Customer Name -->
                                <tr>
                                    <th>{{ __('debt-exchange.customer_name') }} :</th>
                                    <td>{{ $debtExchange->user->name }}</td>
                                </tr>

                                <!-- Amount -->
                                <tr>
                                    <th>{{ __('debt-exchange.amount') }} :</th>
                                    <td>{{ $debtExchange->amount }}</td>
                                </tr>

                                <!-- Payment Type -->
                                <tr>
                                    <th>{{ __('debt-exchange.payment_type') }} :</th>
                                    <td>{{ $debtExchange->payment_type }}</td>
                                </tr>

                                <!-- Transfer Date -->
                                <tr>
                                    <th>{{ __('debt-exchange.transfer_date') }} :</th>
                                    <td>{{ $debtExchange->transfer_date }}</td>
                                </tr>

                                <!-- Notes -->
                                <tr>
                                    <th>{{ __('debt-exchange.notes') }} :</th>
                                    <td>{{ $debtExchange->notes }}</td>
                                </tr>

                                <!-- Pay Now or Later -->
                                <tr>
                                    <th>{{ __('debt-exchange.pay_now_or_later') }} :</th>
                                    <td>{{ $debtExchange->pay_now_or_later == 'pay_now' ? __('debt-exchange.pay_now') : __('debt-exchange.pay_later') }}</td>
                                </tr>

                                </tbody>
                            </table>

                            <!-- Back Button -->
                            <div class="text-center mt-4">
                                <a href="{{ route('dashboard.debtExchanges.index') }}" class="btn btn-primary">{{ __('debt-exchange.back_to_list') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- End row -->
        </div> <!-- End container-fluid -->
    </div> <!-- End content -->
@endsection
