<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;


class BorrowingController extends Controller{

    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Borrowing::with('book')->latest('borrowed_at');

        if ($status === 'borrowed') {
            $query->whereNull('returned_at')
                ->whereDate('due_date', '>=', today());
        } elseif ($status === 'overdue') {
            $query->whereNull('returned_at')
                ->whereDate('due_date', '<', today());
        } elseif ($status === 'returned') {
            $query->whereNotNull('returned_at');
        }

        $borrowings = $query->get();

        return view('borrowings.index', compact('borrowings', 'status'));
    }

    public function create()
    {
        $books = Book::where('copies_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_id_number' => 'required|string|max:50',
            'due_date' => 'required|date|after:today',
        ]);

        $book = Book::findOrFail($data['book_id']);

        if ($book->copies_available < 1) {
            return back()
                ->withInput()
                ->withErrors(['book_id' => 'This book has no copies available.']);
        }

        Borrowing::create($data + ['borrowed_at' => today()]);

        $book->decrement('copies_available');

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Book borrowed successfully.');
    }

     public function returnBook(Borrowing $borrowing){
        if ($borrowing->returned_at) {
            return back()->with('error', 'This book has already been returned.');
        }

        $borrowing->update(['returned_at' => today()]);
        $borrowing->book->increment('copies_available');

        return back()->with('success', 'Book returned successfully.');
    }
    
}