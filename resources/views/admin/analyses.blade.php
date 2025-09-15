@extends('admin.layouts.app')

@section('content')

    <div class="content">
    <div class="container-fluid">

    @include('admin.layouts.base._secondary_nav', ['title' => __('analyses.dashboard'), 'sub_title' => __('analyses.statistics')])


    <!-- end page-title -->

        <div class="row">

            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-heading p-4">
                        <div class="mini-stat-icon float-right">
                            <i class="mdi mdi-account-multiple bg-primary text-white"></i>
                        </div>
                        <div>
                            <h5 class="font-16">{{ __('analyses.customers') }}</h5>
                        </div>
                        <h3 class="mt-4">{{$users}}</h3>
                        <div class="progress mt-4" style="height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="text-muted mt-2 mb-0"></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-heading p-4">
                        <div class="mini-stat-icon float-right">
                            <i class="mdi mdi-car bg-primary text-white"></i>
                        </div>
                        <div>
                            <h5 class="font-16">{{ __('analyses.vehicles') }}</h5>
                        </div>
                        <h3 class="mt-4">{{$cars}}</h3>
                        <div class="progress mt-4" style="height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="text-muted mt-2 mb-0">

                        </p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-heading p-4">
                        <div class="mini-stat-icon float-right">
                            <i class="mdi mdi-steering bg-primary text-white"></i>
                        </div>
                        <div>
                            <h5 class="font-16">{{ __('analyses.drivers') }}</h5>
                        </div>
                        <h3 class="mt-4">{{$drivers}}</h3>
                        <div class="progress mt-4" style="height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="text-muted mt-2 mb-0"></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-heading p-4">
                        <div class="mini-stat-icon float-right">
                            <i class="mdi mdi-cube-scan bg-primary  text-white"></i>
                        </div>
                        <div>
                            <h5 class="font-16">{{ __('analyses.accessories') }}</h5>
                        </div>
                        <h3 class="mt-4">{{$accessories}}</h3>
                        <div class="progress mt-4" style="height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="text-muted mt-2 mb-0"></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-heading p-4">
                        <div class="mini-stat-icon float-right">
                            <i class="mdi mdi-account-check bg-primary  text-white"></i>
                        </div>

                        <div>
                            <a href="{{ route('dashboard.filter', ['status' => 'available']) }}">
                                <h5 class="font-16">{{ __('analyses.available_vehicles') }}</h5>
                            </a>
                        </div>
                        <h3 class="mt-4">{{$available}}</h3>
                        <div class="progress mt-4" style="height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="text-muted mt-2 mb-0"></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-heading p-4">
                        <div class="mini-stat-icon float-right">
                            <i class="mdi mdi-package bg-primary  text-white"></i>
                        </div>
                        <div>
                            <a href="{{ route('dashboard.filter', ['status' => 'rented']) }}">
                                <h5 class="font-16">{{ __('analyses.rented_vehicles') }}</h5>
                            </a>
                        </div>
                        <h3 class="mt-4">{{$rented}}</h3>
                        <div class="progress mt-4" style="height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="text-muted mt-2 mb-0"></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-heading p-4">
                        <div class="mini-stat-icon float-right">
                            <i class="mdi mdi-circle bg-primary  text-white"></i>
                        </div>
                        <div>
                            <a href="{{ route('dashboard.filter', ['status' => 'maintenance']) }}">
                                <h5 class="font-16">{{ __('analyses.vehicles_in_maintenance') }}</h5>
                            </a>
                        </div>
                        <h3 class="mt-4">{{$maintenance_service}}</h3>
                        <div class="progress mt-4" style="height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="text-muted mt-2 mb-0"></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-heading p-4">
                        <div class="mini-stat-icon float-right">
                            <i class="mdi mdi-currency-rub bg-primary  text-white"></i>
                        </div>
                        <div>
                            <a href="{{ route('dashboard.filter', ['status' => 'accident']) }}">
                                <h5 class="font-16">{{ __('analyses.vehicles_in_accident') }}</h5>
                            </a>
                        </div>
                        <h3 class="mt-4">{{$accident}}</h3>
                        <div class="progress mt-4" style="height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="text-muted mt-2 mb-0"></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-heading p-4">
                        <div class="mini-stat-icon float-right">
                            <i class="mdi mdi-not-equal-variant bg-primary  text-white"></i>
                        </div>
                        <div>
                          <a href="{{ route('dashboard.filter', ['status' => 'not_active']) }}">
                              <h5 class="font-16">{{ __('analyses.inactive_vehicles') }}</h5>
                          </a>
                        </div>
                        <h3 class="mt-4">{{$not_active}}</h3>
                        <div class="progress mt-4" style="height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="text-muted mt-2 mb-0"></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-heading p-4">
                        <div class="mini-stat-icon float-right">
                            <i class="mdi mdi-stocking bg-primary  text-white"></i>
                        </div>
                        <div>
                            <a href="{{ route('dashboard.filter', ['status' => 'stolen']) }}">
                                <h5 class="font-16">{{ __('analyses.stolen_vehicles') }}</h5>
                            </a>
                        </div>
                        <h3 class="mt-4">{{$stolen}}</h3>
                        <div class="progress mt-4" style="height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="text-muted mt-2 mb-0"></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-heading p-4">
                        <div class="mini-stat-icon float-right">
                            <i class="mdi mdi-label-off bg-primary  text-white"></i>
                        </div>
                        <div>
                            <a href="{{ route('dashboard.filter.getSuspendedCars',['status' => 'rented']) }}">
                                <h5 class="font-16">{{ __('analyses.financially_delinquent_suspended') }}</h5>
                            </a>
                        </div>
                        <h3 class="mt-4">{{$suspendedCars}}</h3>
                        <div class="progress mt-4" style="height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="text-muted mt-2 mb-0"></p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-heading p-4">
                        <div class="mini-stat-icon float-right">
                            <i class="mdi mdi-contacts bg-primary  text-white"></i>
                        </div>
                        <div>
                            <a href="{{ route('dashboard.filter.financially_delinquent',['status' => 'rented']) }}">
                                <h5 class="font-16">{{ __('analyses.financially_delinquent_active') }}</h5>
                            </a>
                        </div>
                        <h3 class="mt-4">{{$suspendedCars}}</h3>
                        <div class="progress mt-4" style="height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <p class="text-muted mt-2 mb-0"></p>
                    </div>
                </div>
            </div>

        </div>


    </div>
    <!-- container-fluid -->

</div>

@endsection
