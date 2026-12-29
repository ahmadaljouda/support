<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() == 'ar' ? 'rtl' : 'ltr'); ?>" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark light">
    <title><?php echo $__env->yieldContent('title'); ?> · Soft Circle</title>
    <link rel="stylesheet" href="<?php echo e(asset('support/app.css')); ?>">
    <script>
        try {
            document.documentElement.dataset.theme = localStorage.getItem('softcircle-theme') === 'light' ? 'light' : 'dark';
        } catch (error) {}
    </script>
    <script src="<?php echo e(asset('support/app.js')); ?>" defer></script>
</head>
<body class="<?php echo $__env->yieldContent('bodyClass'); ?>" data-light="<?php echo e(__('messages.light_mode')); ?>" data-dark="<?php echo e(__('messages.dark_mode')); ?>" data-working="<?php echo e(__('messages.working')); ?>">
    <div class="ambient" aria-hidden="true"><div class="orb orb-one"></div><div class="orb orb-two"></div><div class="mouse-glow"></div></div>
    <?php echo $__env->yieldContent('shell'); ?>
</body>
</html>
<?php /**PATH C:\Users\Ahmad\OneDrive\Desktop\soft-circle-support\resources\views/layouts/base.blade.php ENDPATH**/ ?>