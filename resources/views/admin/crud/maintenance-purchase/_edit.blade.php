@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('maintenance-purchase.edit_maintenance_purchase') }}" :route="''" :search="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.maintenancePurchases.update', $maintenancePurchase->id)}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <x-select-2 name="supplier_id" :options="$suppliers" label="{{ __('maintenance-purchase.choose_supplier') }}" :addNewRoute="''" :selectedValue="$selectedSupplier" />
                                            <x-input attribute="col-sm-10" label="{{ __('maintenance-purchase.tax_number') }}" type="type" name="tax_number" :value="$maintenancePurchase->tax_number" placeholder="{{ __('maintenance-purchase.enter_tax_number') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('maintenance-purchase.supplier_phone') }}" type="type" name="supplier_phone" :value="$maintenancePurchase->supplier_phone" placeholder="{{ __('maintenance-purchase.enter_supplier_phone') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('maintenance-purchase.supplier_address') }}" type="type" name="supplier_address" :value="$maintenancePurchase->supplier_address" placeholder="{{ __('maintenance-purchase.enter_supplier_address') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('maintenance-purchase.type_of_purchase') }}" type="type" name="type_of_Purchase" :value="$maintenancePurchase->type_of_Purchase" placeholder="{{ __('maintenance-purchase.enter_type_of_purchase') }}"/>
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
