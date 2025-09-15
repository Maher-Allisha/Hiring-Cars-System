<hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
<br>
<h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('technical-car.edit_technical-car') }}</h4>
<br>

<div class="form-group row">
        <x-input attribute="col-sm-6" id="fuel_type" label="{{ __('technical-car.fuel_type') }} :" type="type" name="fuel_type" :value="$VehicleCheckRecords->fuel_type" placeholder="{{ __('technical-car.enter_fuel_type') }} :"/>
        <x-input attribute="col-sm-6" id="oil_type" label="{{ __('technical-car.meter_reading') }} :" type="type" name="meter_reading" :value="$VehicleCheckRecords->meter_reading" placeholder="{{ __('technical-car.enter_meter_reading') }} :"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="meter_reading" label="{{ __('technical-car.oil_type') }} :" type="type" name="oil_type" :value="$VehicleCheckRecords->oil_type" placeholder="{{ __('technical-car.enter_oil_type') }} :"/>
        <x-input attribute="col-sm-6" id="reflective_triangle_availability" label="{{ __('technical-car.reflective_triangle_availability') }} :" type="type" name="reflective_triangle_availability" :value="$VehicleCheckRecords->reflective_triangle_availability" placeholder="{{ __('technical-car.enter_reflective_triangle_availability') }} :"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="fire_extinguisher_availability" label="{{ __('technical-car.fire_extinguisher_availability') }} :" type="type" name="fire_extinguisher_availability" :value="$VehicleCheckRecords->fire_extinguisher_availability" placeholder="{{ __('technical-car.enter_fire_extinguisher_availability') }} :"/>
        <x-input attribute="col-sm-6" id="interior_screen_status" label="{{ __('technical-car.interior_screen_status') }}  :" type="type" name="interior_screen_status" :value="$VehicleCheckRecords->interior_screen_status" placeholder="{{ __('technical-car.enter_interior_screen_status') }}  :"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="interior_upholstery_status" label="{{ __('technical-car.interior_upholstery_status') }}" type="type" name="interior_upholstery_status" :value="$VehicleCheckRecords->interior_upholstery_status" placeholder="{{ __('technical-car.enter_interior_upholstery_status') }}"/>
        <x-input attribute="col-sm-6" id="tire_status" label="{{ __('technical-car.tire_status') }} " type="type" name="tire_status" :value="$VehicleCheckRecords->tire_status" placeholder="{{ __('technical-car.enter_tire_status') }}"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="first_aid_kit_status" label="{{ __('technical-car.first_aid_kit_status') }} :" type="type" name="first_aid_kit_status" :value="$VehicleCheckRecords->first_aid_kit_status" placeholder="{{ __('technical-car.enter_first_aid_kit_status') }} :"/>
        <x-input attribute="col-sm-6" id="amount_of_fuel_available" label="{{ __('technical-car.amount_of_fuel_available') }} :" type="type" name="amount_of_fuel_available" :value="$VehicleCheckRecords->amount_of_fuel_available" placeholder="{{ __('technical-car.enter_amount_of_fuel_available') }}"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="recall_date" label="{{ __('technical-car.recall_date') }} :" type="date" name="recall_date" :value="$VehicleCheckRecords->recall_date" placeholder="{{ __('technical-car.enter_recall_date') }} :"/>
        <x-input attribute="col-sm-6" id="oil_change_date" label="{{ __('technical-car.oil_change_date') }} :" type="date" name="oil_change_date" :value="$VehicleCheckRecords->oil_change_date" placeholder="{{ __('technical-car.enter_oil_change_date') }} :"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="air_status" label="{{ __('technical-car.air_status') }} :" type="type" name="air_status" :value="$VehicleCheckRecords->air_status" placeholder="{{ __('technical-car.enter_air_status') }} :"/>
        <x-input attribute="col-sm-6" id="radio_recorder_status" label="{{ __('technical-car.radio_recorder_status') }} :" type="type" name="radio_recorder_status" :value="$VehicleCheckRecords->radio_recorder_status" placeholder="{{ __('technical-car.enter_radio_recorder_status') }} :"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="speedometer_status" label="{{ __('technical-car.speedometer_status') }} :" type="type" name="speedometer_status" :value="$VehicleCheckRecords->speedometer_status" placeholder="{{ __('technical-car.enter_speedometer_status') }} :"/>
        <x-input attribute="col-sm-6" id="cover_equipment" label="{{ __('technical-car.cover_equipment') }}  :" type="type" name="cover_equipment" :value="$VehicleCheckRecords->cover_equipment" placeholder="{{ __('technical-car.enter_cover_equipment') }}  :"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="spare_wheel_status" label="{{ __('technical-car.spare_wheel_status') }} :" type="type" name="spare_wheel_status" :value="$VehicleCheckRecords->spare_wheel_status" placeholder="{{ __('technical-car.enter_spare_wheel_status') }} :"/>
        <x-input attribute="col-sm-6" id="key_status" label="{{ __('technical-car.key_status') }}  :" type="type" name="key_status" :value="$VehicleCheckRecords->key_status" placeholder="{{ __('technical-car.enter_key_status') }}  :"/>
