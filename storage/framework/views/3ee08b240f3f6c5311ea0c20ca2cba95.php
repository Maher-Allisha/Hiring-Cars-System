<?php $__env->startSection('content'); ?>

    <style>
        /* Hide the default radio button */
        .hidden-radio {
            display: none;
        }

        /* Styling the label to act as the custom radio button */
        .radio-label {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 38px; /* Match input field height */
            border: 1px solid #ced4da; /* Match input field border */
            border-radius: 4px; /* Rounded corners */
            background-color: white; /* Default background color */
            color: #000; /* Default text color */
            font-size: 16px; /* Text size */
            transition: all 0.3s ease; /* Smooth transition for hover and click effects */
        }

        /* Hover effect */
        .radio-label:hover {
            cursor: pointer;
            border-color: rgba(0, 123, 255, 0.8); /* Slightly darker blue border */
        }

        /* Change color and text when the radio button is checked */
        .hidden-radio:checked + .radio-label {
            background-color: #cce5ff; /* Light blue background */
            color: #000; /* Text color remains black */
            border-color: #007bff; /* Blue border */
            font-weight: bold;
        }

        /* Optional: Align the radio container */
        #toggleDailyLimitContainer {
            width: 100%;
            display: inline-block;
        }



    </style>
    <div class="content">
        <div class="container-fluid">
            <?php if (isset($component)) { $__componentOriginalff09156f73c896030ee75284e9b2c466 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalff09156f73c896030ee75284e9b2c466 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.nav','data' => ['title' => ''.e(__('vehicle_rent.add_vehicle')).'','search' => '','route' => '','import' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('nav'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e(__('vehicle_rent.add_vehicle')).'','search' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'import' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('')]); ?>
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
                            <form action="<?php echo e(route('dashboard.rents.store')); ?>" method="POST" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>

                                <div class="form-group row">
                                    <?php if (isset($component)) { $__componentOriginal686f2f21a359c305889d07739e4d164e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal686f2f21a359c305889d07739e4d164e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.select-2','data' => ['name' => 'user_id','options' => $agents,'label' => 'عميل','addNewRoute' => ''.e(route('dashboard.users.create')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('select-2'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'user_id','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($agents),'label' => 'عميل','addNewRoute' => ''.e(route('dashboard.users.create')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal686f2f21a359c305889d07739e4d164e)): ?>
<?php $attributes = $__attributesOriginal686f2f21a359c305889d07739e4d164e; ?>
<?php unset($__attributesOriginal686f2f21a359c305889d07739e4d164e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal686f2f21a359c305889d07739e4d164e)): ?>
<?php $component = $__componentOriginal686f2f21a359c305889d07739e4d164e; ?>
<?php unset($__componentOriginal686f2f21a359c305889d07739e4d164e); ?>
<?php endif; ?>
                                    <?php if (isset($component)) { $__componentOriginal686f2f21a359c305889d07739e4d164e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal686f2f21a359c305889d07739e4d164e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.select-2','data' => ['name' => 'driver_id','options' => $drivers,'label' => 'سائق','addNewRoute' => ''.e(route('dashboard.drivers.create')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('select-2'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'driver_id','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($drivers),'label' => 'سائق','addNewRoute' => ''.e(route('dashboard.drivers.create')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal686f2f21a359c305889d07739e4d164e)): ?>
<?php $attributes = $__attributesOriginal686f2f21a359c305889d07739e4d164e; ?>
<?php unset($__attributesOriginal686f2f21a359c305889d07739e4d164e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal686f2f21a359c305889d07739e4d164e)): ?>
<?php $component = $__componentOriginal686f2f21a359c305889d07739e4d164e; ?>
<?php unset($__componentOriginal686f2f21a359c305889d07739e4d164e); ?>
<?php endif; ?>
                                    <?php if (isset($component)) { $__componentOriginalb1f112c5590ae8f977e0879732bfa060 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb1f112c5590ae8f977e0879732bfa060 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.select-multi-2','data' => ['name' => 'accessories','options' => $accessories,'label' => 'اكسسوار','addNewRoute' => ''.e(route('dashboard.accessories.create')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('select-multi-2'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'accessories','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($accessories),'label' => 'اكسسوار','addNewRoute' => ''.e(route('dashboard.accessories.create')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb1f112c5590ae8f977e0879732bfa060)): ?>
