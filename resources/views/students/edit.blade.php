@extends('layouts.app')

@section('content')

<h2>Edit Student</h2>

<form method="POST" action="{{ route('students.update', $student->id) }}">
@csrf
@method('PUT')

<input name="name" value="{{ $student->name }}" class="form-control mb-2">
<input name="course" value="{{ $student->course }}" class="form-control mb-2">
<input name="year" value="{{ $student->year }}" class="form-control mb-2">
<input name="email" value="{{ $student->email }}" class="form-control mb-2">

<button class="btn btn-primary">Update</button>

</form>

@endsection