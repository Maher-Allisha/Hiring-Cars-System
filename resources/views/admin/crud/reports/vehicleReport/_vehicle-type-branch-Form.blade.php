@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('reports.vehicle_type_branch_report') }}" :search="''" :route="''" :search="''" :import="''" />

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="p-20">
                                        <!-- Form for filtering -->
                                        <form action="{{ route('dashboard.vehicleTypeBranchResult') }}" method="GET" enctype="multipart/form-data">
                                        @csrf

                                        <!-- Vehicle Number Input and Other Filters -->
                                            <div class="row">
                                                <!-- Vehicle Status -->
                                                <div class="col-md-3">
                                                    <label for="car_type_id" class="col-form-label col-sm-10">{{ __('reports.select_type_car') }}</label>
                                                    <div class="col-sm-10">
                                                        <select class="js-single single-select form-control @error('car_type_id') is-invalid @enderror" name="car_type_id" style="width: 100% !important;">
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
                                                    <script>
                                                        $(document).ready(function() {
                                                            $('.js-single').select2();
                                                            $(".js-single").change(function () {
                                                                var selectedValue = $(this).val();
                                                            });
                                                        });
                                                    </script>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="branch_id" class="col-form-label col-sm-10">{{ __('reports.select_branch') }}</label>
                                                    <div class="col-sm-10">
                                                        <select class="js-multiple multiple-select form-control @error('branch_id') is-invalid @enderror" name="branch_id[]"  multiple>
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
                                                    <script>
                                                        $(document).ready(function() {
                                                            $('.js-multiple').select2();
                                                            $(".js-multiple").change(function () {
                                                                var selectedValues = $(this).val();
                                                            });
                                                        });
                                                    </script>
                                                </div>

                                            </div>
<br>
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

                                                                    <th>{{ __('reports.branch_name') }}</th>
                                                                    <th>{{ __('reports.manufacturer_company') }}</th>
                                                                    <th>{{ __('reports.model') }}</th>
                                                                    <th>{{ __('reports.type_car') }}</th>

                                                                    <th>{{ __('reports.control') }}</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @if($cars->isEmpty())
                                                                    <tr>
                                                                        <td colspan="4" class="text-center"><p style="font-size: 20px">{{ __('reports.no_data') }}</p></td>
                                                                    </tr>
                                                                @else
                                                                    @php
                                                                        $counter = ($cars->currentPage() - 1) * $cars->perPage() + 1;
                                                                    @endphp
                                                                    @foreach($cars as $car)
                                                                        <tr>
                                                                            <td>{{$counter}}</td>
                                                                            <td>{{$car->branch->name}}</td>
                                                                            <td>{{$car->ManufacturerCompany->name}}</td>
                                                                            <td>{{$car->carModel->name}}</td>
                                                                            <td>{{$car->carType->name}}</td>
{{--                                                                            <td>{{$car->contract->id ? $car->contract->id :'null' }}</td>--}}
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
