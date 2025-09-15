@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('transmission.transmission_table_title') }}" :search="$search" :route="$route" :permission="$permission" add="{{ __('transmission.add_transmission') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('transmission.number') }}</th>
                                    <th>{{ __('transmission.name') }}</th>
                                    <th>{{ __('transmission.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($transmissions->isEmpty())
                                    <tr>
                                        <td colspan="3" class="text-center"><p style="font-size: 20px">{{ __('transmission.no_data') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($transmissions->currentPage() - 1) * $transmissions->perPage() + 1;
                                    @endphp
                                    @foreach($transmissions as $transmission)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$transmission->name}}</td>
                                            <td>
                                                <form id="delete-form-{{$transmission->id}}" method="POST" action="{{ route('dashboard.transmissions.destroy', $transmission->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_transmission')
                                                    <a href="{{ route('dashboard.transmissions.edit', $transmission->id) }}" class="btn btn-info" style="border: none">{{ __('transmission.edit') }}</a>
                                                    @endcan
                                                    @can('delete_transmission')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$transmission->id}})">{{ __('transmission.delete') }}</button>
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
                            {{ $transmissions->onEachSide(5)->links() }}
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
                title: '{{ __('transmission.confirm_delete_title') }}',
                text: '{{ __('transmission.confirm_delete_text') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('transmission.confirm_delete_yes') }}',
                cancelButtonText: '{{ __('transmission.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
