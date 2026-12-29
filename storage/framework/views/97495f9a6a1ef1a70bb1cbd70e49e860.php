<?php if($errors->any()): ?>
    <div class="notice notice-error" role="alert">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p><?php echo e($error); ?></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\Ahmad\OneDrive\Desktop\soft-circle-support\resources\views/partials/errors.blade.php ENDPATH**/ ?>