@extends('admin.layouts.app')
@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('car-type.type_table') }}" :search="$search" :route="$route" :permission="$permission" add="{{ __('car-type.add_type') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('car-type.number') }}</th>
                                    <th>{{ __('car-type.name') }}</th>
                                    <th>{{ __('car-type.control') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($types->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center"><p style="font-size: 20px">{{ __('car-type.no_types') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($types->currentPage() - 1) * $types->perPage() + 1;
                                    @endphp
                                    @foreach($types as $type)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$type->name}}</td>
                                            <td>
                                                <form id="delete-form-{{$type->id}}" method="POST" action="{{ route('dashboard.types.destroy', $type->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_vehicle_type')
                                                    <a href="{{route('dashboard.types.edit' ,$type->id )}}" class="btn btn-info" style="border: none">{{ __('car-type.edit') }}</a>
                                                    @endcan
                                                    @can('delete_vehicle_type')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$type->id}})">{{ __('car-type.delete') }}</button>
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
                            {{ $types->onEachSide(5)->links()  }}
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
                title: '{{ __('car-type.confirm_delete_title') }}',
                text: "{{ __('car-type.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('car-type.confirm_delete_button_text') }}',
                cancelButtonText: '{{ __('car-type.cancel_button_text') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
