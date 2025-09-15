@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('receipt.add_receipt') }}" :search="''" :route="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.receipts.store')}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <x-input attribute="col-sm-10" label="{{ __('receipt.date') }}" type="date" name="date" value="" placeholder="{{ __('receipt.enter_date') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('receipt.document_type') }}" type="type" name="type_of_document" value="" placeholder="{{ __('receipt.document_type') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('receipt.employee_name') }}" type="type" name="employee_name" value="" placeholder="{{ __('receipt.employee_name') }}"/>
                                            <x-select name="user_id" :options="$users" label="{{ __('receipt.select_customer') }}" :addNewRoute="''" :selectedValue="''" />
                                            <x-input attribute="col-sm-10" label="{{ __('receipt.amount') }}" type="type" name="amount" value="" placeholder="{{ __('receipt.amount') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('receipt.payment_type') }}" type="type" name="payment_type" value="" placeholder="{{ __('receipt.payment_type') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('receipt.transfer_date') }}" type="date" name="transfer_date" value="" placeholder="{{ __('receipt.transfer_date') }}"/>
                                            <x-textarea attribute="col-sm-10" label="{{ __('receipt.notes') }}" :value="''" name="notes" placeholder="{{ __('receipt.notes') }}"/>

                                            <label for="example-text-input" class="col-form-label col-sm-10">{{ __('receipt.pay_now_or_later') }}</label>
                                            <div class="form-group row">

                                                <div class="col-sm-10">
                                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                        <label class="btn btn-outline-primary">
                                                            <input type="radio" name="pay_now_or_later" id="now" value="pay_now" autocomplete="off"> {{ __('receipt.pay_now') }}
                                                        </label>
                                                        <label class="btn btn-outline-primary">
                                                            <input type="radio" name="pay_now_or_later" id="later" value="pay_later" autocomplete="off"> {{ __('receipt.pay_later') }}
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
