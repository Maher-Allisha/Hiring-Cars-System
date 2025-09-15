@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('receive.edit_receive') }}" :search="''" :route="''"  :import="''"/>
            <!-- end page-title -->
                <div class="row">
                    <div class="col-12">
                        <div class="card m-b-30">
                            <div class="card-body">
                                        <form action="{{route('dashboard.receives.update',$receive->id)}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            <div class="form-group row">
                                                <div class="form-group col-sm-4">
                                                    <label for="example-text-input" class="col-form-label col-sm-10">{{ __('receive.add_car') }}</label>
                                                        <select class="js-single-single" name="car_id" style="width: 100%;" onchange="displayCarDetails(this.value)">
                                                            @foreach($cars as $car)
                                                                <option value="{{$car->id}}" data-details="{{ json_encode($car) }}">{{$car->vehicle_chassis_number}}</option>
                                                            @endforeach
                                                            <option style="background: #0c5460" value="addNew">{{ __('receive.add_new_car') }}</option>
                                                        </select>
                                                        @error('car_id')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                </div>
                                                <x-select name="branch_id" :options="$branches" label="{{ __('receive.select_branch') }}" :selectedValue="$selectedBranch" />
                                                <x-select name="driver_id" :options="$drivers" label="{{ __('receive.select_driver') }}" :selectedValue="$selectedDriver" />
                                                <div class="form-group col-sm-4">
                                                    <label for="car_status" class="col-form-label col-sm-10">{{ __('receive.car_status') }}</label>
                                                        <select name="car_status" id="car_status" class="form-control">
                                                            <option value="0" {{ $receive->car_status == 0 ? 'selected' : '' }}>{{ __('receive.not_received') }}</option>
                                                            <option value="1" {{ $receive->car_status == 1 ? 'selected' : '' }}>{{ __('receive.received') }}</option>
                                                        </select>
                                                </div>
                                            </div>

                                            <x-textarea attribute="col-sm-10" label="{{ __('receive.notes') }}" :value="$receive->note" name="note" placeholder="{{ __('receive.enter_note') }}"/>

                                            @include('admin.crud.technical-car._technical-status-edit')
                                            <x-button :attribute="getAction()" :item="$item" />
                                        </form>
                            </div>
                        </div>
                    </div> <!-- end col -->
                </div>
            </div>
        </div>
@endsection
