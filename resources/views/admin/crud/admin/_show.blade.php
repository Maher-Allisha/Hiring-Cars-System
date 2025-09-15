@extends('admin.layouts.app')

@section('content')
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('admin.show_admin') }}" :route="''" :search="''" :import="''"/>
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ __('admin.username') }}</label>
                                <div class="col-sm-10">
                                    <p class="form-control-static">{{ $admin->username }}</p>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ __('admin.full_name') }}</label>
                                <div class="col-sm-10">
                                    <p class="form-control-static">{{ $admin->full_name }}</p>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ __('admin.id_number') }}</label>
                                <div class="col-sm-10">
                                    <p class="form-control-static">{{ $admin->id_number }}</p>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ __('admin.language') }}</label>
                                <div class="col-sm-10">
                                    <p class="form-control-static">{{ $admin->language }}</p>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ __('admin.group') }}</label>
                                <div class="col-sm-10">
                                    <p class="form-control-static">{{ $admin->group }}</p>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ __('admin.direct_manager') }}</label>
                                <div class="col-sm-10">
                                    <p class="form-control-static">{{ $admin->direct_manager }}</p>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ __('admin.mobile_number') }}</label>
                                <div class="col-sm-10">
                                    <p class="form-control-static">{{ $admin->mobile_number }}</p>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ __('admin.email') }}</label>
                                <div class="col-sm-10">
                                    <p class="form-control-static">{{ $admin->email }}</p>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ __('admin.job_title') }}</label>
                                <div class="col-sm-10">
                                    <p class="form-control-static">{{ $admin->job_title }}</p>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ __('admin.maximum_discount_contracts') }}</label>
                                <div class="col-sm-10">
                                    <p class="form-control-static">{{ $admin->maximum_discount_contracts }}</p>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">{{ __('admin.branch_id') }}</label>
                                <div class="col-sm-10">
                                    <p class="form-control-static">{{ $admin->branch->name ?? __('admin.no_branch_assigned') }}</p>
                                </div>
                            </div>

                            <div class="mt-4">
                                <a href="{{ route('dashboard.admins.index') }}" class="btn btn-secondary">{{ __('admin.back_to_list') }}</a>
                            </div>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>
        <!-- container-fluid -->
    </div>
@endsection
