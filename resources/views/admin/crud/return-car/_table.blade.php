@extends('admin.layouts.app')
@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('return-car.table_title') }}" :route="''" :import="''" />
            <x-alert />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('return-car.number') }}</th>
                                    <th>{{ __('return-car.plate_number') }}</th>
                                    <th>{{ __('return-car.car_type') }}</th>
                                    <th>{{ __('return-car.car_color') }}</th>
                                    <th>{{ __('return-car.contract_status') }}</th>
                                    <th>{{ __('return-car.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($returnCars->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <p style="font-size: 20px">{{ __('return-car.no_data') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($returnCars->currentPage() - 1) * $returnCars->perPage() + 1;
                                    @endphp
                                    @foreach($returnCars as $returnCar)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{ $returnCar->plate_number }}</td>
                                            <td>{{ $returnCar->carType->name }}</td> <!-- Assuming 'name' is a column in the car_types table -->
                                            <td>{{ $returnCar->color }}</td>
                                            <td>{{ $returnCar->rents->first()->contract->status }}</td> <!-- Display contract status -->
                                            <td>
                                                <form id="delete-form-{{$returnCar->id}}" method="POST" action="{{ route('dashboard.returns.destroy',$returnCar->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('show_returned_vehicles')
                                                    <a href="{{route('dashboard.returns.show', $returnCar->id )}}" class="btn btn-warning" style="border: none">{{ __('return-car.show') }}</a>
                                                    @endcan
                                                    @can('delete_returned_vehicles')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$returnCar->id}})">{{ __('return-car.delete') }}</button>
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
                            {{ $returnCars->onEachSide(5)->links() }}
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
                title: '{{ __('return-car.confirm_delete_title') }}',
                text: "{{ __('return-car.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('return-car.confirm_delete_confirm_button') }}',
                cancelButtonText: '{{ __('return-car.confirm_delete_cancel_button') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
