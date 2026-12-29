<?php $__env->startSection('bodyClass', 'customer-page'); ?>
<?php $__env->startSection('shell'); ?>
<header class="site-header">
    <div class="header-inner">
        <a href="<?php echo e(url('/')); ?>" class="brand"><?php echo $__env->make('partials.brand', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a>
        <nav class="customer-nav">
            <a class="<?php echo e(request()->is('/') ? 'active' : ''); ?>" href="<?php echo e(url('/')); ?>"><?php echo e(__('messages.home')); ?></a>
            <a class="<?php echo e(request()->is('tickets/create') ? 'active' : ''); ?>" href="<?php echo e(url('/tickets/create')); ?>"><?php echo e(__('messages.new_ticket')); ?></a>
            <a class="<?php echo e(request()->is('tickets/track') ? 'active' : ''); ?>" href="<?php echo e(url('/tickets/track')); ?>"><?php echo e(__('messages.track')); ?></a>
        </nav>
        <?php echo $__env->make('partials.controls', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</header>
<main class="customer-main">
    <?php echo $__env->yieldContent('content'); ?>
</main>
<footer class="site-footer">
    <span dir="ltr">© <?php echo e(date('Y')); ?> Soft Circle</span>
    <span><?php echo e(__('messages.support')); ?></span>
</footer>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ahmad\OneDrive\Desktop\soft-circle-support\resources\views/layouts/customer.blade.php ENDPATH**/ ?>