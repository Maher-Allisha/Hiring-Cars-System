@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('reports.vehicle_status_report') }}" :search="''" :route="''" :permission="''"  :import="''" />

            <x-alert />

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                <tr>
                                    <th>{{ __('reports.number') }}</th>
                                    <th>{{ __('reports.branch_name') }}</th>
                                    <th>{{ __('reports.total_cars') }}</th>
                                    <th>{{ __('reports.available_cars') }}</th>
                                    <th>{{ __('reports.rent_cars') }}</th>
                                    <th>{{ __('reports.maintenance_service_cars') }}</th>
                                    <th>{{ __('reports.accident_cars') }}</th>
                                    <th>{{ __('reports.not_active_cars') }}</th>
                                    <th>{{ __('reports.stolen_cars') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($branches->isEmpty())
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <p style="font-size: 20px">{{ __('car.no_data') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($branches->currentPage() - 1) * $branches->perPage() + 1;
                                    @endphp
                                    @foreach($branches as $branch)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{ $branch->name }}</td>
                                            <td>{{ $branch->cars_count }}</td>
                                            <td>{{ $branch->available_cars_count }}</td>
                                            <td>{{ $branch->rented_cars_count }}</td>
                                            <td>{{ $branch->maintenance_service_cars_count }}</td>
                                            <td>{{ $branch->accident_cars_count }}</td>
                                            <td>{{ $branch->not_active_cars_count }}</td>
                                            <td>{{ $branch->stolen_cars_count }}</td>
                                        </tr>
                                        @php
                                            $counter++;
                                        @endphp
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                            {{ $branches->onEachSide(5)->links() }}
                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div> <!-- container-fluid -->
    </div> <!-- content -->
@endsection
