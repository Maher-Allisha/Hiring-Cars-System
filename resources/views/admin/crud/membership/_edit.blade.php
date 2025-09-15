@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('membership.edit_membership') }}" :route="''" :search="''" :import="''" />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <hr style="color: navy; size: 3px">
                                        <form action="{{route('dashboard.memberships.update', $membership->id)}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="form-group row">
                                            <x-input attribute="col-sm-4" label="{{ __('membership.membership_name') }}" type="type" name="membership_name" :value="$membership->membership_name" placeholder="{{ __('membership.membership_name') }}"/>
                                            <x-input attribute="col-sm-4" label="{{ __('membership.income_from_rent') }}" type="type" name="income_from_rent" :value="$membership->income_from_rent" placeholder="{{ __('membership.income_from_rent') }}"/>
                                            <x-input attribute="col-sm-4" label="{{ __('membership.additional_km') }}" type="type" name="additional_km" :value="$membership->additional_km" placeholder="{{ __('membership.additional_km') }}"/>
                                            </div>
                                            <div class="form-group row">
                                            <x-input attribute="col-sm-4" label="{{ __('membership.extra_hours') }}" type="type" name="extra_hours" :value="$membership->extra_hours" placeholder="{{ __('membership.extra_hours') }}"/>
                                            <x-select name="discount_list_id" :options="$discount_lists" label="{{ __('membership.choose_discount_percentage') }}" :selectedValue="$selected_membership" />
                                            </div>

                                            <x-button :attribute="getAction()" :item="$item" />
                                        </form>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>
@endsection
