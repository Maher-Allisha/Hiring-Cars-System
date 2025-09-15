@extends('admin.layouts.app')
@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('class-identity.identity_class_table') }}" :search="$search" :permission="$permission" :route="$route" add="{{ __('class-identity.add_identity_class') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('class-identity.number') }}</th>
                                    <th>{{ __('class-identity.name') }}</th>
                                    <th>{{ __('class-identity.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($identity_classes->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center">
                                            <p style="font-size: 20px">{{ __('class-identity.no_identity_classes') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($identity_classes->currentPage() - 1) * $identity_classes->perPage() + 1;
                                    @endphp
                                    @foreach($identity_classes as $identity_class)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$identity_class->name}}</td>
                                            <td>
                                                <form id="delete-form-{{$identity_class->id}}" method="POST" action="{{ route('dashboard.identity_classes.destroy',$identity_class->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_identity_class')
                                                    <a href="{{route('dashboard.identity_classes.edit' ,$identity_class->id )}}" class="btn btn-info" style="border: none">{{ __('class-identity.edit') }}</a>
                                                    @endcan
                                                    @can('delete_identity_class')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$identity_class->id}})">{{ __('class-identity.delete') }}</button>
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
                            {{ $identity_classes->onEachSide(5)->links() }}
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
                title: '{{ __('class-identity.confirm_delete_title') }}',
                text: "{{ __('class-identity.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('class-identity.confirm_delete_button') }}',
                cancelButtonText: '{{ __('class-identity.cancel_delete_button') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
