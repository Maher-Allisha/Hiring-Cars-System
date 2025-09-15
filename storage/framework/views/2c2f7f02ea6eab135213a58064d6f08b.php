
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
'label', 'name', 'placeholder' , 'value' , 'attribute' , 'id'=>'null'
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
'label', 'name', 'placeholder' , 'value' , 'attribute' , 'id'=>'null'
]); ?>
<?php foreach (array_filter(([
'label', 'name', 'placeholder' , 'value' , 'attribute' , 'id'=>'null'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<div class="form-group <?php echo e($attribute); ?>">
        <label for="<?php echo e($name); ?>" class="col-form-label <?php echo e($attribute); ?>"><?php echo e($label); ?></label>
        <textarea
            id="<?php echo e($id); ?>"
            name="<?php echo e($name); ?>"
            class="form-control <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="7"
            placeholder="<?php echo e($placeholder); ?>"><?php echo e(old($name, $value)); ?></textarea>

        <?php $__errorArgs = [$name];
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

<?php /**PATH E:\Golden Company Project\golden_hiring_cars\resources\views/components/textarea.blade.php ENDPATH**/ ?>