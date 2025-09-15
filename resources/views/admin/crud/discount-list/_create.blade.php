@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('discount.add_discount') }}" :route="''" :search="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{ route('dashboard.discount_lists.store') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <x-input attribute="col-sm-10" label="{{ __('discount.name_ar') }}" type="text" name="name" value="" placeholder="{{ __('discount.enter_discount_name_ar') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('discount.name_en') }}" type="text" name="english_name" value="" placeholder="{{ __('discount.enter_discount_name_en') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('discount.discount') }}" type="text" name="discount" value="" placeholder="{{ __('discount.enter_discount') }}"/>
                                            <x-input attribute="col-sm-10" label="{{ __('discount.percentage') }}" type="text" name="percentage" value="" placeholder="{{ __('discount.enter_percentage') }}"/>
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
