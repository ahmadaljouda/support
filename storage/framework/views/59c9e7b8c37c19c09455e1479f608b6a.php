<div class="controls">
    <nav class="language-switch" aria-label="<?php echo e(__('messages.language')); ?>">
        <a lang="ar" href="<?php echo e(url('/language/ar')); ?>" class="<?php echo e(app()->getLocale() == 'ar' ? 'active' : ''); ?>">عربي</a>
        <a lang="en" href="<?php echo e(url('/language/en')); ?>" class="<?php echo e(app()->getLocale() == 'en' ? 'active' : ''); ?>">EN</a>
    </nav>
    <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="<?php echo e(__('messages.light_mode')); ?>" title="<?php echo e(__('messages.light_mode')); ?>">
        <span class="theme-icon" aria-hidden="true">☀</span>
    </button>
</div>
<?php /**PATH C:\Users\Ahmad\OneDrive\Desktop\soft-circle-support\resources\views/partials/controls.blade.php ENDPATH**/ ?>