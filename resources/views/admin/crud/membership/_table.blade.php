@extends('admin.layouts.app')
@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('membership.membership_table') }}" :search="$search" :route="$route" :permission="$permission"  add="{{ __('membership.add_member') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table  class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('membership.number') }}</th>
                                    <th>{{ __('membership.membership_name') }}</th>
                                    <th>{{ __('membership.income_from_rent') }}</th>
                                    <th>{{ __('membership.additional_km') }}</th>
                                    <th>{{ __('membership.extra_hours') }}</th>
                                    <th>{{ __('membership.discount_percentage') }}</th>
                                    <th>{{ __('membership.created_at') }}</th>
                                    <th>{{ __('membership.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($memberships->isEmpty())
                                    <tr>
                                        <td colspan="8" class="text-center"><p style="font-size: 20px">{{ __('membership.no_members') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($memberships->currentPage() - 1) * $memberships->perPage() + 1;
                                    @endphp
                                    @foreach($memberships as $membership)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$membership->membership_name}}</td>
                                            <td>{{$membership->income_from_rent}}</td>
                                            <td>{{$membership->additional_km}}</td>
                                            <td>{{$membership->extra_hours}}</td>
                                            <td>{{$membership->discountList->name}}</td>
                                            <td>{{$membership->created_at->format('d / m / Y')}}</td>
                                            <td>
                                                <form id="delete-form-{{$membership->id}}" method="POST" action="{{ route('dashboard.memberships.destroy',$membership->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_membership')
                                                    <a href="{{route('dashboard.memberships.edit' ,$membership->id )}}" class="btn btn-info" style="border: none">{{ __('membership.edit') }}</a>
                                                    @endcan
                                                    @can('delete_membership')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$membership->id}})">{{ __('membership.delete') }}</button>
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
                            {{ $memberships->onEachSide(5)->links()  }}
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
                title: '{{ __('membership.confirm_delete_title') }}',
                text: "{{ __('membership.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('membership.confirm_delete_yes') }}',
                cancelButtonText: '{{ __('membership.confirm_delete_no') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
