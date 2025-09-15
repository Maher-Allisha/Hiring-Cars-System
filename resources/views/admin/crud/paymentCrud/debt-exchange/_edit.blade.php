@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('debt-exchange.edit_debt_exchange') }}" :search="''" :route="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.debtExchanges.update', $debtExchange->id)}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            <x-input attribute="col-sm-10" label="{{ __('debt-exchange.date') }}" type="date" name="date" value="{{ old('date', $debtExchange->date) }}" placeholder="{{ __('debt-exchange.enter_date') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('debt-exchange.document_type') }}" type="type" name="type_of_document" value="{{ old('type_of_document', $debtExchange->type_of_document) }}" placeholder="{{ __('debt-exchange.enter_document_type') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('debt-exchange.employee_name') }}" type="type" name="employee_name" value="{{ old('employee_name', $debtExchange->employee_name) }}" placeholder="{{ __('debt-exchange.enter_employee_name') }}"/>
                                            <x-select-2 name="user_id" :options="$users" label="{{ __('debt-exchange.select_client') }}" :addNewRoute="''" :selectedValue="$selectedUser" />
                                            <x-input attribute="col-sm-10" label="{{ __('debt-exchange.amount') }}" type="type" name="amount" value="{{ old('amount', $debtExchange->amount) }}" placeholder="{{ __('debt-exchange.enter_amount') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('debt-exchange.payment_type') }}" type="type" name="payment_type" value="{{ old('payment_type', $debtExchange->payment_type) }}" placeholder="{{ __('debt-exchange.enter_payment_type') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('debt-exchange.transfer_date') }}" type="date" name="transfer_date" value="{{ old('transfer_date', $debtExchange->transfer_date) }}" placeholder="{{ __('debt-exchange.enter_transfer_date') }}"/>
                                            <x-textarea attribute="col-sm-10" label="{{ __('debt-exchange.add_notes') }}" :value="old('notes', $debtExchange->notes)" name="notes" placeholder="{{ __('debt-exchange.enter_notes') }}"/>

                                            <label for="example-text-input" class="col-form-label col-sm-10">{{ __('debt-exchange.pay_now_or_later') }}</label>
                                            <div class="form-group row">
                                                <div class="col-sm-10">
                                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                        <label class="btn btn-outline-primary {{ $debtExchange->pay_now_or_later == 'pay_now' ? 'active' : '' }}">
                                                            <input type="radio" name="pay_now_or_later" id="now" value="pay_now" autocomplete="off" {{ $debtExchange->pay_now_or_later == 'pay_now' ? 'checked' : '' }}> {{ __('debt-exchange.pay_now') }}
                                                        </label>
                                                        <label class="btn btn-outline-primary {{ $debtExchange->pay_now_or_later == 'pay_later' ? 'active' : '' }}">
                                                            <input type="radio" name="pay_now_or_later" id="later" value="pay_later" autocomplete="off" {{ $debtExchange->pay_now_or_later == 'pay_later' ? 'checked' : '' }}> {{ __('debt-exchange.pay_later') }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            <x-button :attribute="getAction()" :item="$item" />
                                        </form>
                                    </div>
                                </div>
                            </div> <!-- end row -->

                        </div>
                    </div>
                </div> <!-- end col -->
            </div>

        </div>
        <!-- container-fluid -->

    </div>
@endsection
