<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container"><span class="navbar-brand">PT. Rangga</span></div>
    </nav>

    <div class="container" style="max-width: 700px;">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h4 class="mb-0">Tambah Karyawan Baru</h4></div>
            <div class="card-body">

                {{-- Tampilkan error validasi jika ada --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/tambah" method="POST">
                    @csrf {{-- wajib untuk form POST di Laravel --}}

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                               placeholder="Ex: Rangga Oldroda" value="{{ old('nama') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Posisi / Jabatan</label>
                        <select name="posisi" class="form-select" required>
                            <option value="">Pilih Posisi</option>
                            <option>Project Manager</option>
                            <option>Backend Developer</option>
                            <option>Frontend Developer</option>
                            <option>UI/UX Designer</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gaji (IDR)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="gaji" class="form-control"
                                   placeholder="Ex: 5000000" value="{{ old('gaji') }}" required>
                        </div>
                        <div class="form-text">Masukkan angka saja tanpa titik atau koma.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="/" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>