@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Add Student</h2>

        <a href="{{ route('students.index') }}" class="btn btn-secondary shadow-sm">
            ← Back
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('students.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input name="name"
                           class="form-control"
                           placeholder="Enter student name"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Course</label>
                    <input name="course"
                           class="form-control"
                           placeholder="e.g. BSIT, BSCS"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Year Level</label>
                    <input name="year"
                           class="form-control"
                           placeholder="e.g. 1st Year, 2nd Year"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="student@email.com"
                           required>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-success px-4 shadow-sm">
                        Save Student
                    </button>

                    <button type="reset" class="btn btn-outline-secondary">
                        Reset
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
