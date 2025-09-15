@extends('admin.layouts.app')
@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('receive.table_receive') }}" :search="$search" :route="$route" :import="''" />
            <x-alert />
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('receive.number') }}</th>
                                    <th>{{ __('receive.note') }}</th>
                                    <th>{{ __('receive.car') }}</th>
                                    <th>{{ __('receive.driver') }}</th>
                                    <th>{{ __('receive.branch') }}</th>
                                    <th>{{ __('receive.car_status') }}</th>
                                    <th>{{ __('receive.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($receives->isEmpty())
                                    <tr>
                                        <td colspan="7" class="text-center"><p style="font-size: 20px">{{ __('receive.no_received_cars') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($receives->currentPage() - 1) * $receives->perPage() + 1;
                                    @endphp
                                    @foreach($receives as $receive)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$receive->note}}</td>
                                            <td>{{$receive->car->vehicle_chassis_number}}</td>
                                            <td>{{$receive->driver->name}}</td>
                                            <td>{{$receive->branch->name}}</td>
                                            <td>
                                                @if($receive->car_status)
                                                    <button class="btn btn-success" style="border: none">{{ __('receive.received') }}</button>
                                                @else
                                                    <button class="btn btn-danger" style="border: none">{{ __('receive.not_received') }}</button>
                                                @endif
                                            </td>
                                            <td>
                                                <form id="delete-form-{{$receive->id}}" method="POST" action="{{ route('dashboard.receives.destroy',$receive->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_receive')
                                                    <a href="{{route('dashboard.receives.edit' ,$receive->id )}}" class="btn btn-info" style="border: none">{{ __('receive.edit') }}</a>
                                                    @endcan
                                                    @can('show_receive')
                                                    <a href="{{route('dashboard.receives.show' ,$receive->id )}}" class="btn btn-warning" style="border: none">{{ __('receive.show') }}</a>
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
                            {{ $receives->onEachSide(5)->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        // JavaScript code omitted as per your original request
    </script>
@endsection
