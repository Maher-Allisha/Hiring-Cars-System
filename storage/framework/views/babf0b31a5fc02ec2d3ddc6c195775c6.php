<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
'type' => 'file', 'label' , 'name', 'attribute' , 'edit' , 'value'=>'null' , 'report' , 'router'
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
'type' => 'file', 'label' , 'name', 'attribute' , 'edit' , 'value'=>'null' , 'report' , 'router'
]); ?>
<?php foreach (array_filter(([
'type' => 'file', 'label' , 'name', 'attribute' , 'edit' , 'value'=>'null' , 'report' , 'router'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>
<style>
    .custom-delete-button {
        padding: 4px 8px; /* Adjust padding to make the button smaller */
        font-size: 12px; /* Smaller font size */
        border-radius: 4px; /* Rounded corners for better aesthetics */
        line-height: 1; /* Adjust line height to match size */
        height: 30px; /* Set a fixed height */
        width: auto; /* Automatically adjust width to text */
        background-color: #ff4d4f; /* Custom red color for danger button */
        border: none; /* Remove default border */
        transition: all 0.3s ease; /* Smooth hover transition */
    }

    .custom-delete-button:hover {
        background-color: #d9363e; /* Slightly darker red on hover */
        color: #fff; /* Ensure text color is white */
        transform: scale(1.05); /* Slight zoom effect on hover */
    }

    .custom-delete-button:focus {
        outline: none; /* Remove focus outline */
        box-shadow: 0 0 0 3px rgba(255, 77, 79, 0.5); /* Subtle focus shadow */
    }

</style>
<div class="form-group <?php echo e($attribute); ?>">
    <label for="example-text-input" class="col-form-label col-sm-10"><?php echo e($label); ?></label>

    <input name="<?php echo e($name); ?>[]"
           class="form-control <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
           type="<?php echo e($type); ?>"
           multiple>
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

    <?php if($edit == 'edit'): ?>
        <div class="col-sm-6">
            <label for="identity-photo" class="col-form-label <?php echo e($attribute); ?>"><?php echo e($label); ?></label>
            <?php if($value->documents && $value->documents->count() > 0): ?>
                <?php $__currentLoopData = $value->documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($document->file_type == $report): ?>
                        <?php
                            $fileExtension = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION));
                        ?>

                        <?php if(in_array($fileExtension, ['jpg', 'png', 'jpeg'])): ?>
                            <a href="<?php echo e(asset('storage/app/public/'.$document->file_path)); ?>" target="_blank">
                                <img src="<?php echo e(asset('storage/app/public/'.$document->file_path)); ?>"
                                     alt="<?php echo e(__('user.image')); ?>"
                                     class="img-thumbnail"
                                     style="max-width: 100px; margin-right: 5px;">
                            </a>
                                    <button type="button"
                                            class="btn btn-danger delete-doc custom-delete-button"
                                            data-doc-id="<?php echo e($document->id); ?>">
                                        <?php echo e(__('user.delete')); ?>

                                    </button>
                        <?php else: ?>

                            <li>
                                <a href="<?php echo e(asset('storage/app/public/' . $document->file_path)); ?>" target="_blank"><?php echo e(__('user.view_document')); ?></a>
                                <input type="checkbox" name="delete_documents[]" value="<?php echo e($document->id); ?>">
                            </li>

                        <?php endif; ?>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php if($edit == 'edit'): ?>
    <script>
        $(document).ready(function () {
            $(document).off('click', '.delete-doc').on('click', '.delete-doc', function (event) {
                event.preventDefault(); // Prevent default action
                var documentId = $(this).data('doc-id'); // Get document ID

                if (confirm("<?php echo e(__('user.confirm_delete_doc')); ?>")) {
                    $.ajax({
                        url: "<?php echo e(route('dashboard.'.$router.'.deleteDoc')); ?>", // Adjust this route if necessary
                        method: 'POST',
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            document_id: documentId
                        },
                        success: function (response) {
                            if (response.success) {
                                location.reload(); // Refresh the page to reflect changes
                            } else {
                                alert("Error: " + response.message);
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error(xhr.responseText);
                            alert("An error occurred while deleting the document.");
                        },
                    });
                }
            });
        });
    </script>
<?php endif; ?>
<?php /**PATH E:\Golden Company Project\golden_hiring_cars\resources\views/components/multi-file-input.blade.php ENDPATH**/ ?>