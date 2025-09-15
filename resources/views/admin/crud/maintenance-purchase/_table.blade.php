@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('maintenance-purchase.maintenance_purchases_table') }}" :search="$search" :permission="$permission" :route="$route" add="{{ __('maintenance-purchase.add_maintenance_purchase') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table  class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('maintenance-purchase.id') }}</th>
                                    <th>{{ __('maintenance-purchase.supplier_name') }}</th>
                                    <th>{{ __('maintenance-purchase.tax_number') }}</th>
                                    <th>{{ __('maintenance-purchase.supplier_phone') }}</th>
                                    <th>{{ __('maintenance-purchase.supplier_address') }}</th>
                                    <th>{{ __('maintenance-purchase.type_of_purchase') }}</th>
                                    <th>{{ __('maintenance-purchase.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($maintenancePurchases->isEmpty())
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <p style="font-size: 20px">{{ __('maintenance-purchase.no_data_available') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($maintenancePurchases->currentPage() - 1) * $maintenancePurchases->perPage() + 1;
                                    @endphp
                                    @foreach($maintenancePurchases as $maintenancePurchase)
                                        <tr>
                                            <td>{{ $counter }}</td>
                                            <td>{{ $maintenancePurchase->supplier ? $maintenancePurchase->supplier->name : __('maintenance-purchase.supplier_deleted') }}</td>
                                            <td>{{ $maintenancePurchase->tax_number }}</td>
                                            <td>{{ $maintenancePurchase->supplier_phone }}</td>
                                            <td>{{ $maintenancePurchase->supplier_address }}</td>
                                            <td>{{ $maintenancePurchase->type_of_Purchase }}</td>
                                            <td>
                                                <form id="delete-form-{{ $maintenancePurchase->id }}" method="POST" action="{{ route('dashboard.maintenancePurchases.destroy', $maintenancePurchase->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_maintenance_purchase')
                                                    <a href="{{ route('dashboard.maintenancePurchases.edit', $maintenancePurchase->id) }}" class="btn btn-info" style="border: none">{{ __('maintenance-purchase.edit') }}</a>
                                                    @endcan
                                                    @can('delete_maintenance_purchase')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{ $maintenancePurchase->id }})">{{ __('maintenance-purchase.delete') }}</button>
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
                            {{ $maintenancePurchases->onEachSide(5)->links()  }}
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
                title: '{{ __("maintenance-purchase.confirm_delete_title") }}',
                text: '{{ __("maintenance-purchase.confirm_delete_text") }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __("maintenance-purchase.yes_delete") }}',
                cancelButtonText: '{{ __("maintenance-purchase.cancel") }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
