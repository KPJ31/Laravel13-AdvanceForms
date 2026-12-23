@extends('layouts.app')

@section('title', $author->name)

@section('main-content')
    <div class="row mt-5 mb-5">
        <div class="col-lg-10 mx-auto">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="mb-1">{{ $author->name }}</h1>
                    <p class="text-muted mb-0">{{ $author->email }}</p>
                </div>
                <a href="{{ route('authors.index') }}" class="btn btn-outline-secondary">
                    Back to authors
                </a>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">Author profile</h2>
                        <span class="badge bg-info">One-to-one</span>
                    </div>
                    @if ($author->profile)
                        <p class="mb-2">{{ $author->profile->biography ?: 'No biography added.' }}</p>
                        @if ($author->profile->website)
                            <a href="{{ $author->profile->website }}">{{ $author->profile->website }}</a>
                        @endif
                    @else
                        <p class="text-muted">No profile information added.</p>
                    @endif
                    <a href="{{ route('authors.edit', $author) }}" class="btn btn-sm btn-outline-primary mt-2">
                        Edit profile
                    </a>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="h5 mb-1">Books by {{ $author->name }}</h2>
                            <small class="text-muted">One-to-many</small>
                        </div>
                        <a href="{{ route('books.create', $author) }}" class="btn btn-primary">
                            Add book
                        </a>
                    </div>

                    @forelse ($author->books as $book)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex flex-wrap justify-content-between gap-3">
                                <div>
                                    <h3 class="h6 mb-1">{{ $book->title }}</h3>
                                    <p class="text-muted mb-1">Published: {{ $book->published_year ?: 'Not set' }}</p>
                                    <p class="mb-0">Genres: {{ $book->genres->pluck('name')->implode(', ') ?: 'None selected' }}</p>
                                </div>
                                <div class="d-flex align-items-start gap-2">
                                    <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-secondary">
                                        Edit
                                    </a>
                                    <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Delete this book?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">This author has no books yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Book genres</h2>
                    <p class="text-muted">A book can have multiple genres. Choose genres when adding or editing a book.</p>
                    <a href="{{ route('genres.index') }}" class="btn btn-outline-primary">
                        Manage genres
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
