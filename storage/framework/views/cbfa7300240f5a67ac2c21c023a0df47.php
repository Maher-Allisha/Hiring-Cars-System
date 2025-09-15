<?php $__env->startSection('content'); ?>


    <div class="content">
        <div class="container-fluid">
            <?php if (isset($component)) { $__componentOriginalff09156f73c896030ee75284e9b2c466 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalff09156f73c896030ee75284e9b2c466 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.nav','data' => ['title' => 'تأكيد التفاصيل','search' => '','route' => '','import' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('nav'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'تأكيد التفاصيل','search' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'route' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'import' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('')]); ?>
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
                            <hr style="color: navy; size: 3px">
                                        <form action="<?php echo e(route('dashboard.rent.confirm.store')); ?>" method="POST" enctype="multipart/form-data">
                                            <?php echo csrf_field(); ?>

                                            <label for="car_id" style="font-size: 18px;" class="col-form-label col-sm">تفاصيل العميل</label>
                                            <div class="form-group row  align-items-center">
                                                <!-- Client Name -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="client-name" class="col-form-label mr-2">اسم العميل:</label>
                                                    <p id="client-name" class="form-control-plaintext mb-0"><?php echo e($user->name); ?></p>
                                                </div>

                                                <!-- Identity Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap">
                                                    <label for="identity-number" class="col-form-label mr-2">رقم الهوية:</label>
                                                    <p id="identity-number" class="form-control-plaintext mb-0"><?php echo e($user->identity_number); ?></p>
                                                </div>

                                                <!-- Phone Number -->
                                                <div class="col-md-3 d-flex align-items-center text-nowrap" style="margin-left: -110px;">
                                                    <label for="phone-number" class="col-form-label mr-2">رقم الهاتف:</label>
                                                    <p id="phone-number" class="form-control-plaintext mb-0"><?php echo e($user->phone_number); ?></p>
                                                </div>
                                            </div>

                                            <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">

                                            <label for="car_id" style="font-size: 18px;" class="col-form-label col-sm">تفاصيل المركبة</label>
                                            <div class="form-group row  align-items-center">
                                                <!-- Plate Number -->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap">
                                                    <label for="plate-number" class="col-form-label mr-2">رقم اللوحة:</label>
                                                    <p id="plate-number" class="form-control-plaintext mb-0"><?php echo e($car->plate_number); ?></p>
                                                </div>

                                                <!-- Manufacturer Company Name -->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap">
                                                    <label for="manufacturer-name" class="col-form-label mr-2">اسم الشركة المصنعة:</label>
                                                    <p id="manufacturer-name" class="form-control-plaintext mb-0"><?php echo e($car->ManufacturerCompany->name); ?></p>
                                                </div>

                                                <!-- Model Name -->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap" style="margin-right: 70px;">
                                                    <label for="model-name" class="col-form-label mr-2">اسم الموديل:</label>
                                                    <p id="model-name" class="form-control-plaintext mb-0"><?php echo e($car->carModel->name); ?></p>
                                                </div>

                                                <!-- Exit Counter-->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap" style="margin-left: -350px;">
                                                    <label for="model-name" class="col-form-label mr-2">عداد الخروج :</label>
                                                    <p id="model-name" class="form-control-plaintext mb-0"><?php echo e($car->vehicleCheckRecord->exit_counter); ?></p>
                                                </div>
                                            </div>
                                            <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">

                                            <label for="car_id" style="font-size: 18px;" class="col-form-label col-sm"><?php echo e(__('vehicle_rent.financial_details')); ?></label>
                                            <div class="form-group row  align-items-center">
                                                <!-- Model Name -->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap">
                                                    <label for="model-name" class="col-form-label mr-2"><?php echo e(__('vehicle_rent.price_before_tax')); ?></label>
                                                    <p id="model-name" class="form-control-plaintext mb-0"><?php echo e($data['price_before_tax']); ?></p>
                                                </div>

                                                <!-- Exit Counter-->
                                                <div class="col-sm-3 d-flex align-items-center text-nowrap" style="margin-left: 50px;">
                                                    <label for="model-name" class="col-form-label mr-2"><?php echo e(__('vehicle_rent.price_after_tax')); ?></label>
                                                    <p id="model-name" class="form-control-plaintext mb-0"><?php echo e($data['price_after_tax']); ?></p>
                                                </div>
                                            </div>

                                            <hr style="border-color: darkblue; border-width: 1px; width: 50%; margin-top: 5vh; text-align: center;">



                                            <div class="form-group row">
                                                <?php if (isset($component)) { $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['attribute' => 'col-sm-3','label' => 'وقت الخروج :','type' => 'date','name' => 'exit_time','value' => '','placeholder' => 'أدخل الوقت الخروج من فضلك']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attribute' => 'col-sm-3','label' => 'وقت الخروج :','type' => 'date','name' => 'exit_time','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'placeholder' => 'أدخل الوقت الخروج من فضلك']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['attribute' => 'col-sm-3','label' => 'المبلغ المقدم (الدفعة الأولى) :','type' => 'number','name' => 'advanced_amount','value' => '','placeholder' => 'أدخل المبلغ المقدم ']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attribute' => 'col-sm-3','label' => 'المبلغ المقدم (الدفعة الأولى) :','type' => 'number','name' => 'advanced_amount','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'placeholder' => 'أدخل المبلغ المقدم ']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['attribute' => 'col-sm-3','label' => 'نوع الدفع:','type' => 'type','name' => 'payment_type','value' => '','placeholder' => 'أدخل  نوع الدفع']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attribute' => 'col-sm-3','label' => 'نوع الدفع:','type' => 'type','name' => 'payment_type','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'placeholder' => 'أدخل  نوع الدفع']); ?>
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
                                                <div class="col-sm-3">
                                                    <label for="example-text-input" class="col-form-label col-sm-10">اختر طريقة الدفع:</label>
                                                    <select class="js-single single-select form-control <?php $__errorArgs = ['optional_payment_way'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="optional_payment_way" style="width: 100% !important;">
                                                        <option>--اختر طريقة الدفع--</option>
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
                                            <div class="form-group row">
                                            <?php if (isset($component)) { $__componentOriginal4727f9fd7c3055c2cf9c658d89b16886 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4727f9fd7c3055c2cf9c658d89b16886 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.textarea','data' => ['attribute' => 'col-sm-10','label' => 'الملاحظات :','type' => 'type','name' => 'notes','value' => '','placeholder' => 'أدخل الملاحظات ']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('textarea'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attribute' => 'col-sm-10','label' => 'الملاحظات :','type' => 'type','name' => 'notes','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(''),'placeholder' => 'أدخل الملاحظات ']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4727f9fd7c3055c2cf9c658d89b16886)): ?>
<?php $attributes = $__attributesOriginal4727f9fd7c3055c2cf9c658d89b16886; ?>
<?php unset($__attributesOriginal4727f9fd7c3055c2cf9c658d89b16886); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4727f9fd7c3055c2cf9c658d89b16886)): ?>
<?php $component = $__componentOriginal4727f9fd7c3055c2cf9c658d89b16886; ?>
<?php unset($__componentOriginal4727f9fd7c3055c2cf9c658d89b16886); ?>
<?php endif; ?>
                                            </div>
                                            <div id="carDetails"></div>

                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light">إضافة تأجير مركبة</button>
                                            </div>
                                        </form>

                        </div>
                    </div>
                </div> <!-- end col -->
            </div>
        </div>


<?php $__env->stopSection(); ?>



<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\wamp64\www\golden_hiring_cars\resources\views/admin/crud/vehicle-rent/_confirm.blade.php ENDPATH**/ ?>