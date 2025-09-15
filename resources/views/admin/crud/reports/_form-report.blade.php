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
                                        <form action="{{ route('dashboard.reportFilter') }}" method="GET" enctype="multipart/form-data">
                                        @csrf

                                        <!-- Vehicle Number Input and Other Filters -->
                                            <div class="row">
                                                <!-- Vehicle Number -->
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="number_field">{{ __('reports.vehicle_number') }}</label>
                                                        <input type="number" class="form-control" id="number_field" name="car_id" placeholder="{{ __('reports.enter_vehicle_number') }}">
                                                    </div>
                                                </div>
                                                <!-- Vehicle Status -->
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="technical_status">{{ __('reports.vehicle_status') }}</label>
                                                        <select class="form-control" name="status" id="status">
                                                            <option value="">{{ __('reports.status') }}</option>
                                                            <option value="{{ \App\Models\Car::STATUS_AVAILABLE }}">{{ __('reports.status_available') }}</option>
                                                            <option value="{{ \App\Models\Car::STATUS_RENTED }}">{{ __('reports.status_rented') }}</option>
                                                            <option value="{{ \App\Models\Car::STATUS_MAINTENANCE_SERVICE }}">{{ __('reports.status_maintenance_service') }}</option>
                                                            <option value="{{ \App\Models\Car::STATUS_ACCIDENT }}">{{ __('reports.status_accident') }}</option>
                                                            <option value="{{ \App\Models\Car::STATUS_NOT_ACTIVE }}">{{ __('reports.status_not_active') }}</option>
                                                            <option value="{{ \App\Models\Car::STATUS_STOLEN }}">{{ __('reports.status_stolen') }}</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="start_rent_date">{{ __('reports.start_rent_date') }}</label>
                                                        <input type="date" class="form-control" id="start_rent_date" name="start_rent_date" placeholder="{{ __('reports.enter_start_rent_date') }}" disabled>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="expired_rent_date">{{ __('reports.expired_rent_date') }}</label>
                                                        <input type="date" class="form-control" id="expired_rent_date" name="expired_rent_date" placeholder="{{ __('reports.enter_expired_rent_date') }}" disabled>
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
                                                                    <th>{{ __('car.car_number') }}</th>
                                                                    <th>{{ __('car.chassis_number') }}</th>
                                                                    <th>{{ __('car.car_status') }}</th>
                                                                    <th>{{ __('car.control') }}</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @if($cars->isEmpty())
                                                                    <tr>
                                                                        <td colspan="4" class="text-center"><p style="font-size: 20px">{{ __('car.no_data') }}</p></td>
                                                                    </tr>
                                                                @else
                                                                    @php
                                                                        $counter = ($cars->currentPage() - 1) * $cars->perPage() + 1;
                                                                    @endphp
                                                                    @foreach($cars as $car)
                                                                        <tr>
                                                                            <td>{{$counter}}</td>
                                                                            <td>{{$car->plate_number}}</td>
                                                                            <td>{{$car->getMaterialAttribute($car->status)}}</td>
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

    <script>
        // JavaScript for handling form changes
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.getElementById('status');
            const startRentDate = document.getElementById('start_rent_date');
            const endRentDate = document.getElementById('expired_rent_date');

            function handleStatusChange() {
                const selectedStatus = parseInt(statusSelect.value);
                if (selectedStatus === {{ \App\Models\Car::STATUS_RENTED }}) {
                    startRentDate.disabled = false;
                    endRentDate.disabled = false;
                } else {
                    startRentDate.value = '';
                    endRentDate.value = '';
                    startRentDate.disabled = true;
                    endRentDate.disabled = true;
                }
            }

            statusSelect.addEventListener('change', handleStatusChange);
            handleStatusChange();
        });
    </script>
@endsection
