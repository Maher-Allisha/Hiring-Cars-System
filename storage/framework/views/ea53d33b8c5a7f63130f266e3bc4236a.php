

<?php $__env->startSection('content'); ?>
    <div class="content">
        <div class="container-fluid">
            <?php if (isset($component)) { $__componentOriginalff09156f73c896030ee75284e9b2c466 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalff09156f73c896030ee75284e9b2c466 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.nav','data' => ['title' => ''.e(__('reports.daily_movement_report')).'','search' => '','route' => '','import' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('nav'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e(__('reports.daily_movement_report')).'','search' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'import' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('')]); ?>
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
                                        <form action="<?php echo e(route('dashboard.dailyMovementResult')); ?>" method="GET" enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>

                                        <!-- Vehicle Number Input and Other Filters -->
                                            <div class="row">
                                                <!-- start date  -->
                                                <div class="col-md-6">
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
                                                <div class="col-md-6">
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
                                            </div>

                                            <div class="row">
                                                <!-- Vehicle branch -->
                                                <div class="col-md-6">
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
                                                                <option value="<?php echo e($branch->id); ?>" <?php echo e(old('branch_id') == $branch->id ? 'selected' : ''); ?>><?php echo e($branch->name); ?></option>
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
                                                <!-- Vehicle plate_number -->
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="car_id"><?php echo e(__('reports.optional_payment_way')); ?></label>
                                                        <select class="js-single single-select form-control <?php $__errorArgs = ['optional_payment_way'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="optional_payment_way" style="width: 100% !important;">
                                                            <option><?php echo e(__('reports.all')); ?></option>
                                                            <option value="cash">كاش</option>
                                                            <option value="debit_card">بطاقة صرافة</option>
                                                            <option value="credit_card">بطاقة ائتمانية</option>
                                                            <option value="bank_transfer"> تحويل بنكي</option>
                                                        </select>
                                                        <?php $__errorArgs = ['optional_payment_way'];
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
                                        <?php if(!empty($vehicleRents)): ?>
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="card m-b-30">
                                                        <div class="card-body">
                                                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                                <thead>
                                                                <tr>
                                                                    <th><?php echo e(__('reports.number')); ?></th>
                                                                    <th><?php echo e(__('reports.operation')); ?></th>

                                                                    <th><?php echo e(__('reports.branch_name')); ?></th>
                                                                    <th><?php echo e(__('reports.payment_date')); ?></th>

                                                                    <th><?php echo e(__('reports.contract_number')); ?></th>
                                                                    <th><?php echo e(__('reports.agent_name')); ?></th>

                                                                    <th><?php echo e(__('reports.vehicle')); ?></th>


                                                                    <th><?php echo e(__('reports.payment_type')); ?></th>
                                                                    <th><?php echo e(__('reports.advanced_amount')); ?></th>




                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <?php if($vehicleRents->isEmpty()): ?>
                                                                    <tr>
                                                                        <td colspan="10" class="text-center"><p style="font-size: 20px"><?php echo e(__('reports.no_data')); ?></p></td>
                                                                    </tr>
                                                                <?php else: ?>
                                                                    <?php
                                                                        $counter = ($vehicleRents->currentPage() - 1) * $vehicleRents->perPage() + 1;
                                                                    ?>
                                                                    <?php $__currentLoopData = $vehicleRents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicleRent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <tr>
                                                                            <td><?php echo e($counter); ?></td>
                                                                            <td><?php echo e($vehicleRent->id); ?></td>

                                                                            <td><?php echo e($vehicleRent->car->branch->name); ?></td>
                                                                            <td><?php echo e($vehicleRent->start_rent_date); ?></td>
                                                                            <td> <?php echo e($vehicleRent->id); ?> </td>
                                                                            <td><?php echo e($vehicleRent->user->name); ?></td>
                                                                            <td><?php echo e($vehicleRent->car->plate_number); ?></td>
                                                                            <td><?php echo e($vehicleRent->optional_payment_way); ?></td>
                                                                            <td><?php echo e($vehicleRent->advanced_amount); ?></td>



                                                                        </tr>
                                                                        <?php
                                                                            $counter++;
                                                                        ?>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                <?php endif; ?>
                                                                </tbody>
                                                            </table>
                                                            <?php echo e($vehicleRents->onEachSide(5)->links()); ?>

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

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\golden_hiring_cars\resources\views/admin/crud/reports/accountReport/_daily-movement.blade.php ENDPATH**/ ?>