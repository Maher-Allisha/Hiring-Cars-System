@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('offer.show_offer') }}" :route="''" :search="''" :import="''" />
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
                                                    <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('offer.name') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $offer->name }}</span></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('offer.discount') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $offer->discount }}</span></p>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('offer.start_offer_date') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $offer->start_offer_date }}</span></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('offer.expire_offer_date') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $offer->expire_offer_date }}</span></p>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <p><strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('offer.branch') }}</strong>: <span style=" font-size: 12px; font-weight: bold;">{{ $offer->branch->name }}</span></p>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                        <strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('offer.manufacturer_companies') }}</strong>:
                                                    @foreach($offer->ManufacturerCompanies as $manufacturerCompany)
                                                    <p>
                                                        <span style=" font-size: 12px; font-weight: bold;">{{ $manufacturerCompany->name }}</span>
                                                    </p>
                                                    @endforeach
                                                </div>
                                            </div>


                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <strong style="color: #30419b  !important; font-size: 15px; font-weight: bold;">{{ __('offer.car_models') }}</strong>:
                                                    @foreach($offer->carModels as $carModel)
                                                        <p>
                                                            <span style=" font-size: 12px; font-weight: bold;">{{ $carModel->name }}</span>
                                                        </p>
                                                    @endforeach
                                                </div>
                                            </div>




                                            <div class="text-center">
                                                <a href="{{ route('dashboard.offers.index') }}" class="btn btn-primary waves-effect waves-light">{{ __('offer.back_to_table') }}</a>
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
@endsection
