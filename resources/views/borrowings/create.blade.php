@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h3 class="mb-0">📥 Pinjam Buku</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('borrowings.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="book_id" class="form-label">Buku</label>
                    <select name="book_id" class="form-select" required>
                        <option value="">Pilih Buku</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}">{{ $book->title }} (Tersedia: {{ $book->qty_available }})</option>
                        @endforeach
                    </select>
                    @error('book_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="student_id" class="form-label">Mahasiswa</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">Pilih Mahasiswa</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->nim }})</option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-success">.Pinjam</button>
                <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">🔙 Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection