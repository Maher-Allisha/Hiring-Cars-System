@extends('admin.layouts.app')
@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="جدول العقود" :search="$search" :route="''" :permission="$permission" add="" :import="''" />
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
                                    <th>نوع العقد</th>
                                    <th>اسم العميل</th>
                                    <th>نوع المركبة</th>
                                    <th>اسم المركبة</th>
                                    <th>رقم اللوحة</th>
                                    <th>تاريخ الابرام</th>
                                    <th>تاريخ الاعادة</th>
                                    <th>المبلغ المتبقي</th>
                                    <th>عدد الملاحظات</th>
                                    <th>التحكم</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($contractRents->isEmpty())
                                    <tr>
                                        <td colspan="10" class="text-center"><p style="font-size: 20px">لا يوجد عقود لعرضهم الان</p></td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($contractRents->currentPage() - 1) * $contractRents->perPage() + 1;
                                    @endphp
                                    @foreach($contractRents as $contractRent)
                                        <tr>
                                                <td>{{$counter}}</td>
                                                <td>{{ is_null($contractRent->vehicle_rent_id) ? 'عقد شركة': 'عقد مركبة'}}</td>
                                                <td>{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->user->name : $contractRent->vehicleRent->user->name }}</td>
                                                <td>{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->carType->name : $contractRent->vehicleRent->car->carType->name }}</td>
                                                <td>{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->carModel->name : $contractRent->vehicleRent->car->carModel->name }}</td>
                                                <td>{{ is_null($contractRent->vehicle_rent_id) ? $contractRent->companyRent->car->plate_number : $contractRent->vehicleRent->car->plate_number }}</td>
                                                <td>{{$contractRent->start_rent_date}}</td>
                                                <td>{{$contractRent->expired_rent_date}}</td>
                                                <td>{{rand(1,200)}}</td>
                                            @if(is_null($contractRent->vehicle_rent_id))
                                                <td>{{$contractRent->companyRent->getTotalNotesAttribute() == 0 ? __('home.no_notes') : $contractRent->companyRent->getTotalNotesAttribute()}}</td>
                                            @else
                                                <td>{{$contractRent->vehicleRent->getTotalNotesAttribute() == 0 ? __('home.no_notes') : $contractRent->vehicleRent->getTotalNotesAttribute()}}</td>
                                            @endif

                                            <td>
                                                <form id="delete-form-{{$contractRent->id}}" method="POST" action="{{ route('dashboard.contracts.destroy',$contractRent->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('close')
                                                        <a href="javascript:void(0)" class="btn btn-primary status-btn"
                                                           data-action="closure of the contract" data-id="{{$contractRent->id}}"> إغلاق
                                                        </a>
                                                    @endcan

                                                    @can('extend')
                                                        <a href="{{route('dashboard.edit.extend.contract' ,$contractRent->id )}}" class="btn btn-primary" style="border: none">تمديد</a>
{{--                                                        <a href="javascript:void(0)" class="btn btn-primary status-btn"--}}
{{--                                                           data-action="extend" data-id="{{$contractRent->id}}">--}}
{{--                                                        </a>--}}
                                                    @endcan

                                                    @can('suspend')
                                                        <a href="javascript:void(0)" class="btn btn-primary status-btn"
                                                           data-action="suspension" data-id="{{$contractRent->id}}">تعليق
                                                        </a>
                                                    @endcan



                                                @can('edit_contract')
                                                        <a href="{{route('dashboard.contracts.edit' ,$contractRent->id )}}" class="btn btn-info" style="border: none">تحرير</a>
                                                    @endcan
                                                    @can('show_contract')
                                                        <a href="{{route('dashboard.contracts.show' ,$contractRent->id )}}" class="btn btn-warning" style="border: none">عرض</a>
                                                    @endcan

                                                    @can('show_customer_follow')
                                                        <a href="{{route('dashboard.showCustomerFollow' ,$contractRent->id )}}" class="btn btn-dark" style="border: none">متابعة العميل</a>
                                                    @endcan
                                                    @can('delete_contract')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{$contractRent->id}})">حذف</button>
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
                            {{ $contractRents->onEachSide(5)->links() }}
                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div>
        <!-- container-fluid -->
    </div>
    <!-- content -->

    <script>
        $(document).ready(function() {
            $('.status-btn').on('click', function(e) {
                e.preventDefault();

                var btn = $(this);
                var action = btn.data('action');     // close, extend, or suspend
                var contractId = btn.data('id');       // contract ID to update
                var newStatus = '';

                // Determine the new status based on the clicked action
                switch(action) {
                    case 'closure of the contract':
                        newStatus = 'closure of the contract';      // Use your desired value, e.g., "closed"
                        break;
                    case 'suspension':
                        newStatus = 'suspension';   // Use your desired value, e.g., "suspended"
                        break;
                    // case 'extend':
                    //     // For extend, you mentioned "I have something else" – adjust accordingly.
                    //     newStatus = 'extended';    // Placeholder – change or open a modal, etc.
                    //     break;
                    default:
                        return; // If action is unrecognized, do nothing.
                }

                // Optional: Disable the button to prevent multiple clicks
                btn.prop('disabled', true);

                // Send Ajax request to update the contract status
                $.ajax({
                    url: '{{ route("dashboard.contracts.updateStatus") }}', // Make sure this route exists in your routes file.
                    method: 'POST',
                    data: {
                        contract_id: contractId,
                        status: newStatus,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        // On success, change the button color to secondary (gray)
                        btn.removeClass('btn-primary').addClass('btn-secondary');
                        // Update the button text based on the action
                        if(action === 'closure of the contract') {
                            btn.text('مغلق');
                        } else if(action === 'suspension') {
                            btn.text('معلق');
                        }

                        // Optionally, you can display a success message or update other parts of the UI.
                    },
                    error: function(xhr, status, error) {
                        // Handle errors (for example, show an alert)
                        alert('حدث خطأ، يرجى المحاولة مرة أخرى');

                        // Re-enable the button if needed.
                        btn.prop('disabled', false);
                    }
                });
            });
        });
    </script>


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
@endsection
