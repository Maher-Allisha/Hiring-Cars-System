@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('dept-receipt.edit_receipt') }}" :search="''" :route="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.debtCollections.update', $debtCollection->id)}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            <x-input attribute="col-sm-10" label="{{ __('dept-receipt.date') }} :" type="date" name="date" value="{{ old('date', $debtCollection->date) }}" placeholder="{{ __('dept-receipt.enter_date') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('dept-receipt.document_type') }} :" type="type" name="type_of_document" value="{{ old('type_of_document', $debtCollection->type_of_document) }}" placeholder="{{ __('dept-receipt.enter_document_type') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('dept-receipt.employee_name') }} :" type="type" name="employee_name" value="{{ old('employee_name', $debtCollection->employee_name) }}" placeholder="{{ __('dept-receipt.enter_employee_name') }}"/>
                                            <x-select-2 name="user_id" :options="$users" label="{{ __('dept-receipt.select_client_name') }}" :addNewRoute="''" :selectedValue="$selectedUser" />
                                            <x-input attribute="col-sm-10" label="{{ __('dept-receipt.amount') }} :" type="type" name="amount" value="{{ old('amount', $debtCollection->amount) }}" placeholder="{{ __('dept-receipt.enter_amount') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('dept-receipt.payment_type') }} :" type="type" name="payment_type" value="{{ old('payment_type', $debtCollection->payment_type) }}" placeholder="{{ __('dept-receipt.enter_payment_type') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('dept-receipt.transfer_date') }} :" type="date" name="transfer_date" value="{{ old('transfer_date', $debtCollection->transfer_date) }}" placeholder="{{ __('dept-receipt.enter_transfer_date') }}"/>
                                            <x-textarea attribute="col-sm-10" label="{{ __('dept-receipt.add_notes') }} :" :value="old('notes', $debtCollection->notes)" name="notes" placeholder="{{ __('dept-receipt.enter_notes') }}"/>

                                            <label for="example-text-input" class="col-form-label col-sm-10">{{ __('dept-receipt.pay_now_or_later') }} :</label>
                                            <div class="form-group row">
                                                <div class="col-sm-10">
                                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                        <label class="btn btn-outline-primary {{ $debtCollection->pay_now_or_later == 'pay_now' ? 'active' : '' }}">
                                                            <input type="radio" name="pay_now_or_later" id="now" value="pay_now" autocomplete="off" {{ $debtCollection->pay_now_or_later == 'pay_now' ? 'checked' : '' }}> {{ __('dept-receipt.pay_now') }}
                                                        </label>
                                                        <label class="btn btn-outline-primary {{ $debtCollection->pay_now_or_later == 'pay_later' ? 'active' : '' }}">
                                                            <input type="radio" name="pay_now_or_later" id="later" value="pay_later" autocomplete="off" {{ $debtCollection->pay_now_or_later == 'pay_later' ? 'checked' : '' }}> {{ __('dept-receipt.pay_later') }}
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
