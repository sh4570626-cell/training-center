@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h2 class="mb-4">Dashboard</h2>
<div class="row g-3">
    <div class="col-md-6">
        <div class="card text-center"><div class="card-body">
            <h5>Total Courses</h5><p class="display-5">{{ $coursesCount }}</p>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card text-center"><div class="card-body">
            <h5>Total Students</h5><p class="display-5">{{ $studentsCount }}</p>
        </div></div>
    </div>
</div>
@endsection
