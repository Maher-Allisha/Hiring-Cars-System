@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('workshop-type.add_workshop-type') }}" :search="''" :route="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.workshopTypes.store')}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <x-input attribute="col-sm-10" label="{{ __('workshop-type.workshop_type_name') }}" type="type" name="name" value="" placeholder="{{ __('workshop-type.enter_workshop_type_name') }}"/>
                                            <x-button :attribute="getAction()" :item="$item" />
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
