@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav :title="__('driver.show_driver')" :search="''" :route="''" :import="''"/>
            <x-alert />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <hr style="color: navy; size: 3px">

                            <div id="userDetails">
                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('driver.data') }}</h4>
                                <br>

                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.identity_number') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->identity_number }}</span></p>
                                    </div>
{{--                                    <div class="col-md-6">--}}
{{--                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.identity_copy') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->identity_copy }}</span></p>--}}
{{--                                    </div>--}}
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.identity_expired_date') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->identity_expired_date }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.place_issueID') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->place_issueID }}</span></p>
                                    </div>
                                </div>


                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.license_number') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->license_number }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.license_expired_date') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->license_expired_date }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.choose_category') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->identity->name }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.choose_identity_class') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->identityClass->name }}</span></p>
                                    </div>
                                </div>


                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.name') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->name }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.phone_number') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->phone_number }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.employer') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->employer }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.nationality') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->nationality }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.city_of_residence') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->city_of_residence }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.birth_date') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->birth_date }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{  __('driver.choose_identity_type')  }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->identityType->name }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{  __('driver.email')  }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->email }}</span></p>
                                    </div>
                                </div>


                                <h4 class="mt-0 header-title" style="color: #000; font-size: 20px;">{{ __('driver.address_data') }}</h4>
                                <br>


                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{  __('driver.building_number')  }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->building_number }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{  __('driver.street_name')  }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{$driver->street_name}}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{  __('driver.neighborhood')  }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->neighborhood }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{  __('driver.city')  }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{$driver->city}}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{  __('driver.country')  }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->country }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{  __('driver.postal_code')  }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{$driver->postal_code}}</span></p>
                                    </div>
                                </div>


                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('driver.additional_address') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $driver->additional_address }}</span></p>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <x-show-image :label="__('driver.identity_photo')" :path="$driver->identity_photo" />

                                    <x-show-image :label="__('driver.identity_copy')" :path="$driver->identity_photo" />
                                </div>

                            </div>
                            <div class="text-center">
                                <button class="btn btn-primary waves-effect waves-light" onclick="PrintElem('userDetails')">{{ __('driver.print') }}</button>
                            </div>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>
        <!-- container-fluid -->

    </div>
    <script>
        function PrintElem(elem) {
            var mywindow = window.open('', 'PRINT', 'height=400,width=600');

            mywindow.document.write('<html><head><title>' + document.title  + '</title>');
            mywindow.document.write('</head><body >');
            mywindow.document.write('<h1>' + document.title  + '</h1>');
            mywindow.document.write(document.getElementById(elem).innerHTML);
            mywindow.document.write('</body></html>');

            mywindow.document.close(); // necessary for IE >= 10
            mywindow.focus(); // necessary for IE >= 10

            mywindow.print();
            mywindow.close();

            return true;
        }
    </script>
@endsection
