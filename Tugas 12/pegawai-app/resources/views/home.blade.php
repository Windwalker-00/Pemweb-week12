<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container"><span class="navbar-brand">PT. Rangga</span></div>
    </nav>

    <div class="container">
        {{-- Pesan sukses dari redirect()->with('status', ...) --}}
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center bg-white">
                <h4 class="mb-0">Daftar Karyawan</h4>
                <a href="/tambah" class="btn btn-primary">Tambah</a>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr><th>ID</th><th>Nama</th><th>Posisi</th><th>Gaji</th></tr>
                    </thead>
                    <tbody>
                        {{-- Loop data dari controller; @empty tampil kalau data kosong --}}
                        @forelse ($employees as $e)
                            <tr>
                                <td>{{ $e->id }}</td>
                                <td class="fw-bold">{{ $e->nama }}</td>
                                <td><span class="badge text-bg-info">{{ $e->posisi }}</span></td>
                                <td>Rp {{ number_format($e->gaji, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>