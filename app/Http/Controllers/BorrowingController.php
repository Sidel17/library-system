<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Student;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['book', 'student'])->get();
        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $books = Book::where('qty_available', '>', 0)->get();
        $students = Student::all();
        return view('borrowings.create', compact('books', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'student_id' => 'required|exists:students,id',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->qty_available <= 0) {
            return back()->withErrors(['message' => 'Buku tidak tersedia.']);
        }

        $dueDate = now()->addDays(7);

        $borrowing = Borrowing::create([
            'book_id' => $request->book_id,
            'student_id' => $request->student_id,
            'borrow_date' => now(),
            'due_date' => $dueDate,
        ]);

        $book->decrement('qty_available');
        $book->increment('qty_borrowed');

        return redirect()->route('borrowings.index')->with('success', 'Buku berhasil dipinjam.');
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        $request->validate([
            'return_date' => 'required|date|after_or_equal:borrow_date'
        ]);

        $borrowing->update([
            'return_date' => $request->return_date,
            'returned' => true,
        ]);

        // Update qty di buku
        $book = $borrowing->book;
        $book->increment('qty_available');
        $book->decrement('qty_borrowed');

        return redirect()->route('borrowings.index')->with('success', 'Buku berhasil dikembalikan.');
    }
}