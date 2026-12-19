@extends('layouts.app')
@section('title', 'Edit Course')
@section('content')
<h2>Edit Course</h2>
<form method="POST" action="{{ route('courses.update', $course) }}">
    @method('PUT')
    @include('courses._form')
</form>
@endsection
