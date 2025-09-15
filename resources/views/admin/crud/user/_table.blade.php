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
{{--            <x-nav title="{{ __('user.user_table') }}" :search="$search" :route="$route" :permission="$permission" add="{{__('user.add_user')}}" :import="$import"/>--}}
            <div class="page-title-box">
                <div class="row align-items-center justify-content-between">
                    <ol class="breadcrumb">
                        <div class="">
                            <h4 class="page-title">{{ __('user.user_table') }} </h4>
                        </div>
                    </ol>
                    <div class="">
                        <ol class="breadcrumb float-right">
                                @can('add_customer')
                                    <li class="breadcrumb-item active">
                                        <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary text-white">{{ __('user.add_user') }}</a>
                                    </li>
                                @endcan
                        </ol>
                    </div>
                </div> <!-- end row -->


                <div class="d-flex">
                    <div>
                            <ol class="breadcrumb float-right">

                                <li style="margin-left: 20px;" class="breadcrumb-item active row-cols-1">
                                    <a href="{{ route('dashboard.export.users') }}" class="btn btn-primary text-white">
                                        {{ __('driver.export_excel') }}
                                    </a>
                                </li>

                                <form action="{{ route('dashboard.import.users') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    {{--                    <button style="margin-left: 10px" type="submit" class="btn btn-primary">استيراد ملف الاكسل</button>--}}
                                    <button style="margin-left: 10px" type="submit" class="btn btn-primary">{{ __('driver.import_excel_file') }}</button>

                                    <input type="file" name="file">
                                    @error('file')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </form>

                                <li class="breadcrumb-item active row-cols-1">
                                    <div id="flipUser">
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
                                <form action="{{ route('dashboard.user.search') }}" method="GET" role="search" class="app-search">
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
                                    <th>{{ __('user.user_id') }}</th>
                                    <th>{{ __('user.name') }}</th>
                                    <th>{{ __('user.email') }}</th>
                                    <th>{{ __('user.phone') }}</th>
                                    <th>{{ __('user.created_at') }}</th>
                                    <th>{{ __('user.control') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($users->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center"><p style="font-size: 20px">{{ __('user.no_users') }}</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($users->currentPage() - 1) * $users->perPage() + 1;
                                    @endphp
                                    @foreach($users as $user)
                                        <tr >
                                            <td>{{$counter}}</td>
                                            <td>{{$user->name}}</td>
                                            <td>{{$user->email}}</td>
                                            <td>{{$user->phone_number}}</td>
                                            <td>{{ $user->created_at->format('d / m / Y') }}</td>
                                            <td>
                                                <form id="delete-form-{{$user->id}}" method="POST" action="{{ route('dashboard.users.destroy',$user->id) }}">
                                                    @csrf
                                                    @method('DELETE')


                                                    @can('edit_customer')
                                                    <a href="{{route('dashboard.users.edit' ,$user->id )}}" class="btn btn-info" style="border: none">{{ __('user.edit') }}</a>
                                                    @endcan
                                                    @can('show_customer')
                                                    <a href="{{route('dashboard.users.show' ,$user->id )}}" class="btn btn-warning" style="border: none">{{ __('user.show') }}</a>
                                                    @endcan
                                                    @can('delete_customer')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$user->id}})">{{ __('user.delete') }}</button>
                                                    @endcan
                                                    @can('print_customer')
                                                    <a href="#" onclick="printUserData({{$user->id}})" class="btn btn-primary" style="border: none">{{ __('user.print') }}</a>
                                                    @endcan

                                                </form>
                                            </td>
                                        </tr>
                                        <!-- Hidden row for printing -->
                                        <tr id="user-{{ $user->id }}" style="display: none;">
                                            <td colspan="6">
                                                <ul>
                                                    @include('admin.crud.user._print-details', ['user' => $user])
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
                            {{ $users->onEachSide(5)->links()  }}
                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div>

        <!-- container-fluid -->
    </div>
    <!-- content -->
    <script>
        function printUserData(userId) {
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
                title: '{{ __('user.confirm_delete_title') }}',
                text: "{{ __('user.confirm_delete_text') }}",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('user.confirm_delete_confirm') }}',
                cancelButtonText: '{{ __('user.confirm_delete_cancel') }}'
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
