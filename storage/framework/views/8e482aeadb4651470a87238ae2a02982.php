
<div class="left side-menu" id="sidebar">
    <div class="slimscroll-menu" id="remove-scroll">
        <div id="sidebar-menu">
            <ul class="metismenu" id="side-menu">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(auth()->user()->can($item['permission'])): ?> <!-- Check main item permission -->
                    <?php if(isset($item['route'])): ?>
                        <li>
                            <a href="<?php echo e(route($item['route'])); ?>" class="waves-effect">
                                <i class="<?php echo e($item['icon']); ?>"></i>
                                <span><?php echo e(trans($item['title'])); ?></span>
                            </a>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="javascript:void(0);" class="waves-effect d-flex">
                                <div>
                                    <i class="<?php echo e($item['icon']); ?>"></i>
                                    <span><?php echo e(trans($item['title'])); ?></span>
                                </div>
                                <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span>
                            </a>
                            <ul class="submenu">
                            <?php $__currentLoopData = $item['subItems']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(auth()->user()->can($subItem['permission'])): ?> <!-- Check sub-item permission -->
                                    <?php if(isset($subItem['route'])): ?>
                                        <li>
                                            <a href="<?php echo e(route($subItem['route'])); ?>"><?php echo e(trans($subItem['title'])); ?></a>
                                        </li>
                                    <?php elseif(isset($subItem['subSubItems'])): ?>
                                        <li>
                                            <a href="javascript:void(0);" class="waves-effect d-flex">
                                                <div>
                                                    <i class="<?php echo e($subItem['icon']); ?>"></i>
                                                    <span><?php echo e(trans($subItem['title'])); ?></span>
                                                </div>
                                                <span class="float-right menu-arrow"><i class="mdi mdi-chevron-right"></i></span>
                                            </a>
                                            <ul class="submenu">
                                            <?php $__currentLoopData = $subItem['subSubItems']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subSubItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if(auth()->user()->can($subSubItem['permission'])): ?> <!-- Check sub-sub-item permission -->
                                                    <li>
                                                        <a href="<?php echo e(route($subSubItem['route'])); ?>"><?php echo e(trans($subSubItem['title'])); ?></a>
                                                    </li>
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                        </li>
                                    <?php endif; ?>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </li>
                    <?php endif; ?>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <div class="clearfix"></div>
    </div>
</div>











































    <!-- ========== Left Sidebar Start ========== -->
















































    <!-- Left Sidebar End -->
<?php /**PATH E:\Golden Company Project\golden_hiring_cars\resources\views/components/sidebar.blade.php ENDPATH**/ ?>