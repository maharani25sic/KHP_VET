<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - KHP VET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #131f2e 0%, #076887 60%, #00b4d8 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">

    <div class="card border-0 shadow-lg rounded-4 p-4" style="max-width: 450px; width: 100%;">
        <div class="text-center mb-3">
            <a href="/" class="text-decoration-none">
                <h4 class="fw-bold mb-0" style="color: #131f2e;">Daftar Akun <span style="color: #00b5d8;">KHP VET</span></h4>
            </a>
            <p class="text-muted small mt-1">Buat akun pemilik hewan untuk mulai booking</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/register" method="POST">
            @csrf
            <div class="mb-2">
                <label class="form-label small fw-semibold" style="color: #131f2e;">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="form-control rounded-3" placeholder="Masukkan nama lengkap Anda" required>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-semibold" style="color: #131f2e;">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" class="form-control rounded-3" placeholder="Buat username unik" required>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-semibold" style="color: #131f2e;">No. WhatsApp / HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-control rounded-3" placeholder="0812xxxxxxxx" required>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-semibold" style="color: #131f2e;">Password</label>
                <input type="password" name="password" class="form-control rounded-3" placeholder="Minimal 6 karakter" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold" style="color: #131f2e;">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control rounded-3" placeholder="Ulangi password" required>
            </div>
            <button type="submit" class="btn w-100 rounded-pill py-2 fw-bold text-white shadow-sm" style="background-color: #00b5d8;">
                Daftar Sekarang 🐾
            </button>
        </form>

        <div class="text-center mt-3">
            <small class="text-muted">Sudah punya akun? <a href="/login" class="fw-semibold text-decoration-none" style="color: #00b5d8;">Log in di sini</a></small>
        </div>
    </div>

</body>
</html>