@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-info text-white">
            <h3 class="mb-0">📥 Daftar Peminjaman</h3>
        </div>
        <div class="card-body">
            <a href="{{ route('borrowings.create') }}" class="btn btn-success mb-3">
                <i class="fas fa-book-reader"></i> Pinjam Buku Baru
            </a>

            @if($borrowings->isEmpty())
                <div class="alert alert-info">
                    Belum ada transaksi peminjaman.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Buku</th>
                                <th scope="col">Mahasiswa</th>
                                <th scope="col">Tanggal Pinjam</th>
                                <th scope="col">Harus Kembali</th>
                                <th scope="col">Status</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($borrowings as $borrow)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $borrow->book->title }}</td>
                                <td>{{ $borrow->student->name }}</td>
                                <td>{{ $borrow->borrow_date }}</td>
                                <td>{{ $borrow->due_date }}</td>
                                <td>
                                    @if($borrow->returned)
                                        <span class="badge bg-success">Sudah Dikembalikan</span>
                                    @elseif($borrow->due_date < now())
                                        <span class="badge bg-danger">Terlambat</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Kembali</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!$borrow->returned)
                                        <form method="POST" action="{{ route('borrowings.update', $borrow) }}">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="return_date" value="{{ now()->format('Y-m-d') }}">
                                            <button type="submit" class="btn btn-outline-info btn-sm">
                                                <i class="fas fa-undo"></i> Kembalikan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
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