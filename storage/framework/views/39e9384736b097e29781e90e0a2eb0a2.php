<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<h2 class="mb-4">Dashboard</h2>
<div class="row g-3">
    <div class="col-md-6">
        <div class="card text-center"><div class="card-body">
            <h5>Total Courses</h5><p class="display-5"><?php echo e($coursesCount); ?></p>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card text-center"><div class="card-body">
            <h5>Total Students</h5><p class="display-5"><?php echo e($studentsCount); ?></p>
        </div></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\training-center\resources\views/dashboard.blade.php ENDPATH**/ ?>