@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('exchange.add_exchange') }}" :search="''" :route="''" :import="''" />
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.exchanges.store')}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <x-input attribute="col-sm-10" label="{{ __('exchange.date') }}:" type="date" name="date" value="" placeholder="{{ __('exchange.enter_date') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('exchange.document_type') }}:" type="type" name="type_of_document" value="" placeholder="{{ __('exchange.document_type') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('exchange.employee_name') }}:" type="type" name="employee_name" value="" placeholder="{{ __('exchange.employee_name') }}"/>
                                            <x-select name="user_id" :options="$users" label="{{ __('exchange.select_customer') }}" :addNewRoute="''" :selectedValue="''" />
                                            <x-input attribute="col-sm-10" label="{{ __('exchange.amount') }}:" type="type" name="amount" value="" placeholder="{{ __('exchange.amount') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('exchange.payment_type') }}:" type="type" name="payment_type" value="" placeholder="{{ __('exchange.payment_type') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('exchange.transfer_date') }}:" type="date" name="transfer_date" value="" placeholder="{{ __('exchange.enter_transfer_date') }}"/>
                                            <x-textarea attribute="col-sm-10" label="{{ __('exchange.notes') }}:" :value="''" name="notes" placeholder="{{ __('exchange.notes') }}"/>

                                            <label for="example-text-input" class="col-form-label col-sm-10">{{ __('exchange.pay_now_or_later') }}:</label>
                                            <div class="form-group row">
                                                <div class="col-sm-10">
                                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                        <label class="btn btn-outline-primary">
                                                            <input type="radio" name="pay_now_or_later" id="now" value="pay_now" autocomplete="off"> {{ __('exchange.pay_now') }}
                                                        </label>
                                                        <label class="btn btn-outline-primary">
                                                            <input type="radio" name="pay_now_or_later" id="later" value="pay_later" autocomplete="off"> {{ __('exchange.pay_later') }}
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
