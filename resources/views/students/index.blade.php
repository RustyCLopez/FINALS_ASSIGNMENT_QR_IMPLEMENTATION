@extends('layouts.app')

@section('content')

<h2>Students</h2>

<form method="GET" class="mb-3">
    <input type="text" name="search" value="{{ $search }}" placeholder="Search..." class="form-control">
</form>

<a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Add Student</a>

<table class="table table-bordered">
<tr>
    <th>Name</th>
    <th>Course</th>
    <th>Year</th>
    <th>QR</th>
    <th>Actions</th>
</tr>

@foreach($students as $student)
<tr>
    <td>{{ $student->name }}</td>
    <td>{{ $student->course }}</td>
    <td>{{ $student->year }}</td>
    <td>{!! $student->qr !!}</td>
    <td>
        <a href="{{ route('students.show', $student->id) }}" class="btn btn-info btn-sm">View</a>
        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">Edit</a>
        <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>

@endsection