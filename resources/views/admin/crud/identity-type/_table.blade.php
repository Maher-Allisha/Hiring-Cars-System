@extends('admin.layouts.app')
@section('content')
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <x-nav title="{{ __('identity-type.identity_type_table') }}" :search="$search" :permission="$permission" :route="$route" add="{{ __('identity-type.add_identity_type') }}" :import="''"/>
                <x-alert />
                <!-- end page-title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card m-b-30">
                            <div class="card-body">
                                <table  class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                    <thead>
                                    <tr>
                                        <th>{{ __('identity-type.number') }}</th>
                                        <th>{{ __('identity-type.name') }}</th>
                                        <th>{{ __('identity-type.actions') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if($identity_types->isEmpty())
                                        <tr>
                                            <p style="font-size: 20px">{{ __('identity-type.no_identity_types') }}</p>
                                        </tr>
                                    @else
                                        @php
                                            $counter = ($identity_types->currentPage() - 1) * $identity_types->perPage() + 1;
                                        @endphp
                                    @foreach($identity_types as $identity_type)
                                    <tr>
                                        <td>{{$counter}}</td>
                                        <td>{{$identity_type->name}}</td>
                                        <td>
                                            <form id="delete-form-{{$identity_type->id}}" method="POST" action="{{ route('dashboard.identity_types.destroy',$identity_type->id) }}">
                                                @csrf
                                                @method('DELETE')

                                                @can('edit_identity_type')
                                                <a href="{{route('dashboard.identity_types.edit' ,$identity_type->id )}}" class="btn btn-info" style="border: none">{{ __('identity-type.edit') }} </a>
                                                @endcan
                                                @can('delete_identity_type')
                                                <button type="button" class="btn btn-danger" style="border: none"onclick="confirmDelete({{$identity_type->id}})" >{{ __('identity-type.delete') }}</button>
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
                                {{ $identity_types->onEachSide(5)->links()  }}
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
                    title: '{{ __('identity-type.confirm_delete_title') }}',
                    text: "{{ __('identity-type.confirm_delete_text') }}",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: '{{ __('identity-type.confirm_delete_button') }}',
                    cancelButtonText: '{{ __('identity-type.cancel_delete_button') }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + id).submit();
                    }
                });
            }
        </script>
@endsection()
