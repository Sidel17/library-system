@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h3 class="mb-0">✏️ Edit Buku</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('books.update', $book) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Judul</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
                    @error('title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="isbn" class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $book->isbn) }}" required>
                    @error('isbn')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="qty_available" class="form-label">Jumlah Tersedia</label>
                    <input type="number" name="qty_available" class="form-control" value="{{ old('qty_available', $book->qty_available) }}" min="0" required>
                    @error('qty_available')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-warning">🔄 Update</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">🔙 Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection