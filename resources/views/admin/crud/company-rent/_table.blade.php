@extends('admin.layouts.app')
@section('content')
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <x-nav title="جدول تأجير الشركات" :search="$search" :route="$route" add="إضافة تأجير شركة" :import="''"/>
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
                                    @if($companyRents->isEmpty())
                                        <tr>
                                            <td colspan="8" class="text-center"><p style="font-size: 20px">لا يوجد أنواع سيارات لعرضهم الان</p></td>
                                        </tr>
                                    @else
                                        @php
                                            $counter = ($companyRents->currentPage() - 1) * $companyRents->perPage() + 1;
                                        @endphp
                                    @foreach($companyRents as $companyRent)
                                    <tr>
                                        <td>{{$counter}}</td>
                                        <td>{{$companyRent->user->name}}</td>
                                        <td>{{$companyRent->driver->name}}</td>
                                        <td>{{$companyRent->start_rent_date}}</td>
                                        <td>{{$companyRent->expired_rent_date}}</td>
                                        <td>{{$companyRent->rent_day_number}}</td>
                                        <td>{{$companyRent->created_at->format('d / m / Y') }}</td>
                                        <td>
                                            <form id="delete-form-{{$companyRent->id}}" method="POST" action="{{ route('dashboard.companyRents.destroy',$companyRent->id) }}">
                                                @csrf
                                                @method('DELETE')


                                                @can('edit_rent_company')
                                                <a href="{{route('dashboard.companyRents.edit' ,$companyRent->id )}}" class="btn btn-info" style="border: none">تحرير </a>
                                                @endcan
                                                @can('show_rent_company')
                                                <a href="{{route('dashboard.companyRents.show' ,$companyRent->id )}}" class="btn btn-warning" style="border: none">عرض </a>
                                                @endcan
                                                @can('delete_rent_company')
                                                <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$companyRent->id}})" >حذف</button>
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
                                {{ $companyRents->onEachSide(5)->links()  }}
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
