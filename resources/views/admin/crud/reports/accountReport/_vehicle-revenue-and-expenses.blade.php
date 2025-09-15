@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('reports.vehicle_revenue_expenses') }}" :search="''" :route="''" :search="''" :import="''" />

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="p-20">
                                        <!-- Form for filtering -->
                                        <form action="{{ route('dashboard.vehicleRevenueExpensesResult') }}" method="GET" enctype="multipart/form-data">
                                        @csrf

                                        <!-- Vehicle Number Input and Other Filters -->
                                            <div class="row">
                                                <!-- start date  -->
                                                <div class="col-md-6">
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
                                                <div class="col-md-6">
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

                                            <div class="row">
                                                <!-- Vehicle branch -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="branch_id">{{ __('reports.branch_name') }}</label>
                                                        <select class="js-multiple multiple-select form-control @error('branch_id') is-invalid @enderror" name="branch_id[]" multiple style="width: 100% !important;">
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
                                                <!-- Vehicle plate_number -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="car_id">{{ __('reports.plate_number') }}</label>
                                                        <select class="js-multiple multiple-select form-control @error('car_id') is-invalid @enderror" name="car_id[]" multiple style="width: 100% !important;">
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
                                            </div>


                                            <!-- Submit Button -->
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('reports.button') }}</button>
                                            </div>
                                        </form>


                                        <!-- Add your table for filtered results right after the form -->
                                        @if(!empty($customerFollowUPs))
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card m-b-30">
                                                        <div class="card-body">
                                                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                                <thead>
                                                                <tr>
                                                                    <th>{{ __('reports.number') }}</th>
                                                                    <th>{{ __('reports.branch_name') }}</th>
                                                                    <th>{{ __('reports.contract_number') }}</th>
                                                                    <th>{{ __('reports.agent_name') }}</th>
                                                                    <th>{{ __('reports.car_number') }}</th>
                                                                    <th>{{ __('reports.manufacturer_company') }}</th>

                                                                    <th>{{ __('reports.payment_type') }}</th>
                                                                    <th>{{ __('reports.payment_date') }}</th>

                                                                    <th>رقم السند</th>
                                                                    <th>مبلغ قبض</th>
                                                                    <th>مبلغ صرف</th>


                                                                    <th>{{ __('reports.control') }}</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @if($customerFollowUPs->isEmpty())
                                                                    <tr>
                                                                        <td colspan="10" class="text-center"><p style="font-size: 20px">{{ __('reports.no_data') }}</p></td>
                                                                    </tr>
                                                                @else
                                                                    @php
                                                                        $counter = ($customerFollowUPs->currentPage() - 1) * $customerFollowUPs->perPage() + 1;
                                                                    @endphp
                                                                    @foreach($customerFollowUPs as $customerFollowUP)
                                                                        <tr>
                                                                            <td>{{$counter}}</td>
                                                                            <td>{{ is_null($customerFollowUP->contract->vehicle_rent_id) ? $customerFollowUP->contract->companyRent->car->branch->name : $customerFollowUP->contract->vehicleRent->car->branch->name}}</td>
                                                                            <td>{{ $customerFollowUP->contract_id}}</td>
                                                                            <td>{{ is_null($customerFollowUP->contract->vehicle_rent_id) ? $customerFollowUP->contract->companyRent->user->name : $customerFollowUP->contract->vehicleRent->user->name}}</td>
                                                                            <td>{{ is_null($customerFollowUP->contract->vehicle_rent_id) ? $customerFollowUP->contract->companyRent->car->id : $customerFollowUP->contract->vehicleRent->car->id}}</td>
                                                                            <td>{{ is_null($customerFollowUP->contract->vehicle_rent_id) ? $customerFollowUP->contract->companyRent->car->ManufacturerCompany->name: $customerFollowUP->contract->vehicleRent->car->ManufacturerCompany->name}}</td>
                                                                            <td>{{ is_null($customerFollowUP->contract->vehicle_rent_id) ? $customerFollowUP->contract->companyRent->payment_type: $customerFollowUP->contract->vehicleRent->payment_type}}</td>
                                                                            <td>{{$customerFollowUP->payment_date}}</td>
                                                                            <td>--</td>
                                                                            <td>--</td>
                                                                            <td>--</td>
                                                                            <td>
{{--                                                                                <a href="{{route('dashboard.cars.show' ,$customerFollowUP->car_id )}}" class="btn btn-warning" style="border: none">{{ __('car.view') }}</a>--}}
                                                                            </td>
                                                                        </tr>
                                                                        @php
                                                                            $counter++;
                                                                        @endphp
                                                                    @endforeach
                                                                @endif
                                                                </tbody>
                                                            </table>
                                                            {{ $customerFollowUPs->onEachSide(5)->links()  }}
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
