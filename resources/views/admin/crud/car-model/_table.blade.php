@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('model.models_table') }}" :search="$search" :route="$route" :permission="$permission" add="{{ __('model.add_model') }}" :import="''" />
            <x-alert />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('model.number') }}</th>
                                    <th>{{ __('model.name') }}</th>
                                    <th>{{ __('model.control') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($models->isEmpty())
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            <p style="font-size: 20px">{{ __('model.no_models') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($models->currentPage() - 1) * $models->perPage() + 1;
                                    @endphp
                                    @foreach($models as $model)
                                        <tr>
                                            <td>{{ $counter }}</td>
                                            <td>{{ $model->name }}</td>
                                            <td>
                                                <form id="delete-form-{{ $model->id }}" method="POST" action="{{ route('dashboard.models.destroy', $model->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                   @can('edit_model')
                                                    <a href="{{ route('dashboard.models.edit', $model->id) }}" class="btn btn-info" style="border: none">{{ __('model.edit') }}</a>
                                                   @endcan
                                                   @can('delete_model')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{ $model->id }})">{{ __('model.delete') }}</button>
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
                            {{ $models->onEachSide(5)->links() }}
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
                title: '{{ __('model.confirm_delete_title') }}',
                text: '{{ __('model.confirm_delete_text') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('model.confirm_delete_button') }}',
                cancelButtonText: '{{ __('model.cancel_button') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
