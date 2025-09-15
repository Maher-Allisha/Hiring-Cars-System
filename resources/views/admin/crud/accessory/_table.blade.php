@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('accessory.accessories') }}" :search="$search" :route="$route" add="{{ __('accessory.add_accessory') }}" :import="''" />
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('accessory.number') }}</th>
                                    <th>{{ __('accessory.name_ar') }}</th>
                                    <th>{{ __('accessory.name_en') }}</th>
                                    <th>{{ __('accessory.description') }}</th>
                                    <th>{{ __('accessory.price') }}</th>
                                    <th>{{ __('accessory.added_date') }}</th>
                                    <th>{{ __('accessory.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($accessories->isEmpty())
                                    <tr>
                                        <td colspan="7" class="text-center"><p style="font-size: 20px">{{ __('accessory.no_accessories') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($accessories->currentPage() - 1) * $accessories->perPage() + 1;
                                    @endphp
                                    @foreach($accessories as $accessory)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$accessory->name}}</td>
                                            <td>{{$accessory->english_name}}</td>
                                            <td>{{$accessory->description}}</td>
                                            <td>{{$accessory->price}}</td>
                                            <td>{{$accessory->created_at->format('d / m / Y')}}</td>
                                            <td>
                                                <form id="delete-form-{{$accessory->id}}" method="POST" action="{{ route('dashboard.accessories.destroy', $accessory->id) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    @can('edit_accessory')
                                                    <a href="{{ route('dashboard.accessories.edit', $accessory->id) }}" class="btn btn-info" style="border: none">{{ __('accessory.edit') }}</a>
                                                    @endcan
                                                    @can('delete_accessory')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$accessory->id}})">{{ __('accessory.delete') }}</button>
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
                            {{ $accessories->onEachSide(5)->links() }}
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
                title: '{{ __('accessory.confirm_delete_title') }}',
                text: '{{ __('accessory.confirm_delete_text') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('accessory.yes_delete') }}',
                cancelButtonText: '{{ __('accessory.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
