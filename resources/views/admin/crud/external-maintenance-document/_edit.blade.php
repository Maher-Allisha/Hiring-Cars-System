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
            <x-nav title="{{ __('external-maintenance-document.edit_external_documents') }}" :route="''" :search="''" :import="''" />
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{ route('dashboard.externalMaintenanceDocuments.update', $externalMaintenance->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            <div class="col-sm-4">
                                                <label for="car_id" class="col-form-label">{{ __('external-maintenance-document.select_plate_number') }}</label>
                                                <select class="js-single single-select" name="car_id" style="width: 150% !important;">
                                                    <option value="">{{ __('external-maintenance-document.select_car') }}</option>
                                                    @foreach($cars as $car)
                                                        <option value="{{ $car->id }}" {{ $selectedCar == $car->id ? 'selected' : '' }}>{{ $car->plate_number }}</option>
                                                    @endforeach
                                                </select>
                                                @error('car_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                            <br>

                                            <div class="form-group">
                                                    <label for="example-text-input" class="col-form-label">{{ __('external-maintenance-document.add_external_maintenance_document') }}</label>

                                                    <input name="documents[]"
                                                           class="form-control @error('documents') is-invalid @enderror"
                                                           type="file"
                                                           multiple>
                                                    @error('documents')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror

                                                    <div class="col-sm-6">
                                                        <label for="identity-photo" class="col-form-label">{{ __('external-maintenance-document.current_documents') }}</label>
                                                        <br>
                                                        @if($externalMaintenance->externalMaintenanceDocuments && $externalMaintenance->externalMaintenanceDocuments->count() > 0)
                                                            @foreach($externalMaintenanceDocument as $document)
                                                                    @php
                                                                        $fileExtension = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION));
                                                                    @endphp

                                                                    @if(in_array($fileExtension, ['jpg', 'png', 'jpeg']))
                                                                    <a href="{{ asset('storage/app/public/'.$document->file_path) }}" target="_blank">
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

    <!-- Delete Document Script -->
    <script>
        $(document).ready(function() {
            $('.delete-document').on('click', function(event) {
                var documentId = $(this).data('doc-id');
                if (confirm("{{ __('external-maintenance-document.confirm_delete') }}")) {
                    $.ajax({
                        url: "{{ route('dashboard.external-maintenance.deleteDocument') }}", // Adjust route as necessary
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
