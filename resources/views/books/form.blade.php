<div class="mb-3">
    <label for="title" class="form-label">Book title</label>
    <input
        id="title"
        name="title"
        value="{{ old('title', $book->title ?? '') }}"
        class="form-control @error('title') is-invalid @enderror"
    >
    @error('title')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="mb-4">
    <label for="published_year" class="form-label">Published year</label>
    <input
        id="published_year"
        name="published_year"
        type="number"
        value="{{ old('published_year', $book->published_year ?? '') }}"
        class="form-control @error('published_year') is-invalid @enderror"
    >
    @error('published_year')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

<div class="mb-4">
    <h2 class="h6">Genres</h2>
    <p class="text-muted">Select all genres that fit this book.</p>

    @forelse ($genres as $genre)
        <div class="form-check">
            <input
                class="form-check-input"
                type="checkbox"
                name="genre_ids[]"
                id="genre-{{ $genre->id }}"
                value="{{ $genre->id }}"
                @checked(in_array($genre->id, old('genre_ids', isset($book) ? $book->genres->pluck('id')->all() : [])))
            >
            <label class="form-check-label" for="genre-{{ $genre->id }}">
                {{ $genre->name }}
            </label>
        </div>
    @empty
        <p class="text-muted">No genres yet. Add a genre first.</p>
    @endforelse

    @error('genre_ids')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
    @enderror

    <a href="{{ route('genres.index') }}" class="btn btn-sm btn-outline-secondary mt-3">
        Manage genres
    </a>
</div>
