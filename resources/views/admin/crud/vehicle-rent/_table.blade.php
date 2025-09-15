@extends('admin.layouts.app')
@section('content')
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <x-nav title="جدول تأجير المركبات" :search="$search" :route="$route" add="إضافة تأجير مركبة" :import="''"/>
                <x-alert />
                <!-- end page-title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card m-b-30">
                            <div class="card-body">
                                <table  class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                    <thead>
                                    <tr>
                                        <th>الرقم</th>
                                        <th>اسم العميل</th>
                                        <th>اسم السائق</th>
                                        <th>تاريخ بدء التاجير</th>
                                        <th>تاريخ نهاية التاجير</th>
                                        <th>عدد ايام التاجير</th>
                                        <th>تاريخ الاضافة</th>
                                        <th>التحكم</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if($rents->isEmpty())
                                        <tr>
                                            <td colspan="8" class="text-center"><p style="font-size: 20px">لا يوجد أنواع سيارات لعرضهم الان</p></td>
                                        </tr>
                                    @else
                                        @php
                                            $counter = ($rents->currentPage() - 1) * $rents->perPage() + 1;
                                        @endphp
                                    @foreach($rents as $rent)
                                    <tr>
                                        <td>{{$counter}}</td>
                                        <td>{{$rent->user->name}}</td>
                                        <td>{{$rent->driver->name}}</td>
                                        <td>{{$rent->start_rent_date}}</td>
                                        <td>{{$rent->expired_rent_date}}</td>
                                        <td>{{$rent->rent_day_number}}</td>
                                        <td>{{$rent->created_at->format('d / m / Y') }}</td>
                                        <td>
                                            <form id="delete-form-{{$rent->id}}" method="POST" action="{{ route('dashboard.rents.destroy',$rent->id) }}">
                                                @csrf
                                                @method('DELETE')


                                                @can('edit_rent_vehicle')
                                                <a href="{{route('dashboard.rents.edit' ,$rent->id )}}" class="btn btn-info" style="border: none">تحرير </a>
                                                @endcan
                                                @can('show_rent_vehicle')
                                                <a href="{{route('dashboard.rents.show' ,$rent->id )}}" class="btn btn-warning" style="border: none">عرض </a>
                                                @endcan
                                                @can('delete_rent_vehicle')
                                                <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$rent->id}})" >حذف</button>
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
                                {{ $rents->onEachSide(5)->links()  }}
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
                    title: 'هل أنت متأكد؟',
                    text: "لن تتمكن من التراجع عن هذا!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'نعم، احذفه!',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + id).submit();
                    }
                });
            }
        </script>
@endsection()
