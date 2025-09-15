@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('car.title') }}" :search="$search" :route="$route" add="{{ __('car.add') }}" :import="$import" />

            <x-alert />

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                <tr>
                                    <th>{{ __('car.car_number') }}</th>
                                    <th>{{ __('car.chassis_number') }}</th>
                                    <th>{{ __('car.remaining_amount') }}</th>
                                    <th>{{ __('car.payment_duration') }}</th>
                                    <th>{{ __('car.agreed_payment_date') }}</th>
                                    <th>{{ __('car.car_status') }}</th>
                                    <th>{{ __('car.control') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($suspendedCars->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center"><p style="font-size: 20px">{{ __('car.no_data') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($suspendedCars->currentPage() - 1) * $suspendedCars->perPage() + 1;
                                    @endphp
                                    @foreach($suspendedCars as $suspendedCar)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$suspendedCar->plate_number}}</td>
                                            <td>--</td>
                                            <td>--</td>
                                            <td>--</td>
                                            <td>{{$suspendedCar->getMaterialAttribute($suspendedCar->status)}}</td>
                                            <td>
                                                <form id="delete-form-{{$suspendedCar->id}}" method="POST" action="{{ route('dashboard.cars.destroy',$suspendedCar->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_vehicle')
                                                    <a href="{{route('dashboard.cars.edit' ,$suspendedCar->id )}}" class="btn btn-info" style="border: none">{{ __('car.edit') }}</a>
                                                    @endcan
                                                    @can('show_vehicle')
                                                    <a href="{{route('dashboard.cars.show' ,$suspendedCar->id )}}" class="btn btn-warning" style="border: none">{{ __('car.view') }}</a>
                                                    @endcan
                                                    @can('delete_vehicle')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$suspendedCar->id}})" >{{ __('car.delete') }}</button>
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
                            {{ $suspendedCars->onEachSide(5)->links()  }}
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
                title: '{{ __('car.confirm_delete_title') }}',
                text: "{{ __('car.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('car.confirm_delete_confirm') }}',
                cancelButtonText: '{{ __('car.confirm_delete_cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
