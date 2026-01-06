<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f8f9fa; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            min-height: 100vh; 
            margin: 0;
        }
        .form-card { 
            width: 100%; 
            max-width: 600px; 
            background: white; 
            padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
        }
    </style>
</head>
<body>
    <div class="form-card">
        <h2 class="text-center mb-4 fw-bold">Form Input Mahasiswa</h2>

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('mahasiswa.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama:</label>
                <input type="text" name="nama" class="form-control form-control-lg" placeholder="Masukkan Nama" value="{{ old('nama') }}">
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">NIM:</label>
                <input type="text" name="nim" class="form-control form-control-lg" placeholder="Masukkan 12 Digit NIM" value="{{ old('nim') }}">
            </div>

            <h5 class="mb-3 fw-bold border-bottom pb-2 text-primary">Nilai Mata Kuliah</h5>
            
            <div class="mb-3">
                <label class="form-label small">Pemrograman Web:</label>
                <input type="number" name="nilai_web" class="form-control" placeholder="0-100" value="{{ old('nilai_web') }}">
            </div>

            <div class="mb-3">
                <label class="form-label small">Pemrograman Perangkat Bergerak:</label>
                <input type="number" name="nilai_mobile" class="form-control" placeholder="0-100" value="{{ old('nilai_mobile') }}">
            </div>

            <div class="mb-4">
                <label class="form-label small">Manajemen Proyek:</label>
                <input type="number" name="nilai_proyek" class="form-control" placeholder="0-100" value="{{ old('nilai_proyek') }}">
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm fw-bold">Simpan</button>
        </form>
    </div>
</body>
</html>