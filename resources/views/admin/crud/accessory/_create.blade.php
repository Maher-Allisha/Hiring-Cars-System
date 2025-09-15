@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('accessory.add_new_accessory') }}" :search="''" :route="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{ route('dashboard.accessories.store') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <x-input attribute="col-sm-10" label="{{ __('accessory.accessory_name_ar') }}" type="type" name="name" value="" placeholder="{{ __('accessory.enter_accessory_name_ar') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('accessory.accessory_name_en') }}" type="type" name="english_name" value="" placeholder="{{ __('accessory.enter_accessory_name_en') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('accessory.description') }}" type="type" name="description" value="" placeholder="{{ __('accessory.enter_description') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('accessory.price') }}" type="number" name="price" value="" placeholder="{{ __('accessory.enter_price') }}"/>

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
