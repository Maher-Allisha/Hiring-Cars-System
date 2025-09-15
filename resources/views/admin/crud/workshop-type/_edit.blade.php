@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('workshop-type.edit_workshop-type') }}" :route="''" :search="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="{{route('dashboard.workshopTypes.update',$workshopType->id)}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <x-input attribute="col-sm-10" label="{{ __('workshop-type.workshop_type_name') }}" type="type" name="name" :value="$workshopType->name" placeholder="{{ __('workshop-type.workshop_type_name') }}"/>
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

