<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;

class TransactionController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['book', 'student'])
            ->orderBy('borrow_date', 'desc')
            ->get();

        return view('transactions.index', compact('borrowings'));
    }
}