@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('exchange.table_exchange') }}" :search="$search" :route="$route" :permission="$permission" add="{{ __('exchange.add_exchange') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('exchange.number') }}</th>
                                    <th>{{ __('exchange.document_type') }}</th>
                                    <th>{{ __('exchange.employee_name') }}</th>
                                    <th>{{ __('exchange.customer_name') }}</th>
                                    <th>{{ __('exchange.creation_date') }}</th>
                                    <th>{{ __('exchange.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($exchanges->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <p style="font-size: 20px">{{ __('exchange.no_data') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($exchanges->currentPage() - 1) * $exchanges->perPage() + 1;
                                    @endphp
                                    @foreach($exchanges as $exchange)
                                        <tr>
                                            <td>{{ $counter }}</td>
                                            <td>{{ $exchange->type_of_document }}</td>
                                            <td>{{ $exchange->employee_name }}</td>
                                            <td>{{ $exchange->user->name }}</td>
                                            <td>{{ $exchange->created_at }}</td>
                                            <td>
                                                <form id="delete-form-{{ $exchange->id }}" method="POST" action="{{ route('dashboard.exchanges.destroy', $exchange->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_exchange_bonds')
                                                    <a href="{{ route('dashboard.exchanges.edit', $exchange->id) }}" class="btn btn-info" style="border: none">{{ __('exchange.edit') }}</a>
                                                    @endcan
                                                    @can('show_exchange_bonds')
                                                    <a href="{{ route('dashboard.exchanges.show', $exchange->id) }}" class="btn btn-warning" style="border: none">{{ __('exchange.show') }}</a>
                                                    @endcan
                                                    @can('delete_exchange_bonds')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{ $exchange->id }})">{{ __('exchange.delete') }}</button>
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
                            {{ $exchanges->onEachSide(5)->links() }}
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
                title: '{{ __('exchange.confirm_delete') }}',
                text: "{{ __('exchange.cannot_undo') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('exchange.yes_delete') }}',
                cancelButtonText: '{{ __('exchange.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