</div>

<div class="form-group row">
        <x-select name="technical_status_id" :options="$technicalStatuses" label="{{ __('technical-car.technical_status') }}" :selectedValue="$VehicleCheckRecords->technical_status_id" />
    @if($VehicleCheckRecords->company_rent_id == null && $VehicleCheckRecords->car_id == null )
        <x-input attribute="col-sm-4" id="exit_counter" label="عداد الخروج :" type="number" name="exit_counter" :value="$rent->exit_counter" placeholder=" عداد الخروج "/>
    @elseif($VehicleCheckRecords->company_rent_id == null && $VehicleCheckRecords->car_id == null )
        <x-input attribute="col-sm-4" id="exit_counter" label="عداد الخروج :" type="number" name="exit_counter" :value="$companyRent->exit_counter" placeholder=" عداد الخروج "/>
    @else
            <x-input attribute="col-sm-4" id="exit_counter" label="عداد الخروج :" type="number" name="exit_counter" :value="$VehicleCheckRecords->exit_counter" placeholder=" عداد الخروج "/>
    @endif
    @if(in_array(Route::currentRouteName(), ['dashboard.rents.edit' , 'dashboard.companyRents.edit','dashboard.cars.edit','dashboard.transponders.edit']))
        <div class="form-group col-sm-4">
            <label for="example-text-input" class="col-form-label col-sm-10">{{ __('technical-car.other_documents') }}</label>

            <input name="photos[]"
                   class="form-control @error('photos') is-invalid @enderror"
                   type="file"
                   multiple>
            @error('photos')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>
    @endif
</div>
<div class="form-group row">
    @if(in_array(Route::currentRouteName(), ['dashboard.rents.edit' , 'dashboard.companyRents.edit','dashboard.cars.edit','dashboard.transponders.edit']))
        <label for="identity-photo" class="col-form-label col-sm-2 col-form-label">الصور الحالية</label>
        <div class="col-sm-8" id="image-preview" class="d-flex flex-row flex-wrap">
            @foreach($images as $photo)
                    <img src="{{ asset($photo->path) }}"
                         alt="{{ __('user.image') }}"
                         class="img-thumbnail"
                         style="max-width: 150px; margin-right: 5px;">

                    <button type="button"
                        class="btn btn-danger delete-doc custom-delete-button"
                        data-doc-id="{{$photo->id}}">
                    {{ __('user.delete') }}
                    </button>
            @endforeach
        </div>
    @endif
</div>



<x-textarea attribute="col-sm-10" label="{{ __('technical-car.note_one') }} :" :value="$VehicleCheckRecords->note_one" name="note_one" placeholder="{{ __('technical-car.enter_note_one') }} "/>
<x-textarea attribute="col-sm-10" label="{{ __('technical-car.note_two') }} :" :value="$VehicleCheckRecords->note_two" name="note_two" placeholder="{{ __('technical-car.enter_note_two') }} "/>

<script>
    $(document).ready(function () {
        var deleteDocUrl = "{{ in_array(Route::currentRouteName(), ['dashboard.rents.edit']) ? route('dashboard.rents.deleteDoc') : (in_array(Route::currentRouteName(), ['dashboard.cars.edit']) ? route('dashboard.cars.deleteDoc') : route('dashboard.companyRents.deleteDoc')) }}";
        $(document).off('click', '.delete-doc').on('click', '.delete-doc', function (event) {
            event.preventDefault(); // Prevent default action
            var documentId = $(this).data('doc-id'); // Get document ID

            if (confirm("{{ __('user.confirm_delete_doc') }}")) {
                $.ajax({
                    url: deleteDocUrl, // Adjust this route if necessary
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        document_id: documentId
                    },
                    success: function (response) {
                        if (response.success) {
                            location.reload(); // Refresh the page to reflect changes
                        } else {
                            alert("Error: " + response.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                        alert("An error occurred while deleting the document.");
                    },
                });
            }
        });
    });
</script>