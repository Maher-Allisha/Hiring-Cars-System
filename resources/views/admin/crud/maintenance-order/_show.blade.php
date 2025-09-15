@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('maintenance-order.show_maintenance_order') }}" :route="''" :search="''" :import="''" />
            <!-- Page title end -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <!-- Section: Order Details -->
                            <div class="section-header">
                                <h4 class="text-center">{{ __('maintenance-order.maintenance_order_details') }}</h4>
                                <hr>
                            </div>

                            <!-- Details Table -->
                            <table class="table table-bordered table-striped">
                                <tbody>
                                <!-- Car Details -->
                                <tr>
                                    <th>{{ __('maintenance-order.plate_number') }}:</th>
                                    <td>{{ $maintenanceOrder->car->plate_number }}</td>
                                </tr>

                                <!-- Driver Details -->
                                <tr>
                                    <th>{{ __('maintenance-order.driver_name') }}:</th>
                                    <td>{{ $maintenanceOrder->driver->name }}</td>
                                </tr>

                                <!-- Workshop Details -->
                                <tr>
                                    <th>{{ __('maintenance-order.workshop_branch') }}:</th>
                                    <td>{{ $maintenanceOrder->workshopBranch->name }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('maintenance-order.workshop_type') }}:</th>
                                    <td>{{ $maintenanceOrder->workshopType->name }}</td>
                                </tr>

                                <!-- Maintenance Items -->
                                <tr>
                                    <th>{{ __('maintenance-order.maintenance_items') }}:</th>
                                    <td>
                                        <ul class="list-unstyled">
                                            @foreach($maintenanceOrder->maintenanceItems as $item)
                                                <li>{{ $item->name }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>

                                <!-- Order Details -->
                                <tr>
                                    <th>{{ __('maintenance-order.order_code') }}:</th>
                                    <td>{{ $maintenanceOrder->code }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('maintenance-order.exit_counter') }}:</th>
                                    <td>{{ $maintenanceOrder->exit_counter }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('maintenance-order.category') }}:</th>
                                    <td>
                                        @switch($maintenanceOrder->category)
                                            @case('maintenance')
                                            {{ __('maintenance-order.maintenance') }}
                                            @break
                                            @case('service')
                                            {{ __('maintenance-order.service') }}
                                            @break
                                            @case('accident')
                                            {{ __('maintenance-order.accident') }}
                                            @break
                                        @endswitch
                                    </td>
                                </tr>
                                <tr>
                                    <th>{{ __('maintenance-order.current_date') }}:</th>
                                    <td>{{ $maintenanceOrder->current_date }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('maintenance-order.replay_date') }}:</th>
                                    <td>{{ $maintenanceOrder->replay_date ?? __('maintenance-order.not_available') }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('maintenance-order.notes') }}:</th>
                                    <td>{{ $maintenanceOrder->notes ?? __('maintenance-order.no_notes') }}</td>
                                </tr>

                                <!-- Documents Section -->
                                @if($maintenanceOrder->documents && $maintenanceOrder->documents->count() > 0)
                                    <tr>
                                        <th>{{ __('maintenance-order.attached_documents') }}:</th>
                                        <td>
                                            <ul class="list-unstyled">
                                                @foreach($maintenanceOrder->documents as $document)
                                                    <li><a href="{{ asset('storage/app/public/'.$document->file_path) }}" target="_blank">{{ __('maintenance-order.view_document') }}</a></li>
                                                @endforeach
                                            </ul>
                                        </td>
                                    </tr>
                                @endif
                                </tbody>
                            </table>

                            <!-- Back Button -->
                            <div class="text-center mt-4">
                                <a href="{{ route('dashboard.maintenanceOrders.index') }}" class="btn btn-primary">{{ __('maintenance-order.back_to_list') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- End row -->
        </div> <!-- End container-fluid -->
    </div> <!-- End content -->
@endsection
