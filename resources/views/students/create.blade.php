@extends('layouts.app')

@section('content')

<h2>Add Student</h2>

<form method="POST" action="{{ route('students.store') }}">
@csrf

<input name="name" class="form-control mb-2" placeholder="Name">
<input name="course" class="form-control mb-2" placeholder="Course">
<input name="year" class="form-control mb-2" placeholder="Year">
<input name="email" class="form-control mb-2" placeholder="Email">

<button class="btn btn-success">Save</button>

</form>

@endsection