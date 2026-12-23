@extends('layouts.app')

@section('title', 'Edit Book')

@section('main-content')
    <div class="row mt-5 mb-5">
        <div class="col-md-10 mx-auto">
            <div class="card">
                <div class="card-body">
                    <h1>Edit book</h1>
                    <form action="{{ route('books.update', $book) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('books.form')
                        <a href="{{ route('authors.show', $book->author) }}" class="btn btn-outline-secondary">Cancel</a>
                        <button class="btn btn-primary">Save changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
