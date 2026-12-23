@extends('layouts.app')

@section('title', 'Student Details')

@section('main-content')
    <div class="row mt-5 mb-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        @if ($student->profile_picture)
                            <img
                                src="{{ asset('storage/' . $student->profile_picture) }}"
                                alt="{{ $student->name }}"
                                class="rounded-circle"
                                style="width: 64px; height: 64px; object-fit: cover;"
                            >
                        @else
                            <div
                                class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                style="width: 64px; height: 64px;"
                            >
                                {{ strtoupper(substr($student->name, 0, 1)) }}
                            </div>
                        @endif

                        <div>
                            <h1 class="h3 mb-1">
                                {{ $student->name }}
                            </h1>
                            <span class="badge {{ $student->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $student->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>

                    <table class="table table-bordered mb-4">
                        <tbody>
                            <tr>
                                <th scope="row" class="table-light">ID</th>
                                <td>{{ $student->id }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="table-light">Email</th>
                                <td>{{ $student->email }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="table-light">Phone</th>
                                <td>{{ $student->phone ?: '—' }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="table-light">Date of birth</th>
                                <td>{{ $student->dob ? $student->dob->format('F j, Y') : '—' }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="table-light">Gender</th>
                                <td>{{ $student->gender ?: '—' }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="table-light">Course</th>
                                <td>{{ $student->course ?: '—' }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="table-light">Address</th>
                                <td>{{ $student->address ?: '—' }}</td>
                            </tr>
                            <tr>
                                <th scope="row" class="table-light">Hobbies</th>
                                <td>
                                    {{ $student->hobbies ? implode(', ', $student->hobbies) : '—' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                        Back to students
                    </a>
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">
                        Edit student
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
