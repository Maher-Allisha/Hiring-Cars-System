@extends('admin.layouts.app')
@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('bill.table_title') }}" :search="$search" :route="$route" :permission="$permission" add="{{ __('bill.add_invoice') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('bill.number') }}</th>
                                    <th>{{ __('bill.name') }}</th>
                                    <th>{{ __('bill.invoice_number') }}</th>
                                    <th>{{ __('bill.invoice_date') }}</th>
                                    <th>{{ __('bill.total_after_tax') }}</th>
                                    <th>{{ __('bill.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($billingManagements->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center"><p style="font-size: 20px">{{ __('bill.no_records') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($billingManagements->currentPage() - 1) * $billingManagements->perPage() + 1;
                                    @endphp
                                    @foreach($billingManagements as $billingManagement)

                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{ $billingManagement->supplier->name }}</td>
                                            <td>{{ $billingManagement->invoice_number }}</td>
                                            <td>{{ $billingManagement->invoice_date }}</td>
                                            <td>{{ $billingManagement->total_after_tax }}</td>
                                            <td>
                                                <form id="delete-form-{{$billingManagement->id}}" method="POST" action="{{ route('dashboard.billingManagements.destroy',$billingManagement->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_billing')
                                                    <a href="{{route('dashboard.billingManagements.edit' ,$billingManagement->id )}}" class="btn btn-info" style="border: none">{{ __('bill.edit') }}</a>
                                                    @endcan
                                                    @can('show_billing')
                                                    <a href="{{route('dashboard.billingManagements.show' ,$billingManagement->id )}}" class="btn btn-warning" style="border: none">{{ __('bill.show') }}</a>
                                                    @endcan
                                                    @can('delete_billing')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$billingManagement->id}})">{{ __('bill.delete') }}</button>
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
                            {{ $billingManagements->onEachSide(5)->links() }}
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
                title: '{{ __('bill.confirm_delete_title') }}',
                text: "{{ __('bill.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('bill.confirm_delete_confirm') }}',
                cancelButtonText: '{{ __('bill.confirm_delete_cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>

@endsection()
