<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function create(Author $author)
    {
        $genres = Genre::all();

        return view('books.create', compact('author', 'genres'));
    }

    public function store(Request $request, Author $author)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'genre_ids' => 'nullable|array',
            'genre_ids.*' => 'exists:genres,id',
        ]);

        $book = $author->books()->create([
            'title' => $validated['title'],
            'published_year' => $validated['published_year'] ?? null,
        ]);

        $book->genres()->sync($validated['genre_ids'] ?? []);

        return redirect()->route('authors.show', $author)->with('success', 'Book added.');
    }

    public function edit(Book $book)
    {
        $book->load('author', 'genres');
        $genres = Genre::all();

        return view('books.edit', compact('book', 'genres'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'genre_ids' => 'nullable|array',
            'genre_ids.*' => 'exists:genres,id',
        ]);

        $book->update([
            'title' => $validated['title'],
            'published_year' => $validated['published_year'] ?? null,
        ]);

        $book->genres()->sync($validated['genre_ids'] ?? []);

        return redirect()->route('authors.show', $book->author_id)->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        $authorId = $book->author_id;
        $book->delete();

        return redirect()->route('authors.show', $authorId)->with('success', 'Book deleted.');
    }
}
