@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{__('discount.update-discount')}}" :route="''" :search="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.discount_lists.update',$discount_list->id)}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <x-input attribute="col-sm-10" label="{{ __('discount.name_ar') }}" type="type" name="name" :value="$discount_list->name" placeholder="{{ __('discount.enter_discount_name_ar') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('discount.name_en') }}" type="type" name="english_name" :value="$discount_list->english_name" placeholder="{{ __('discount.enter_discount_name_en') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('discount.discount') }}" type="type" name="discount" :value="$discount_list->discount" placeholder="{{ __('discount.enter_discount') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('discount.percentage') }}" type="type" name="percentage" :value="$discount_list->percentage" placeholder="{{ __('discount.enter_percentage') }}"/>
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

