<?php $__env->startSection('title', 'Add Student'); ?>
<?php $__env->startSection('content'); ?>
<h2>Add Student</h2>
<form method="POST" action="<?php echo e(route('students.store')); ?>">
    <?php echo $__env->make('students._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\training-center\resources\views/students/create.blade.php ENDPATH**/ ?>