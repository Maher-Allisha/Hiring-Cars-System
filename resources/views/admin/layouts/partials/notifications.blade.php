
@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="جدول اشعارات التامين" :route="''" add="" :import="''"/>
            <x-alert />

            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                <tr>
                                    <th>رقم الاشعار</th>
                                    <th>الرسالة</th>
                                    <th>التاريخ</th>
                                    <th>حالة الرسالة</th>
                                    <th>التحكم</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($notifications->isEmpty())
                                    <tr>
                                        <td colspan="4" class="text-center"><p style="font-size: 20px">لا يوجد اشعارات لعرضهم الان</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($notifications->currentPage() - 1) * $notifications->perPage() + 1;
                                    @endphp
                                    @foreach($notifications as $notification)
                                        <tr>
                                            <td>{{$counter}}</td>
                                            <td>{{ $notification->message }}</td>
                                            <td>{{ $notification->created_at }}</td>
                                            <td>{{ $notification->is_read ? 'Yes' : 'No' }}</td>
                                            <td>{{$notification->created_at->format('d / m / Y') }}</td>
                                            <td>
                                                <form method="POST" action="{{ route('dashboard.notifications.del',$notification->id) }}">
                                                    @csrf

                                                    <button type="submit" class="btn btn-danger" style="border: none">حذف</button>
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
                            {{ $notifications->onEachSide(5)->links()  }}
                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div>

        <!-- container-fluid -->
    </div>

@endsection
