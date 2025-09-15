<?php $__env->startSection('content'); ?>
    <div class="content">
        <div class="container-fluid">
            <?php if (isset($component)) { $__componentOriginalff09156f73c896030ee75284e9b2c466 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalff09156f73c896030ee75284e9b2c466 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.nav','data' => ['title' => ''.e(__('transponder.show_transponder')).'','search' => '','route' => '','import' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('nav'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e(__('transponder.show_transponder')).'','search' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'import' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('')]); ?>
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
                                                    <p id="identity-number" class="form-control-plaintext mb-0"><?php echo e($transponder->car->vehicle_chassis_number); ?></p>
                                                </div>
                                                <!-- Phone Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="phone-number" class="col-form-label mr-2"><?php echo e(__('transponder.branch')); ?></label>
                                                    <p id="phone-number" class="form-control-plaintext mb-0"><?php echo e($transponder->branch->name); ?></p>
                                                </div>

                                                <div class="col-md-3 d-flex align-items-center text-nowrap" style="margin-right: 128px;">
                                                    <label for="phone-number" class="col-form-label mr-2"><?php echo e(__('transponder.driver')); ?></label>
                                                    <p id="phone-number" class="form-control-plaintext mb-0"><?php echo e($transponder->driver->name); ?></p>
                                                </div>
                                            </div>

                                            <div class="form-group row  align-items-center">
                                                <!-- Identity Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="identity-number" class="col-form-label mr-2"><?php echo e(__('transponder.notes')); ?></label>
                                                    <p id="identity-number" class="form-control-plaintext mb-0"><?php echo e($transponder->note); ?></p>
                                                </div>

                                            </div>



                                            <?php echo $__env->make('admin.crud.technical-car._technical-status-show', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                                            <div class="text-center">
                                                <a href="<?php echo e(route('dashboard.transponders.index')); ?>" class="btn btn-primary waves-effect waves-light"><?php echo e(__('transponder.back_to_table')); ?></a>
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

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\golden_hiring_cars\resources\views/admin/crud/transponder/_show.blade.php ENDPATH**/ ?>