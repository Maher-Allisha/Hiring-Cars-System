@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('transponder.add_transponder') }}" :search="''" :route="''" :import="''" />

            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                                        <form action="{{ route('dashboard.transponders.store') }}" method="POST" enctype="multipart/form-data">
                                            @csrf

                                            <div class="form-group row">

                                                <div class="col-sm-4">
                                                    <label for="example-text-input" class="col-form-label col-sm-10">{{ __('vehicle_rent.select_car') }}:</label> <!-- Adjusted label text -->

                                                    {{--                                        <select class="js-single-single" name="car_id" style="width: 100%;" onchange="displayCarDetails(this.value)">--}}
                                                    <select class="js-single-single" name="car_id" style="width: 100%;">
                                                        <option style="background: #0c5460" >{{__('vehicle_rent.choose_a_vehicle')}}</option>
                                                        @foreach($cars as $car)
                                                            <option value="{{$car->id}}" data-details="{{ json_encode($car) }}">{{$car->vehicle_chassis_number}}</option>
                                                        @endforeach
                                                        <option style="background: #0c5460" value="addNew">إضافة سيارة</option>
                                                    </select>
                                                    @error('car_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                    @enderror
                                                </div>

                                                <x-select name="branch_id" :options="$branches" label="{{ __('transponder.branch') }}" />
                                                <x-select name="driver_id" :options="$drivers" label="{{ __('transponder.driver') }}" />
                                            </div>
                                            <x-textarea attribute="col-sm-10" label="{{ __('transponder.notes') }}" :value="''" name="note" placeholder="{{ __('transponder.enter_note') }}" />

                                            @include('admin.crud.technical-car._technical-status-add')
                                            <x-button :attribute="getAction()" :item="$item" />
                                        </form>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>
    </div>
        <!-- container-fluid -->
    <script>

        $(document).ready(function () {

            function fetchCarDetails(carId) {
                $.ajax({
                    url: "{{ route('dashboard.cars.details') }}",
                    type: "GET",
                    data: { car_id: carId },
                    success: function (response)
                    {

                        let car = response.car;
                        let vehicleCheckRecord = response.vehicleCheckRecord;
                        let images = response.images;


                        let imageContainer = $("#image-preview");
                        imageContainer.empty(); // Clear previous images

                        if (images.length > 0) {
                            response.images.forEach(imageObj => {
                                // imageObj is expected to be an object with both "id" and "url"
                                imageContainer.append(`
                                    <div class="image-wrapper" data-image-id="${imageObj.id}">
                                        <img src="${imageObj.url}" alt="Car Image" class="img-thumbnail" style="max-width: 150px; margin: 5px;">
                                        <button type="button" class="btn btn-danger ml-2 delete-image-insurance-photo" data-photo-id="${imageObj.id}" data-car-id="${car.id}">
                                            Delete
                                        </button>
                                    </div>
                                `);
                            });
                        } else {
                            imageContainer.append(`<p>No images available.</p>`);
                        }


                        let technicalStatusId = vehicleCheckRecord.technical_status_id;
                        $(".technical_status_id").val(technicalStatusId).trigger('change');


                        $('#fuel_type').val(vehicleCheckRecord.fuel_type);
                        $('#oil_type').val(vehicleCheckRecord.oil_type);
                        $('#meter_reading').val(vehicleCheckRecord.meter_reading);
                        $('#reflective_triangle_availability').val(vehicleCheckRecord.reflective_triangle_availability);
                        $('#fire_extinguisher_availability').val(vehicleCheckRecord.fire_extinguisher_availability);
                        $('#interior_screen_status').val(vehicleCheckRecord.interior_screen_status);
                        $('#interior_upholstery_status').val(vehicleCheckRecord.interior_upholstery_status);
                        $('#tire_status').val(vehicleCheckRecord.tire_status);
                        $('#first_aid_kit_status').val(vehicleCheckRecord.first_aid_kit_status);
                        $('#amount_of_fuel_available').val(vehicleCheckRecord.amount_of_fuel_available);
                        $('#recall_date').val(vehicleCheckRecord.recall_date);
                        $('#oil_change_date').val(vehicleCheckRecord.oil_change_date);
                        $('#air_status').val(vehicleCheckRecord.air_status);
                        $('#radio_recorder_status').val(vehicleCheckRecord.radio_recorder_status);
                        $('#speedometer_status').val(vehicleCheckRecord.speedometer_status);
                        $('#cover_equipment').val(vehicleCheckRecord.cover_equipment);
                        $('#spare_wheel_status').val(vehicleCheckRecord.spare_wheel_status);
                        $('#key_status').val(vehicleCheckRecord.key_status);

                        $('#exit_counter').val(vehicleCheckRecord.exit_counter);
                        $('#note_one').val(vehicleCheckRecord.note_one);
                        $('#note_two').val(vehicleCheckRecord.note_two);
                        $('#technical_status_id').val(vehicleCheckRecord.technical_status_id);

                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            }
            // When a vehicle is selected, fetch its details.
            $('.js-single-single').on('change', function () {
                const carId = $(this).val();
                if (carId !== 'addNew') {
                    fetchCarDetails(carId);
                }
            });


        });

        $(document).ready(function(){
            // Use event delegation in case the delete buttons are dynamically added
            $(document).on('click', '.delete-image-insurance-photo', function(event){
                event.preventDefault();  // Prevent default button behavior

                var photoID = $(this).data('photo-id');
                var imageWrapper = $(this).closest('.image-wrapper'); // Locate the parent container

                if (confirm("Are you sure you want to delete this image?")) {
                    $.ajax({
                        url: "{{ route('dashboard.cars.technical_photo') }}", // Adjust this route if necessary
                        method: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                            photo_id: photoID
                        },
                        success: function(response){
                            // Optionally, remove the image from the DOM instead of reloading the page
                            // location.reload();
                            imageWrapper.remove();
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        });


        $(document).ready(function () {
            $('.js-single-single').select2();
            $(".js-single-single").change(function () {
                var selectedValue = $(this).val();
                if (selectedValue === "addNew") {
                    window.location.href = "{{ route('dashboard.cars.create') }}";
                }
            });
        });

        function toggleConditionalFields() {
            if ($('#leaseToOwn').is(':checked')) {
                $('#conditionalFields').show();
            } else {
                $('#conditionalFields').hide();
                $('#conditionalFields').find('input').val('');
            }
        }
    </script>
@endsection

@section('scripts')
    <script src="{{asset('assets/js/select2.min.js')}}"></script>
@endsection
