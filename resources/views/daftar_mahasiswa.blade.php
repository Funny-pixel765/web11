<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding-top: 50px; }
        .card { border-radius: 15px; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .table-container { max-width: 900px; margin: auto; }
    </style>
</head>
<body>
    <div class="container table-container">
        <h1 class="text-center mb-4">Daftar Mahasiswa</h1>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary shadow-sm">Tambah Mahasiswa</a>
        </div>

        <div class="card p-4 mb-4 text-center">
            <h5 class="text-secondary">Total Mahasiswa</h5>
            <h2 class="fw-bold">{{ count($mahasiswa) }}</h2>
        </div>

        <div class="card overflow-hidden">
            <table class="table table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th class="ps-4">Nama</th>
                        <th>NIM</th>
                        <th class="pe-4">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswa as $mhs)
                        <tr>
                            <td class="ps-4 fw-medium">{{ $mhs['nama'] }}</td>
                            <td>{{ $mhs['nim'] }}</td>
                            <td class="pe-4">
                                <ul class="list-unstyled mb-0 small">
                                    <li><strong>Pemrograman Web:</strong> {{ $mhs['nilai']['Pemrograman Web'] }}</li>
                                    <li><strong>Pemrograman Perangkat Bergerak:</strong> {{ $mhs['nilai']['Pemrograman Perangkat Bergerak'] }}</li>
                                    <li><strong>Manajemen Proyek:</strong> {{ $mhs['nilai']['Manajemen Proyek'] }}</li>
                                </ul>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">Belum ada data mahasiswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>