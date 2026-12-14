@extends('layouts.app')

@section('content')
<article>
    <h1 class="h3">{{ $book->title }}</h1>

    <dl>
        <dt>Author</dt><dd>{{ $book->author }}</dd>
        <dt>ISBN</dt><dd>{{ $book->isbn }}</dd>
        <dt>Category</dt><dd>{{ $book->category }}</dd>
        <dt>Copies available</dt><dd>{{ $book->copies_available }}</dd>
    </dl>

    <section>
        <h2 class="h5">Borrowing history</h2>
        <table class="table">
            <thead>
                <tr><th>Borrower</th><th>Borrowed</th><th>Due</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($book->borrowings as $borrowing)
                    <tr>
                        <td>{{ $borrowing->borrower_name }}</td>
                        <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                        <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                        <td>{{ $borrowing->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No borrowing history.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</article>
@endsection