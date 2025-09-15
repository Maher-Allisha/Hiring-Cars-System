<hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">
<br>
<h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('technical-car.add_technical-car') }}</h4>
<br>

<div class="form-group row">
        <x-input attribute="col-sm-6" id="fuel_type" label="{{ __('technical-car.fuel_type') }}" type="type" name="fuel_type" value="{{old('oil_type')}}" placeholder="{{ __('technical-car.enter_fuel_type') }}"/>
        <x-input attribute="col-sm-6" id="oil_type" label="{{ __('technical-car.oil_type') }}" type="type" name="oil_type" value="{{old('oil_type')}}" placeholder="{{ __('technical-car.enter_oil_type') }}"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="meter_reading" label="{{ __('technical-car.meter_reading') }}" type="type" name="meter_reading" value="" placeholder="{{ __('technical-car.enter_meter_reading') }}"/>
        <x-input attribute="col-sm-6" id="reflective_triangle_availability" label="{{ __('technical-car.reflective_triangle_availability') }}" type="type" name="reflective_triangle_availability" value="" placeholder="{{ __('technical-car.enter_reflective_triangle_availability') }}"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="fire_extinguisher_availability" label="{{ __('technical-car.fire_extinguisher_availability') }}" type="type" name="fire_extinguisher_availability" value="" placeholder="{{ __('technical-car.enter_fire_extinguisher_availability') }}"/>
        <x-input attribute="col-sm-6" id="interior_screen_status" label="{{ __('technical-car.interior_screen_status') }}" type="type" name="interior_screen_status" value="" placeholder="{{ __('technical-car.enter_interior_screen_status') }}"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="interior_upholstery_status" label="{{ __('technical-car.interior_upholstery_status') }}" type="type" name="interior_upholstery_status" value="" placeholder="{{ __('technical-car.enter_interior_upholstery_status') }}"/>
        <x-input attribute="col-sm-6" id="tire_status" label="{{ __('technical-car.tire_status') }}" type="type" name="tire_status" value="" placeholder="{{ __('technical-car.enter_tire_status') }}"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="first_aid_kit_status" label="{{ __('technical-car.first_aid_kit_status') }}" type="type" name="first_aid_kit_status" value="" placeholder="{{ __('technical-car.enter_first_aid_kit_status') }}"/>
        <x-input attribute="col-sm-6" id="amount_of_fuel_available" label="{{ __('technical-car.amount_of_fuel_available') }}" type="type" name="amount_of_fuel_available" value="" placeholder="{{ __('technical-car.enter_amount_of_fuel_available') }}"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="recall_date" label="{{ __('technical-car.recall_date') }}" type="date" name="recall_date" value="" placeholder="{{ __('technical-car.enter_recall_date') }}"/>
        <x-input attribute="col-sm-6" id="oil_change_date" label="{{ __('technical-car.oil_change_date') }}" type="date" name="oil_change_date" value="" placeholder="{{ __('technical-car.enter_oil_change_date') }}"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="air_status" label="{{ __('technical-car.air_status') }}" type="type" name="air_status" value="" placeholder="{{ __('technical-car.enter_air_status') }}"/>
        <x-input attribute="col-sm-6" id="radio_recorder_status" label="{{ __('technical-car.radio_recorder_status') }}" type="type" name="radio_recorder_status" value="" placeholder="{{ __('technical-car.enter_radio_recorder_status') }}"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="speedometer_status" label="{{ __('technical-car.speedometer_status') }}" type="type" name="speedometer_status" value="" placeholder="{{ __('technical-car.enter_speedometer_status') }}"/>
        <x-input attribute="col-sm-6" id="cover_equipment" label="{{ __('technical-car.cover_equipment') }}" type="type" name="cover_equipment" value="" placeholder="{{ __('technical-car.enter_cover_equipment') }}"/>
</div>
<div class="form-group row">
        <x-input attribute="col-sm-6" id="spare_wheel_status" label="{{ __('technical-car.spare_wheel_status') }}" type="type" name="spare_wheel_status" value="" placeholder="{{ __('technical-car.enter_spare_wheel_status') }}"/>
        <x-input attribute="col-sm-6" id="key_status" label="{{ __('technical-car.key_status') }}" type="type" name="key_status" value="" placeholder="{{ __('technical-car.enter_key_status') }}"/>
</div>
<div class="form-group row">
    <x-select-2 name="technical_status_id" :options="$technicalStatuses" label="{{ __('technical-car.select_technical_status') }}" :selectedValue="$vehicleCheckRecord->technical_status_id ?? null"  :addNewRoute="''" />
    <x-input attribute="col-sm-4" id="exit_counter" label="{{ __('technical-car.exit_counter') }}" type="number" name="exit_counter" :value="''" placeholder="{{__('technical-car.enter_exit_counter')}}"/>

    @if(in_array(Route::currentRouteName(), ['dashboard.rents.create' , 'dashboard.companyRents.create','dashboard.cars.create','dashboard.transponders.create']))
    <x-multi-file-input attribute="col-sm-4" :edit="getAction()" label="{{ __('technical-car.other_documents') }}:" type="file" name="photos"/>
    @endif


</div>

<div class="form-group row">
    @if(in_array(Route::currentRouteName(), ['dashboard.rents.create' , 'dashboard.companyRents.create' , 'dashboard.transponders.create']))
        <label for="identity-photo" class="col-form-label">الصور الحالية</label>
              <div id="image-preview" class="d-flex flex-row flex-wrap">

              </div>
            <!-- Images will be added here dynamically -->

    @endif
</div>



<x-textarea attribute="col-sm-10" id="note_one" label="{{ __('technical-car.note_one') }}" value="" name="note_one" placeholder="{{ __('technical-car.enter_note_one') }}"/>
<x-textarea attribute="col-sm-10" id="note_two" label="{{ __('technical-car.note_two') }}" value="" name="note_two" placeholder="{{ __('technical-car.enter_note_two') }}"/>
