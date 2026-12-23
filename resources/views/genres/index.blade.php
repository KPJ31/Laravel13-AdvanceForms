@extends('layouts.app')

@section('title', 'Genres')

@section('main-content')
    <div class="row justify-content-center mt-5 mb-5">
        <div class="col-lg-9">
            <div class="mb-4">
                <a href="{{ route('authors.index') }}" class="text-decoration-none">&larr; Back to authors</a>
                <h1 class="mt-3 mb-1">Book genres</h1>
                <p class="text-muted mb-0">Add and manage genres used to group books.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card mb-4">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Add a genre</h2>
                    <form action="{{ route('genres.store') }}" method="POST">
                        @csrf
                        <div class="row align-items-end g-3">
                            <div class="col-md-8">
                                <label for="name" class="form-label">Genre name</label>
                                <input id="name" name="name" value="{{ old('name') }}" placeholder="For example, Fiction" class="form-control @error('name') is-invalid @enderror">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">Add genre</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">Saved genres</h2>
                        <span class="text-muted">{{ $genres->count() }} total</span>
                    </div>

                    @forelse ($genres as $genre)
                        <div class="border rounded p-3 mb-3">
                            <div class="row align-items-center g-3">
                                <div class="col-md-3">
                                    <div class="fw-semibold">{{ $genre->name }}</div>
                                    <small class="text-muted">{{ $genre->books_count }} books</small>
                                </div>
                                <div class="col-md-6">
                                    <form action="{{ route('genres.update', $genre) }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <label for="genre-{{ $genre->id }}" class="visually-hidden">Edit {{ $genre->name }}</label>
                                        <input id="genre-{{ $genre->id }}" name="name" value="{{ $genre->name }}" class="form-control">
                                        <button type="submit" class="btn btn-outline-primary">Save</button>
                                    </form>
                                </div>
                                <div class="col-md-3 text-md-end">
                                    <form action="{{ route('genres.destroy', $genre) }}" method="POST" onsubmit="return confirm('Delete this genre?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted py-4 mb-0">No genres added yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
