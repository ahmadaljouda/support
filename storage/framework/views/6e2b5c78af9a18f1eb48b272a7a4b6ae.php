<?php $__env->startSection('title', __('messages.support')); ?>
<?php $__env->startSection('content'); ?>
<section class="home-hero entrance">
    <div class="hero-copy">
        <p class="eyebrow"><?php echo e(__('messages.portal')); ?></p>
        <h1><?php echo e(__('messages.home_title')); ?></h1>
        <p class="hero-description"><?php echo e(__('messages.home_intro')); ?></p>
        <a class="button primary-button" href="<?php echo e(url('/tickets/create')); ?>"><?php echo e(__('messages.create_ticket')); ?> <span class="direction-arrow" aria-hidden="true">↗</span></a>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="orbit orbit-outer"></div><div class="orbit orbit-middle"></div><div class="orbit orbit-inner"></div>
        <div class="orbit-point point-one"></div><div class="orbit-point point-two"></div><div class="orbit-point point-three"></div>
        <div class="hero-emblem"><span class="brand-symbol large-symbol"><span></span><span></span></span></div>
    </div>
</section>
<section class="action-grid entrance delay-one">
    <a class="action-card" href="<?php echo e(url('/tickets/create')); ?>">
        <span class="action-icon" aria-hidden="true">+</span>
        <div><h2><?php echo e(__('messages.new_ticket')); ?></h2><p><?php echo e(__('messages.create_card')); ?></p></div>
        <span class="card-arrow" aria-hidden="true">↗</span>
    </a>
    <a class="action-card" href="<?php echo e(url('/tickets/track')); ?>">
        <span class="action-icon action-icon-alt" aria-hidden="true">⌕</span>
        <div><h2><?php echo e(__('messages.track')); ?></h2><p><?php echo e(__('messages.track_card')); ?></p></div>
        <span class="card-arrow" aria-hidden="true">↗</span>
    </a>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.customer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ahmad\OneDrive\Desktop\soft-circle-support\resources\views/welcome.blade.php ENDPATH**/ ?>