@csrf
<div class="mb-3">
    <label class="form-label">Name *</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $student->name ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Email *</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $student->email ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Phone</label>
    <input type="text" name="phone" class="form-control" value="{{ old('phone', $student->phone ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Course *</label>
    <select name="course_id" class="form-select">
        <option value="">-- Select course --</option>
        @foreach ($courses as $c)
            <option value="{{ $c->id }}" @selected(old('course_id', $student->course_id ?? '') == $c->id)>{{ $c->title }}</option>
        @endforeach
    </select>
</div>
<button class="btn btn-success">Save</button>
<a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
