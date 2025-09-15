@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('investor-management.investor_table') }}" :search="$search" :permission="$permission" :route="$route" add="{{ __('investor-management.add_investor') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('investor-management.number') }}</th>
                                    <th>{{ __('investor-management.name') }}</th>
                                    <th>{{ __('investor-management.control') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($investorManagements->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center">
                                            <p style="font-size: 20px">{{ __('investor-management.no_data') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($investorManagements->currentPage() - 1) * $investorManagements->perPage() + 1;
                                    @endphp
                                    @foreach($investorManagements as $investorManagement)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$investorManagement->name}}</td>
                                            <td>
                                                <form id="delete-form-{{$investorManagement->id}}" method="POST" action="{{ route('dashboard.investorManagements.destroy',$investorManagement->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_investor')
                                                    <a href="{{route('dashboard.investorManagements.edit' ,$investorManagement->id )}}" class="btn btn-info" style="border: none">{{ __('investor-management.edit') }}</a>
                                                    @endcan

                                                    @can('show_investor')
                                                        <a href="{{route('dashboard.investorManagements.show' ,$investorManagement->id )}}" class="btn btn-warning" style="border: none">{{ __('investor-management.show') }}</a>
                                                    @endcan

                                                    @can('delete_investor')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$investorManagement->id}})">{{ __('investor-management.delete') }}</button>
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
                            {{ $investorManagements->onEachSide(5)->links()  }}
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
                title: '{{ __('investor-management.confirm_title') }}',
                text: "{{ __('investor-management.confirm_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('investor-management.confirm_delete') }}',
                cancelButtonText: '{{ __('investor-management.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
