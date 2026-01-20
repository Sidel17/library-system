<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Perpustakaan Kampus') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }
        .card-custom {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        main {
            min-height: calc(100vh - 150px); /* Agar footer tetap di bawah */
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid p-0">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
            <div class="container">
                <a class="navbar-brand" href="/">📚 Perpustakaan Kampus Mikroskil</a>
            </div>
        </nav>

        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <div class="jumbotron bg-white p-5 rounded shadow-sm">
                            <h1 class="display-5 fw-bold">Sistem Perpustakaan Kampus</h1>
                            <p class="lead">
                                Kelola buku, mahasiswa, dan transaksi peminjaman dengan mudah dan cepat.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-3 col-sm-6 mb-4">
                        <a href="{{ route('books.index') }}" class="text-decoration-none">
                            <div class="card card-custom h-100 shadow-sm border">
                                <div class="card-body text-center">
                                    <h5 class="card-title">📚 List Buku</h5>
                                    <p class="card-text">Lihat daftar buku yang tersedia dan jumlahnya.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <a href="{{ route('students.index') }}" class="text-decoration-none">
                            <div class="card card-custom h-100 shadow-sm border">
                                <div class="card-body text-center">
                                    <h5 class="card-title">👤 List Mahasiswa</h5>
                                    <p class="card-text">Manajemen data mahasiswa yang terdaftar.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <a href="{{ route('borrowings.index') }}" class="text-decoration-none">
                            <div class="card card-custom h-100 shadow-sm border">
                                <div class="card-body text-center">
                                    <h5 class="card-title">📥 Peminjaman</h5>
                                    <p class="card-text">Lakukan peminjaman dan pengembalian buku.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <a href="{{ route('transactions.index') }}" class="text-decoration-none">
                            <div class="card card-custom h-100 shadow-sm border">
                                <div class="card-body text-center">
                                    <h5 class="card-title">📋 Semua Transaksi</h5>
                                    <p class="card-text">Lihat riwayat peminjaman dan status keterlambatan.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-dark text-white text-center py-3 mt-5">
            <div class="container">
                <p class="mb-0">&copy; {{ date('Y') }} Valency Priskila Pakpahan</p>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>