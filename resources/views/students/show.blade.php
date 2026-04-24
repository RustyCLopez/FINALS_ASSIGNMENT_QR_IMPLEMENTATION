@extends('layouts.app')

@section('content')

<h2>Student Details</h2>

<p>Name: {{ $student->name }}</p>
<p>Course: {{ $student->course }}</p>
<p>Year: {{ $student->year }}</p>
<p>Email: {{ $student->email }}</p>

<div>
    {!! $qr !!}
</div>

<a href="{{ route('students.index') }}" class="btn btn-secondary mt-3">Back</a>

@endsection