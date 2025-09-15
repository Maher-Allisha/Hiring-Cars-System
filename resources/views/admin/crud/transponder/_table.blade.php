@extends('admin.layouts.app')
@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('transponder.table_transponder') }}" :search="$search" add="{{ __('transponder.send_car') }}" :import="''" />
            <x-alert />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('transponder.number') }}</th>
                                    <th>{{ __('transponder.car') }}</th>
                                    <th>{{ __('transponder.driver') }}</th>
                                    <th>{{ __('transponder.branch') }}</th>
                                    <th>{{ __('transponder.car_status') }}</th>
                                    <th>{{ __('transponder.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($transponders->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center"><p style="font-size: 20px">{{ __('transponder.no_transponders') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($transponders->currentPage() - 1) * $transponders->perPage() + 1;
                                    @endphp
                                    @foreach($transponders as $transponder)
                                        <tr>
                                            <td>{{ $counter }}</td>
                                            <td>{{ $transponder->car->vehicle_chassis_number }}</td>
                                            <td>{{ $transponder->driver->name }}</td>
                                            <td>{{ $transponder->branch->name }}</td>
                                            <td>
                                                @if($transponder->car_status)
                                                    <button class="btn btn-success" style="border: none">{{ __('transponder.delivered') }}</button>
                                                @else
                                                    <button class="btn btn-danger" style="border: none">{{ __('transponder.not_delivered') }}</button>
                                                @endif
                                            </td>
                                            <td>
                                                <form id="delete-form-{{ $transponder->id }}" method="POST" action="{{ route('dashboard.transponders.destroy', $transponder->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_transponder')
                                                    <a href="{{ route('dashboard.transponders.edit', $transponder->id) }}" class="btn btn-info" style="border: none">{{ __('transponder.edit') }}</a>
                                                    @endcan
                                                    @can('show_transponder')
                                                    <a href="{{ route('dashboard.transponders.show', $transponder->id) }}" class="btn btn-warning" style="border: none">{{ __('transponder.view') }}</a>
                                                    @endcan
                                                    @can('delete_transponder')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{ $transponder->id }})">{{ __('transponder.delete') }}</button>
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
                            {{ $transponders->onEachSide(5)->links() }}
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
                title: '{{ __('transponder.confirm_delete_title') }}',
                text: '{{ __('transponder.confirm_delete_text') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('transponder.confirm_delete_button') }}',
                cancelButtonText: '{{ __('transponder.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
