@extends('layouts.app')
@section('title', 'Students')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Students</h2>
    <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="search" class="form-control" placeholder="Search by name" value="{{ request('search') }}">
    </div>
    <div class="col-md-4">
        <select name="course_id" class="form-select">
            <option value="">All courses</option>
            @foreach ($courses as $c)
                <option value="{{ $c->id }}" @selected(request('course_id') == $c->id)>{{ $c->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-1">
        <button class="btn btn-dark">Filter</button>
        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<table class="table table-bordered bg-white">
    <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th width="170">Actions</th></tr></thead>
    <tbody>
    @forelse ($students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone }}</td>
            <td>{{ $student->course->title }}</td>
            <td class="d-flex gap-1">
                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete this student?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center">No students found.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $students->links() }}
@endsection
