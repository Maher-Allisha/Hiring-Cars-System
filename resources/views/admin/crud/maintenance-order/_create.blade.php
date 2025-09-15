@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('maintenance-order.add_maintenance_order') }}" :search="''" :route="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                                        <form action="{{ route('dashboard.maintenanceOrders.store') }}" method="POST" enctype="multipart/form-data">
                                            @csrf

                                            <div class="form-group row">
                                                <div class="form-group col-sm-4">
                                                    <label for="car_id" class="col-form-label col-sm-10">{{ __('maintenance-order.choose_plate_number') }}</label>
                                                    <select class="js-single single-select" name="car_id" id="car_id" style="width: 100% !important;">
                                                        <option value="">{{ __('maintenance-order.choose_vehicle') }}</option>
                                                        @foreach($cars as $car)
                                                            <option value="{{ $car->id }}">{{ $car->plate_number  }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('car_id')
                                                    <span class="invalid-feedback" role="alert">
                                                      <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                                <x-select-2 name="driver_id" :options="$drivers" label="{{ __('maintenance-order.choose_driver') }}" :addNewRoute="''" :selectedValue="''" />
                                                <x-select-2 name="workshop_branch_id" :options="$workshopBranches" label="{{ __('maintenance-order.choose_workshop_branch') }}" :addNewRoute="''" :selectedValue="''" />
                                            </div>
                                            <div class="form-group row">
                                                <x-select-2 name="workshop_type_id" :options="$workshopTypes" label="{{ __('maintenance-order.choose_workshop_type') }}" :addNewRoute="''" :selectedValue="''" />
                                                <x-select-multi-2 name="maintenanceItems" :options="$maintenanceItems" label="{{ __('maintenance-order.maintenance_items') }}" :addNewRoute="''" />
                                                <div class=" form-group col-sm-4">
                                                    <label for="category" class="col-form-label col-sm-10">{{ __('maintenance-order.choose_category') }}</label>
                                                    <select name="category" id="category" class="js-single single-select" style="width: 100% !important;">
                                                            <option value="">{{ __('maintenance-order.choose_category') }}</option>
                                                            <option value="maintenance">{{ __('maintenance-order.maintenance') }}</option>
                                                            <option value="service">{{ __('maintenance-order.service') }}</option>
                                                            <option value="accident">{{ __('maintenance-order.accident') }}</option>
                                                        </select>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <x-input attribute="col-sm-4" label="{{ __('maintenance-order.code') }}" type="text" name="code" :value="$code" placeholder="{{ __('maintenance-order.enter_code') }}"/>
                                                <x-input attribute="col-sm-4" label="{{ __('maintenance-order.current_date') }}" type="date" name="current_date" :value="$currentDate" placeholder="{{ __('maintenance-order.enter_current_date') }}"/>
                                                <div class="col-sm-4">
                                                    <label for="example-text-input"  class="col-form-label col-sm-10">{{ __('maintenance-order.exit_counter') }}:</label>
                                                    <input name="exit_counter" id="exit_counter" value="{{old('exit_counter')}}"
                                                           class="form-control @error('exit_counter') is-invalid @enderror"
                                                           type="text" placeholder="{{ __('maintenance-order.enter_exit_counter') }}"
                                                    >
                                                    @error('exit_counter')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror

                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <x-input attribute="col-sm-4" label="{{ __('maintenance-order.replay_date') }}" type="date" name="replay_date" :value="''" placeholder="{{ __('maintenance-order.enter_replay_date') }}"/>
                                                <x-multi-file-input attribute="col-sm-4" :edit="getAction()" label="{{ __('maintenance-order.other_documents') }}:" type="file" name="documents"/>
                                            </div>




                                            <x-textarea attribute="col-sm-10" label="{{ __('maintenance-order.add_notes') }}:" :value="''" name="notes" placeholder="{{ __('maintenance-order.enter_notes') }}"/>

                                            <!-- Update the file input field -->

                                            <x-button :attribute="getAction()" :item="$item" />
                                        </form>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
                    </div>
                </div>

    <script>
        $(document).ready(function() {
            $('#car_id').change(function() {
                var carId = $(this).val();
                if (carId) {
                    $.ajax({
                        url: '{{ route('dashboard.getExitCounter') }}', // Route to get the exit counter
                        type: 'GET',
                        data: { car_id: carId },
                        success: function(response) {
                            // Update the exit_counter input with the fetched value
                            $('#exit_counter').val(response.exit_counter);
                        },
                        error: function(xhr, status, error) {
                            console.error(error);
                        }
                    });
                } else {
                    $('#exit_counter').val(''); // Reset if no car selected
                }
            });
        });
    </script>

@endsection
