<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - KHP VET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
            background: linear-gradient(135deg, #0d1b2a 0%, #074f68 55%, #008ca8 100%);
        }
        body::before,
        body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.45;
            z-index: -1;
            pointer-events: none;
        }
        body::before {
            width: 380px;
            height: 380px;
            background: #00b5d8;
            top: -100px;
            left: -100px;
        }
        body::after {
            width: 420px;
            height: 420px;
            background: #72efdd;
            bottom: -120px;
            right: -100px;
            opacity: 0.30;
        }
        .auth-wrapper {
            max-width: 1000px;
            width: 100%;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
        }
        .auth-left {
            background: linear-gradient(145deg, #131f2e 0%, #076887 65%, #00b4d8 100%);
            position: relative;
            overflow: hidden;
        }
        .auth-left::before {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 50%;
            top: -80px;
            right: -80px;
        }
        .auth-left::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(0, 181, 216, 0.15);
            border-radius: 50%;
            bottom: -60px;
            left: -60px;
        }
        .feature-icon {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .form-control:focus {
            border-color: #00b5d8;
            box-shadow: 0 0 0 0.2rem rgba(0, 181, 216, 0.2);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3 p-md-4">

    <div class="card border-0 auth-wrapper">
        <div class="row g-0">
            {{-- Panel Kiri: Branding & Info Klinik --}}
            <div class="col-lg-5 auth-left text-white p-4 p-md-5 d-flex flex-column justify-content-between">
                <div class="position-relative" style="z-index: 1;">
                    <a href="/" class="text-decoration-none text-white d-inline-flex align-items-center gap-2 mb-4">
                        <span class="bg-white text-dark rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                            <i class="bi bi-heart-pulse-fill" style="color: #076887;"></i>
                        </span>
                        <span class="fw-bold fs-5">KHP <span style="color: #72efdd;">VET</span></span>
                    </a>

                    <h3 class="fw-bold mb-2">Bergabung dengan KHP VET</h3>
                    <p class="small text-white-50 mb-4">
                        Buat akun pemilik hewan hanya dalam beberapa detik untuk menikmati layanan reservasi.
                    </p>

                    <div class="d-flex flex-column gap-3 mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                            <div class="small">Data hewan &amp; riwayat medis tersimpan aman</div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="feature-icon"><i class="bi bi-clock-history"></i></div>
                            <div class="small">Hemat waktu tanpa antre pendaftaran manual</div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="feature-icon"><i class="bi bi-ticket-perforated"></i></div>
                            <div class="small">Struk nomor antrean digital otomatis</div>
                        </div>
                    </div>
                </div>

                <div class="position-relative pt-3 border-top border-white border-opacity-25" style="z-index: 1;">
                    <small class="text-white-50 d-block">Sudah punya akun?</small>
                    <a href="/login" class="text-white fw-semibold text-decoration-none small">
                        Log in di sini <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            {{-- Panel Kanan: Form Register --}}
            <div class="col-lg-7 bg-white p-4 p-md-5 d-flex flex-column justify-content-center">
                <div class="mb-4">
                    <h4 class="fw-bold mb-1" style="color: #131f2e;">Daftar Akun <span style="color: #00b5d8;">KHP VET</span></h4>
                    <p class="text-muted small mb-0">Lengkapi data diri Anda untuk mulai booking pemeriksaan</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small rounded-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/register" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold" style="color: #131f2e;">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="form-control rounded-3" placeholder="Masukkan nama lengkap Anda" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-semibold" style="color: #131f2e;">Username</label>
                            <input type="text" name="username" value="{{ old('username') }}" class="form-control rounded-3" placeholder="Buat username unik" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-semibold" style="color: #131f2e;">No. WhatsApp / HP</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-control rounded-3" placeholder="0812xxxxxxxx" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-semibold" style="color: #131f2e;">Password</label>
                            <input type="password" name="password" class="form-control rounded-3" placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-semibold" style="color: #131f2e;">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control rounded-3" placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn w-100 rounded-pill py-2 fw-bold text-white shadow-sm" style="background-color: #00b5d8;">
                        Daftar Sekarang 🐾
                    </button>
                </form>

                <div class="text-center mt-3">
                    <small><a href="/" class="text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Kembali ke Home</a></small>
                </div>
            </div>
        </div>
    </div>

</body>
</html>