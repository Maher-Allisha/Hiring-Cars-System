@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('supplier.supplier_table_title') }}" :search="$search" :route="$route" :permission="$permission" add="{{ __('supplier.add_supplier') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table  class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('supplier.number') }}</th>
                                    <th>{{ __('supplier.name') }}</th>
                                    <th>{{ __('supplier.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($suppliers->isEmpty())
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            <p style="font-size: 20px">{{ __('supplier.no_data') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($suppliers->currentPage() - 1) * $suppliers->perPage() + 1;
                                    @endphp
                                    @foreach($suppliers as $supplier)
                                        <tr>
                                            <td>{{ $counter }}</td>
                                            <td>{{ $supplier->name }}</td>
                                            <td>
                                                <form id="delete-form-{{ $supplier->id }}" method="POST" action="{{ route('dashboard.suppliers.destroy', $supplier->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_supplier')
                                                    <a href="{{ route('dashboard.suppliers.edit', $supplier->id) }}" class="btn btn-info" style="border: none">{{ __('supplier.edit') }}</a>
                                                    @endcan
                                                    @can('delete_supplier')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{ $supplier->id }})">{{ __('supplier.delete') }}</button>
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
                            {{ $suppliers->onEachSide(5)->links()  }}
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
            Swal.fire({
                title: '{{ __('supplier.confirm_delete_title') }}',
                text: '{{ __('supplier.confirm_delete_text') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('supplier.confirm_delete_yes') }}',
                cancelButtonText: '{{ __('supplier.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
