@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('reports.report_title') }}" :search="''" :route="''" :search="''" :import="''" />

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="p-20">
                                        <!-- Form for filtering -->
                                        <form action="{{ route('dashboard.vehicleRentNumberResult') }}" method="GET" enctype="multipart/form-data">
                                        @csrf

                                        <!-- Vehicle Number Input and Other Filters -->
                                            <div class="row">
                                                <!-- Vehicle Status -->
                                                <div class="col-md-3">
                                                    <label for="car_id" class="col-form-label col-sm-10">{{ __('reports.select') }}</label>
                                                    <div class="col-sm-10">
                                                        <select class="js-single single-select form-control @error('car_id') is-invalid @enderror" name="car_id" style="width: 100% !important;">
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

                                                <div class="col-md-3">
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

                                                <div class="col-md-3">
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
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('reports.button') }}</button>
                                            </div>
                                        </form>


                                        <!-- Add your table for filtered results right after the form -->
                                        @if(!empty($rentedCars))
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card m-b-30">
                                                        <div class="card-body">
                                                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                                <thead>
                                                                <tr>
                                                                    <th>{{ __('reports.number') }}</th>
                                                                    <th>{{ __('reports.car_number') }}</th>
                                                                    <th>{{ __('reports.contract_number') }}</th>
                                                                    <th>{{ __('reports.branch_name') }}</th>
                                                                    <th>{{ __('reports.agent_name') }}</th>
                                                                    <th>{{ __('reports.start_rent_date') }}</th>
                                                                    <th>{{ __('reports.expired_rent_date') }}</th>
                                                                    <th>{{ __('reports.status_car') }}</th>
                                                                    <th>{{ __('reports.control') }}</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @if($rentedCars->isEmpty())
                                                                    <tr>
                                                                        <td colspan="4" class="text-center"><p style="font-size: 20px">{{ __('reports.no_data') }}</p></td>
                                                                    </tr>
                                                                @else
                                                                    @php
                                                                        $counter = ($rentedCars->currentPage() - 1) * $rentedCars->perPage() + 1;
                                                                    @endphp
                                                                    @foreach($rentedCars as $rentedCar)
                                                                        <tr>
                                                                            <td>{{$counter}}</td>
                                                                            <td>{{$rentedCar->car_id}}</td>
                                                                            <td>{{ $rentedCar->contract ? $rentedCar->contract->id : __('reports.no_contract') }}</td>
                                                                            <td>{{$rentedCar->car->branch->name}}</td>
                                                                            <td>{{$rentedCar->user->name}}</td>
                                                                            <td>{{$rentedCar->start_rent_date}}</td>
                                                                            <td>{{$rentedCar->expired_rent_date}}</td>
                                                                            <td>{{$rentedCar->car->getMaterialAttribute($rentedCar->car->status)}}</td>
{{--                                                                            <td>{{$rentedCar->contract->id ? $rentedCar->contract->id :'null' }}</td>--}}
                                                                            <td>
                                                                                <a href="{{route('dashboard.cars.show' ,$rentedCar->car_id )}}" class="btn btn-warning" style="border: none">{{ __('car.view') }}</a>
                                                                            </td>
                                                                        </tr>
                                                                        @php
                                                                            $counter++;
                                                                        @endphp
                                                                    @endforeach
                                                                @endif
                                                                </tbody>
                                                            </table>
                                                            {{ $rentedCars->onEachSide(5)->links()  }}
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
