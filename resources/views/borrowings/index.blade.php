@extends('layouts.app')

@section('content')
<section>
    <header>
        <h2>Borrowing Log</h2>
    </header>

    <nav class="mb-3" aria-label="Filter borrowings by status">
    @foreach (['' => 'All', 'borrowed' => 'Borrowed', 'overdue' => 'Overdue', 'returned' => 'Returned'] as $value => $label)
        <a href="{{ route('borrowings.index', $value ? ['status' => $value] : []) }}"
           class="btn btn-sm {{ ($status ?? '') === $value ? 'btn-dark' : 'btn-outline-dark' }}">
            {{ $label }}
        </a>
    @endforeach
    </nav>  

    <table class="table">
        <thead>
            <tr>
                <th>Book</th>
                <th>Borrower</th>
                <th>Borrowed</th>
                <th>Due</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($borrowings as $borrowing)
                <tr @class(['table-danger' => $borrowing->status === 'Overdue'])>
                    <td>{{ $borrowing->book->title }}</td>
                    <td>{{ $borrowing->borrower_name }} ({{ $borrowing->borrower_id_number }})</td>
                    <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                    <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                    <td>{{ $borrowing->status }}</td>
                    <td>
                        @unless ($borrowing->returned_at)
                            <form method="POST" action="{{ route('borrowings.return', $borrowing) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success">Return</button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No borrowings yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection