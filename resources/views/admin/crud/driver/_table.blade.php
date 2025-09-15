@extends('admin.layouts.app')

@section('content')

    <style>
        .page-title-nav {
            font-size: 14px;
            margin: 0;
            line-height: 30px;
            border-bottom: 2px solid blue; /* Add a blue line under the text */
            display: inline-block; /* Ensure the border is under the text only */
        }

        #panelUser, #flipUser {
            padding: 0px;
            text-align: center;
        }

        #panelUser {
            padding: 50px;
            display: none;
        }
    </style>
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
{{--            <x-nav title="{{ __('driver.driver_table') }}" :search="$search" :permission="$permission" :route="$route" add="{{ __('driver.add_driver') }}" :import="$import"/>--}}

            <div class="page-title-box">
                <div class="row align-items-center justify-content-between">
                    <ol class="breadcrumb">
                        <div class="">
                            <h4 class="page-title">{{ __('driver.driver_table') }} </h4>
                        </div>
                    </ol>
                    <div class="">
                        <ol class="breadcrumb float-right">
                            @can('add_driver')
                                <li class="breadcrumb-item active">
                                    <a href="{{ route('dashboard.drivers.create') }}" class="btn btn-primary text-white">{{ __('driver.add_driver') }}</a>
                                </li>
                            @endcan
                        </ol>
                    </div>
                </div> <!-- end row -->


                <div class="d-flex">
                    <div>
                        <ol class="breadcrumb float-right">

                            <li style="margin-left: 20px;" class="breadcrumb-item active row-cols-1">
                                <a href="{{ route('dashboard.export.drivers') }}" class="btn btn-primary text-white">
                                    {{ __('driver.export_excel') }}
                                </a>
                            </li>

                            <form action="{{ route('dashboard.import.drivers') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                {{--                    <button style="margin-left: 10px" type="submit" class="btn btn-primary">استيراد ملف الاكسل</button>--}}
                                <button style="margin-left: 10px" type="submit" class="btn btn-primary">{{ __('driver.import_excel_file') }}</button>

                                <input type="file" name="file">
                                @error('file')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </form>

                            <li >
                                <div  id="flipUser">
                                    <h1 style="color: black; cursor: pointer" class="page-title-nav">{{ __('driver.column_names_order') }}</h1>
                                </div>
                            </li>

                            <div id="panelUser">
                                @include('admin.layouts.partials._user_import_excel')
                            </div>

                        </ol>
                    </div>
                </div>

                <div class="d-flex">
                    <li class="d-none d-md-inline-block">
                        <form action="{{ route('dashboard.driver.search') }}" method="GET" role="search" class="app-search">
                            <div class="form-group mb-0">
                                <input name="search" type="search" class="form-control" placeholder="{{__('home.search')}}">
                                <button type="submit"><i class="fa fa-search"></i></button>
                            </div>
                        </form>
                    </li>
                </div>
            </div>

            <x-alert />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                <tr>
                                    <th>{{ __('driver.driver_number') }}</th>
                                    <th>{{ __('driver.name') }}</th>
                                    <th>{{ __('driver.email') }}</th>
                                    <th>{{ __('driver.phone_number') }}</th>
                                    <th>{{ __('driver.added_date') }}</th>
                                    <th>{{ __('driver.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($drivers->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center"><p style="font-size: 20px">{{ __('driver.no_drivers') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($drivers->currentPage() - 1) * $drivers->perPage() + 1;
                                    @endphp
                                    @foreach($drivers as $driver)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$driver->name}}</td>
                                            <td>{{$driver->email}}</td>
                                            <td>{{$driver->phone_number}}</td>
                                            <td>{{ $driver->created_at->format('d / m / Y') }}</td>
                                            <td>
                                                <form id="delete-form-{{$driver->id}}" method="POST" action="{{ route('dashboard.drivers.destroy',$driver->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_driver')
                                                    <a href="{{route('dashboard.drivers.edit' ,$driver->id )}}" class="btn btn-info" style="border: none">{{ __('driver.edit') }}</a>
                                                    @endcan
                                                    @can('show_driver')
                                                    <a href="{{route('dashboard.drivers.show' ,$driver->id )}}" class="btn btn-warning" style="border: none">{{ __('driver.show') }}</a>
                                                    @endcan
                                                    @can('delete_driver')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$driver->id}})" >{{ __('driver.delete') }}</button>
                                                    @endcan
                                                    @can('print_driver')
                                                    <a href="#" onclick="printDriverData({{$driver->id}})" class="btn btn-primary" style="border: none">{{ __('driver.print') }}</a>
                                                    @endcan
                                                </form>
                                            </td>
                                        </tr>
                                        <tr id="user-{{ $driver->id }}" style="display: none;">
                                            <td colspan="5">
                                                <ul>
                                                    @include('admin.crud.driver._print-driver-details', ['driver' => $driver])
                                                </ul>
                                            </td>
                                        </tr>
                                        @php
                                            $counter++;
                                        @endphp
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                            {{ $drivers->onEachSide(5)->links()  }}
                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div>

        <!-- container-fluid -->
    </div>
    <!-- content -->

    <script>
        function printDriverData(userId) {
            var printContents = document.getElementById('user-' + userId).innerHTML;
            var printWindow = window.open('', '_blank');
            printWindow.document.body.innerHTML = printContents;
            printWindow.print();
        }
    </script>

    <script>
        function confirmDelete(id) {
            console.log('Confirm delete called for id:', id);
            Swal.fire({
                title: '{{ __('driver.confirm_delete_title') }}',
                text: "{{ __('driver.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('driver.confirm_delete_confirm') }}',
                cancelButtonText: '{{ __('driver.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>

    <script>
        $(document).ready(function(){
            $("#flipUser").click(function(){
                $("#panelUser").slideToggle("slow");
            });
        });
    </script>

@endsection
