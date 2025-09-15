@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('admin.admins_table') }}" :search="$search" :permission="$permission" :route="$route" add="{{ __('admin.add_admin') }}" :import="''"/>
            <x-alert />

            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                <tr>
                                    <th>{{ __('admin.id') }}</th>
                                    <th>{{ __('admin.username') }}</th>
                                    <th>{{ __('admin.email') }}</th>
                                    <th>{{ __('admin.created_at') }}</th>
                                    <th>{{ __('admin.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($admins->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center"><p style="font-size: 20px">{{ __('admin.no_admins') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($admins->currentPage() - 1) * $admins->perPage() + 1;
                                    @endphp
                                    @foreach($admins as $admin)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$admin->username}}</td>
                                            <td>{{$admin->email}}</td>
                                            <td>{{$admin->created_at->format('d / m / Y') }}</td>
                                            <td>
                                                <form id="delete-form-{{$admin->id}}" method="POST" action="{{ route('dashboard.admins.destroy',$admin->id) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    @can('edit_admin')
                                                    <a href="{{route('dashboard.admins.edit' ,$admin->id )}}" class="btn btn-info" style="border: none">{{ __('admin.edit') }}</a>
                                                    @endcan
                                                    @can('show_admin')
                                                    <a href="{{route('dashboard.admins.show' ,$admin->id )}}" class="btn btn-warning" style="border: none">{{ __('admin.show') }}</a>
                                                    @endcan
                                                    @can('delete_admin')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$admin->id}})">{{ __('admin.delete') }}</button>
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
                            {{ $admins->onEachSide(5)->links()  }}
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
                title: '{{ __('admin.confirm_delete_title') }}',
                text: "{{ __('admin.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('admin.confirm_delete_yes') }}',
                cancelButtonText: '{{ __('admin.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
