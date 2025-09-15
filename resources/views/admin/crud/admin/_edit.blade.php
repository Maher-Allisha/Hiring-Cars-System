@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('admin.edit_admin') }}" :route="''" :search="''" :import="''"/>
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <form action="{{ route('dashboard.admins.update', $admin->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="form-group row">
                                    <x-input attribute="col-sm-10" label="{{ __('admin.username') }}" type="text" name="username" :value="$admin->username" placeholder="{{ __('admin.enter_username') }}"/>
                                    <x-input attribute="col-sm-10" label="{{ __('admin.password') }}" type="password" name="password" value="" placeholder="{{ __('admin.enter_password') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-10" label="{{ __('admin.full_name') }}" type="text" name="full_name" :value="$admin->full_name" placeholder="{{ __('admin.enter_full_name') }}"/>
                                    <x-input attribute="col-sm-10" label="{{ __('admin.id_number') }}" type="text" name="id_number" :value="$admin->id_number" placeholder="{{ __('admin.enter_id_number') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-10" label="{{ __('admin.language') }}" type="text" name="language" :value="$admin->language" placeholder="{{ __('admin.enter_language') }}"/>
                                    <x-input attribute="col-sm-10" label="{{ __('admin.group') }}" type="text" name="group" :value="$admin->group" placeholder="{{ __('admin.enter_group') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-10" label="{{ __('admin.direct_manager') }}" type="text" name="direct_manager" :value="$admin->direct_manager" placeholder="{{ __('admin.enter_direct_manager') }}"/>
                                    <x-input attribute="col-sm-10" label="{{ __('admin.mobile_number') }}" type="text" name="mobile_number" :value="$admin->mobile_number" placeholder="{{ __('admin.enter_mobile_number') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-10" label="{{ __('admin.email') }}" type="email" name="email" :value="$admin->email" placeholder="{{ __('admin.enter_email') }}"/>
                                    <x-input attribute="col-sm-10" label="{{ __('admin.job_title') }}" type="text" name="job_title" :value="$admin->job_title" placeholder="{{ __('admin.enter_job_title') }}"/>
                                </div>

                                <div class="form-group row">
                                    <x-input attribute="col-sm-10" label="{{ __('admin.maximum_discount_contracts') }}" type="number" name="maximum_discount_contracts" :value="$admin->maximum_discount_contracts" placeholder="{{ __('admin.enter_maximum_discount_contracts') }}"/>
                                    <x-select name="branch_id" :options="$branches" label="{{ __('admin.branch_id') }}" :selectedValue="$selectedBranch" />
                                </div>

                                <!-- Roles and Permissions Section with Conditional Row Breaks -->
                                <div class="form-group row">
                                    <label class="col-form-label col-sm-10">{{ __('permission.roles_permissions') }}</label>
                                    <div class="col-sm-10">
                                        <div class="accordion" id="permissionsAccordion">
                                            @foreach($permissions->unique('name')->groupBy('category') as $category => $permissionsInCategory)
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
                                                                    $rowBreakPermissions = [
                                                                        'dashboard', 'manage_admins', 'delete_admin', 'memberships', 'delete_customer', 'category',
                                                                        'identity_class', 'identity_type', 'discount_list', 'manage_drivers', 'print_driver', 'manage_branches',
                                                                        'manage_vehicles', 'delete_vehicle', 'vehicle_type', 'model_management', 'manufacturer_management',
                                                                        'transmission_management', 'insurance_type_management', 'transponder_management', 'delete_transponder',
                                                                        'receive_management', 'show_receive', 'manage_alerts', 'insurance_notifications', 'manage_accessories',
                                                                        'manage_offers', 'delete_offer', 'rent_vehicle', 'delete_rent_vehicle', 'manage_contracts',
                                                                        'edit_returned_vehicles', 'show_closure_contracts', 'manage_maintenance', 'workshop_branches',
                                                                        'workshop_types', 'maintenance_orders', 'delete_maintenance_order', 'maintenance_items',
                                                                        'external_documents', 'supplier_management', 'maintenance_purchases', 'billing_management',
                                                                        'delete_billing', 'manage_payments', 'receipt_management', 'delete_receipt', 'debt_collection',
                                                                        'delete_debt_collection', 'exchange_bonds', 'delete_exchange_bonds', 'debt_exchange',
                                                                        'investor_management', 'delete_debt_exchange', 'delete_investor'
                                                                    ];
                                                                @endphp

                                                                @foreach($permissionsInCategory as $index => $permission)
                                                                    <div class="col-md-4">
                                                                        <div class="form-check">
                                                                            <input type="checkbox" class="form-check-input" id="permission_{{ $permission->id }}" name="permissions[]" value="{{ $permission->name }}"
                                                                                   @if(in_array($permission->name, $assignedPermissions)) checked @endif>
                                                                            <label style="margin-right: 20px;" class="form-check-label" for="permission_{{ $permission->id }}">{{ __('permission.' . $permission->name) }}</label>
                                                                        </div>
                                                                    </div>

                                                                    @if(in_array($permission->name, $rowBreakPermissions))
                                                            </div><div class="row">
                                                                @elseif(($index + 1) % 2 == 0)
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
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('admin.update_admin') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>
        <!-- container-fluid -->
    </div>
@endsection
