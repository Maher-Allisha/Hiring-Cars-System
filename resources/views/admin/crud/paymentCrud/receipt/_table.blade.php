@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('receipt.table_receipt') }}" :search="$search" :route="''" :permission="$permission" add="" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table  class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('receipt.number') }}</th>
{{--                                    <th>{{ __('receipt.document_type') }}</th>--}}
                                    <th>{{ __('receipt.employee_name') }}</th>
                                    <th>{{ __('receipt.customer_name') }}</th>
                                    <th>{{ __('receipt.creation_date') }}</th>
                                    <th>{{ __('receipt.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($receipts->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <p style="font-size: 20px">{{ __('receipt.no_data') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($receipts->currentPage() - 1) * $receipts->perPage() + 1;
                                    @endphp
                                    @foreach($receipts as $receipt)
                                        <tr>
                                            <td>{{$counter}}</td>
{{--                                            <td>{{$receipt->type_of_document}}</td>--}}
                                            <td>{{$receipt->employee_name}}</td>
                                            <td>{{$receipt->user->name}}</td>
                                            <td>{{$receipt->created_at}}</td>
                                            <td>
                                                    @can('show_receipt')
                                                    <a href="{{route('dashboard.receipts.show' ,$receipt->id )}}" class="btn btn-warning" style="border: none">{{ __('receipt.show') }}</a>
                                                    @endcan
                                            </td>
                                        </tr>
                                        @php
                                            $counter++;
                                        @endphp
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                            {{ $receipts->onEachSide(5)->links()  }}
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
                title: '{{ __('receipt.confirm_delete') }}',
                text: "{{ __('receipt.cannot_undo') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('receipt.yes_delete') }}',
                cancelButtonText: '{{ __('receipt.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
