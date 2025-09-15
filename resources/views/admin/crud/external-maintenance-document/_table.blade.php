@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('external-maintenance-document.table_external_maintenance_documents') }}" :search="$search" :route="$route" :permission="$permission"
                   add="{{ __('external-maintenance-document.add_external_maintenance_document') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('external-maintenance-document.number') }}</th>
                                    <th>{{ __('external-maintenance-document.plate_number') }}</th>
                                    <th>{{ __('external-maintenance-document.creation_date') }}</th>
                                    <th>{{ __('external-maintenance-document.control') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($externalMaintenanceDocuments->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center">
                                            <p style="font-size: 20px">{{ __('external-maintenance-document.no_data') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($externalMaintenanceDocuments->currentPage() - 1) * $externalMaintenanceDocuments->perPage() + 1;
                                    @endphp
                                    @foreach($externalMaintenanceDocuments as $externalMaintenanceDocument)
                                        <tr>
                                            <td>{{ $counter }}</td>
                                            <td>{{ $externalMaintenanceDocument->car->plate_number }}</td>
                                            <td>{{ $externalMaintenanceDocument->created_at }}</td>
                                            <td>
                                                <form id="delete-form-{{ $externalMaintenanceDocument->id }}" method="POST" action="{{ route('dashboard.externalMaintenanceDocuments.destroy', $externalMaintenanceDocument->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_external_document')
                                                    <a href="{{ route('dashboard.externalMaintenanceDocuments.edit', $externalMaintenanceDocument->id) }}" class="btn btn-info" style="border: none">{{ __('external-maintenance-document.edit') }}</a>
                                                    @endcan
                                                    @can('delete_discount_list')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{ $externalMaintenanceDocument->id }})">{{ __('external-maintenance-document.delete') }}</button>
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
                            {{ $externalMaintenanceDocuments->onEachSide(5)->links() }}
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
                title: '{{ __('external-maintenance-document.confirm_delete') }}',
                text: '{{ __('external-maintenance-document.confirm_delete_warning') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('external-maintenance-document.yes_delete') }}',
                cancelButtonText: '{{ __('external-maintenance-document.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
