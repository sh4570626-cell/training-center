@extends('layouts.app')
@section('title', $course->title)
@section('content')
<h2>{{ $course->title }}</h2>
<p>{{ $course->description }}</p>
<p><strong>Price:</strong> {{ number_format($course->price, 2) }} &nbsp;
   <strong>Duration:</strong> {{ $course->duration }} hours</p>
<h4>Registered Students ({{ $course->students->count() }})</h4>
<table class="table table-bordered bg-white">
    <thead><tr><th>Name</th><th>Email</th><th>Phone</th></tr></thead>
    <tbody>
    @forelse ($course->students as $s)
        <tr><td>{{ $s->name }}</td><td>{{ $s->email }}</td><td>{{ $s->phone }}</td></tr>
    @empty
        <tr><td colspan="3" class="text-center">No students registered.</td></tr>
    @endforelse
    </tbody>
</table>
<a href="{{ route('courses.index') }}" class="btn btn-secondary">Back</a>
@endsection
