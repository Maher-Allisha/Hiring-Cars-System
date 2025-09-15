<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
'title'=>'title' , 'route' , 'add'=>'null' , 'import' => 'import' , 'search' , 'permission'
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
'title'=>'title' , 'route' , 'add'=>'null' , 'import' => 'import' , 'search' , 'permission'
]); ?>
<?php foreach (array_filter(([
'title'=>'title' , 'route' , 'add'=>'null' , 'import' => 'import' , 'search' , 'permission'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>
<style>

    .page-title-nav
    {
        font-size: 14px;
        margin: 0;
        line-height: 30px;
        border-bottom: 2px solid blue; /* Add a blue line under the text */
        display: inline-block; /
    }
    #panel, #flip {
        padding: 0px;
        text-align: center;
    }

    #panel {
        padding: 50px;
        display: none;
    }
</style>

<div class="page-title-box">
    <div class="row align-items-center justify-content-between">
        <ol class="breadcrumb">
            <div class="">
                <h4 class="page-title"><?php echo e($title); ?> </h4>
            </div>
        </ol>

        <div class="">
            <ol class="breadcrumb float-right">
                <?php if(!empty($route) && $route != 'receives' && $route != 'debtCollections' && $route !='debtExchanges'): ?>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check($permission)): ?>
                        <li class="breadcrumb-item active">
                            <a href="<?php echo e(route('dashboard.'.$route.'.create')); ?>" class="btn btn-primary text-white"><?php echo e($add); ?></a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ol>
        </div>
    </div> <!-- end row -->


    <div class="d-flex">

            <?php if(!empty($import)): ?>
                <div>
                    <ol class="breadcrumb float-right">

                        <li style="margin-left: 20px;" class="breadcrumb-item active row-cols-1">
                            <a href="<?php echo e(route('dashboard.export.'.$route)); ?>" class="btn btn-primary text-white">
                                <?php echo e(__('driver.export_excel')); ?>

                            </a>
                        </li>

                        <form action="<?php echo e(route('dashboard.'.$import.'.'.$route)); ?>" method="post" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

                            <button style="margin-left: 10px" type="submit" class="btn btn-primary"><?php echo e(__('driver.import_excel_file')); ?></button>

                            <input type="file" name="file">
                            <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </form>

                        <li class="breadcrumb-item active row-cols-1">
                            <div id="flip">
                                <h1 style="color: black; cursor: pointer" class="page-title-nav"><?php echo e(__('driver.column_names_order')); ?></h1>
                            </div>
                        </li>

                        <div id="panel">
                            <?php if($route == 'cars' || $route == 'reports'): ?>
                                <?php echo $__env->make('admin.layouts.partials._car_import_excel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            <?php endif; ?>
                        </div>

                    </ol>
                </div>
            <?php endif; ?>
        </div>

    <?php if(!empty($search) || $route == 'cars'): ?>
        <div class="d-flex">
            <?php if($route == 'cars'): ?>

                <form action="<?php echo e(route('dashboard.rent_cars')); ?>" method="GET" role="filter" class="mr-3" style="display: flex; align-items: flex-end;"> <!-- Added margin-right -->
                    <div class="form-group mb-0">
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            <option value="">-- <?php echo e(__('car.choose_status')); ?> --</option>
                            
                            <?php if(request('status') == '1' || request('status') == 'available'): ?>
                                <option value="1" selected><?php echo e(__('car.available_not_rented')); ?></option>
                            <?php else: ?>
                                <option value="1"><?php echo e(__('car.available_not_rented')); ?></option>
                            <?php endif; ?>

                            
                            <?php if(request('status') == '2' || request('status') == 'rented'): ?>
                                <option value="2" selected><?php echo e(__('car.financially_late')); ?></option>
                            <?php else: ?>
                                <option value="2"><?php echo e(__('car.financially_late')); ?></option>
                        <?php endif; ?>
                        <!-- Add more options if needed -->
                        </select>
                    </div>
                </form>

            <?php endif; ?>

            <?php if(!empty($search)): ?>
                <li class="d-none d-md-inline-block">
                    <form action="<?php echo e(route('dashboard.'.$search.'.search')); ?>" method="GET" role="search" class="app-search">
                        <div class="form-group mb-0">
                            <input name="search" type="search" class="form-control" placeholder="<?php echo e(__('home.search')); ?>">
                            <button type="submit"><i class="fa fa-search"></i></button>
                        </div>
                    </form>
                </li>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<script>
    $(document).ready(function(){
        $("#flip").click(function(){
            $("#panel").slideToggle("slow");
        });
    });
</script>
<?php /**PATH E:\Golden Company Project\golden_hiring_cars\resources\views/components/nav.blade.php ENDPATH**/ ?>