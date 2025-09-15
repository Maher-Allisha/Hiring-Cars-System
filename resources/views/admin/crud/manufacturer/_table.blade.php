@extends('admin.layouts.app')
@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('manufacturer.manufacturer_table') }}" :search="$search" :route="$route" :permission="$permission" add="{{ __('manufacturer.add_manufacturer') }}" :import="''" />
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table  class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('manufacturer.number') }}</th>
                                    <th>{{ __('manufacturer.name') }}</th>
                                    <th>{{ __('manufacturer.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($manufacturers->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center"><p style="font-size: 20px">{{ __('manufacturer.no_manufacturers') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($manufacturers->currentPage() - 1) * $manufacturers->perPage() + 1;
                                    @endphp
                                    @foreach($manufacturers as $manufacturer)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$manufacturer->name}}</td>
                                            <td>
                                                <form id="delete-form-{{$manufacturer->id}}" method="POST" action="{{ route('dashboard.manufacturers.destroy', $manufacturer->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_manufacturer')
                                                    <a href="{{ route('dashboard.manufacturers.edit', $manufacturer->id) }}" class="btn btn-info" style="border: none">{{ __('manufacturer.edit') }}</a>
                                                    @endcan
                                                    @can('delete_manufacturer')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$manufacturer->id}})">{{ __('manufacturer.delete') }}</button>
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
                            {{ $manufacturers->onEachSide(5)->links() }}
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
                title: '{{ __('manufacturer.confirm_title') }}',
                text: "{{ __('manufacturer.confirm_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('manufacturer.confirm_delete') }}',
                cancelButtonText: '{{ __('manufacturer.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
