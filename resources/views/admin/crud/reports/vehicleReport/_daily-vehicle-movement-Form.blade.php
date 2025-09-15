@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('reports.daily_vehicle_movement') }}" :search="''" :route="''" :search="''" :import="''" />

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="p-20">
                                        <!-- Form for filtering -->
                                        <form action="{{ route('dashboard.dailyVehicleMovementResult') }}" method="GET" enctype="multipart/form-data">
                                        @csrf

                                        <!-- Vehicle Number Input and Other Filters -->
                                            <div class="row">
                                                <!-- start date  -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="start_date">{{ __('reports.start_date') }}</label>
                                                        <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" placeholder="{{ __('reports.start_date') }}" value="{{ old('start_date') }}">
                                                        @error('start_date')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <!-- end date  -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="expired_date">{{ __('reports.expired_date') }}</label>
                                                        <input type="date" class="form-control @error('expired_date') is-invalid @enderror" id="expired_date" name="expired_date" placeholder="{{ __('reports.expired_date') }}" value="{{ old('expired_date') }}">
                                                        @error('expired_date')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <!-- Contract Status -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="contract_status">{{ __('reports.contract_status') }}</label>
                                                        <select class="js-single single-select form-control @error('contract_status') is-invalid @enderror" name="contract_status" style="width: 100% !important;">
                                                            <option>{{__('reports.all')}}</option>
                                                            <option value="opened">مفتوح</option>
                                                            <option value="suspension">تعليق</option>
                                                            <option value="extension">تمديد</option>
                                                            <option value="closure of the contract">إغلاق العقد</option>
                                                        </select>
                                                        @error('contract_status')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                        @enderror
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="row">
                                                <!-- Vehicle plate_number -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="car_id">{{ __('reports.plate_number') }}</label>
                                                        <select class="js-single single-select form-control @error('car_id') is-invalid @enderror" name="car_id" style="width: 100% !important;">
                                                            <option>{{__('reports.all')}}</option>
                                                            @foreach(\App\Models\Car::all() as $car)
                                                                <option value="{{ $car->id }}" {{ old('car_id') == $car->id ? 'selected' : '' }}>{{ $car->plate_number }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('car_id')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <!-- Vehicle branch -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="branch_id">{{ __('reports.branch_name') }}</label>
                                                        <select class="js-multiple multiple-select form-control @error('branch_id') is-invalid @enderror" name="branch_id[]" multiple style="width: 100% !important;">
                                                            <option>{{__('reports.all')}}</option>
                                                            @foreach(\App\Models\Branch::all() as $branch)
                                                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('branch_id')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>


                                            <!-- Submit Button -->
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('reports.button') }}</button>
                                            </div>
                                        </form>


                                        <!-- Add your table for filtered results right after the form -->
                                        @if(!empty($vehicleRents))
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card m-b-30">
                                                        <div class="card-body">
                                                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                                <thead>
                                                                <tr>
                                                                    <th>{{ __('reports.number') }}</th>
                                                                    <th>{{ __('reports.branch_name') }}</th>
                                                                    <th>{{ __('reports.contract_status') }}</th>
                                                                    <th>{{ __('reports.plate_number') }}</th>
                                                                    <th>{{ __('reports.user_name') }}</th>
                                                                    <th>{{ __('reports.control') }}</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @if($vehicleRents->isEmpty())
                                                                    <tr>
                                                                        <td colspan="6" class="text-center"><p style="font-size: 20px">{{ __('reports.no_data') }}</p></td>
                                                                    </tr>
                                                                @else
                                                                    @php
                                                                        $counter = ($vehicleRents->currentPage() - 1) * $vehicleRents->perPage() + 1;
                                                                    @endphp
                                                                    @foreach($vehicleRents as $vehicleRent)
                                                                        <tr>
                                                                            <td>{{$counter}}</td>
                                                                            <td>{{$vehicleRent->car->branch->name}}</td>
                                                                            <td>{{$vehicleRent->contract->status}}</td>
                                                                            <td>{{$vehicleRent->car->plate_number}}</td>
                                                                            <td>{{$vehicleRent->user->name}}</td>
                                                                            <td>
                                                                                <a href="{{route('dashboard.rents.show' ,$vehicleRent->id )}}" class="btn btn-warning" style="border: none">{{ __('car.view') }}</a>
                                                                            </td>
                                                                        </tr>
                                                                        @php
                                                                            $counter++;
                                                                        @endphp
                                                                    @endforeach
                                                                @endif
                                                                </tbody>
                                                            </table>
                                                            {{ $vehicleRents->onEachSide(5)->links()  }}
                                                        </div>
                                                    </div>
                                                </div> <!-- end col -->
                                            </div> <!-- end row -->
                                        @endif
                                    </div>
                                </div>
                            </div> <!-- end row -->
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('.js-multiple').select2();

            $(".js-multiple").change(function () {
                var selectedValues = $(this).val();
                if (selectedValues.includes("addNew")) {
                }
            });
        });
    </script>
@endsection
