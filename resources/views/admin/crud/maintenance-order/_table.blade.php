@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('maintenance-order.table_title') }}" :search="$search" :route="$route" :permission="$permission" add="{{ __('maintenance-order.add_order') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table  class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('maintenance-order.number') }}</th>
                                    <th>{{ __('maintenance-order.exit_counter') }}</th>
                                    <th>{{ __('maintenance-order.replay_date') }}</th>
                                    <th>{{ __('maintenance-order.category') }}</th>
                                    <th>{{ __('maintenance-order.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($maintenanceOrders->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center"><p style="font-size: 20px">{{ __('maintenance-order.no_data') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($maintenanceOrders->currentPage() - 1) * $maintenanceOrders->perPage() + 1;
                                    @endphp
                                    @foreach($maintenanceOrders as $maintenanceOrder)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$maintenanceOrder->exit_counter}}</td>
                                            <td>{{$maintenanceOrder->replay_date}}</td>
                                            @if($maintenanceOrder->category == 'maintenance')
                                                <td>{{ __('maintenance-order.maintenance') }}</td>
                                            @elseif($maintenanceOrder->category == 'service')
                                                <td>{{ __('maintenance-order.service') }}</td>
                                            @else
                                                <td>{{ __('maintenance-order.accident') }}</td>
                                            @endif
                                            <td>
                                                <form id="delete-form-{{$maintenanceOrder->id}}" method="POST" action="{{ route('dashboard.maintenanceOrders.destroy',$maintenanceOrder->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_maintenance_order')
                                                    <a href="{{route('dashboard.maintenanceOrders.edit' ,$maintenanceOrder->id )}}" class="btn btn-info" style="border: none">{{ __('maintenance-order.edit') }}</a>
                                                    @endcan
                                                    @can('show_maintenance_order')
                                                    <a href="{{ route('dashboard.maintenanceOrders.show', $maintenanceOrder->id) }}" class="btn btn-warning" style="border: none">{{ __('maintenance-order.show') }}</a>
                                                    @endcan
                                                    @can('delete_maintenance_order')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$maintenanceOrder->id}})">{{ __('maintenance-order.delete') }}</button>
                                                    @endcan
                                                </form>
                                            </td>
                                        </tr>
                                        @php
                                            $counter++;
                                        @endphp
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                            {{ $maintenanceOrders->onEachSide(5)->links()  }}
                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div>
        <!-- container-fluid -->
    </div>
    <!-- content -->
    <script>
        function confirmDelete(id) {
            console.log('Confirm delete called for id:', id);
            Swal.fire({
                title: '{{ __('maintenance-order.confirm_delete_title') }}',
                text: "{{ __('maintenance-order.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('maintenance-order.confirm') }}',
                cancelButtonText: '{{ __('maintenance-order.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
