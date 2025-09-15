<?php $__env->startSection('content'); ?>
    <div class="content">
        <div class="container-fluid">
            <?php if (isset($component)) { $__componentOriginalff09156f73c896030ee75284e9b2c466 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalff09156f73c896030ee75284e9b2c466 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.nav','data' => ['title' => ''.e(__('receive.show_receive')).'','search' => '','route' => '','import' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('nav'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e(__('receive.show_receive')).'','search' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'import' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('')]); ?>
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
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-20">
                                        <form action="" method="POST" enctype="multipart/form-data">
                                            <div class="form-group row  align-items-center">
                                                <!-- Identity Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="identity-number" class="col-form-label mr-2"><?php echo e(__('transponder.car')); ?></label>
                                                    <p id="identity-number" class="form-control-plaintext mb-0"><?php echo e($receiveCar->car->vehicle_chassis_number); ?></p>
                                                </div>
                                                <!-- Phone Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="phone-number" class="col-form-label mr-2"><?php echo e(__('transponder.branch')); ?></label>
                                                    <p id="phone-number" class="form-control-plaintext mb-0"><?php echo e($receiveCar->branch->name); ?></p>
                                                </div>

                                                <div class="col-md-3 d-flex align-items-center text-nowrap" style="margin-right: 128px;">
                                                    <label for="phone-number" class="col-form-label mr-2"><?php echo e(__('transponder.driver')); ?></label>
                                                    <p id="phone-number" class="form-control-plaintext mb-0"><?php echo e($receiveCar->driver->name); ?></p>
                                                </div>
                                            </div>

                                            <div class="form-group row  align-items-center">
                                                <!-- Identity Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="identity-number" class="col-form-label mr-2"><?php echo e(__('transponder.notes')); ?></label>
                                                    <p id="identity-number" class="form-control-plaintext mb-0"><?php echo e($receiveCar->note); ?></p>
                                                </div>


                                                <div class="col-md-3 d-flex align-items-center text-nowrap"  style="margin-right: 70px;">
                                                    <label for="car_status" class="col-form-label mr-2"><?php echo e(__('receive.car_status')); ?></label>

                                                        <?php if($receiveCar->car_status == 0): ?>
                                                            <option value="0" <?php echo e($receiveCar->car_status == 0 ? 'selected' : ''); ?>><?php echo e(__('receive.not_received')); ?></option>
                                                        <?php else: ?>
                                                            <option value="1" <?php echo e($receiveCar->car_status == 1 ? 'selected' : ''); ?>><?php echo e(__('receive.received')); ?></option>
                                                        <?php endif; ?>

                                                </div>
                                            </div>

                                            <?php echo $__env->make('admin.crud.technical-car._technical-status-show', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                                            <div class="text-center">
                                                <a href="<?php echo e(route('dashboard.receives.index')); ?>" class="btn btn-primary waves-effect waves-light"><?php echo e(__('receive.back_to_table')); ?></a>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\golden_hiring_cars\resources\views/admin/crud/receive/_show.blade.php ENDPATH**/ ?>