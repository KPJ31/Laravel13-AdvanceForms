@extends('layouts.app')

@section('title', 'Edit Student')

@section('main-content')
    <div class="row mt-5 mb-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h1 class="mb-1">Edit student</h1>
                    <p class="text-muted mb-4">Update {{ $student->name }} details below.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            Please correct the errors below.
                        </div>
                    @endif

                    <form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full name</label>
                                <input id="name" name="name" type="text" value="{{ old('name', $student->name) }}" class="form-control">
                                @error('name')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" name="email" type="email" value="{{ old('email', $student->email) }}" class="form-control">
                                @error('email')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone', $student->phone) }}" class="form-control">
                                @error('phone')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="dob" class="form-label">Date of birth</label>
                                <input id="dob" name="dob" type="date" value="{{ old('dob', optional($student->dob)->format('Y-m-d')) }}" class="form-control">
                                @error('dob')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label d-block">Gender</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="gender-female" value="Female" @checked(old('gender', $student->gender) == 'Female')>
                                    <label class="form-check-label" for="gender-female">Female</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="gender-male" value="Male" @checked(old('gender', $student->gender) == 'Male')>
                                    <label class="form-check-label" for="gender-male">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="gender-other" value="Other" @checked(old('gender', $student->gender) == 'Other')>
                                    <label class="form-check-label" for="gender-other">Other</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="gender-private" value="Prefer not to say" @checked(old('gender', $student->gender) == 'Prefer not to say')>
                                    <label class="form-check-label" for="gender-private">Prefer not to say</label>
                                </div>
                                @error('gender')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="course" class="form-label">Course</label>
                                <select id="course" name="course" class="form-select @error('course') is-invalid @enderror">
                                    <option value="">Select course</option>
                                    <option value="Computer Science" @selected(old('course', $student->course) == 'Computer Science')>
                                        Computer Science
                                    </option>
                                    <option value="Information Technology" @selected(old('course', $student->course) == 'Information Technology')>
                                        Information Technology
                                    </option>
                                    <option value="Business Management" @selected(old('course', $student->course) == 'Business Management')>
                                        Business Management
                                    </option>
                                    <option value="Accounting" @selected(old('course', $student->course) == 'Accounting')>
                                        Accounting
                                    </option>
                                    <option value="Engineering" @selected(old('course', $student->course) == 'Engineering')>
                                        Engineering
                                    </option>
                                </select>
                                @error('course')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Address</label>
                                <textarea id="address" name="address" rows="3" class="form-control">{{ old('address', $student->address) }}</textarea>
                                @error('address')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="profile_picture" class="form-label">Profile picture</label>
                                <input id="profile_picture" name="profile_picture" type="file" accept="image/*" class="form-control">
                                @error('profile_picture')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label d-block">Hobbies</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="hobbies[]" id="hobby-reading" value="Reading" @checked(is_array(old('hobbies', $student->hobbies)) && in_array('Reading', old('hobbies', $student->hobbies)))>
                                    <label class="form-check-label" for="hobby-reading">Reading</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="hobbies[]" id="hobby-sports" value="Sports" @checked(is_array(old('hobbies', $student->hobbies)) && in_array('Sports', old('hobbies', $student->hobbies)))>
                                    <label class="form-check-label" for="hobby-sports">Sports</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="hobbies[]" id="hobby-music" value="Music" @checked(is_array(old('hobbies', $student->hobbies)) && in_array('Music', old('hobbies', $student->hobbies)))>
                                    <label class="form-check-label" for="hobby-music">Music</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="hobbies[]" id="hobby-art" value="Art" @checked(is_array(old('hobbies', $student->hobbies)) && in_array('Art', old('hobbies', $student->hobbies)))>
                                    <label class="form-check-label" for="hobby-art">Art</label>
                                </div>
                                @error('hobbies')
                                    <div class="text-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $student->is_active))>
                                    <label class="form-check-label" for="is_active">Active student</label>
                                </div>
                            </div>
                        </div>
                        <hr class="my-4">
                        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
