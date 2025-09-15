@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="عرض تفاصيل الإيجار" :route="''" :search="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="" method="POST" enctype="multipart/form-data">

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">تاريخ بدء الأجار :</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $rent->start_rent_date }}</span></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">تاريخ انتهاء الأجار :</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $rent->expired_rent_date }}</span></p>
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">عدد ايام الأجار :</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $rent->rent_day_number }}</span></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">اسم العميل :</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $rent->user->name }}</span></p>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">اسم السائق :</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $rent->driver->name }}</span></p>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-sm-10 col-form-label">الاكسسوارات :</label>
                                                <div class="col-sm-10">
                                                    <ul class="list-group">
                                                        @foreach ($rent->accessories as $accessory)
                                                            <li class="list-group-item">{{ $accessory->name }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">السيارة :</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $rent->car->plate_number }}</span></p>
                                                </div>
                                            </div>


                                            <!-- Conditional Fields -->
                                            @if($rent->payment_mechanism ||  $rent->number_of_installments || $rent->instalment_amount)
                                                <div class="form-group row">
                                                    <label class="col-sm-10 col-form-label">آلية الدفع :</label>
                                                    <div class="col-sm-10">
                                                        <p>{{ $rent->payment_mechanism }}</p>
                                                    </div>
                                                </div>
{{--                                                <div class="form-group row">--}}
{{--                                                    <label class="col-sm-10 col-form-label">الدفعة الأولى :</label>--}}
{{--                                                    <div class="col-sm-10">--}}
{{--                                                        <p>{{ $rent->first_payment }}</p>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
                                                <div class="form-group row">
                                                    <label class="col-sm-10 col-form-label">عدد الأقساط :</label>
                                                    <div class="col-sm-10">
                                                        <p>{{ $rent->number_of_installments }}</p>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-sm-10 col-form-label">مبلغ القسط :</label>
                                                    <div class="col-sm-10">
                                                        <p>{{ $rent->instalment_amount }}</p>
                                                    </div>
                                                </div>
                                            @endif

                                            @include('admin.crud.technical-car._technical-status-show')


                                            <div style="width: 100%; text-align: center;">
                                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;margin-left: 10%;">
                                            </div>

                                            <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">
                                                <label for="leaseToOwn" class="col-form-label" style="font-size: 20px;">معلومات تأكيد الإيجار</label>
                                            </div>

                                            <label for="car_id" class="col-form-label col-sm "  style="margin-top: 20px; margin-bottom: 20px; color: black">تفاصيل المركبة:</label>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">عداد الخروج :</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $rent->exit_counter }}</span></p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">وقت الخروج :</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $rent->exit_time }}</span></p>
                                                        </div>
                                                    </div>

                                            <div id="carDetails"></div>
                                        <!-- Financial Details -->
                                            <label for="example-text-input" class="col-form-label col-sm" style="margin-top: 20px; margin-bottom: 20px; color: black">التفاصيل المالية</label>




                                            <!-- Payment Method -->

                                            <div class="form-group row">
                                                <label for="example-text-input" class="col-sm-10 col-form-label">اختر طريقة الدفع:</label>

                                                    <div class="col-md-6">
                                                        <p> <span style=" font-size: 12px; font-weight: bold;">{{ $rent->optional_payment_way }}</span></p>
                                                    </div>
{{--                                                <div class="col-sm-10">--}}
{{--                                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">--}}
{{--                                                        <label class="btn btn-outline-primary {{ $rent->optional_payment_way === 'cash' ? 'active' : '' }}">--}}
{{--                                                            <input type="radio" name="Optional_payment_way" id="cash" value="cash"--}}
{{--                                                                    {{  old('optional_payment_way',$rent->optional_payment_way) === 'cash' ? 'checked' : '' }}>--}}
{{--                                                            نقداً--}}
{{--                                                        </label>--}}
{{--                                                        <label class="btn btn-outline-primary {{ $rent->optional_payment_way === 'pos' ? 'active' : '' }}">--}}
{{--                                                            <input type="radio" name="Optional_payment_way" id="pos" value="pos"--}}
{{--                                                                    {{  old('optional_payment_way',$rent->optional_payment_way) === 'pos' ? 'checked' : '' }}>--}}
{{--                                                            نقاط البيع--}}
{{--                                                        </label>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
                                            </div>

                                            <!-- Other Financial Details -->

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">المبلغ المقدم :</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $rent->advanced_amount }}</span></p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">نوع الدفع:</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $rent->payment_type }}</span></p>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">الملاحظات :</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $rent->notes }}</span></p>
                                                        </div>
                                                    </div>


                                            <div id="carDetails"></div>

                                            <div class="text-center">
                                                <a href="{{route('dashboard.rents.index')}}" class="btn btn-primary waves-effect waves-light">الرجوع للجدول</a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div> <!-- end row -->

                        </div>
                    </div>
                </div> <!-- end col -->
            </div>

        </div>
        <!-- container-fluid -->

    </div>

    <script>
        $(document).ready(function() {
            $('.js-single-single').select2();
            $(".js-single-single").change(function () {
                var selectedValue = $(this).val();
                if (selectedValue === "addNew") {
                    window.location.href = "{{ route('dashboard.cars.create') }}";
                } else {
                    fetchCarDetails(selectedValue);
                }
            });
        });

        function fetchCarDetails(carId) {
            $.ajax({
                url: "{{ route('dashboard.cars.details') }}",
                type: "GET",
                data: { car_id: carId },
                success: function(response) {
                    displayCarDetails(response);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

        function displayCarDetails(carDetails) {
            console.log(carDetails);
            var detailsHtml = '<p>Car Details:</p>';

            detailsHtml += '<p>Color: ' + carDetails.color + '</p>';
            detailsHtml += '<p>Plate Number: ' + carDetails.plate_number + '</p>';
            detailsHtml += '<p>Rent Daily: ' + carDetails.rent_daily + '</p>';
            detailsHtml += '<p>Rent Weekly: ' + carDetails.rent_weekly + '</p>';
            detailsHtml += '<p>Rent Monthly: ' + carDetails.rent_monthly + '</p>';
            detailsHtml += '<p>Fuel Type: ' + carDetails.fuel_type + '</p>';
            detailsHtml += '<p>Oil Type: ' + carDetails.oil_type + '</p>';
            detailsHtml += '<p>Minimum Rent: ' + carDetails.minimum_rent + '</p>';
            detailsHtml += '<p>Price Before Tax: ' + carDetails.price_before_tax + '</p>';
            detailsHtml += '<p>Price After Tax: ' + carDetails.price_after_tax + '</p>';
            $('#carDetails').html(detailsHtml);
        }
    </script>
@endsection

@section('scripts')
    <script src="{{asset('assets/js/select2.min.js')}}"></script>
@endsection
