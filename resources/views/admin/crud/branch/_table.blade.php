@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('branch.branches_table') }}" :search="$search" :route="$route" :permission="$permission" add="{{ __('branch.add_branch') }}" :import="''" />
            <x-alert />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('branch.number') }}</th>
                                    <th>{{ __('branch.name') }}</th>
                                    <th>{{ __('branch.control') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($branches->isEmpty())
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            <p style="font-size: 20px">{{ __('branch.no_branches') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($branches->currentPage() - 1) * $branches->perPage() + 1;
                                    @endphp
                                    @foreach($branches as $branch)
                                        <tr>
                                            <td>{{ $counter }}</td>
                                            <td>{{ $branch->name }}</td>
                                            <td>
                                                <form id="delete-form-{{ $branch->id }}" method="POST" action="{{ route('dashboard.branches.destroy', $branch->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_branch')
                                                    <a href="{{ route('dashboard.branches.edit', $branch->id) }}" class="btn btn-info" style="border: none">{{ __('branch.edit') }}</a>
                                                    @endcan
                                                    @can('delete_branch')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{ $branch->id }})">{{ __('branch.delete') }}</button>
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
                            {{ $branches->onEachSide(5)->links() }}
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
                title: '{{ __('branch.confirm_delete_title') }}',
                text: '{{ __('branch.confirm_delete_text') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('branch.confirm_delete_button') }}',
                cancelButtonText: '{{ __('branch.cancel_button') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
