@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('workshop-branch.workshop_branch_table_title') }}" :search="$search" :permission="$permission" :route="$route" add="{{ __('workshop-branch.add_workshop_branch') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('workshop-branch.number') }}</th>
                                    <th>{{ __('workshop-branch.name') }}</th>
                                    <th>{{ __('workshop-branch.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($workshopBranches->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center">
                                            <p style="font-size: 20px">{{ __('workshop-branch.no_data') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($workshopBranches->currentPage() - 1) * $workshopBranches->perPage() + 1;
                                    @endphp
                                    @foreach($workshopBranches as $workshopBranch)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$workshopBranch->name}}</td>
                                            <td>
                                                <form id="delete-form-{{$workshopBranch->id}}" method="POST" action="{{ route('dashboard.workshopBranches.destroy', $workshopBranch->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_workshop_branch')
                                                    <a href="{{route('dashboard.workshopBranches.edit', $workshopBranch->id )}}" class="btn btn-info" style="border: none">{{ __('workshop-branch.edit') }}</a>
                                                    @endcan
                                                    @can('delete_workshop_branch')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$workshopBranch->id}})">{{ __('workshop-branch.delete') }}</button>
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
                            {{ $workshopBranches->onEachSide(5)->links() }}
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
            Swal.fire({
                title: '{{ __('workshop-branch.confirm_delete_title') }}',
                text: "{{ __('workshop-branch.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('workshop-branch.confirm_delete_yes') }}',
                cancelButtonText: '{{ __('workshop-branch.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
