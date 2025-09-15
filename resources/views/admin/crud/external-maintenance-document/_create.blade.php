@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('external-maintenance-document.add_external_maintenance_document') }}" :search="''" :route="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.externalMaintenanceDocuments.store')}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <label for="car_id" class="col-form-label col-sm-10">{{ __('external-maintenance-document.select_plate_number') }}</label>
                                            <div class="col-sm-4">
                                                <select class="js-single single-select" name="car_id"  style="width: 290% !important;">
                                                    <option value="">{{ __('external-maintenance-document.select_car') }}</option>
                                                    @foreach($cars as $car)
                                                        <option value="{{ $car->id }}">{{ $car->plate_number }}</option>
                                                    @endforeach
                                                </select>
                                                @error('car_id')
                                                <span class="invalid-feedback" role="alert">
                                                  <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <br>
                                            <x-multi-file-input :edit="getAction()" attribute="col-sm-10" label="{{ __('external-maintenance-document.other_documents') }}" type="file" name="documents"/>
                                            <br>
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
