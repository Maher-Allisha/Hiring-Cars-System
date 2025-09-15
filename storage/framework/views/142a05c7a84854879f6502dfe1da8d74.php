<?php $__env->startSection('content'); ?>
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <?php if (isset($component)) { $__componentOriginalff09156f73c896030ee75284e9b2c466 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalff09156f73c896030ee75284e9b2c466 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.nav','data' => ['title' => ''.e(__('car.table_title')).'','search' => $search,'route' => $route,'permission' => $permission,'add' => ''.e(__('car.add_car')).'','import' => $import]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('nav'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e(__('car.table_title')).'','search' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($search),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($route),'permission' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($permission),'add' => ''.e(__('car.add_car')).'','import' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($import)]); ?>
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

            <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $attributes = $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $component = $__componentOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                <tr>
                                    <th><?php echo e(__('car.car_number')); ?></th>
                                    <th><?php echo e(__('car.plate_number')); ?></th>
                                    <th><?php echo e(__('car.chassis_number')); ?></th>
                                    <th><?php echo e(__('car.serial_number')); ?></th>
                                    <th><?php echo e(__('car.status')); ?></th>
                                    <th><?php echo e(__('car.purchase_date')); ?></th>
                                    <th><?php echo e(__('car.actions')); ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if($cars->isEmpty()): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <p style="font-size: 20px"><?php echo e(__('car.no_data')); ?></p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php
                                        $counter = ($cars->currentPage() - 1) * $cars->perPage() + 1;
                                    ?>
                                    <?php $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($counter); ?></td>
                                            <td><?php echo e($car->plate_number); ?></td>
                                            <td><?php echo e($car->vehicle_chassis_number); ?></td>
                                            <td><?php echo e($car->car_serial_number); ?></td>
                                            <td><?php echo e($car->getMaterialAttribute($car->status)); ?></td>
                                            <td><?php echo e($car->the_date_of_purchase); ?></td>
                                            <td>
                                                <form id="delete-form-<?php echo e($car->id); ?>" method="POST" action="<?php echo e(route('dashboard.cars.destroy',$car->id)); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>

                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit_vehicle')): ?>
                                                    <a href="<?php echo e(route('dashboard.cars.edit' ,$car->id )); ?>" class="btn btn-info" style="border: none"><?php echo e(__('car.edit')); ?></a>
                                                    <?php endif; ?>
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('show_vehicle')): ?>
                                                    <a href="<?php echo e(route('dashboard.cars.show' ,$car->id )); ?>" class="btn btn-warning" style="border: none"><?php echo e(__('car.show')); ?></a>
                                                    <?php endif; ?>
                                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete_vehicle')): ?>
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete(<?php echo e($car->id); ?>)" ><?php echo e(__('car.delete')); ?></button>
                                                    <?php endif; ?>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php
                                            $counter++;
                                        ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
                            <?php echo e($cars->onEachSide(5)->links()); ?>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div> <!-- container-fluid -->
    </div> <!-- content -->

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: '<?php echo e(__("car.confirm_delete_title")); ?>',
                text: '<?php echo e(__("car.confirm_delete_text")); ?>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '<?php echo e(__("car.confirm_delete_yes")); ?>',
                cancelButtonText: '<?php echo e(__("car.cancel")); ?>'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\golden_hiring_cars\resources\views/admin/crud/car/_table.blade.php ENDPATH**/ ?>