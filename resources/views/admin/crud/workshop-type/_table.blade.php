@extends('admin.layouts.app')
@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('workshop-type.workshop_type_table_title') }}" :search="$search" :route="$route" :permission="$permission" add="{{ __('workshop-type.add_workshop_type') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('workshop-type.number') }}</th>
                                    <th>{{ __('workshop-type.name') }}</th>
                                    <th>{{ __('workshop-type.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($workshopTypes->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center"><p style="font-size: 20px">{{ __('workshop-type.no_data') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($workshopTypes->currentPage() - 1) * $workshopTypes->perPage() + 1;
                                    @endphp
                                    @foreach($workshopTypes as $workshopType)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$workshopType->name}}</td>
                                            <td>
                                                <form id="delete-form-{{$workshopType->id}}" method="POST" action="{{ route('dashboard.workshopTypes.destroy',$workshopType->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_workshop_type')
                                                    <a href="{{route('dashboard.workshopTypes.edit' ,$workshopType->id )}}" class="btn btn-info" style="border: none">{{ __('workshop-type.edit') }}</a>
                                                    @endcan
                                                    @can('delete_workshop_type')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$workshopType->id}})">{{ __('workshop-type.delete') }}</button>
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
                            {{ $workshopTypes->onEachSide(5)->links()  }}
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
                title: '{{ __('workshop-type.confirm_delete_title') }}',
                text: "{{ __('workshop-type.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('workshop-type.confirm_delete_yes') }}',
                cancelButtonText: '{{ __('workshop-type.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
