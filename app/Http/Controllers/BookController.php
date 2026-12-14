<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index() {
        return view('books.index', ['books' => Book::all()]);
    }

    public function create() {
        return view('books.create');
    }

    public function store(Request $request) {
        Book::create($this->validated($request));
        return redirect()->route('books.index')->with('success', 'Book added successfully :).');
    }

    public function show(Book $book) {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book) {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book) {
    $book->update($this->validated($request, $book));

    return redirect()->route('books.index')->with('success', 'Book updated.');
    }

    public function destroy(Book $book) {
        if ($book->borrowings()->whereNull('returned_at')->exists()) {
            return back()->with('error', 'This book still has unreturned borrowings.');
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted.');
    }

    private function validated(Request $request, ?Book $book = null)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => ['required', 'string', 'max:255', Rule::unique('books', 'isbn')->ignore($book?->id)],
            'category' => 'required|string|max:255',
            'copies_available' => 'required|integer|min:0',
        ]);
    }
}