<?php $attributes = $__attributesOriginalb1f112c5590ae8f977e0879732bfa060; ?>
<?php unset($__attributesOriginalb1f112c5590ae8f977e0879732bfa060); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb1f112c5590ae8f977e0879732bfa060)): ?>
<?php $component = $__componentOriginalb1f112c5590ae8f977e0879732bfa060; ?>
<?php unset($__componentOriginalb1f112c5590ae8f977e0879732bfa060); ?>
<?php endif; ?>
                                </div>

                                <!-- New Checkbox for Lease-to-Own -->
                                <div class="form-group mt-4" style="margin-top: 20px; margin-bottom: 20px;">
                                    <div class="form-check">
                                        <input  type="checkbox" class="form-check-input custom-checkbox" id="leaseToOwn" name="lease_to_own" style="width: 18px; height: 24px;"
                                                <?php echo e(old('lease_to_own') ? 'checked' : ''); ?>>
                                    </div>
                                    <label for="leaseToOwn" class="col-form-label" style="margin-right: 25px;">إيجار منتهي بالتمليك</label>
                                </div>

                                <!-- Conditional Fields -->
                                <div id="conditionalFields" style="display: none;">
                                    <div class="form-group row">
                                        <?php if (isset($component)) { $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['attribute' => 'col-sm-4','label' => 'آلية الدفع :','type' => 'type','name' => 'payment_mechanism','value' => '','placeholder' => 'ادخل آلية الدفع ']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attribute' => 'col-sm-4','label' => 'آلية الدفع :','type' => 'type','name' => 'payment_mechanism','value' => '','placeholder' => 'ادخل آلية الدفع ']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $attributes = $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $component = $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>

                                        <?php if (isset($component)) { $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['attribute' => 'col-sm-4','label' => 'عدد الأقساط :','type' => 'type','name' => 'number_of_installments','value' => '','placeholder' => 'ادخل عدد الأقساط ']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attribute' => 'col-sm-4','label' => 'عدد الأقساط :','type' => 'type','name' => 'number_of_installments','value' => '','placeholder' => 'ادخل عدد الأقساط ']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $attributes = $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $component = $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
                                        <?php if (isset($component)) { $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['attribute' => 'col-sm-4','label' => 'مبلغ القسط :','type' => 'type','name' => 'instalment_amount','value' => '','placeholder' => 'ادخل مبلغ القسط ']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attribute' => 'col-sm-4','label' => 'مبلغ القسط :','type' => 'type','name' => 'instalment_amount','value' => '','placeholder' => 'ادخل مبلغ القسط ']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $attributes = $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $component = $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
                                    </div>
                                </div>

                                <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">

                                <div class="form-group row">
                                    <!-- Start Date -->
                                    <div class="col-sm-4">
                                        <label for="start_rent_date" class="col-form-label"><?php echo e(__('vehicle_rent.start_rent_date')); ?>:</label>
                                        <input name="start_rent_date" id="start_rent_date"
                                               value="<?php echo e(old('start_rent_date')); ?>"
                                               class="form-control <?php $__errorArgs = ['start_rent_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               type="date" placeholder="<?php echo e(__('vehicle_rent.start_rent_date')); ?>">
                                        <?php $__errorArgs = ['start_rent_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="invalid-feedback" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                        </span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <!-- End Date -->
                                    <div class="col-sm-4">
                                        <label for="expired_rent_date" class="col-form-label"><?php echo e(__('vehicle_rent.expired_rent_date')); ?>:</label>
                                        <input name="expired_rent_date" id="expired_rent_date"
                                               value="<?php echo e(old('expired_rent_date')); ?>"
                                               class="form-control <?php $__errorArgs = ['expired_rent_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               type="date" placeholder="<?php echo e(__('vehicle_rent.expired_rent_date')); ?>">
                                        <?php $__errorArgs = ['expired_rent_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="invalid-feedback" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                        </span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <!-- Number of Days -->
                                    <div class="col-sm-4">
                                        <label for="rent_day_number" class="col-form-label"><?php echo e(__('vehicle_rent.rent_day_number')); ?>:</label>
                                        <input name="rent_day_number" id="rent_day_number"
                                               value="<?php echo e(old('rent_day_number')); ?>"
                                               class="form-control <?php $__errorArgs = ['rent_day_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               type="number" placeholder="<?php echo e(__('vehicle_rent.rent_day_number')); ?>">
                                        <?php $__errorArgs = ['rent_day_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="invalid-feedback" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                        </span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-4">
                                        <label for="example-text-input" class="col-form-label col-sm-10"><?php echo e(__('vehicle_rent.select_car')); ?>:</label> <!-- Adjusted label text -->

                                        
                                        <select class="js-single-single" name="car_id" style="width: 100%;">
                                            <option style="background: #0c5460" ><?php echo e(__('vehicle_rent.choose_a_vehicle')); ?></option>
                                            <?php $__currentLoopData = $cars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($car->id); ?>" data-details="<?php echo e(json_encode($car)); ?>"><?php echo e($car->plate_number); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <option style="background: #0c5460" value="addNew">إضافة سيارة</option>
                                        </select>
                                        <?php $__errorArgs = ['car_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="invalid-feedback" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                        </span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>



                                    </div>

                                    <div class="col-sm-4">
                                        <label for="price_before_tax" class="col-form-label"><?php echo e(__('vehicle_rent.price_before_tax')); ?>:</label>
                                        <input name="price_before_tax" id="price_before_tax"
                                               value="<?php echo e(old('price_before_tax')); ?>"
                                               class="form-control <?php $__errorArgs = ['price_before_tax'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               type="text" placeholder="<?php echo e(__('vehicle_rent.price_before_tax')); ?>">
                                        <?php $__errorArgs = ['price_before_tax'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="invalid-feedback" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                        </span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                                        <div id="priceBeforeTaxDetails"></div>
                                    </div>

                                    <div class="col-sm-4">
                                        <label for="price_after_tax" class="col-form-label"><?php echo e(__('vehicle_rent.price_after_tax')); ?>:</label>
                                        <input name="price_after_tax" id="price_after_tax"
                                               value="<?php echo e(old('price_after_tax')); ?>"
                                               class="form-control <?php $__errorArgs = ['price_after_tax'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               type="text" placeholder="<?php echo e(__('vehicle_rent.price_after_tax')); ?>" onfocus="this.blur()" style="background-color: #f0f0f0;">
                                        <?php $__errorArgs = ['price_after_tax'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="invalid-feedback" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                        </span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <?php if (isset($component)) { $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['attribute' => 'col-sm-4','id' => 'additional_hourly_rate','label' => ''.e(__('vehicle_rent.additional_hourly_rate')).'','type' => 'type','name' => 'additional_hourly_rate','value' => ''.e(old('additional_hourly_rate')).'','placeholder' => ''.e(__('vehicle_rent.additional_hourly_rate')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attribute' => 'col-sm-4','id' => 'additional_hourly_rate','label' => ''.e(__('vehicle_rent.additional_hourly_rate')).'','type' => 'type','name' => 'additional_hourly_rate','value' => ''.e(old('additional_hourly_rate')).'','placeholder' => ''.e(__('vehicle_rent.additional_hourly_rate')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $attributes = $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $component = $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
                                    <?php if (isset($component)) { $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['attribute' => 'col-sm-4','id' => 'additional_price_per_kilometer','label' => ''.e(__('vehicle_rent.additional_price_per_kilometer')).'','type' => 'type','name' => 'additional_price_per_kilometer','value' => ''.e(old('additional_price_per_kilometer')).'','placeholder' => ''.e(__('vehicle_rent.additional_price_per_kilometer')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attribute' => 'col-sm-4','id' => 'additional_price_per_kilometer','label' => ''.e(__('vehicle_rent.additional_price_per_kilometer')).'','type' => 'type','name' => 'additional_price_per_kilometer','value' => ''.e(old('additional_price_per_kilometer')).'','placeholder' => ''.e(__('vehicle_rent.additional_price_per_kilometer')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $attributes = $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $component = $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
                                    <?php if (isset($component)) { $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['attribute' => 'col-sm-4','id' => 'extra_hours','label' => ''.e(__('vehicle_rent.extra_hours')).'','type' => 'type','name' => 'extra_hours','value' => ''.e(old('extra_hours')).'','placeholder' => ''.e(__('vehicle_rent.extra_hours')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attribute' => 'col-sm-4','id' => 'extra_hours','label' => ''.e(__('vehicle_rent.extra_hours')).'','type' => 'type','name' => 'extra_hours','value' => ''.e(old('extra_hours')).'','placeholder' => ''.e(__('vehicle_rent.extra_hours')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $attributes = $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $component = $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
                                </div>

                                <div class="form-group row">

                                    <div class="col-sm-4">
                                        <label for="toggleDailyLimit" class="col-form-label">
                                            <?php echo e(__('vehicle_rent.open_daily_limit_for_km')); ?>

                                        </label>
                                        <div class="custom-radio-box" id="toggleDailyLimitContainer">
                                            <input type="radio" name="open_daily_limit_for_km" id="toggleDailyLimit" value="open"
                                                   class="hidden-radio"
                                                    <?php echo e(old('open_daily_limit_for_km') === 'open' ? 'checked' : ''); ?>>
                                            <label for="toggleDailyLimit" class="radio-label">مفتوح</label>
                                        </div>
                                    </div>

                                    <div class="col-sm-8" id="dailyLimitField"
                                         style="<?php echo e(old('open_daily_limit_for_km') === 'open' ? 'display:none;' : ''); ?>">
                                        <label for="daily_limit_for_km" class="col-form-label">
                                            <br>
                                        </label>
                                        <br>
                                        <input name="daily_limit_for_km" id="daily_limit_for_km"
                                               value="<?php echo e(old('daily_limit_for_km')); ?>"
                                               class="form-control <?php $__errorArgs = ['daily_limit_for_km'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               type="text" placeholder="<?php echo e(__('vehicle_rent.daily_limit_for_km')); ?>">
                                        <?php $__errorArgs = ['daily_limit_for_km'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <span class="invalid-feedback" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                        </span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                </div>




                                <?php echo $__env->make('admin.crud.technical-car._technical-status-add', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">تأكيد</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- end col -->
    </div>


    <script>

        // $(document).ready(function () {
        //     // Toggle visibility of daily_limit_for_km input on radio button click
        //     $('#toggleDailyLimit').click(function () {
        //         $('#dailyLimitField').toggle(); // Toggle visibility
        //     });
        //
        //     // Ensure field is visible by default
        //     $('#dailyLimitField').show();
        // });

        $(document).ready(function () {
            $('#toggleDailyLimit').click(function () {
                // Toggle visibility of the input field
                $('#dailyLimitField').toggle();

                // Toggle the background color of the button
                let label = $(this).next('.radio-label');
                if ($('#dailyLimitField').is(':visible')) {
                    label.css('background-color', 'white'); // Change to white
                } else {
                    label.css('background-color', '#305d9b'); // Change to blue
                }
            });
        });

        $(document).ready(function () {
            // Initialize vehicle rates variables (fetched via AJAX later)
            let rentDaily = 0, rentWeekly = 0, rentMonthly = 0;

            let additionalHourlyRate, additionalPricePerKilometer, dailyLimitForKm, extraHours ;

            // Set the rental start date to today's date in yyyy-mm-dd format
            const today = new Date();
            const todayStr = today.toISOString().split('T')[0];
            $('#start_rent_date').val(todayStr);

            // When the user enters the number of rental days, calculate the expired date accordingly.
            $('#rent_day_number').on('input', function () {
                const rentalDays = parseInt($(this).val());
                if (!isNaN(rentalDays) && rentalDays > 0) {
                    // Create a new Date object based on the start date and add the number of days.
                    let startDate = new Date($('#start_rent_date').val());
                    let endDate = new Date(startDate);
                    endDate.setDate(startDate.getDate() + rentalDays);
                    // Format the end date as yyyy-mm-dd
                    const endDateStr = endDate.toISOString().split('T')[0];
                    $('#expired_rent_date').val(endDateStr);
                    calculatePriceBeforeTax();
                } else {
                    $('#expired_rent_date').val('');
                    $('#price_before_tax').val('');
                    $('#price_after_tax').val('');
                }
            });

            function calculateAccessoryTotal() {
                let totalAccessoryPrice = 0;
                $(".js-multiple option:selected").each(function () {
                    let accessoryPrice = parseFloat($(this).data("price")) || 0;
                    totalAccessoryPrice += accessoryPrice;
                });
                return totalAccessoryPrice;
            }

            // Calculate Price Before Tax based on the rental days.
            function calculatePriceBeforeTax() {

                const rentDays = parseInt($('#rent_day_number').val());
                if (isNaN(rentDays) || rentDays <= 0) {
                    $('#price_before_tax').val('');
                    calculatePriceAfterTax();
                    return;
                }

                // Get total price of selected accessories
                const totalAccessoryPrice = calculateAccessoryTotal();

                if (rentDays <= 0) {
                    $('#price_before_tax').val('');
                    calculatePriceAfterTax();
                    return;
                }

                const totalPriceBeforeTax = (rentDays * rentDaily) + totalAccessoryPrice;

                // Update the input field
                $('#price_before_tax').val(totalPriceBeforeTax.toFixed(2));

                // Update the price after tax
                calculatePriceAfterTax();

                /*
                   Note: The following logic decomposes the rental period into months, weeks, and days.
                   The calculation assumes a "month" is 30 days and a "week" is 7 days.
                   If you need to adjust the calculation to account for the actual number of days in each calendar month
                   (including differentiating between months with 30 days, 31 days, and February with 28/29 days), you would
                   need to iterate day by day or by month boundaries based on the start date.

                   For a simple approach that leverages the JavaScript Date arithmetic (which naturally accounts for month lengths),
                   you might consider a more dynamic calculation. However, below we keep the original structure.
                */
                // const months = Math.floor(rentDays / 30);
                // const remainingDaysAfterMonths = rentDays % 30;
                // const weeks = Math.floor(remainingDaysAfterMonths / 7);
                // const remainingDays = remainingDaysAfterMonths % 7;

                // Compute total price before tax
                // const totalPriceBeforeTax = (rentDays * rentDaily) + totalAccessoryPrice;
                    // (months * rentMonthly) +
                    // (weeks * rentWeekly) +
                    // (remainingDays * rentDaily);

                // $('#price_before_tax').val(totalPriceBeforeTax.toFixed(2));
                // calculatePriceAfterTax();
            }

            // Calculate Price After Tax (adding a fixed 15% tax)
            function calculatePriceAfterTax() {
                const priceBeforeTax = parseFloat($('#price_before_tax').val()) || 0;
                const taxPercentage = 15; // 15% tax
                const taxAmount = (priceBeforeTax * taxPercentage) / 100;
                const priceAfterTax = priceBeforeTax + taxAmount;
                $('#price_after_tax').val(priceAfterTax.toFixed(2));
            }
            //  Automatically update calculations when rental days change
            $('#rent_day_number').on('input', calculatePriceBeforeTax);

            //  Automatically update calculations when accessories are selected/deselected
            $('.js-multiple').on('change', calculatePriceBeforeTax);

            // Update and display additional values in the form (if fields exist)
            // function displayValues() {
            //     // $('#additional_hourly_rate').val(additionalHourlyRate);
            //     // $('#additional_price_per_kilometer').val(additionalPricePerKilometer);
            //     // $('#daily_limit_for_km').val(dailyLimitForKm);
            //     // $('#extra_hours').val(extraHours);
            //
            //
            //     // $('#fuel_type').val(fuelType);
            //     // $('#oil_type').val(oilType);
            //     // $('#meter_reading').val(meterReading);
            //     // $('#reflective_triangle_availability').val(reflectiveTriangleAvailability);
            //     // $('#fire_extinguisher_availability').val(fireExtinguisherAvailability);
            //     // $('#interior_screen_status').val(interiorScreenStatus);
            //     // $('#interior_upholstery_status').val(interiorUpholsteryStatus);
            //     // $('#tire_status').val(tireStatus);
            //     // $('#first_aid_kit_status').val(firstAidKitStatus);
            //     // $('#amount_of_fuel_available').val(amountOfFuelAvailable);
            //     // $('#recall_date').val(recallDate);
            //     // $('#oil_change_date').val(oilChangeDate);
            //     // $('#air_status').val(airStatus);
            //     // $('#radio_recorder_status').val(radioRecorderStatus);
            //     // $('#speedometer_status').val(speedometerStatus);
            //     // $('#cover_equipment').val(coverEquipment);
            //     // $('#spare_wheel_status').val(spareWheelStatus);
            //     // $('#key_status').val(keyStatus);
            // }

            // Fetch car details via AJAX and update rate variables

            function fetchCarDetails(carId) {
                $.ajax({
                    url: "<?php echo e(route('dashboard.cars.details')); ?>",
                    type: "GET",
                    data: { car_id: carId },
                    success: function (response)
                    {
                        // **Display images correctly**

                        //
                        // if (response.error) {
                        //     alert(response.error);
                        //     return;
                        // }
                        let car = response.car;
                        let vehicleCheckRecord = response.vehicleCheckRecord;
                        let images = response.images;


                        let imageContainer = $("#image-preview");
                        imageContainer.empty(); // Clear previous images

                        // if (vehicleCheckRecordImages.length > 0) {
                        //     response.images.forEach(imgUrl =>
                        //     {
                        //         imageContainer.append(`<img src="${imgUrl}" alt="Car Image" class="img-thumbnail" style="max-width: 150px; margin: 5px;">`);
                        //     });
                        // } else {
                        //     imageContainer.append(`<p>No images available.</p>`);
                        // }
                        // if (images && images.length > 0) {
                        //     images.forEach(image => {
                        //         imageContainer.append(`
                        //                 <img src="${image.url}" alt="Car Image" class="img-thumbnail" style="max-width: 150px; margin: 5px;">
                        //                 <button type="button" class="btn btn-danger ml-2 delete-image-insurance-photo" data-photo-id="${image.id}">
                        //                     Delete
                        //                 </button> `);
                        //     });
                        // } else {
                        //     imageContainer.append(`<p>No images available.</p>`);
                        // }
                        if (images.length > 0) {
                            response.images.forEach(imageObj => {
                                // imageObj is expected to be an object with both "id" and "url"
                                imageContainer.append(`
                                    <div class="image-wrapper" data-image-id="${imageObj.id}">
                                        <img src="${imageObj.url}" alt="Car Image" class="img-thumbnail" style="max-width: 150px; margin: 5px;">
                                        <button type="button" class="btn btn-danger ml-2 delete-image-insurance-photo" data-photo-id="${imageObj.id}" data-car-id="${car.id}">
                                            Delete
                                        </button>
                                    </div>
                                `);
                            });
                        } else {
                            imageContainer.append(`<p>No images available.</p>`);
                        }


                        let technicalStatusId = vehicleCheckRecord.technical_status_id;
                        // $(".js-single").val(technicalStatusId).trigger('change');
                        $(".technical_status_id").val(technicalStatusId).trigger('change');

                        displayCarDetails(car);
                        displayPriceBeforeTaxDetails(car);
                        rentDaily = car.rent_daily;
                        rentWeekly = car.rent_weekly;
                        rentMonthly = car.rent_monthly;

                        $('#additional_hourly_rate').val(car.additional_hourly_rate);
                        $('#additional_price_per_kilometer').val(car.additional_price_per_kilometer);
                        $('#daily_limit_for_km').val(car.daily_limit_for_km);
                        $('#extra_hours').val(car.extra_hours);

                        $('#fuel_type').val(vehicleCheckRecord.fuel_type);
                        $('#oil_type').val(vehicleCheckRecord.oil_type);
                        $('#meter_reading').val(vehicleCheckRecord.meter_reading);
                        $('#reflective_triangle_availability').val(vehicleCheckRecord.reflective_triangle_availability);
                        $('#fire_extinguisher_availability').val(vehicleCheckRecord.fire_extinguisher_availability);
                        $('#interior_screen_status').val(vehicleCheckRecord.interior_screen_status);
                        $('#interior_upholstery_status').val(vehicleCheckRecord.interior_upholstery_status);
                        $('#tire_status').val(vehicleCheckRecord.tire_status);
                        $('#first_aid_kit_status').val(vehicleCheckRecord.first_aid_kit_status);
                        $('#amount_of_fuel_available').val(vehicleCheckRecord.amount_of_fuel_available);
                        $('#recall_date').val(vehicleCheckRecord.recall_date);
                        $('#oil_change_date').val(vehicleCheckRecord.oil_change_date);
                        $('#air_status').val(vehicleCheckRecord.air_status);
                        $('#radio_recorder_status').val(vehicleCheckRecord.radio_recorder_status);
                        $('#speedometer_status').val(vehicleCheckRecord.speedometer_status);
                        $('#cover_equipment').val(vehicleCheckRecord.cover_equipment);
                        $('#spare_wheel_status').val(vehicleCheckRecord.spare_wheel_status);
                        $('#key_status').val(vehicleCheckRecord.key_status);

                        $('#exit_counter').val(vehicleCheckRecord.exit_counter);
                        $('#note_one').val(vehicleCheckRecord.note_one);
                        $('#note_two').val(vehicleCheckRecord.note_two);
                        $('#technical_status_id').val(vehicleCheckRecord.technical_status_id);

                        // additionalHourlyRate = car.additional_hourly_rate;
                        // additionalPricePerKilometer = car.additional_price_per_kilometer;
                        // dailyLimitForKm = car.daily_limit_for_km;
                        // extraHours = car.extra_hours;

                        // fuelType = vehicleCheckRecord.fuel_type;
                        // oilType = vehicleCheckRecord.oil_type;
                        // meterReading = vehicleCheckRecord.meter_reading;
                        // reflectiveTriangleAvailability = vehicleCheckRecord.reflective_triangle_availability;
                        // fireExtinguisherAvailability = vehicleCheckRecord.fire_extinguisher_availability;
                        // interiorScreenStatus = vehicleCheckRecord.interior_screen_status;
                        // interiorUpholsteryStatus = vehicleCheckRecord.interior_upholstery_status;
                        // tireStatus = vehicleCheckRecord.tire_status;
                        // firstAidKitStatus = vehicleCheckRecord.first_aid_kit_status;
                        // amountOfFuelAvailable = vehicleCheckRecord.amount_of_fuel_available;
                        // recallDate = vehicleCheckRecord.recall_date;
                        // oilChangeDate = vehicleCheckRecord.oil_change_date;
                        // airStatus = vehicleCheckRecord.air_status;
                        // radioRecorderStatus = vehicleCheckRecord.radio_recorder_status;
                        // speedometerStatus = vehicleCheckRecord.speedometer_status;
                        // coverEquipment = vehicleCheckRecord.cover_equipment;
                        // spareWheelStatus = vehicleCheckRecord.spare_wheel_status;
                        // keyStatus = vehicleCheckRecord.key_status;

                        calculatePriceBeforeTax();
                        // displayValues();
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            }
            // When a vehicle is selected, fetch its details.
            $('.js-single-single').on('change', function () {
                const carId = $(this).val();
                if (carId !== 'addNew') {
                    fetchCarDetails(carId);
                }
            });

            // Display car details in a dedicated div
            function displayCarDetails(carDetails) {
                const detailsHtml = `
            <p>السعر اليومي: ${carDetails.rent_daily}</p>
            <p>السعر الأسبوعي: ${carDetails.rent_weekly}</p>
            <p>السعر الشهري: ${carDetails.rent_monthly}</p>
            <p>الحد الأدنى للإيجار: ${carDetails.minimum_rent}</p>`;
                $('#carDetails').html(detailsHtml);
            }

            function displayPriceBeforeTaxDetails(priceBeforeTaxDetails) {
                function updateDetails() {
                    let detailsHtml = '<p><strong>تفاصيل الاكسسوارات:</strong></p>';
                    let totalAccessoryPrice = 0;

                    $(".js-multiple option:selected").each(function () {
                        let accessoryName = $(this).text(); // Get accessory name
                        let accessoryPrice = parseFloat($(this).data("price")) || 0; // Get accessory price
                        totalAccessoryPrice += accessoryPrice;

                        detailsHtml += `<p>${accessoryName}: ${accessoryPrice} </p>`;
                    });

                    if (totalAccessoryPrice === 0) {
                        detailsHtml += '<p>لا يوجد اكسسوارات</p>';
                    }

                    // Get rental days and calculate total rent
                    let rentalDays = parseInt($('#rent_day_number').val()) || 0;
                    let totalRentByDay = rentalDays * priceBeforeTaxDetails.rent_daily;

                    // Display the total price of accessories
                    detailsHtml += `<p><strong>إجمالي سعر الاكسسوارات:</strong> ${totalAccessoryPrice}</p>`;

                    // Display the daily rent price and total rent
                    detailsHtml += `<p><strong>السعر اليومي:</strong> ${priceBeforeTaxDetails.rent_daily}</p>`;
                    detailsHtml += `<p><strong>كلفة الإيجار:</strong> ${totalRentByDay}</p>`;

                    $('#priceBeforeTaxDetails').html(detailsHtml);
                }

                // Initial call to display details
                updateDetails();

                // Update rent details dynamically when the user changes rental days
                $('#rent_day_number').on('input', updateDetails);
                $('.js-multiple').on('change', updateDetails);
            }

            // Display car details in a dedicated div
            // function displayPriceBeforeTaxDetails(priceBeforeTaxDetails) {
            //     const detailsHtml = `
            // <p>سعر الاكسسوارات: ${calculateAccessoryTotal()}</p>
            // <p>الحد الأدنى للإيجار: ${priceBeforeTaxDetails.minimum_rent}</p>`;
            //     $('#priceBeforeTaxDetails').html(detailsHtml);
            // }
        });

        $(document).ready(function(){
            // Use event delegation in case the delete buttons are dynamically added
            $(document).on('click', '.delete-image-insurance-photo', function(event){
                event.preventDefault();  // Prevent default button behavior

                var photoID = $(this).data('photo-id');
                var imageWrapper = $(this).closest('.image-wrapper'); // Locate the parent container

                if (confirm("Are you sure you want to delete this image?")) {
                    $.ajax({
                        url: "<?php echo e(route('dashboard.cars.technical_photo')); ?>", // Adjust this route if necessary
                        method: 'POST',
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            photo_id: photoID
                        },
                        success: function(response){
                            // Optionally, remove the image from the DOM instead of reloading the page
                            // location.reload();
                            imageWrapper.remove();
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        });

        
        
        

        
        
        

        
        
        
        
        

        
        
        

        
        

        
        
        
        
        

        
        

        
        
        

        
        
        
        
        
        
        
        


        

        
        
        
        

        
        
        
        
        
        

        
        
        

        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        

        
        
        
        
        
        
        
        
        

        
        
        
        

        
        
        
        
        
        

        
        
        
        

        
        
        

        
        

        
        
        
        
        
        

        
        
        
        
        
        

        
        
        
        
        
        
        
        
        
        

        $(document).ready(function () {
            // Handle the lease-to-own checkbox
            $('#leaseToOwn').change(function () {
                toggleConditionalFields();
            });

            // Check the old checkbox state and toggle fields on page load
            if ($('#leaseToOwn').is(':checked')) {
                $('#conditionalFields').show();
            }


            $('.js-single-single').select2();
            $(".js-single-single").change(function () {
                var selectedValue = $(this).val();
                if (selectedValue === "addNew") {
                    window.location.href = "<?php echo e(route('dashboard.cars.create')); ?>";
                }
            });
        });

        function toggleConditionalFields() {
            if ($('#leaseToOwn').is(':checked')) {
                $('#conditionalFields').show();
            } else {
                $('#conditionalFields').hide();
                $('#conditionalFields').find('input').val('');
            }
        }
    </script>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <script src="<?php echo e(asset('assets/js/select2.min.js')); ?>"></script>
<?php $__env->stopSection(); ?>





































<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\Golden Company Project\golden_hiring_cars\resources\views/admin/crud/vehicle-rent/_create.blade.php ENDPATH**/ ?>