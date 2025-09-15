@extends('admin.layouts.app')
@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('debt-exchange.table_debt_exchange') }}" :search="$search" :permission="$permission" add="{{ __('debt-exchange.add_receipt') }}" :route="$route"  :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('debt-exchange.number') }}</th>
                                    <th>{{ __('debt-exchange.document_type') }}</th>
                                    <th>{{ __('debt-exchange.customer_name') }}</th>
                                    <th>{{ __('debt-exchange.payment_nature') }}</th>
                                    <th>{{ __('debt-exchange.paid_amount') }}</th>
                                    <th>{{ __('debt-exchange.creation_date') }}</th>
                                    <th>{{ __('debt-exchange.control') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($debtExchanges->isEmpty())
                                    <tr>
                                        <td colspan="7" class="text-center"><p style="font-size: 20px">{{ __('debt-exchange.no_data') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($debtExchanges->currentPage() - 1) * $debtExchanges->perPage() + 1;
                                    @endphp
                                    @foreach($debtExchanges as $debtExchange)
                                        <tr>
                                            <td>{{ $counter }}</td>
                                            <td>{{ $debtExchange->type_of_document }}</td>
                                            <td>{{ $debtExchange->user->name }}</td>
                                            <td>{{ $debtExchange->pay_now_or_later == 'pay_later' ? __('debt-exchange.pay_later') : __('debt-exchange.pay_now') }}</td>
                                            <td>{{ $debtExchange->amount }}</td>
                                            <td>{{ $debtExchange->created_at }}</td>
                                            <td>
                                                <form id="delete-form-{{ $debtExchange->id }}" method="POST" action="{{ route('dashboard.debtExchanges.destroy', $debtExchange->id) }}">
                                                    @csrf
                                                    @method('DELETE')


                                                    @can('edit_debt_exchange')
                                                    <a href="{{ route('dashboard.debtExchanges.edit', $debtExchange->id) }}" class="btn btn-info" style="border: none">{{ __('debt-exchange.edit') }}</a>
                                                    @endcan
                                                    @can('show_debt_exchange')
                                                    <a href="{{ route('dashboard.debtExchanges.show', $debtExchange->id) }}" class="btn btn-warning" style="border: none">{{ __('debt-exchange.view') }}</a>
                                                    @endcan
                                                    @can('delete_debt_exchange')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{ $debtExchange->id }})">{{ __('debt-exchange.delete') }}</button>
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
                            {{ $debtExchanges->onEachSide(5)->links() }}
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
                title: '{{ __('debt-exchange.confirm_title') }}',
                text: "{{ __('debt-exchange.confirm_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('debt-exchange.confirm_delete') }}',
                cancelButtonText: '{{ __('debt-exchange.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
