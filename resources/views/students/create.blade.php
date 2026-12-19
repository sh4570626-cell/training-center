@extends('layouts.app')
@section('title', 'Add Student')
@section('content')
<h2>Add Student</h2>
<form method="POST" action="{{ route('students.store') }}">
    @include('students._form')
</form>
@endsection
