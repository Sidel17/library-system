@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            <h3 class="mb-0">👤 Daftar Mahasiswa</h3>
        </div>
        <div class="card-body">
            <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">
                <i class="fas fa-user-plus"></i> Tambah Mahasiswa
            </a>

            @if($students->isEmpty())
                <div class="alert alert-info">
                    Belum ada mahasiswa yang terdaftar.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">NIM</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Email</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td><code>{{ $student->nim }}</code></td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->email ?: '-' }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form method="POST" action="{{ route('students.destroy', $student) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin menghapus mahasiswa ini?')">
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