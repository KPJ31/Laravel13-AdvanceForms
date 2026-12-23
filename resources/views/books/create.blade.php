@extends('layouts.app')

@section('title', 'Add Book')

@section('main-content')
    <div class="row mt-5 mb-5">
        <div class="col-md-10 mx-auto">
            <div class="card">
                <div class="card-body">
                    <h1>Add book for {{ $author->name }}</h1>
                    <form action="{{ route('books.store', $author) }}" method="POST">
                        @csrf
                        @include('books.form', ['book' => null])
                        <a href="{{ route('authors.show', $author) }}" class="btn btn-outline-secondary">Cancel</a>
                        <button class="btn btn-primary">Save book</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
