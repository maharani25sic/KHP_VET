@extends('layouts.user')

@section('title', 'Dashboard User')

@section('content')
{{-- 1. Hero Banner Sambutan (Senada dengan Landing Page) --}}
<div class="rounded-4 p-4 p-lg-5 text-white shadow-sm mb-4 position-relative overflow-hidden"
     style="background: linear-gradient(135deg, #066382 0%, #0a9396 100%);">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold"
                  style="background-color: rgba(255,255,255,0.15); color: #38e4ff; letter-spacing: 0.5px;">
                <i class="bi bi-stars me-1"></i> MEMBER KHP VET CLINIC
            </span>
            <h2 class="fw-bold mb-2">Halo, {{ $user->nama_lengkap }}! 👋</h2>
            <p class="mb-4 text-white-50" style="max-width: 540px;">
                Pantau tiket antrean pemeriksaan hewan kesayangan Anda secara real-time tanpa perlu menunggu lama di klinik.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('user.booking.index') }}"
                   class="btn bg-white fw-bold rounded-pill px-4 py-2 shadow-sm d-inline-flex align-items-center gap-2"
                   style="color: #066382;">
                    <i class="bi bi-calendar-plus-fill"></i> Booking Pemeriksaan
                </a>
                <a href="{{ route('user.hewan.index') }}"
                   class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2">
                    <i class="bi bi-heart-pulse"></i> Kelola Hewan Saya
                </a>
            </div>
        </div>

        {{-- Mini Stat Cards di Kanan Banner --}}
        <div class="col-lg-4">
            <div class="row g-3">
                <div class="col-6 col-lg-12">
                    <a href="{{ route('user.hewan.index') }}" class="text-decoration-none">
                        <div class="rounded-4 p-3 d-flex align-items-center justify-content-between"
                             style="background-color: rgba(4, 67, 88, 0.55); border: 1px solid rgba(56, 228, 255, 0.35);">
                            <div>
                                <div class="small text-white-50 fw-semibold">Hewan Terdaftar</div>
                                <div class="fs-4 fw-bold text-white">{{ $totalHewan }} Ekor</div>
                            </div>
                            <span class="fs-2">🐾</span>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-lg-12">
                    <a href="{{ route('user.riwayat') }}" class="text-decoration-none">
                        <div class="rounded-4 p-3 d-flex align-items-center justify-content-between"
                             style="background-color: rgba(4, 67, 88, 0.55); border: 1px solid rgba(56, 228, 255, 0.35);">
                            <div>
                                <div class="small text-white-50 fw-semibold">Total Kunjungan</div>
                                <div class="fs-4 fw-bold text-white">{{ $totalBooking }} Kali</div>
                            </div>
                            <span class="fs-2">🩺</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 2. Konten Bawah 2 Kolom Seimbang (Kiri: Tiket Antrean, Kanan: Dokter & Info Klinik) --}}
