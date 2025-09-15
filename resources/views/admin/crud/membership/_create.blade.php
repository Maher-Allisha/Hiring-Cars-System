@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('membership.add_membership') }}" :route="''" :search="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <hr style="color: navy; size: 3px">
                                        <form action="{{route('dashboard.memberships.store')}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="form-group row">
                                            <x-input attribute="col-sm-4" label="{{ __('membership.membership_name') }}" type="type" name="membership_name" value="" placeholder="{{ __('membership.membership_name') }}"/>
                                            <x-input attribute="col-sm-4" label="{{ __('membership.income_from_rent') }}" type="type" name="income_from_rent" value="" placeholder="{{ __('membership.income_from_rent') }}"/>
                                            <x-input attribute="col-sm-4" label="{{ __('membership.additional_km') }}" type="type" name="additional_km" value="" placeholder="{{ __('membership.additional_km') }}"/>
                                            </div>
                                            <div class="form-group row">
                                            <x-input attribute="col-sm-4" label="{{ __('membership.extra_hours') }}" type="type" name="extra_hours" value="" placeholder="{{ __('membership.extra_hours') }}"/>
                                            <x-select name="discount_list_id" :options="$discount_lists" label="{{ __('membership.choose_discount_percentage') }}" />
                                            </div>

                                            <x-button :attribute="getAction()" :item="$item" />
                                        </form>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>
        <!-- container-fluid -->

    </div>
@endsection
