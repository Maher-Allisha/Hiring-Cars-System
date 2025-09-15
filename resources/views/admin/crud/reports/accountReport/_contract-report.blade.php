@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('reports.contract_report') }}" :search="''" :route="''" :search="''" :import="''" />

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="p-20">
                                        <!-- Form for filtering -->
                                        <form action="{{ route('dashboard.contractResult') }}" method="GET" enctype="multipart/form-data">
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
                                                <!-- Vehicle branch -->
                                                <div class="col-md-4">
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

                                            <div class="row">
                                                <!-- Agent names -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="user_id">{{ __('reports.user_name') }}</label>
                                                        <select class="js-single single-select form-control @error('user_id') is-invalid @enderror" name="user_id" style="width: 100% !important;">
                                                            <option>{{__('reports.all')}}</option>
                                                            @foreach(\App\Models\User::all() as $user)
                                                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('user_id')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <!-- Agent identity number -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="identity_number">{{ __('reports.user_identity_number') }}</label>
                                                        <select class="js-single single-select form-control @error('identity_number') is-invalid @enderror" name="identity_number" style="width: 100% !important;">
                                                            <option>{{__('reports.all')}}</option>
                                                            @foreach(\App\Models\User::all() as $user)
                                                                <option value="{{ $user->id }}" {{ old('identity_number') == $user->id ? 'selected' : '' }}>{{ $user->identity_number }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('identity_number')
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


                                            <!-- Submit Button -->
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('reports.button') }}</button>
                                            </div>
                                        </form>


                                        <!-- Add your table for filtered results right after the form -->
                                        @if(!empty($contracts))
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card m-b-30">
                                                        <div class="card-body">
                                                            <div style="overflow-x: auto; white-space: nowrap;">
                                                                <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                                    <thead>
                                                                    <tr>
                                                                        <th>{{ __('reports.number') }}</th>
                                                                        <th>{{ __('reports.contract_number') }}</th>
                                                                        <th>{{ __('reports.contract_status') }}</th>
                                                                        <th>{{ __('reports.start_rent_date') }}</th>
                                                                        <th>{{ __('reports.expired_rent_date') }}</th>
                                                                        <th>{{ __('reports.agent_name') }}</th>
                                                                        <th>{{ __('reports.phone_number') }}</th>
                                                                        <th>{{ __('reports.plate_number') }}</th>
                                                                        <th>{{ __('reports.rent_day_number') }}</th>
                                                                        <th>{{ __('reports.rent_daily') }}</th>
                                                                        <th>{{ __('reports.additional_hourly_rate') }}</th>
                                                                        <th>{{ __('reports.fines') }}</th>
                                                                        <th>{{ __('reports.traffic_violations') }}</th>
                                                                        <th>{{ __('reports.price_before_tax') }}</th>
                                                                        <th>{{ __('reports.the_tax') }}</th>
                                                                        <th>{{ __('reports.price_after_tax') }}</th>
                                                                        <th>{{ __('reports.amount_paid_for_now') }}</th>
                                                                        <th>{{ __('reports.amount_last') }}</th>


                                                                        <th>{{ __('reports.control') }}</th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    @if($contracts->isEmpty())
                                                                        <tr>
                                                                            <td colspan="12" class="text-center"><p style="font-size: 20px">{{ __('reports.no_data') }}</p></td>
                                                                        </tr>
                                                                    @else
                                                                        @php
                                                                            $counter = ($contracts->currentPage() - 1) * $contracts->perPage() + 1;
                                                                        @endphp
                                                                        @foreach($contracts as $contract)
                                                                            <tr>
                                                                                <td>{{$counter}}</td>
                                                                                <td>{{$contract->id}}</td>
                                                                                <td>{{$contract->status}}</td>
                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? $contract->companyRent->start_rent_date : $contract->vehicleRent->start_rent_date }}</td>
                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? $contract->companyRent->expired_rent_date : $contract->vehicleRent->expired_rent_date }}</td>
                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? $contract->companyRent->user->name : $contract->vehicleRent->user->name }}</td>
                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? $contract->companyRent->user->phone_number : $contract->vehicleRent->user->phone_number }}</td>
                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? $contract->companyRent->car->plate_number : $contract->vehicleRent->car->plate_number }}</td>
                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? $contract->companyRent->rent_day_number : $contract->vehicleRent->rent_day_number }}</td>
                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? $contract->companyRent->car->rent_daily : $contract->vehicleRent->car->rent_daily }}</td>
                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? $contract->companyRent->car->extra_hours : $contract->vehicleRent->car->extra_hours }}</td>

                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? $contract->fines.' '.__('reports.company') : $contract->fines.' '.__('reports.vehicle') }}</td>
                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? $contract->traffic_violations.' '.__('reports.company') : $contract->traffic_violations.' '.__('reports.vehicle') }}</td>
                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? $contract->companyRent->price_before_tax : $contract->vehicleRent->price_before_tax }}</td>

                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? ($contract->companyRent->price_after_tax - $contract->companyRent->price_before_tax) :($contract->vehicleRent->price_after_tax - $contract->vehicleRent->price_before_tax)  }}</td>

                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? $contract->companyRent->price_after_tax : $contract->vehicleRent->price_after_tax }}</td>


                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? $contract->amount_paid_for_now.' '.__('reports.company') : $contract->amount_paid_for_now.' '.__('reports.vehicle') }}</td>
                                                                                <td>{{ is_null($contract->vehicle_rent_id) ? ($contract->companyRent->price_after_tax - $contract->amount_paid_for_now).' '.__('reports.company') : ($contract->vehicleRent->price_after_tax - $contract->amount_paid_for_now).' '.__('reports.vehicle') }}</td>



                                                                                <td>
                                                                                    <a href="{{route('dashboard.contracts.show' ,$contract->id )}}" class="btn btn-warning" style="border: none">{{ __('car.view') }}</a>
                                                                                </td>
                                                                            </tr>
                                                                            @php
                                                                                $counter++;
                                                                            @endphp
                                                                        @endforeach
                                                                    @endif
                                                                    </tbody>
                                                                </table>
                                                                {{ $contracts->onEachSide(5)->links()  }}
                                                            </div>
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
