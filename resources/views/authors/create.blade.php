@extends('layouts.app')

@section('title', 'Add Author')

@section('main-content')
    <div class="row mt-5 mb-5">
        <div class="col-md-10 mx-auto">
            <div class="card">
                <div class="card-body">
                    <h1>Add author</h1>
                    <form action="{{ route('authors.store') }}" method="POST">
                        @csrf
                        @include('authors.form')
                        <a href="{{ route('authors.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button class="btn btn-primary">Save author</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
