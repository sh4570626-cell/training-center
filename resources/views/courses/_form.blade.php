@csrf
<div class="mb-3">
    <label class="form-label">Title *</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $course->title ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', $course->description ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Price *</label>
    <input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price', $course->price ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Duration (hours) *</label>
    <input type="number" min="1" name="duration" class="form-control" value="{{ old('duration', $course->duration ?? '') }}">
</div>
<button class="btn btn-success">Save</button>
<a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
