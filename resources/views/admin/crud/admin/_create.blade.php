@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('admin.add_admin') }}" :route="''" :search="''" :import="''"/>
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            @can('dashboard')
                            <form action="{{ route('dashboard.admins.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group row">
                                    <x-input attribute="col-sm-10" label="{{ __('admin.username') }}" type="text" value="" name="username" placeholder="{{ __('admin.enter_username') }}"/>
                                    <x-input attribute="col-sm-10" label="{{ __('admin.password') }}" type="password" value="" name="password" placeholder="{{ __('admin.enter_password') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-10" label="{{ __('admin.full_name') }}" type="text" value="" name="full_name" placeholder="{{ __('admin.enter_full_name') }}"/>
                                    <x-input attribute="col-sm-10" label="{{ __('admin.id_number') }}" type="text" value="" name="id_number" placeholder="{{ __('admin.enter_id_number') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-10" label="{{ __('admin.language') }}" type="text" value="" name="language" placeholder="{{ __('admin.enter_language') }}"/>
                                    <x-input attribute="col-sm-10" label="{{ __('admin.group') }}" type="text" value="" name="group" placeholder="{{ __('admin.enter_group') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-10" label="{{ __('admin.direct_manager') }}" type="text" value="" name="direct_manager" placeholder="{{ __('admin.enter_direct_manager') }}"/>
                                    <x-input attribute="col-sm-10" label="{{ __('admin.mobile_number') }}" type="text" value="" name="mobile_number" placeholder="{{ __('admin.enter_mobile_number') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-10" label="{{ __('admin.email') }}" type="email" value="" name="email" placeholder="{{ __('admin.enter_email') }}"/>
                                    <x-input attribute="col-sm-10" label="{{ __('admin.job_title') }}" type="text" value="" name="job_title" placeholder="{{ __('admin.enter_job_title') }}"/>
                                </div>
                                <div class="form-group row">
                                    <x-input attribute="col-sm-10" label="{{ __('admin.maximum_discount_contracts') }}" type="number" value="" name="maximum_discount_contracts" placeholder="{{ __('admin.enter_maximum_discount_contracts') }}"/>
                                    <x-select name="branch_id" :options="$branches" label="{{ __('admin.branch_id') }}" />
                                </div>


                                <!-- Roles and Permissions Section with Conditional Row Breaks -->
                                <div class="form-group row">
                                    <label class="col-form-label col-sm-10">{{ __('permission.roles_permissions') }}</label>
                                    <div class="col-sm-10">
                                        <div class="accordion" id="permissionsAccordion">
                                            @foreach($permissions->groupBy('category') as $category => $permissionsInCategory)
                                                <div class="card">
                                                    <div class="card-header" id="heading{{ $category }}">
                                                        <h5 class="mb-0">
                                                            <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapse{{ $category }}" aria-expanded="true" aria-controls="collapse{{ $category }}">
                                                                {{ __('roles_permissions.' . $category) }}
                                                            </button>
                                                        </h5>
                                                    </div>
                                                    <div id="collapse{{ $category }}" class="collapse" aria-labelledby="heading{{ $category }}" data-parent="#permissionsAccordion">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                @php
                                                                    // Define the permissions that require a row break
                                                                    $rowBreakPermissions = [
                                                                        'dashboard', 'manage_admins', 'delete_admin', 'memberships', 'delete_customer', 'category',
                                                                        'identity_class', 'identity_type', 'discount_list', 'manage_drivers','print_driver' , 'manage_branches',
                                                                        'manage_vehicles','delete_vehicle' , 'vehicle_type', 'model_management', 'manufacturer_management',
                                                                        'transmission_management', 'insurance_type_management', 'transponder_management', 'delete_transponder',
                                                                        'receive_management','show_receive', 'manage_alerts','insurance_notifications', 'manage_accessories',
                                                                        'manage_offers','delete_offer','rent_vehicle','delete_rent_vehicle', 'manage_contracts',
                                                                        'edit_returned_vehicles', 'show_closure_contracts',
                                                                        'manage_maintenance', 'workshop_branches', 'workshop_types', 'maintenance_orders','delete_maintenance_order',
                                                                        'maintenance_items', 'external_documents', 'supplier_management', 'maintenance_purchases',
                                                                        'billing_management','delete_billing', 'manage_payments', 'receipt_management','delete_receipt', 'debt_collection','delete_debt_collection',
                                                                        'exchange_bonds','delete_exchange_bonds', 'debt_exchange', 'investor_management','delete_debt_exchange','delete_investor'
                                                                    ];
                                                                @endphp

                                                                @foreach($permissionsInCategory as $index => $permission)
                                                                    <div class="col-md-4">
                                                                        <div class="form-check">
                                                                            <input type="checkbox" class="form-check-input" id="permission_{{ $permission->id }}" name="permissions[]" value="{{ $permission->name }}">
                                                                            <label style="margin-right: 20px;"  class="form-check-label" for="permission_{{ $permission->id }}">{{ __('permission.' . $permission->name) }}</label>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Check if permission requires a new row -->
                                                                    @if(in_array($permission->name, $rowBreakPermissions))
                                                            </div><div class="row">

                                                            @elseif(($index + 1) % 2 == 0)
                                                                <!-- Start a new row after every third item if not in row break permissions -->
                                                                <br>
                                                                @endif
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            @endforeach
                                        </div>
                                    </div>
                                </div>


                                <div class="text-center">

                                    <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('admin.add_admin')}}</button>
                                </div>
                            </form>
                            @endcan
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>
        <!-- container-fluid -->
    </div>
@endsection
