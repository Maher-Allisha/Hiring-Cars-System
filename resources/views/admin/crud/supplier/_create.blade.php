@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('supplier.add_supplier') }}" :search="''" :route="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{ route('dashboard.suppliers.store') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <x-input attribute="col-sm-10" label="{{ __('supplier.supplier_name') }}" type="text" name="name" value="" placeholder="{{ __('supplier.enter_supplier_name') }}"/>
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
