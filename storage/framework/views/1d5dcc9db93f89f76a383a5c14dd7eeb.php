<?php $__env->startSection('title', __('messages.create_ticket')); ?>
<?php $__env->startSection('content'); ?>
<div class="form-page entrance">
    <div class="page-heading">
        <a class="back-link" href="<?php echo e(url('/')); ?>"><span aria-hidden="true">‹</span> <?php echo e(__('messages.return_home')); ?></a>
        <h1><?php echo e(__('messages.create_ticket')); ?></h1>
        <p><?php echo e(__('messages.create_intro')); ?></p>
    </div>
    <?php if(session('success')): ?>
        <div class="notice notice-success" role="status"><span class="notice-icon">✓</span><div><strong><?php echo e(__('messages.success')); ?></strong></div></div>
    <?php endif; ?>
    <?php if(session('tracking_token')): ?>
        <section class="panel tracking-card">
            <h2><?php echo e(__('messages.tracking_token')); ?></h2>
            <p><?php echo e(__('messages.save_token')); ?></p>
            <div class="copy-row">
                <input id="ticket-code" type="text" value="<?php echo e(session('tracking_token')); ?>" dir="ltr" readonly aria-label="<?php echo e(__('messages.tracking_token')); ?>">
                <button type="button" class="button secondary-button" data-copy="#ticket-code" data-copied="<?php echo e(__('messages.copied')); ?>" data-failed="<?php echo e(__('messages.copy_failed')); ?>"><?php echo e(__('messages.copy')); ?></button>
            </div>
            <a class="text-link" href="<?php echo e(url('/tickets/track')); ?>"><?php echo e(__('messages.track')); ?> <span aria-hidden="true">↗</span></a>
        </section>
    <?php endif; ?>
    <section class="panel form-panel">
        <?php echo $__env->make('partials.errors', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <form action="<?php echo e(url('/tickets')); ?>" method="POST" enctype="multipart/form-data" data-loading>
            <?php echo csrf_field(); ?>
            <div class="form-grid">
                <div class="field"><label for="customer_name"><?php echo e(__('messages.name')); ?> *</label><input id="customer_name" name="customer_name" type="text" value="<?php echo e(old('customer_name')); ?>" maxlength="255" autocomplete="name" required></div>
                <div class="field"><label for="customer_email"><?php echo e(__('messages.email')); ?> *</label><input id="customer_email" name="customer_email" type="email" value="<?php echo e(old('customer_email')); ?>" maxlength="255" autocomplete="email" placeholder="<?php echo e(__('messages.email_placeholder')); ?>" required></div>
                <div class="field full"><label for="subject"><?php echo e(__('messages.subject')); ?> *</label><input id="subject" name="subject" type="text" value="<?php echo e(old('subject')); ?>" maxlength="255" required></div>
                <div class="field full"><label for="description"><?php echo e(__('messages.description')); ?> *</label><textarea id="description" name="description" rows="5" required><?php echo e(old('description')); ?></textarea><small><?php echo e(__('messages.submit_hint')); ?></small></div>
                <div class="field full">
                    <label for="image"><?php echo e(__('messages.image')); ?> <small>(<?php echo e(__('messages.optional')); ?>)</small></label>
                    <div class="upload-zone" data-upload data-error="<?php echo e(__('messages.bad_image')); ?>">
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif,image/bmp" class="native-file">
                        <div class="upload-empty">
                            <span class="upload-icon" aria-hidden="true">↑</span>
                            <strong><?php echo e(__('messages.drop_image')); ?></strong>
                            <span><?php echo e(__('messages.file_hint')); ?></span>
                            <button class="button secondary-button small-button" type="button" data-pick><?php echo e(__('messages.choose_image')); ?></button>
                        </div>
                        <div class="upload-preview" hidden>
                            <img data-preview alt="<?php echo e(__('messages.file_selected')); ?>">
                            <span data-filename dir="auto"></span>
                            <button type="button" class="button secondary-button small-button" data-remove><?php echo e(__('messages.remove')); ?></button>
                        </div>
                        <p class="upload-error" data-upload-error hidden role="alert"></p>
                    </div>
                </div>
            </div>
            <div class="form-footer">
                <small><?php echo e(__('messages.required_fields')); ?></small>
                <button type="submit" class="button primary-button"><?php echo e(__('messages.submit')); ?> <span class="direction-arrow" aria-hidden="true">↗</span></button>
            </div>
        </form>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.customer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Ahmad\OneDrive\Desktop\soft-circle-support\resources\views/tickets/create.blade.php ENDPATH**/ ?>