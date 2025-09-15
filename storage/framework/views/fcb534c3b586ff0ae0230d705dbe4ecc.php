<?php $__env->startSection('content'); ?>
    <div class="content">
        <div class="container-fluid">
            <?php if (isset($component)) { $__componentOriginalff09156f73c896030ee75284e9b2c466 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalff09156f73c896030ee75284e9b2c466 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.nav','data' => ['title' => ''.e(__('reports.contract_report')).'','search' => '','route' => '','import' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('nav'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e(__('reports.contract_report')).'','search' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'import' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalff09156f73c896030ee75284e9b2c466)): ?>
<?php $attributes = $__attributesOriginalff09156f73c896030ee75284e9b2c466; ?>
<?php unset($__attributesOriginalff09156f73c896030ee75284e9b2c466); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalff09156f73c896030ee75284e9b2c466)): ?>
<?php $component = $__componentOriginalff09156f73c896030ee75284e9b2c466; ?>
<?php unset($__componentOriginalff09156f73c896030ee75284e9b2c466); ?>
<?php endif; ?>

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="p-20">
                                        <!-- Form for filtering -->
                                        <form action="<?php echo e(route('dashboard.contractResult')); ?>" method="GET" enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>

                                        <!-- Vehicle Number Input and Other Filters -->
                                            <div class="row">
                                                <!-- start date  -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="start_date"><?php echo e(__('reports.start_date')); ?></label>
                                                        <input type="date" class="form-control <?php $__errorArgs = ['start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="start_date" name="start_date" placeholder="<?php echo e(__('reports.start_date')); ?>" value="<?php echo e(old('start_date')); ?>">
                                                        <?php $__errorArgs = ['start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($message); ?>

                                                        </div>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div>
                                                </div>
                                                <!-- end date  -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="expired_date"><?php echo e(__('reports.expired_date')); ?></label>
                                                        <input type="date" class="form-control <?php $__errorArgs = ['expired_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="expired_date" name="expired_date" placeholder="<?php echo e(__('reports.expired_date')); ?>" value="<?php echo e(old('expired_date')); ?>">
                                                        <?php $__errorArgs = ['expired_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($message); ?>

                                                        </div>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div>
                                                </div>
                                                <!-- Vehicle branch -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="branch_id"><?php echo e(__('reports.branch_name')); ?></label>
                                                        <select class="js-multiple multiple-select form-control <?php $__errorArgs = ['branch_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="branch_id[]" multiple style="width: 100% !important;">
                                                            <option><?php echo e(__('reports.all')); ?></option>
                                                            <?php $__currentLoopData = \App\Models\Branch::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <option value="<?php echo e($branch->id); ?>"><?php echo e($branch->name); ?></option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
                                                        <?php $__errorArgs = ['branch_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($message); ?>

                                                        </div>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <!-- Agent names -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="user_id"><?php echo e(__('reports.user_name')); ?></label>
                                                        <select class="js-single single-select form-control <?php $__errorArgs = ['user_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="user_id" style="width: 100% !important;">
                                                            <option><?php echo e(__('reports.all')); ?></option>
                                                            <?php $__currentLoopData = \App\Models\User::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <option value="<?php echo e($user->id); ?>" <?php echo e(old('user_id') == $user->id ? 'selected' : ''); ?>><?php echo e($user->name); ?></option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
                                                        <?php $__errorArgs = ['user_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($message); ?>

                                                        </div>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div>
                                                </div>
                                                <!-- Agent identity number -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="identity_number"><?php echo e(__('reports.user_identity_number')); ?></label>
                                                        <select class="js-single single-select form-control <?php $__errorArgs = ['identity_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="identity_number" style="width: 100% !important;">
                                                            <option><?php echo e(__('reports.all')); ?></option>
                                                            <?php $__currentLoopData = \App\Models\User::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <option value="<?php echo e($user->id); ?>" <?php echo e(old('identity_number') == $user->id ? 'selected' : ''); ?>><?php echo e($user->identity_number); ?></option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
                                                        <?php $__errorArgs = ['identity_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($message); ?>

                                                        </div>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div>
                                                </div>
                                                <!-- Contract Status -->
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="contract_status"><?php echo e(__('reports.contract_status')); ?></label>
                                                        <select class="js-single single-select form-control <?php $__errorArgs = ['contract_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="contract_status" style="width: 100% !important;">
                                                            <option><?php echo e(__('reports.all')); ?></option>
                                                            <option value="opened">مفتوح</option>
                                                            <option value="suspension">تعليق</option>
                                                            <option value="extension">تمديد</option>
                                                            <option value="closure of the contract">إغلاق العقد</option>
                                                        </select>
                                                        <?php $__errorArgs = ['contract_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <div class="invalid-feedback">
                                                            <?php echo e($message); ?>

                                                        </div>
                                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                    </div>
                                                </div>
                                            </div>


                                            <!-- Submit Button -->
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light"><?php echo e(__('reports.button')); ?></button>
                                            </div>
                                        </form>


                                        <!-- Add your table for filtered results right after the form -->
                                        <?php if(!empty($contracts)): ?>
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card m-b-30">
                                                        <div class="card-body">
                                                            <div style="overflow-x: auto; white-space: nowrap;">
                                                                <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                                    <thead>
                                                                    <tr>
                                                                        <th><?php echo e(__('reports.number')); ?></th>
                                                                        <th><?php echo e(__('reports.contract_number')); ?></th>
                                                                        <th><?php echo e(__('reports.contract_status')); ?></th>
                                                                        <th><?php echo e(__('reports.start_rent_date')); ?></th>
                                                                        <th><?php echo e(__('reports.expired_rent_date')); ?></th>
                                                                        <th><?php echo e(__('reports.agent_name')); ?></th>
                                                                        <th><?php echo e(__('reports.phone_number')); ?></th>
                                                                        <th><?php echo e(__('reports.plate_number')); ?></th>
                                                                        <th><?php echo e(__('reports.rent_day_number')); ?></th>
                                                                        <th><?php echo e(__('reports.rent_daily')); ?></th>
                                                                        <th><?php echo e(__('reports.additional_hourly_rate')); ?></th>
                                                                        <th><?php echo e(__('reports.fines')); ?></th>
                                                                        <th><?php echo e(__('reports.traffic_violations')); ?></th>
                                                                        <th><?php echo e(__('reports.price_before_tax')); ?></th>
                                                                        <th><?php echo e(__('reports.the_tax')); ?></th>
                                                                        <th><?php echo e(__('reports.price_after_tax')); ?></th>
                                                                        <th><?php echo e(__('reports.amount_paid_for_now')); ?></th>
                                                                        <th><?php echo e(__('reports.amount_last')); ?></th>


                                                                        <th><?php echo e(__('reports.control')); ?></th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <?php if($contracts->isEmpty()): ?>
                                                                        <tr>
                                                                            <td colspan="12" class="text-center"><p style="font-size: 20px"><?php echo e(__('reports.no_data')); ?></p></td>
                                                                        </tr>
                                                                    <?php else: ?>
                                                                        <?php
                                                                            $counter = ($contracts->currentPage() - 1) * $contracts->perPage() + 1;
                                                                        ?>
                                                                        <?php $__currentLoopData = $contracts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contract): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <tr>
                                                                                <td><?php echo e($counter); ?></td>
                                                                                <td><?php echo e($contract->id); ?></td>
                                                                                <td><?php echo e($contract->status); ?></td>
                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? $contract->companyRent->start_rent_date : $contract->vehicleRent->start_rent_date); ?></td>
                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? $contract->companyRent->expired_rent_date : $contract->vehicleRent->expired_rent_date); ?></td>
                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? $contract->companyRent->user->name : $contract->vehicleRent->user->name); ?></td>
                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? $contract->companyRent->user->phone_number : $contract->vehicleRent->user->phone_number); ?></td>
                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? $contract->companyRent->car->plate_number : $contract->vehicleRent->car->plate_number); ?></td>
                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? $contract->companyRent->rent_day_number : $contract->vehicleRent->rent_day_number); ?></td>
                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? $contract->companyRent->car->rent_daily : $contract->vehicleRent->car->rent_daily); ?></td>
                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? $contract->companyRent->car->extra_hours : $contract->vehicleRent->car->extra_hours); ?></td>

                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? $contract->fines.' '.__('reports.company') : $contract->fines.' '.__('reports.vehicle')); ?></td>
                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? $contract->traffic_violations.' '.__('reports.company') : $contract->traffic_violations.' '.__('reports.vehicle')); ?></td>
                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? $contract->companyRent->price_before_tax : $contract->vehicleRent->price_before_tax); ?></td>

                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? ($contract->companyRent->price_after_tax - $contract->companyRent->price_before_tax) :($contract->vehicleRent->price_after_tax - $contract->vehicleRent->price_before_tax)); ?></td>

                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? $contract->companyRent->price_after_tax : $contract->vehicleRent->price_after_tax); ?></td>


                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? $contract->amount_paid_for_now.' '.__('reports.company') : $contract->amount_paid_for_now.' '.__('reports.vehicle')); ?></td>
                                                                                <td><?php echo e(is_null($contract->vehicle_rent_id) ? ($contract->companyRent->price_after_tax - $contract->amount_paid_for_now).' '.__('reports.company') : ($contract->vehicleRent->price_after_tax - $contract->amount_paid_for_now).' '.__('reports.vehicle')); ?></td>



                                                                                <td>
                                                                                    <a href="<?php echo e(route('dashboard.contracts.show' ,$contract->id )); ?>" class="btn btn-warning" style="border: none"><?php echo e(__('car.view')); ?></a>
                                                                                </td>
                                                                            </tr>
                                                                            <?php
                                                                                $counter++;
                                                                            ?>
                                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                    <?php endif; ?>
                                                                    </tbody>
                                                                </table>
                                                                <?php echo e($contracts->onEachSide(5)->links()); ?>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> <!-- end col -->
                                            </div> <!-- end row -->
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div> <!-- end row -->
                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('.js-multiple').select2();

            $(".js-multiple").change(function () {
                var selectedValues = $(this).val();
                if (selectedValues.includes("addNew")) {
                }
            });
        });
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\golden_hiring_cars\resources\views/admin/crud/reports/accountReport/_contract-report.blade.php ENDPATH**/ ?>