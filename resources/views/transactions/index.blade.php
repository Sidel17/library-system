@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-secondary text-white">
            <h3 class="mb-0">📋 Semua Transaksi</h3>
        </div>
        <div class="card-body">
            @if($borrowings->isEmpty())
                <div class="alert alert-info">
                    Belum ada transaksi yang dicatat.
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
                                <th scope="col">Tanggal Kembali</th>
                                <th scope="col">Status</th>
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
                                <td>{{ $borrow->return_date ?: '-' }}</td>
                                <td>
                                    @if($borrow->returned)
                                        @if($borrow->is_late)
                                            <span class="badge bg-danger">Terlambat</span>
                                        @else
                                            <span class="badge bg-success">Tepat Waktu</span>
                                        @endif
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Dikembalikan</span>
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