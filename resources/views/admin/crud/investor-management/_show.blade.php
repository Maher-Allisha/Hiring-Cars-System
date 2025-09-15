@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('investor-management.show_investor') }}" :route="''" :search="''" :import="''" />
            <!-- Page title end -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <!-- Section: Receipt Details -->
                            <div class="section-header">
                                <h4 class="text-center">{{ __('investor-management.investor_details') }}</h4>
                                <hr>
                            </div>

                            <!-- Details Table -->
                            <table class="table table-bordered table-striped">
                                <tbody>
                                <!-- Notes -->
                                <tr>
                                    <th>{{ __('investor-management.investor_name') }} :</th>
                                    <td>{{ $investor->name }}</td>
                                </tr>

                                <tr>
                                    <th>{{ __('investor-management.investor_related_car') }} :</th>
                                    <td>
                                        <ul>
                                            @foreach ($cars as $car)
                                                <li>{{ $car->plate_number }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>

                                <tr>
                                    <th>{{ __('investor-management.investor_related_car_model') }} :</th>
                                    <td>
                                        <ul>
                                            @foreach ($cars as $car)
                                                <li>{{ $car->carModel->name }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>

                                <tr>
                                    <th>{{ __('investor-management.investor_related_car_type') }} :</th>
                                    <td>
                                        <ul>
                                            @foreach ($cars as $car)
                                                <li>{{ $car->carType->name }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>

                                </tbody>
                            </table>

                            <!-- Back Button -->
                            <div class="text-center mt-4">
                                <a href="{{ route('dashboard.investorManagements.index') }}" class="btn btn-primary">{{ __('debt-exchange.back_to_list') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- End row -->
        </div> <!-- End container-fluid -->
    </div> <!-- End content -->
@endsection
