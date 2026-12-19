@extends('layouts.app')
@section('title', 'Add Course')
@section('content')
<h2>Add Course</h2>
<form method="POST" action="{{ route('courses.store') }}">
    @include('courses._form')
</form>
@endsection
