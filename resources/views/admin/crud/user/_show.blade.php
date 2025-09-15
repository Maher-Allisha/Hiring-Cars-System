@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('user.show_user_details') }}" :search="''" :route="''" :import="''" />
            <x-alert />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <hr style="color: navy; size: 3px">

                            <div id="userDetails">
                                <!-- User Data Section -->
                                <h4 class="mt-0 header-title text-primary" style="color: #30419b  !important; font-size: 20px;">{{ __('user.data') }}</h4>
                                <br>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.identity_number') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->identity_number }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.identity_copy') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->identity_copy }}</span></p>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.identity_expired_date') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->identity_expired_date }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.identity_expired_date_writing') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->identity_expired_date_writing }}</span></p>
                                    </div>
                                </div>



                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.category') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->identity->name }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.identity_class') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->identityClass->name }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.identity_type') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->identityType->name }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.discount_list') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->discountList->name }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.name') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->name }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.phone_number') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->phone_number }}</span></p>
                                    </div>
                                </div>



                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.license_expired_date') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->license_expired_date  }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.license_expired_date_writing') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->license_expired_date_writing  }}</span></p>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.place_issue_ID') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->place_issue_ID }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.license_number') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->license_number }}</span></p>
                                    </div>
                                </div>
                                <!-- Additional User Data -->
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.employer') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->employer }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.nationality') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->nationality }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.city_of_residence') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->city_of_residence }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.birth_date') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->birth_date }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.home_phone') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->home_phone }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.work_phone') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->work_phone }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.email') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->email }}</span></p>
                                    </div>
                                </div>

                                <!-- Address Section -->
                                <h4 class="mt-5 header-title text-primary" style="color: #30419b  !important; font-size: 20px;">{{ __('user.address_data') }}</h4>
                                <br>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.building_number') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->building_number }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.street_name') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->street_name }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.neighborhood') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->neighborhood }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.city') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->city }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.country') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->country }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.postal_code') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->postal_code }}</span></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.additional_address') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $user->additional_address }}</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('user.identity_photo') }}</strong>: <br>
                                            <a href="{{ asset($user->identity_photo) }}" target="_blank">
                                                <img src="{{ asset($user->identity_photo) }}" style="max-width:10%; height:auto;" alt="{{ __('user.identity_photo') }}" >
                                            </a>

                                        </p>
                                    </div>
                                </div>

                            </div>

                            <table class="table table-bordered table-striped">
                                <tbody>
                                <!-- Documents Section -->
                                @if($user->documents && $user->documents->count() > 0)
                                    <tr>
                                        <th>{{ __('user.accident_reports') }}</th>
                                        <td>
                                            <ul class="list-unstyled">
                                                @foreach($user->documents as $document)
                                                    @if($document->file_type =='accident_reports' )
                                                    <li><a href="{{ asset('storage/app/public/'.$document->file_path) }}" target="_blank">{{ __('maintenance-order.view_document') }}</a></li>
                                                    @endif
                                                @endforeach
                                            </ul>
`                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('user.rent_contract') }}</th>
                                        <td>
                                            <ul class="list-unstyled">
                                                @foreach($user->documents as $document)
                                                    @if($document->file_type =='rent_contract' )
                                                        <li><a href="{{ asset('storage/app/public/'.$document->file_path) }}" target="_blank">{{ __('maintenance-order.view_document') }}</a></li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('user.traffic_estimates') }}</th>
                                        <td>
                                            <ul class="list-unstyled">
                                                @foreach($user->documents as $document)
                                                    @if($document->file_type =='traffic_estimates' )
                                                        <li><a href="{{ asset('storage/app/public/'.$document->file_path) }}" target="_blank">{{ __('maintenance-order.view_document') }}</a></li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('user.others') }}</th>
                                        <td>
                                            <ul class="list-unstyled">
                                                @foreach($user->documents as $document)
                                                    @if($document->file_type =='others' )
                                                        <li><a href="{{ asset('storage/app/public/'.$document->file_path) }}" target="_blank">{{ __('maintenance-order.view_document') }}</a></li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </td>
                                    </tr>
                                @endif
                                </tbody>
                            </table>

                            <!-- Print Button -->
                            <div class="text-center mt-4">
                                <button class="btn btn-primary waves-effect waves-light" onclick="PrintElem('userDetails')">{{ __('user.print') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- container-fluid -->
        </div>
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



