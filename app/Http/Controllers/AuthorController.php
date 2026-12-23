<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::withCount('books')->get();

        return view('authors.index', compact('authors'));
    }

    public function create()
    {
        $author = new Author();

        return view('authors.create', compact('author'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:authors,email',
            'biography' => 'nullable|string|max:2000',
            'website' => 'nullable|url|max:255',
        ]);

        $author = Author::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $author->profile()->create([
            'biography' => $validated['biography'] ?? null,
            'website' => $validated['website'] ?? null,
        ]);

        return redirect()->route('authors.index')->with('success', 'Author added.');
    }

    public function show(Author $author)
    {
        $author->load(['profile', 'books.genres']);

        return view('authors.show', compact('author'));
    }

    public function edit(Author $author)
    {
        $author->load('profile');

        return view('authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('authors', 'email')->ignore($author->id)],
            'biography' => 'nullable|string|max:2000',
            'website' => 'nullable|url|max:255',
        ]);

        $author->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $author->profile()->updateOrCreate(
            ['author_id' => $author->id],
            [
                'biography' => $validated['biography'] ?? null,
                'website' => $validated['website'] ?? null,
            ]
        );

        return redirect()->route('authors.index')->with('success', 'Author updated.');
    }

    public function destroy(Author $author)
    {
        $author->delete();

        return redirect()->route('authors.index')->with('success', 'Author deleted.');
    }
}
