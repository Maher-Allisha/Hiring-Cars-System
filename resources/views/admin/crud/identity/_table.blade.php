@extends('admin.layouts.app')
@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('car-identity.title_table') }}" :search="$search" :permission="$permission" :route="$route" add="{{ __('car-identity.add_category') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table  class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('car-identity.number') }}</th>
                                    <th>{{ __('car-identity.name') }}</th>
                                    <th>{{ __('car-identity.control') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($identities->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center"><p style="font-size: 20px">{{ __('car-identity.no_categories') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($identities->currentPage() - 1) * $identities->perPage() + 1;
                                    @endphp
                                    @foreach($identities as $identity)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$identity->name}}</td>
                                            <td>
                                                <form id="delete-form-{{$identity->id}}" method="POST" action="{{ route('dashboard.identities.destroy',$identity->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_category')
                                                    <a href="{{route('dashboard.identities.edit' ,$identity->id )}}" class="btn btn-info" style="border: none">{{ __('car-identity.edit') }}</a>
                                                    @endcan
                                                    @can('delete_category')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$identity->id}})">{{ __('car-identity.delete') }}</button>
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
                            {{ $identities->onEachSide(5)->links() }}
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
                title: '{{ __('car-identity.confirm_delete.title') }}',
                text: '{{ __('car-identity.confirm_delete.text') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('car-identity.confirm_delete.confirm') }}',
                cancelButtonText: '{{ __('car-identity.confirm_delete.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection()
