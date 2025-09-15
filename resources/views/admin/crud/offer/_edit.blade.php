@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('offer.edit_offer') }}" :route="''" :search="''" :import="''"/>
            <!-- end page-title -->
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                                        <form action="{{ route('dashboard.offers.update', $offer->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="form-group row">
                                            <x-input attribute="col-sm-3" label="{{ __('offer.name') }}" type="type" name="name" :value="$offer->name" placeholder="{{ __('offer.enter_offer_name') }}" />
                                            <x-input attribute="col-sm-3" label="{{ __('offer.discount') }}" type="number" name="discount" :value="$offer->discount" placeholder="{{ __('offer.enter_discount') }}" />
                                            <x-input attribute="col-sm-3" label="{{ __('offer.start_offer_date') }}" type="date" name="start_offer_date" :value="$offer->start_offer_date" placeholder="{{ __('offer.enter_start_offer_date') }}" />
                                            <x-input attribute="col-sm-3" label="{{ __('offer.expire_offer_date') }}" type="date" name="expire_offer_date" :value="$offer->expire_offer_date" placeholder="{{ __('offer.enter_expire_offer_date') }}" />
                                            </div>

                                            <div class="form-group row">
                                            <x-select name="branch_id" :options="$branches" label="{{ __('offer.choose_branch') }}" :selectedValue="$selectedOffer" />
                                            <x-select-multi-2 name="ManufacturerCompanies" :options="$ManufacturerCompanies" label="{{ __('offer.manufacturer_companies') }}" :selectedValues="$selectedManufacturerCompanies" :addNewRoute="''" />
                                            <x-select-multi-2 name="CarModels" :options="$CarModels" label="{{ __('offer.car_models') }}" :selectedValues="$selectedCarModels" :addNewRoute="''" />
                                            </div>
                                            <x-button :attribute="getAction()" :item="$item" />
                                        </form>
                                    </div>
                                </div>
                            </div> <!-- end row -->

                        </div>
                    </div>
                </div> <!-- end col -->

@endsection
