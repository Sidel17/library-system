<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\TransactionController;

Route::resource('books', BookController::class);
Route::resource('students', StudentController::class);
Route::resource('borrowings', BorrowingController::class);
Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

Route::get('/', function () {
    return view('welcome');
});
