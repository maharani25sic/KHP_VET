<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KHP VET - Trusted Care For Your Pet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .hero-vet {
            background: radial-gradient(circle at 80% 50%, #00b4d8 0%, #076887 45%, #054d66 100%);
            position: relative;
            overflow: hidden;
        }
        .blob-frame {
            border-radius: 58% 42% 38% 62% / 52% 58% 42% 48%;
            border: 8px solid #22d3ee;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
            overflow: hidden;
            background-color: #e0f7fa;
        }
        .btn-book {
            background-color: #00b4d8;
            color: #fff;
            border: 2px dashed rgba(255,255,255,0.6);
            transition: 0.3s;
        }
        .btn-book:hover {
            background-color: #0096c7;
            color: #fff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="bg-light">

    {{-- Blade Component Navbar --}}
    <x-navbar />

    {{-- Hero Section (Warna Tetap Persis) --}}
    <section id="beranda" class="hero-vet text-white py-5">
        <div class="container py-4">
            <div class="row align-items-center g-5">
                {{-- Kolom Kiri --}}
                <div class="col-lg-6">
                    <span class="badge rounded-pill px-3 py-2 mb-3" style="background-color: rgba(0, 180, 216, 0.25); border: 1px solid #38e4ff; color: #aef6ff;">
                        🐾 KHP VET CLINIC
                    </span>
                    <h1 class="display-4 mb-3" style="font-weight: 800; line-height: 1.2;">
                        TRUSTED CARE <br>
                        <span style="color: #48cae4;">FOR YOUR PET</span>
                    </h1>
                    <p class="text-white-50 mb-4 fs-6">
                        Kami memberikan perawatan medis terbaik, vaksinasi lengkap, dan konsultasi dokter hewan berpengalaman untuk sahabat berbulu kesayangan Anda.
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                        <a href="/login" class="btn btn-book btn-lg rounded-pill px-4 py-2 fw-bold shadow">
                            Book Now 🐾
                        </a>
                        <div class="d-flex align-items-center bg-white text-dark rounded-pill px-3 py-2 shadow-sm">
                            <span class="badge rounded-pill me-2 py-2 px-3" style="background-color: #00b4d8;">24/7</span>
                            <div class="lh-1 pe-2">
                                <small class="text-muted d-block" style="font-size: 11px;">Call Emergency</small>
                                <strong style="color: #054d66; font-size: 14px;">0812-3456-7890</strong>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan --}}
                <div class="col-lg-6 text-center position-relative">
                    <div class="blob-frame mx-auto" style="max-width: 440px; height: 380px;">
                        <img src="https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?auto=format&fit=crop&w=800&q=80"
                             alt="Dokter Hewan dan Kucing"
                             class="w-100 h-100 object-fit-cover">
                    </div>
                    <div class="position-absolute bottom-0 start-0 translate-middle-y ms-lg-4 text-white rounded-circle d-flex flex-column justify-content-center align-items-center shadow"
                         style="width: 115px; height: 115px; background-color: #00b4d8; border: 4px solid #fff;">
                        <span class="fw-bold fs-4 lh-1">100%</span>
                        <small style="font-size: 11px;">Pet Friendly</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Services Section --}}
    <section id="layanan" class="py-5">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="fw-bold text-uppercase small" style="color: #00b4d8; letter-spacing: 1px;">Our Services</span>
                <h2 class="fw-bold" style="color: #054d66;">Layanan Kesehatan Hewan</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                        <div class="card-body">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 55px; height: 55px; background-color: #e0f7fa; font-size: 24px;">🩺</div>
                            <h5 class="fw-bold" style="color: #054d66;">Pemeriksaan Umum</h5>
                            <p class="text-muted small mb-0">Diagnosa kesehatan menyeluruh oleh dokter hewan dengan pencatatan rekam medis digital yang rapi.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                        <div class="card-body">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 55px; height: 55px; background-color: #e0f7fa; font-size: 24px;">💉</div>
                            <h5 class="fw-bold" style="color: #054d66;">Vaksinasi & Steril</h5>
                            <p class="text-muted small mb-0">Perlindungan lengkap dari penyakit menular dengan jadwal vaksinasi berkala dan aman.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                        <div class="card-body">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 55px; height: 55px; background-color: #e0f7fa; font-size: 24px;">✂️</div>
                            <h5 class="fw-bold" style="color: #054d66;">Grooming Medis</h5>
                            <p class="text-muted small mb-0">Perawatan kebersihan kulit dan bulu hewan peliharaan untuk mencegah kutu serta infeksi jamur.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- About Us Section (Pengganti Dokter Kami) --}}
    <section id="about" class="py-5 bg-white">
        <div class="container py-3">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <span class="fw-bold text-uppercase small" style="color: #00b4d8; letter-spacing: 1px;">About Us</span>
                    <h2 class="fw-bold mb-3" style="color: #054d66;">Tentang Klinik Kesehatan Hewan KHP VET</h2>
                    <p class="text-muted mb-3">
                        KHP VET hadir untuk memudahkan pemilik hewan peliharaan dalam mendapatkan layanan medis berkualitas tanpa harus mengantre lama di klinik.
                    </p>
                    <p class="text-muted mb-0">
                        Melalui sistem reservasi online dan rekam medis digital terintegrasi, riwayat vaksinasi serta kesehatan hewan kesayangan Anda selalu terpantau dengan akurat.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <div class="p-4 rounded-4" style="background-color: #e0f7fa; border-bottom: 4px solid #00b4d8;">
                                <h3 class="fw-bold mb-1" style="color: #054d66;">24/7</h3>
                                <small class="text-muted fw-medium">Layanan Darurat</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-4 rounded-4" style="background-color: #e0f7fa; border-bottom: 4px solid #076887;">
                                <h3 class="fw-bold mb-1" style="color: #054d66;">100%</h3>
                                <small class="text-muted fw-medium">Rekam Medis Digital</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="text-white text-center py-4" style="background-color: #054d66;">
        <div class="container">
            <p class="mb-1 fw-bold">🐾 KHP VET CLINIC</p>
            <small class="text-white-50">&copy; 2026 KHP VET. Trusted Care For Your Pet.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