<div class="row g-4 align-items-start">
    {{-- KOLOM KIRI: Daftar Tiket Antrean Aktif --}}
    <div class="col-lg-7">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h5 class="fw-bold mb-0 text-dark">Tiket Antrean Anda</h5>
                <small class="text-muted">Tunjukkan kartu antrean yang sudah disetujui saat tiba di klinik</small>
            </div>
            <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-broadcast me-1"></i> Real-time Klinik
            </span>
        </div>

        <div class="d-flex flex-column gap-3">
            @forelse($antreanAktif as $item)
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-0 d-flex flex-column flex-sm-row">
                        {{-- Bagian Kiri: Kotak Nomor Antrean ala Tiket --}}
                        <div class="p-4 d-flex flex-column justify-content-center align-items-center text-center"
                             style="min-width: 145px; background: {{ $item->status_booking === 'Disetujui' ? 'linear-gradient(180deg, #e0f7f6 0%, #cffafe 100%)' : '#f8fafc' }}; border-right: 2px dashed #cbd5e1;">
                            <span class="text-uppercase fw-bold text-muted" style="font-size: 11px; letter-spacing: 1px;">
                                NO. ANTREAN
                            </span>
                            @if($item->status_booking === 'Disetujui')
                                <div class="fw-bold my-1" style="font-size: 2.6rem; line-height: 1; color: #066382;">
                                    #{{ $item->no_antrean }}
                                </div>
                                <span class="badge bg-success rounded-pill px-3 py-1 mt-1">Disetujui</span>
                            @else
                                <div class="my-2 text-warning">
                                    <i class="bi bi-hourglass-split fs-2"></i>
                                </div>
                                <span class="badge bg-warning text-dark rounded-pill px-2 py-1">
                                    {{ $item->status_booking }}
                                </span>
                            @endif
                        </div>

                        {{-- Bagian Kanan: Detail Pasien & Aksi --}}
                        <div class="p-4 flex-grow-1 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h5 class="fw-bold text-dark mb-0">{{ $item->nama_hewan }}</h5>
                                        <span class="badge bg-light text-secondary border mt-1">{{ $item->jenis_hewan }}</span>
                                    </div>
                                    <span class="text-muted small fw-semibold">
                                        <i class="bi bi-calendar-event me-1 text-info"></i>
                                        {{ \Carbon\Carbon::parse($item->tanggal_booking)->format('d M Y') }}
                                    </span>
                                </div>

                                <div class="d-flex align-items-center gap-2 text-muted small mt-3 pt-2 border-top">
                                    <i class="bi bi-person-badge-fill" style="color: #0a9396;"></i>
                                    <span>Dokter: <strong class="text-dark">{{ $item->dokter->nama_dokter ?? '-' }}</strong></span>
                                </div>
                            </div>

                            <div class="mt-3 pt-2 d-flex justify-content-end">
                                @if($item->status_booking === 'Disetujui')
                                    <button type="button"
                                            class="btn btn-sm text-white rounded-pill px-4 py-2 fw-semibold shadow-sm"
                                            style="background-color: #066382;"
                                            onclick="bukaModalStruk(
                                                '#{{ $item->no_antrean }}',
                                                '{{ addslashes($user->nama_lengkap) }}',
                                                '{{ addslashes($item->nama_hewan) }}',
                                                '{{ addslashes($item->jenis_hewan) }}',
                                                '{{ \Carbon\Carbon::parse($item->tanggal_booking)->format('d-m-Y') }}',
                                                '{{ addslashes($item->dokter->nama_dokter ?? '-') }}'
                                            )">
                                        <i class="bi bi-qr-code-scan me-1"></i> Lihat Struk Tiket
                                    </button>
                                @else
                                    <span class="text-muted small fst-italic">
                                        <i class="bi bi-lock-fill me-1"></i> Struk aktif setelah dikonfirmasi admin
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                    <div class="fs-1 mb-2">🐶🐱</div>
                    <h5 class="fw-bold text-dark mb-1">Belum Ada Jadwal Pemeriksaan Aktif</h5>
                    <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">
                        Ingin konsultasi kesehatan atau vaksinasi hewan kesayangan Anda? Buat jadwal antrean online sekarang.
                    </p>
                    <div>
                        <a href="{{ route('user.booking.index') }}"
                           class="btn text-white rounded-pill px-4 py-2 fw-semibold shadow-sm"
                           style="background-color: #066382;">
                            <i class="bi bi-plus-circle me-1"></i> Buat Reservasi Sekarang
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    {{-- KOLOM KANAN: Dokter Praktik & Layanan Klinik --}}
    <div class="col-lg-5">
        <div class="mb-3">
            <h5 class="fw-bold mb-0 text-dark">Dokter & Info Klinik</h5>
            <small class="text-muted">Tim dokter hewan yang siap melayani sahabat Anda</small>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            {{-- Daftar 2 Dokter Klinik --}}
            <div class="d-flex flex-column gap-3 mb-4">
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                             style="width: 42px; height: 42px; background-color: #066382;">
                            AP
                        </div>
                        <div>
                            <div class="fw-bold text-dark small">drh. Andi Pratama</div>
                            <div class="text-muted" style="font-size: 12px;">Dokter Hewan Umum & Vaksinasi</div>
                        </div>
                    </div>
                    <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">Praktik</span>
                </div>

                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                             style="width: 42px; height: 42px; background-color: #0a9396;">
                            SD
                        </div>
                        <div>
                            <div class="fw-bold text-dark small">drh. Sinta Dewi</div>
                            <div class="text-muted" style="font-size: 12px;">Pemeriksaan Medis & Grooming Sehat</div>
                        </div>
                    </div>
                    <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">Praktik</span>
                </div>
            </div>

            {{-- Info Jam & Kontak Darurat (Senada Landing Page) --}}
            <div class="rounded-3 p-3 d-flex align-items-center justify-content-between"
                 style="background-color: #e0f7f6; border: 1px solid #99e2e0;">
                <div>
                    <div class="fw-bold small" style="color: #066382;">
                        <i class="bi bi-telephone-fill me-1"></i> Call Emergency 24/7
                    </div>
                    <div class="fw-bold text-dark">0812-3456-7890</div>
                </div>
                <span class="badge rounded-pill px-3 py-2 text-white" style="background-color: #066382;">
                    08.00 – 21.00
                </span>
            </div>
        </div>
    </div>
