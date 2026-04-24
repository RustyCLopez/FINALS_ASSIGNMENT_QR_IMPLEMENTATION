@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">🎓 Students</h2>

        <a href="{{ route('students.create') }}" class="btn btn-primary shadow-sm">
            + Add Student
        </a>
    </div>
    <form method="GET" class="mb-4">
        <div class="input-group shadow-sm">
            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   class="form-control"
                   placeholder="🔍 Search student by name, course, or year...">

            <button class="btn btn-dark">Search</button>
        </div>
    </form>

    {{-- TABLE CARD --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Course</th>
                            <th>Year</th>
                            <th>QR Code</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($students as $student)
                        <tr>

                            <td class="fw-semibold">{{ $student->name }}</td>
                            <td>{{ $student->course }}</td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    Year {{ $student->year }}
                                </span>
                            </td>

                            <td>
                                <div class="bg-light p-2 rounded d-inline-block shadow-sm">
                                    {!! $student->qr !!}
                                </div>
                            </td>

                            <td class="text-center">

                                <a href="{{ route('students.show', $student->id) }}"
                                   class="btn btn-sm btn-info text-white mb-1">
                                    View
                                </a>

                                <a href="{{ route('students.edit', $student->id) }}"
                                   class="btn btn-sm btn-warning mb-1">
                                    Edit
                                </a>

                                <form action="{{ route('students.destroy', $student->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this student?')">
                                        Delete
                                    </button>
                                </form>

                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No students found 
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
