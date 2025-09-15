@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('dept-receipt.table_receipt') }}" :search="$search" :permission="$permission" add="{{ __('dept-receipt.add_receipt') }}" :route="$route" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('dept-receipt.number') }}</th>
                                    <th>{{ __('dept-receipt.document_type') }}</th>
                                    <th>{{ __('dept-receipt.customer_name') }}</th>
                                    <th>{{ __('dept-receipt.payment_nature') }}</th>
                                    <th>{{ __('dept-receipt.paid_amount') }}</th>
                                    <th>{{ __('dept-receipt.creation_date') }}</th>
                                    <th>{{ __('dept-receipt.control') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($debtCollections->isEmpty())
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <p style="font-size: 20px">{{ __('dept-receipt.no_data') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($debtCollections->currentPage() - 1) * $debtCollections->perPage() + 1;
                                    @endphp
                                    @foreach($debtCollections as $debtCollection)
                                        <tr>
                                            <td>{{ $counter }}</td>
                                            <td>{{ $debtCollection->type_of_document }}</td>
                                            <td>{{ $debtCollection->user->name }}</td>
                                            <td>{{ $debtCollection->pay_now_or_later == 'pay_later' ? __('dept-receipt.pay_later') : '' }}</td>
                                            <td>{{ $debtCollection->amount }}</td>
                                            <td>{{ $debtCollection->created_at }}</td>
                                            <td>
                                                <form id="delete-form-{{$debtCollection->id}}" method="POST" action="{{ route('dashboard.debtCollections.destroy', $debtCollection->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_debt_collection')
                                                    <a href="{{ route('dashboard.debtCollections.edit', $debtCollection->id) }}" class="btn btn-info" style="border: none">{{ __('dept-receipt.edit') }}</a>
                                                    @endcan
                                                    @can('show_debt_collection')
                                                    <a href="{{ route('dashboard.debtCollections.show', $debtCollection->id) }}" class="btn btn-warning" style="border: none">{{ __('dept-receipt.show') }}</a>
                                                    @endcan
                                                    @can('delete_debt_collection')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{ $debtCollection->id }})">{{ __('dept-receipt.delete') }}</button>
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
                            {{ $debtCollections->onEachSide(5)->links()  }}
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
                title: '{{ __('dept-receipt.confirm_title') }}',
                text: "{{ __('dept-receipt.confirm_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('dept-receipt.confirm_yes') }}',
                cancelButtonText: '{{ __('dept-receipt.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
