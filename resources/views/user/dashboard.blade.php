@extends('layouts.user')

@section('title', 'Dashboard User')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1 text-dark">Halo, Selamat Datang, {{ $user->nama_lengkap }}! 👋</h3>
        <p class="text-muted mb-0">Kelola data hewan kesayangan dan pantau jadwal antrean klinik Anda di sini.</p>
    </div>
    <a href="{{ route('user.booking.index') }}" class="btn text-white rounded-pill px-4 py-2 fw-semibold shadow-sm" style="background-color: #0a9396;">
        + Booking Baru
    </a>
</div>

{{-- Kartu Ringkasan (Desktop 2 Kolom) --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 card-stat-blue h-100">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-uppercase text-muted small fw-bold">Hewan Terdaftar</span>
                    <h2 class="fw-bold mb-0 mt-1 text-dark">{{ $totalHewan }} Ekor</h2>
                </div>
                <div class="fs-1">🐶</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 card-stat-green h-100">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-uppercase text-muted small fw-bold">Total Booking</span>
                    <h2 class="fw-bold mb-0 mt-1 text-dark">{{ $totalBooking }} Kali</h2>
                </div>
                <div class="fs-1">📅</div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Antrean Aktif --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Antrean Aktif</h5>
        <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3 py-2">Real-time Klinik</span>
    </div>
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Antrean</th>
                        <th>Nama Hewan</th>
                        <th>Jenis</th>
                        <th>Dokter</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($antreanAktif as $item)
                        <tr>
                            <td>
                                @if($item->status_booking === 'Disetujui')
                                    <span class="fw-bold text-primary">#{{ $item->no_antrean }}</span>
                                @else
                                    <span class="text-muted small fst-italic">Menunggu Validasi</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $item->nama_hewan }}</td>
                            <td>{{ $item->jenis_hewan }}</td>
                            <td>{{ $item->dokter->nama_dokter ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_booking)->format('d M Y') }}</td>
                            <td>
                                @if($item->status_booking === 'Disetujui')
                                    <span class="badge bg-success px-3 py-2 rounded-pill">Disetujui</span>
                                @else
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">{{ $item->status_booking }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->status_booking === 'Disetujui')
                                    <button type="button"
                                            class="btn btn-sm btn-dark rounded-3 px-3 py-1 fw-semibold"
                                            onclick="bukaModalStruk(
                                                '#{{ $item->no_antrean }}',
                                                '{{ addslashes($user->nama_lengkap) }}',
                                                '{{ addslashes($item->nama_hewan) }}',
                                                '{{ addslashes($item->jenis_hewan) }}',
                                                '{{ \Carbon\Carbon::parse($item->tanggal_booking)->format('d-m-Y') }}',
                                                '{{ addslashes($item->dokter->nama_dokter ?? '-') }}'
                                            )">
                                        <i class="bi bi-receipt me-1"></i>Lihat Struk
                                    </button>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">
                                        <i class="bi bi-lock-fill me-1"></i>Terkunci
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada antrean aktif saat ini. Klik <strong>+ Booking Baru</strong> untuk membuat jadwal!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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