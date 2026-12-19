<?php $__env->startSection('title', 'Add Course'); ?>
<?php $__env->startSection('content'); ?>
<h2>Add Course</h2>
<form method="POST" action="<?php echo e(route('courses.store')); ?>">
    <?php echo $__env->make('courses._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\training-center\resources\views/courses/create.blade.php ENDPATH**/ ?>