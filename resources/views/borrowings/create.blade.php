@extends('layouts.app')
@section('content')

<section>
    <header>
        <h2>Borrow a Book</h2>
    </header>

    <form method="POST" action="{{ route('borrowings.store') }}">
        @csrf

        <fieldset>
            <legend class="fs-5">Book</legend>
            <p>
                <label for="book_id" class="form-label">Title</label>
                <select id="book_id" name="book_id" class="form-select">
                    <option value="">-- Select a book --</option>
                    @foreach ($books as $book)
                        <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                            {{ $book->title }} ({{ $book->copies_available }} available)
                        </option>
                    @endforeach
                </select>
                @error('book_id') <small class="text-danger">{{ $message }}</small> @enderror
            </p>
        </fieldset>

        <fieldset>
            <legend class="fs-5">Borrower Details</legend>
            <p>
                <label for="borrower_name" class="form-label">Name</label>
                <input type="text" id="borrower_name" name="borrower_name" class="form-control" value="{{ old('borrower_name') }}">
                @error('borrower_name') <small class="text-danger">{{ $message }}</small> @enderror
            </p>
            <p>
                <label for="borrower_id_number" class="form-label">Student / Employee ID</label>
                <input type="text" id="borrower_id_number" name="borrower_id_number" class="form-control" value="{{ old('borrower_id_number') }}">
                @error('borrower_id_number') <small class="text-danger">{{ $message }}</small> @enderror
            </p>
            <p>
                <label for="due_date" class="form-label">Due Date</label>
                <input type="date" id="due_date" name="due_date" class="form-control" value="{{ old('due_date') }}">
                @error('due_date') <small class="text-danger">{{ $message }}</small> @enderror
            </p>
        </fieldset>

        <button type="submit" class="btn btn-primary">Borrow</button>
    </form>
</section>
@endsection