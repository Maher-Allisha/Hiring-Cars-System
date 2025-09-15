@extends('admin.layouts.app')

@section('content')

    <style>
        .custom-delete-button {
            padding: 4px 8px; /* Adjust padding to make the button smaller */
            font-size: 12px; /* Smaller font size */
            border-radius: 4px; /* Rounded corners for better aesthetics */
            line-height: 1; /* Adjust line height to match size */
            height: 30px; /* Set a fixed height */
            width: auto; /* Automatically adjust width to text */
            background-color: #ff4d4f; /* Custom red color for danger button */
            border: none; /* Remove default border */
            transition: all 0.3s ease; /* Smooth hover transition */
        }

        .custom-delete-button:hover {
            background-color: #d9363e; /* Slightly darker red on hover */
            color: #fff; /* Ensure text color is white */
            transform: scale(1.05); /* Slight zoom effect on hover */
        }

        .custom-delete-button:focus {
            outline: none; /* Remove focus outline */
            box-shadow: 0 0 0 3px rgba(255, 77, 79, 0.5); /* Subtle focus shadow */
        }

    </style>
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('maintenance-order.edit_maintenance_order') }}" :route="''" :search="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                                        <form action="{{ route('dashboard.maintenanceOrders.update', $maintenanceOrder->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            <div class="form-group row">
                                                <div class="form-group col-sm-4">
                                                    <label for="car_id" class="col-form-label col-sm-10">{{ __('maintenance-order.choose_plate_number') }}</label>
                                                    <select class="js-single single-select" name="car_id" id="car_id" style="width: 100% !important;">
                                                        <option value="">{{ __('maintenance-order.choose_vehicle') }}</option>
                                                        @foreach($cars as $car)
                                                            <option value="{{ $car->id }}" {{ $maintenanceOrder->car_id == $car->id ? 'selected' : '' }}>
                                                                {{ $car->plate_number }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('car_id')
                                                    <span class="invalid-feedback" role="alert">
                                                          <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                                <x-select-2 name="driver_id" :options="$drivers" label="{{ __('maintenance-order.choose_driver') }}" :addNewRoute="''" :selectedValue="$maintenanceOrder->driver_id" />
                                                <x-select-2 name="workshop_branch_id" :options="$workshopBranches" label="{{ __('maintenance-order.choose_workshop_branch') }}" :addNewRoute="''" :selectedValue="$maintenanceOrder->workshop_branch_id" />
                                            </div>
                                            <div class="form-group row">
                                                <x-select-2 name="workshop_type_id" :options="$workshopTypes" label="{{ __('maintenance-order.choose_workshop_type') }}" :addNewRoute="''" :selectedValue="$maintenanceOrder->workshop_type_id" />
                                                <x-select-multi-2 name="maintenanceItems" :options="$maintenanceItems" label="{{ __('maintenance-order.maintenance_items') }}" :addNewRoute="''" :selectedValues="$maintenanceOrder->maintenanceItems->pluck('id')->toArray()" />
                                                <x-input attribute="col-sm-4" label="{{ __('maintenance-order.code') }}" type="text" name="code" :value="$maintenanceOrder->code" placeholder="{{ __('maintenance-order.enter_code') }}"/>
                                            </div>






                                            <div class="form-group row">
                                                <div class="form-group col-sm-4">
                                                    <label for="category" class="col-form-label col-sm">{{ __('maintenance-order.choose_category') }}</label>
                                                    <select name="category" id="category" class="js-single single-select" style="width: 100% !important;">
                                                        <option value="">{{ __('maintenance-order.choose_category') }}</option>
                                                        <option value="maintenance" {{ $maintenanceOrder->category == 'maintenance' ? 'selected' : '' }}>{{ __('maintenance-order.maintenance') }}</option>
                                                        <option value="service" {{ $maintenanceOrder->category == 'service' ? 'selected' : '' }}>{{ __('maintenance-order.service') }}</option>
                                                        <option value="accident" {{ $maintenanceOrder->category == 'accident' ? 'selected' : '' }}>{{ __('maintenance-order.accident') }}</option>
                                                    </select>
                                                </div>
                                                <div class="col-sm-4">
                                                <label for="exit_counter" class="col-form-label col-sm-10">{{ __('maintenance-order.exit_counter') }}:</label>
                                                    <input name="exit_counter" id="exit_counter"
                                                           value="{{ $maintenanceOrder->exit_counter }}"
                                                           class="form-control @error('exit_counter') is-invalid @enderror"
                                                           type="text" placeholder="{{ __('maintenance-order.enter_exit_counter') }}">
                                                    @error('exit_counter')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>
                                                <x-input attribute="col-sm-4" label="{{ __('maintenance-order.current_date') }}" type="date" name="current_date" :value="$maintenanceOrder->current_date" placeholder="{{ __('maintenance-order.enter_current_date') }}"/>
                                                <x-input attribute="col-sm-4" label="{{ __('maintenance-order.replay_date') }}" type="date" name="replay_date" :value="$maintenanceOrder->replay_date ? $maintenanceOrder->replay_date : ''" placeholder="{{ __('maintenance-order.enter_replay_date') }}"/>
                                            </div>
                                            <div class="form-group">
                                                <div class="form-group col-sm-4">
                                                    <label for="example-text-input" class="col-form-label col-sm-10">{{ __('external-maintenance-document.add_external_maintenance_document') }}</label>
                                                    <input name="documents[]"
                                                           class="form-control @error('documents') is-invalid @enderror"
                                                           type="file"
                                                           multiple>
                                                    @error('documents')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>


                                                <div class="col-sm-6">
                                                    <label for="identity-photo" class="col-form-label">{{ __('external-maintenance-document.current_documents') }}</label>
                                                    <br>
                                                    @if($maintenanceOrder->documents && $maintenanceOrder->documents->count() > 0)
                                                        @foreach($maintenanceOrder->documents as $document)
                                                            @php
                                                                $fileExtension = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION));
                                                            @endphp

                                                            @if(in_array($fileExtension, ['jpg', 'png', 'jpeg']))
                                                                <a href=" {{ asset('storage/app/public/'.$document->file_path) }}" target="_blank">
                                                                    <img src="{{ asset('storage/app/public/'.$document->file_path) }}"
                                                                         alt="{{ __('user.image') }}"
                                                                         class="img-thumbnail"
                                                                         style="max-width: 100px; margin-right: 5px;">
                                                                </a>
                                                                <button type="button"
                                                                        class="btn btn-danger delete-document custom-delete-button"
                                                                        data-doc-id="{{ $document->id }}">
                                                                    {{ __('user.delete') }}
                                                                </button>
                                                            @else

                                                                <li>
                                                                    <a href="{{ asset('storage/app/public/'.$document->file_path) }}" target="_blank">{{ __('user.view_document') }}</a>
                                                                    <input type="checkbox" name="delete_documents[]" value="{{ $document->id }}">
                                                                </li>

                                                            @endif

                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>


                                            <x-textarea attribute="col-sm-10" label="{{ __('maintenance-order.add_notes') }}:" :value="$maintenanceOrder->notes" name="notes" placeholder="{{ __('maintenance-order.enter_notes') }}"/>


{{--                                            <x-multi-file-input :edit="getAction()" attribute="col-sm-10" label="{{ __('maintenance-order.other_documents') }}:" type="file" name="documents"/>--}}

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

    <script>
        $(document).ready(function() {
            $('.delete-document').on('click', function(event) {
                var documentId = $(this).data('doc-id');
                if (confirm("{{ __('external-maintenance-document.confirm_delete') }}")) {
                    $.ajax({
                        url: "{{ route('dashboard.maintenanceOrders.deleteDocument') }}", // Adjust route as necessary
                        method: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            document_id: documentId
                        },
                        success: function(response) {
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            alert('{{ __('external-maintenance-document.delete_error') }}');
                        }
                    });
                }
            });
        });
    </script>

@endsection
