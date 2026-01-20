@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Kembalikan Buku</h2>
    <p><strong>Buku:</strong> {{ $borrowing->book->title }}</p>
    <p><strong>Mahasiswa:</strong> {{ $borrowing->student->name }}</p>
    <p><strong>Tanggal Pinjam:</strong> {{ $borrowing->borrow_date }}</p>
    <form action="{{ route('borrowings.update', $borrowing) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="return_date" class="form-label">Tanggal Kembali</label>
            <input type="date" name="return_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
        </div>
        <button type="submit" class="btn btn-info">Kembalikan Buku</button>
    </form>
</div>
@endsection