@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('exchange.edit_exchange') }}" :search="''" :route="''" :import="''" />
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.exchanges.update', $exchange->id)}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            <x-input attribute="col-sm-10" label="{{ __('exchange.date') }}:" type="date" name="date" value="{{ old('date', $exchange->date) }}" placeholder="{{ __('exchange.enter_date') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('exchange.document_type') }}:" type="type" name="type_of_document" value="{{ old('type_of_document', $exchange->type_of_document) }}" placeholder="{{ __('exchange.enter_document_type') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('exchange.employee_name') }}:" type="type" name="employee_name" value="{{ old('employee_name', $exchange->employee_name) }}" placeholder="{{ __('exchange.enter_employee_name') }}"/>
                                            <x-select-2 name="user_id" :options="$users" label="{{ __('exchange.select_customer') }}" :addNewRoute="''" :selectedValue="$selectedUser" />
                                            <x-input attribute="col-sm-10" label="{{ __('exchange.amount') }}:" type="type" name="amount" value="{{ old('amount', $exchange->amount) }}" placeholder="{{ __('exchange.enter_amount') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('exchange.payment_type') }}:" type="type" name="payment_type" value="{{ old('payment_type', $exchange->payment_type) }}" placeholder="{{ __('exchange.enter_payment_type') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('exchange.transfer_date') }}:" type="date" name="transfer_date" value="{{ old('transfer_date', $exchange->transfer_date) }}" placeholder="{{ __('exchange.enter_transfer_date') }}"/>
                                            <x-textarea attribute="col-sm-10" label="{{ __('exchange.notes') }}:" :value="old('notes', $exchange->notes)" name="notes" placeholder="{{ __('exchange.enter_notes') }}"/>

                                            <label for="example-text-input" class="col-form-label col-sm-10">{{ __('exchange.pay_now_or_later') }}:</label>
                                            <div class="form-group row">
                                                <div class="col-sm-10">
                                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                        <label class="btn btn-outline-primary {{ $exchange->pay_now_or_later == 'pay_now' ? 'active' : '' }}">
                                                            <input type="radio" name="pay_now_or_later" id="now" value="pay_now" autocomplete="off" {{ $exchange->pay_now_or_later == 'pay_now' ? 'checked' : '' }}> {{ __('exchange.pay_now') }}
                                                        </label>
                                                        <label class="btn btn-outline-primary {{ $exchange->pay_now_or_later == 'pay_later' ? 'active' : '' }}">
                                                            <input type="radio" name="pay_now_or_later" id="later" value="pay_later" autocomplete="off" {{ $exchange->pay_now_or_later == 'pay_later' ? 'checked' : '' }}> {{ __('exchange.pay_later') }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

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
@endsection
