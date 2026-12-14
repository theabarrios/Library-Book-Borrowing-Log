@extends('layouts.app')
@section('content')

<header>
    <h2>Books</h2>
</header>

<details class="mb-4" @if ($errors->any()) open @endif>
    <summary class="btn btn-primary mb-3">Add Book</summary>

    <section aria-labelledby="add-book-heading">
        <h3 id="add-book-heading">Add Book</h3>
        <form action="{{ route('books.store') }}" method="POST">
            @include('books._form')
        </form>
    </section>
</details>

<section aria-label="Book list">
    <table class="table">
        <caption class="visually-hidden">List of books</caption>
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Author</th>
                <th scope="col">Category</th>
                <th scope="col">Copies</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->category }}</td>
                <td>{{ $book->copies_available }}</td>
                <td>
                    <nav aria-label="Actions for {{ $book->title }}">
                        <a href="{{ route('books.show', $book) }}" class="btn btn-success btn-sm">View</a>
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this book?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </nav>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</section>

@endsection
