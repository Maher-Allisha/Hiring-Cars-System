@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="جدول متابعة العميل" :search="''" :route="''" :permission="$permission" add="" :import="''"/>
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
                                    <th>معاملة تابعة الى</th>
{{--                                    <th>{{ __('receipt.document_type') }}</th>--}}
                                    <th>{{ __('receipt.employee_name') }}</th>
                                    <th>{{ __('receipt.customer_name') }}</th>
                                    <th>{{ __('receipt.contract_id') }}</th>
                                    <th>{{ __('receipt.creation_date') }}</th>
{{--                                    <th>{{ __('receipt.actions') }}</th>--}}
                                </tr>
                                </thead>
                                <tbody>
                                @if($customerFollowUps->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <p style="font-size: 20px">{{ __('receipt.no_data') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($customerFollowUps->currentPage() - 1) * $customerFollowUps->perPage() + 1;
                                    @endphp
                                    @foreach($customerFollowUps as $customerFollowUp)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{ is_null($customerFollowUp->contract->vehicle_rent_id) ? 'تأجير شركة' : 'نأجير مركبة'}}</td>
{{--                                            <td>{{$customerFollowUp->type_of_document}}</td>--}}
                                            <td>{{$customerFollowUp->employee_name}}</td>
                                            <td>{{ is_null($customerFollowUp->contract->vehicle_rent_id) ? $customerFollowUp->contract->companyRent->user->name : $customerFollowUp->contract->vehicleRent->user->name}}</td>
                                            <td>{{$customerFollowUp->contract_id}}</td>
                                            <td>{{$customerFollowUp->created_at}}</td>
{{--                                            <td>--}}
{{--                                                <form id="delete-form-{{$customerFollowUp->id}}" method="POST" action="{{ route('dashboard.receipts.destroy',$customerFollowUp->id) }}">--}}
{{--                                                    @csrf--}}
{{--                                                    @method('DELETE')--}}

{{--                                                    @can('edit_receipt')--}}
{{--                                                    <a href="{{route('dashboard.receipts.edit' ,$customerFollowUp->id )}}" class="btn btn-info" style="border: none">{{ __('receipt.edit') }}</a>--}}
{{--                                                    @endcan--}}
{{--                                                    @can('show_receipt')--}}
{{--                                                    <a href="{{route('dashboard.receipts.show' ,$customerFollowUp->id )}}" class="btn btn-warning" style="border: none">{{ __('receipt.show') }}</a>--}}
{{--                                                    @endcan--}}
{{--                                                    @can('delete_receipt')--}}
{{--                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$customerFollowUp->id}})" >{{ __('receipt.delete') }}</button>--}}
{{--                                                    @endcan--}}

{{--                                                </form>--}}
{{--                                            </td>--}}
                                        </tr>
                                        @php
                                            $counter++;
                                        @endphp
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                            {{ $customerFollowUps->onEachSide(5)->links()  }}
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
