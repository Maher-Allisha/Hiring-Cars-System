@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('maintenance-item.maintenance_items_table') }}" :search="$search" :permission="$permission" :route="$route" add="{{ __('maintenance-item.add_maintenance_item') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('maintenance-item.number') }}</th>
                                    <th>{{ __('maintenance-item.item_name') }}</th>
                                    <th>{{ __('maintenance-item.control') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($maintenanceItems->isEmpty())
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            <p style="font-size: 20px">{{ __('maintenance-item.no_data') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($maintenanceItems->currentPage() - 1) * $maintenanceItems->perPage() + 1;
                                    @endphp
                                    @foreach($maintenanceItems as $maintenanceItem)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$maintenanceItem->name}}</td>
                                            <td>
                                                <form id="delete-form-{{$maintenanceItem->id}}" method="POST" action="{{ route('dashboard.maintenanceItems.destroy', $maintenanceItem->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_maintenance_item')
                                                    <a href="{{route('dashboard.maintenanceItems.edit', $maintenanceItem->id)}}" class="btn btn-info" style="border: none">{{ __('maintenance-item.edit') }}</a>
                                                    @endcan
                                                    @can('delete_maintenance_item')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$maintenanceItem->id}})">{{ __('maintenance-item.delete') }}</button>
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
                            {{ $maintenanceItems->onEachSide(5)->links() }}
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
                title: '{{ __('maintenance-item.confirm_delete_title') }}',
                text: "{{ __('maintenance-item.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('maintenance-item.confirm') }}',
                cancelButtonText: '{{ __('maintenance-item.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
