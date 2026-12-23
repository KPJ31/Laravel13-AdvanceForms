@extends('layouts.app')

@section('title', 'Edit Author')

@section('main-content')
    <div class="row mt-5 mb-5">
        <div class="col-md-10 mx-auto">
            <div class="card">
                <div class="card-body">
                    <h1>Edit author</h1>
                    <form action="{{ route('authors.update', $author) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('authors.form')
                        <a href="{{ route('authors.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button class="btn btn-primary">Save changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
