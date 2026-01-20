@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">📚 Daftar Buku</h3>
        </div>
        <div class="card-body">
            <a href="{{ route('books.create') }}" class="btn btn-success mb-3">
                <i class="fas fa-plus"></i> Tambah Buku Baru
            </a>

            @if($books->isEmpty())
                <div class="alert alert-info">
                    Belum ada buku yang tersedia.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Judul</th>
                                <th scope="col">ISBN</th>
                                <th scope="col">Tersedia</th>
                                <th scope="col">Dipinjam</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($books as $book)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $book->title }}</td>
                                <td><code>{{ $book->isbn }}</code></td>
                                <td>
                                    <span class="badge bg-success">{{ $book->qty_available }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark">{{ $book->qty_borrowed }}</span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form method="POST" action="{{ route('books.destroy', $book) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection