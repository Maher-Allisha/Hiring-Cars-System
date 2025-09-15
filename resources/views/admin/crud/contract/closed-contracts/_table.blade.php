@extends('admin.layouts.app')
@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="قائمة العقود المتنازعة – المعلقة" :search="''" :route="''" :import="''" />
            <x-alert />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>الرقم</th>
                                    <th>اسم العميل</th>
                                    <th>اسم الموظف</th>
                                    <th>حالة العقد</th>
                                    <th>التحكم</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($closedContracts->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            <p style="font-size: 20px">لا يوجد بيانات لعرضهم الان</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($closedContracts->currentPage() - 1) * $closedContracts->perPage() + 1;
                                    @endphp
                                    @foreach($closedContracts as $closedContract)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{$closedContract->agent_name}}</td>
                                            <td>{{$closedContract->employee_name}}</td>
                                            <td>{{$closedContract->status}}</td>
                                            <td>
                                                @can('edit_closure_contracts')
                                                <a href="{{route('dashboard.edit_closure_contracts' ,$closedContract->id )}}" class="btn btn-info" style="border: none">تحرير</a>
                                                @endcan
                                                @can('show_closure_contracts')
                                                <a href="{{route('dashboard.show_closure_contracts' ,$closedContract->id )}}" class="btn btn-warning" style="border: none">عرض</a>
                                                @endcan
                                            </td>
                                        </tr>
                                        @php
                                            $counter++;
                                        @endphp
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                            {{ $closedContracts->onEachSide(5)->links() }}
                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div>
        <!-- container-fluid -->
    </div>
    <!-- content -->
@endsection
