@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
<h2>Edit Student</h2>
<form method="POST" action="{{ route('students.update', $student) }}">
    @method('PUT')
    @include('students._form')
</form>
@endsection
