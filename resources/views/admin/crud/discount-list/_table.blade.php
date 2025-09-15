@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('discount.discount_table') }}" :search="$search" :permission="$permission" :route="$route" add="{{ __('discount.add_discount') }}" :import="''"/>
            <x-alert />
            <!-- end page-title -->

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('discount.id') }}</th>
                                    <th>{{ __('discount.name_ar') }}</th>
                                    <th>{{ __('discount.name_en') }}</th>
                                    <th>{{ __('discount.discount') }}</th>
                                    <th>{{ __('discount.percentage') }}</th>
                                    <th>{{ __('discount.control') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($discount_lists->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <p style="font-size: 20px">{{ __('discount.no_discounts') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($discount_lists->currentPage() - 1) * $discount_lists->perPage() + 1;
                                    @endphp
                                    @foreach($discount_lists as $discount_list)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$discount_list->name}}</td>
                                            <td>{{$discount_list->english_name}}</td>
                                            <td>{{$discount_list->discount}}</td>
                                            <td>{{$discount_list->percentage}}</td>
                                            <td>
                                                <form id="delete-form-{{$discount_list->id}}" method="POST" action="{{ route('dashboard.discount_lists.destroy', $discount_list->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_discount_list')
                                                    <a href="{{route('dashboard.discount_lists.edit', $discount_list->id )}}" class="btn btn-info" style="border: none">{{ __('discount.edit') }}</a>
                                                    @endcan
                                                    @can('delete_discount_list')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$discount_list->id}})">{{ __('discount.delete') }}</button>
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
                            {{ $discount_lists->onEachSide(5)->links() }}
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
                title: '{{ __('discount.confirm_delete_title') }}',
                text: "{{ __('discount.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('discount.confirm') }}',
                cancelButtonText: '{{ __('discount.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
