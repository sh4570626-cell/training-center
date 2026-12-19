<?php echo csrf_field(); ?>
<div class="mb-3">
    <label class="form-label">Name *</label>
    <input type="text" name="name" class="form-control" value="<?php echo e(old('name', $student->name ?? '')); ?>">
</div>
<div class="mb-3">
    <label class="form-label">Email *</label>
    <input type="email" name="email" class="form-control" value="<?php echo e(old('email', $student->email ?? '')); ?>">
</div>
<div class="mb-3">
    <label class="form-label">Phone</label>
    <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone', $student->phone ?? '')); ?>">
</div>
<div class="mb-3">
    <label class="form-label">Course *</label>
    <select name="course_id" class="form-select">
        <option value="">-- Select course --</option>
        <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($c->id); ?>" <?php if(old('course_id', $student->course_id ?? '') == $c->id): echo 'selected'; endif; ?>><?php echo e($c->title); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<button class="btn btn-success">Save</button>
<a href="<?php echo e(route('students.index')); ?>" class="btn btn-secondary">Cancel</a>
<?php /**PATH C:\projects\training-center\resources\views/students/_form.blade.php ENDPATH**/ ?>