@extends('admin.layouts.app')

@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('car.table_title') }}" :search="$search" :route="$route" :permission="$permission" add="{{ __('car.add_car') }}" :import="$import" />

            <x-alert />

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                <tr>
                                    <th>{{ __('car.car_number') }}</th>
                                    <th>{{ __('car.plate_number') }}</th>
                                    <th>{{ __('car.chassis_number') }}</th>
                                    <th>{{ __('car.serial_number') }}</th>
                                    <th>{{ __('car.status') }}</th>
                                    <th>{{ __('car.purchase_date') }}</th>
                                    <th>{{ __('car.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($cars->isEmpty())
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <p style="font-size: 20px">{{ __('car.no_data') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($cars->currentPage() - 1) * $cars->perPage() + 1;
                                    @endphp
                                    @foreach($cars as $car)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$car->plate_number}}</td>
                                            <td>{{$car->vehicle_chassis_number}}</td>
                                            <td>{{$car->car_serial_number}}</td>
                                            <td>{{$car->getMaterialAttribute($car->status)}}</td>
                                            <td>{{$car->the_date_of_purchase}}</td>
                                            <td>
                                                <form id="delete-form-{{$car->id}}" method="POST" action="{{ route('dashboard.cars.destroy',$car->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_vehicle')
                                                    <a href="{{route('dashboard.cars.edit' ,$car->id )}}" class="btn btn-info" style="border: none">{{ __('car.edit') }}</a>
                                                    @endcan
                                                    @can('show_vehicle')
                                                    <a href="{{route('dashboard.cars.show' ,$car->id )}}" class="btn btn-warning" style="border: none">{{ __('car.show') }}</a>
                                                    @endcan
                                                    @can('delete_vehicle')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$car->id}})" >{{ __('car.delete') }}</button>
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
                            {{ $cars->onEachSide(5)->links() }}
                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div> <!-- container-fluid -->
    </div> <!-- content -->

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: '{{ __("car.confirm_delete_title") }}',
                text: '{{ __("car.confirm_delete_text") }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __("car.confirm_delete_yes") }}',
                cancelButtonText: '{{ __("car.cancel") }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
