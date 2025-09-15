@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('reports.company_vehicles_summary') }}" :search="''" :route="''" :search="''" :import="''" />

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="p-20">
                                        <!-- Form for filtering -->
                                        <form action="{{ route('dashboard.companyVehiclesSummaryResult') }}" method="GET" enctype="multipart/form-data">
                                        @csrf

                                        <!-- Vehicle Number Input and Other Filters -->
                                            <div class="row">
                                                <!-- Vehicle Status -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="status">{{ __('reports.select_vehicle_status') }}</label>
                                                        <select class="js-single single-select form-control @error('status') is-invalid @enderror" name="status" style="width: 100% !important;">
                                                            <option>{{__('reports.all')}}</option>
                                                            @foreach(getMaterialStatus() as $technicalStatus)
                                                                <option value="{{ $technicalStatus->id }}" {{ old('status') == $technicalStatus->id ? 'selected' : '' }}>{{ $technicalStatus->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('status')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <!-- Vehicle branch -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="branch_id">{{ __('reports.branch_name') }}</label>
                                                        <select class="js-single single-select form-control @error('branch_id') is-invalid @enderror" name="branch_id" style="width: 100% !important;">
                                                            <option>{{__('reports.all')}}</option>
                                                            @foreach(\App\Models\Branch::all() as $branch)
                                                                <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('branch_id')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <!-- Vehicle car type -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="car_type_id">{{ __('reports.select_type_car') }}</label>
                                                        <select class="js-single single-select form-control @error('car_type_id') is-invalid @enderror" name="car_type_id" style="width: 100% !important;">
                                                            <option>{{__('reports.all')}}</option>
                                                            @foreach(\App\Models\CarType::all() as $carType)
                                                                <option value="{{ $carType->id }}" {{ old('car_type_id') == $carType->id ? 'selected' : '' }}>{{ $carType->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('car_type_id')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <!-- Vehicle  Manufacturer Company -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="manufacturer_company_id">{{ __('reports.manufacturer_company') }}</label>
                                                        <select class="js-single single-select form-control @error('manufacturer_company_id') is-invalid @enderror" name="manufacturer_company_id" style="width: 100% !important;">
                                                            <option>{{__('reports.all')}}</option>
                                                            @foreach(\App\Models\ManufacturerCompany::all() as $manufacturerCompany)
                                                                <option value="{{ $manufacturerCompany->id }}" {{ old('manufacturer_company_id') == $manufacturerCompany->id ? 'selected' : '' }}>{{ $manufacturerCompany->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('manufacturer_company_id')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <!-- Vehicle  car model -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="car_model_id">{{ __('reports.model') }}</label>
                                                        <select class="js-single single-select form-control @error('car_model_id') is-invalid @enderror" name="car_model_id" style="width: 100% !important;">
                                                            <option>{{__('reports.all')}}</option>
                                                            @foreach(\App\Models\CarModel::all() as $carModel)
                                                                <option value="{{ $carModel->id }}" {{ old('car_model_id') == $carModel->id ? 'selected' : '' }}>{{ $carModel->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('car_model_id')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <!-- Vehicle  manufacturing_year -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="manufacturing_year">{{ __('reports.manufacturing_year') }}</label>
                                                        <select class="js-single single-select form-control @error('manufacturing_year') is-invalid @enderror"
                                                                name="manufacturing_year" style="width: 100% !important;">
                                                            <option>{{__('reports.all')}}</option>
                                                            @foreach(\App\Models\Car::query()->distinct()->pluck('manufacturing_year') as $manufacturingYear)
                                                                <option value="{{ $manufacturingYear }}" {{ old('manufacturing_year') == $manufacturingYear ? 'selected' : '' }}>
                                                                    {{ $manufacturingYear }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('manufacturing_year')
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
                                        @if(!empty($cars))
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card m-b-30">
                                                        <div class="card-body">
                                                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                                <thead>
                                                                <tr>
                                                                    <th>{{ __('reports.number') }}</th>
                                                                    <th>{{ __('reports.status_car') }}</th>
                                                                    <th>{{ __('car.counter_number') }}</th>
                                                                    <th>{{ __('reports.branch_name') }}</th>
                                                                    <th>{{ __('reports.type_car') }}</th>
                                                                    <th>{{ __('reports.model') }}</th>
                                                                    <th>الطراز</th>
                                                                    <th>{{ __('reports.manufacturing_year') }}</th>
                                                                    <th>{{ __('reports.plate_number') }}</th>
                                                                    <th>{{ __('reports.control') }}</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @if($cars->isEmpty())
                                                                    <tr>
                                                                        <td colspan="10" class="text-center"><p style="font-size: 20px">{{ __('reports.no_data') }}</p></td>
                                                                    </tr>
                                                                @else
                                                                    @php
                                                                        $counter = ($cars->currentPage() - 1) * $cars->perPage() + 1;
                                                                    @endphp
                                                                    @foreach($cars as $car)
                                                                        <tr>
                                                                            <td>{{$counter}}</td>
                                                                            <td>{{$car->getMaterialAttribute($car->status)}}</td>
                                                                            <td>{{$car->counter_number}}</td>
                                                                            <td>{{$car->branch->name}}</td>
                                                                            <td>{{$car->carType->name}}</td>
                                                                            <td>{{$car->carModel->name}}</td>
                                                                            <td>--</td>
                                                                            <td>{{$car->manufacturing_year}}</td>
                                                                            <td>{{$car->plate_number}}</td>
                                                                            <td>
                                                                                <a href="{{route('dashboard.cars.show' ,$car->id )}}" class="btn btn-warning" style="border: none">{{ __('car.view') }}</a>
                                                                            </td>
                                                                        </tr>
                                                                        @php
                                                                            $counter++;
                                                                        @endphp
                                                                    @endforeach
                                                                @endif
                                                                </tbody>
                                                            </table>
                                                            {{ $cars->onEachSide(5)->links()  }}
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

@endsection
