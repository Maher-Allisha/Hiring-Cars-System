@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{__('accessory.update_accessory')}}" :route="''" :search="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.accessories.update',$accessory->id)}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <x-input attribute="col-sm-10" label="{{ __('accessory.accessory_name_ar') }}" type="type" name="name" :value="$accessory->name" placeholder="{{ __('accessory.enter_accessory_name_ar') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('accessory.accessory_name_en') }}" type="type" name="english_name" :value="$accessory->english_name" placeholder="{{ __('accessory.enter_accessory_name_en') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('accessory.description') }}" type="type" name="description" :value="$accessory->description" placeholder="{{ __('accessory.enter_description') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('accessory.price') }}" type="number" name="price" :value="$accessory->price" placeholder="{{ __('accessory.enter_price') }}"/>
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

