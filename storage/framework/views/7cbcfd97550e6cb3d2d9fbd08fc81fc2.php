<?php echo csrf_field(); ?>
<div class="mb-3">
    <label class="form-label">Title *</label>
    <input type="text" name="title" class="form-control" value="<?php echo e(old('title', $course->title ?? '')); ?>">
</div>
<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3"><?php echo e(old('description', $course->description ?? '')); ?></textarea>
</div>
<div class="mb-3">
    <label class="form-label">Price *</label>
    <input type="number" step="0.01" min="0" name="price" class="form-control" value="<?php echo e(old('price', $course->price ?? '')); ?>">
</div>
<div class="mb-3">
    <label class="form-label">Duration (hours) *</label>
    <input type="number" min="1" name="duration" class="form-control" value="<?php echo e(old('duration', $course->duration ?? '')); ?>">
</div>
<button class="btn btn-success">Save</button>
<a href="<?php echo e(route('courses.index')); ?>" class="btn btn-secondary">Cancel</a>
<?php /**PATH C:\projects\training-center\resources\views/courses/_form.blade.php ENDPATH**/ ?>