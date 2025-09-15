@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('technical.technical_status_table') }}" :search="$search" :route="$route" :permission="$permission" add="{{ __('technical.add_model') }}" :import="''" />
            <x-alert />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('technical.number') }}</th>
                                    <th>{{ __('technical.name') }}</th>
                                    <th>{{ __('technical.control') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($technicals->isEmpty())
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            <p style="font-size: 20px">{{ __('technical.no_technical_status') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($technicals->currentPage() - 1) * $technicals->perPage() + 1;
                                    @endphp
                                    @foreach($technicals as $technical)
                                        <tr>
                                            <td>{{ $counter }}</td>
                                            <td>{{ $technical->name }}</td>
                                            <td>
                                                <form id="delete-form-{{ $technical->id }}" method="POST" action="{{ route('dashboard.technicals.destroy', $technical->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                   @can('edit_technical_status')
                                                    <a href="{{ route('dashboard.technicals.edit', $technical->id) }}" class="btn btn-info" style="border: none">{{ __('technical.edit') }}</a>
                                                   @endcan
                                                   @can('delete_technical_status')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{ $technical->id }})">{{ __('technical.delete') }}</button>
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
                            {{ $technicals->onEachSide(5)->links() }}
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
                title: '{{ __('technical.confirm_delete_title') }}',
                text: '{{ __('technical.confirm_delete_text') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('technical.confirm_delete_button') }}',
                cancelButtonText: '{{ __('technical.cancel_button') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
