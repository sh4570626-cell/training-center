@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Courses</h2>
    <a href="{{ route('courses.create') }}" class="btn btn-primary">Add Course</a>
</div>
<table class="table table-bordered bg-white">
    <thead><tr><th>Title</th><th>Price</th><th>Duration (hrs)</th><th>Students</th><th width="230">Actions</th></tr></thead>
    <tbody>
    @forelse ($courses as $course)
        <tr>
            <td>{{ $course->title }}</td>
            <td>{{ number_format($course->price, 2) }}</td>
            <td>{{ $course->duration }}</td>
            <td>{{ $course->students_count }}</td>
            <td class="d-flex gap-1">
                <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info">Details</a>
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Delete this course?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center">No courses yet.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
