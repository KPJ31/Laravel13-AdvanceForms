@extends('layouts.app')

@section('title', 'Authors')

@section('main-content')
    <div class="row mt-5 mb-5">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div class="d-flex justify-content-between mb-4">
                        <h1>Authors</h1>
                        <div>
                            <a href="{{ route('genres.index') }}" class="btn btn-outline-secondary">Manage genres</a>
                            <a href="{{ route('authors.create') }}" class="btn btn-primary">Add author</a>
                        </div>
                    </div>
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Books</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($authors as $author)
                                <tr>
                                    <td>{{ $author->name }}</td>
                                    <td>{{ $author->email }}</td>
                                    <td>{{ $author->books_count }}</td>
                                    <td>
                                        <a href="{{ route('authors.show', $author) }}" class="btn btn-sm btn-outline-primary">View</a>
                                        <a href="{{ route('authors.edit', $author) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                        <form action="{{ route('authors.destroy', $author) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this author and their books?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center">No authors added.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
