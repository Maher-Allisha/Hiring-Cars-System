@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('transponder.show_transponder') }}" :search="''" :route="''" :import="''"/>
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="" method="POST" enctype="multipart/form-data">


                                            <div class="form-group row  align-items-center">
                                                <!-- Identity Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="identity-number" class="col-form-label mr-2">{{ __('transponder.car') }}</label>
                                                    <p id="identity-number" class="form-control-plaintext mb-0">{{ $transponder->car->vehicle_chassis_number }}</p>
                                                </div>
                                                <!-- Phone Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="phone-number" class="col-form-label mr-2">{{ __('transponder.branch') }}</label>
                                                    <p id="phone-number" class="form-control-plaintext mb-0">{{ $transponder->branch->name }}</p>
                                                </div>

                                                <div class="col-md-3 d-flex align-items-center text-nowrap" style="margin-right: 128px;">
                                                    <label for="phone-number" class="col-form-label mr-2">{{ __('transponder.driver') }}</label>
                                                    <p id="phone-number" class="form-control-plaintext mb-0">{{ $transponder->driver->name }}</p>
                                                </div>
                                            </div>

                                            <div class="form-group row  align-items-center">
                                                <!-- Identity Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="identity-number" class="col-form-label mr-2">{{ __('transponder.notes') }}</label>
                                                    <p id="identity-number" class="form-control-plaintext mb-0">{{ $transponder->note }}</p>
                                                </div>

                                            </div>



                                            @include('admin.crud.technical-car._technical-status-show')

                                            <div class="text-center">
                                                <a href="{{ route('dashboard.transponders.index') }}" class="btn btn-primary waves-effect waves-light">{{ __('transponder.back_to_table') }}</a>
                                            </div>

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
