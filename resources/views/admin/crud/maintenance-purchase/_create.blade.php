@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('maintenance-purchase.add_maintenance_purchase') }}" :search="''" :route="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.maintenancePurchases.store')}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <x-select-2 name="supplier_id" :options="$suppliers" label="{{ __('maintenance-purchase.choose_supplier') }}" :addNewRoute="''" :selectedValue="''" />
                                            <x-input attribute="col-sm-10" label="{{ __('maintenance-purchase.tax_number') }}" type="type" name="tax_number" value="" placeholder="{{ __('maintenance-purchase.tax_number') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('maintenance-purchase.supplier_phone') }}" type="type" name="supplier_phone" value="" placeholder="{{ __('maintenance-purchase.supplier_phone') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('maintenance-purchase.supplier_address') }}" type="type" name="supplier_address" value="" placeholder="{{ __('maintenance-purchase.supplier_address') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('maintenance-purchase.type_of_purchase') }}" type="type" name="type_of_Purchase" value="" placeholder="{{ __('maintenance-purchase.type_of_purchase') }}"/>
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
