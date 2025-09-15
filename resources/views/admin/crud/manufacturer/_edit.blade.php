@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="page-title-box">
                <x-nav title="{{ __('manufacturer.edit_manufacturer') }}" :route="''" :search="''" :import="''"/>
            </div>
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{ route('dashboard.manufacturers.update', $manufacturer->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <x-input attribute="col-sm-10" label="{{ __('manufacturer.company_name') }}" type="type" name="name" :value="$manufacturer->name" placeholder="{{ __('manufacturer.company_name') }}"/>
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