</div>

{{-- POPUP MODAL STRUK ANTREAN DIGITAL PASIEN (Hanya muncul jika status sudah Disetujui) --}}
<div class="modal fade" id="modalStrukAntrean" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 370px;">
        <div class="modal-content bg-white rounded-4 border-0 shadow-lg p-4 text-center">

            <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px; background-color: #005f73; color: #fff; font-size: 12px;">
                    <i class="bi bi-heart-pulse-fill"></i>
                </span>
                <h6 class="fw-bold mb-0 text-dark" style="letter-spacing: 0.5px;">KHP VET CLINIC</h6>
            </div>
            <p class="text-muted mb-3" style="font-size: 12px;">Struk Antrean Digital Pasien</p>

            <hr class="my-2" style="border-top: 2px dashed #cbd5e1; opacity: 1;">

            <div class="rounded-3 py-3 px-2 my-3 border" style="background: linear-gradient(135deg, #e0f7f6 0%, #cffafe 100%); border-color: #0a9396 !important;">
                <p class="text-uppercase fw-bold mb-1" style="font-size: 11px; letter-spacing: 1px; color: #005f73;">
                    NOMOR ANTREAN
                </p>
                <div class="fw-bold" id="modalNomorAntrean" style="font-size: 3rem; line-height: 1.05; color: #005f73;">
                    #1
                </div>
            </div>

            <div class="border rounded-3 p-3 text-start bg-light mb-3" style="font-size: 13px;">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Pemilik:</span>
                    <span class="fw-bold text-dark" id="modalPemilik">-</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Pasien:</span>
                    <span class="fw-bold text-dark" id="modalPasien">-</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Jenis:</span>
                    <span class="fw-bold text-dark" id="modalJenis">-</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Tgl Periksa:</span>
                    <span class="fw-bold text-dark" id="modalTanggal">-</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Dokter:</span>
                    <span class="fw-bold text-dark" id="modalDokter">-</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Status:</span>
                    <span class="badge bg-success rounded-pill px-2">Disetujui (Valid)</span>
                </div>
            </div>

            <p class="text-danger fw-semibold mb-3" style="font-size: 11px; line-height: 1.4;">
                *Silakan Screenshot struk ini &amp; tunjukkan kepada petugas pendaftaran klinik.
            </p>

            <button type="button" class="btn btn-dark w-100 rounded-3 py-2 fw-semibold" data-bs-dismiss="modal">
                Tutup Struk
            </button>
        </div>
    </div>
</div>

<script>
    function bukaModalStruk(nomor, pemilik, pasien, jenis, tanggal, dokter) {
        document.getElementById('modalNomorAntrean').textContent = nomor;
        document.getElementById('modalPemilik').textContent      = pemilik;
        document.getElementById('modalPasien').textContent       = pasien;
        document.getElementById('modalJenis').textContent        = jenis;
        document.getElementById('modalTanggal').textContent      = tanggal;
        document.getElementById('modalDokter').textContent       = dokter;

        const modalEl = document.getElementById('modalStrukAntrean');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }
</script>
@endsection