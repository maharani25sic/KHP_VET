<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KHP VET</title>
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

    <div class="card border-0 shadow-lg rounded-4 p-4" style="max-width: 420px; width: 100%;">
        <div class="text-center mb-4">
            <a href="/" class="text-decoration-none">
                <h4 class="fw-bold mb-0" style="color: #131f2e;">KHP <span style="color: #00b5d8;">VET</span></h4>
            </a>
            <p class="text-muted small mt-1">Masuk untuk booking atau kelola klinik</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold" style="color: #131f2e;">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" class="form-control rounded-3" placeholder="Masukkan username Anda" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold" style="color: #131f2e;">Password</label>
                <input type="password" name="password" class="form-control rounded-3" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn w-100 rounded-pill py-2 fw-bold text-white shadow-sm" style="background-color: #00b5d8;">
                Log In 🐾
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">Belum punya akun? <a href="/register" class="fw-semibold text-decoration-none" style="color: #00b5d8;">Sign up di sini</a></small><br>
            <small><a href="/" class="text-muted text-decoration-none">← Kembali ke Home</a></small>
        </div>
    </div>

</body>
</html>