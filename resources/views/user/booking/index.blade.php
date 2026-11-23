@extends('layouts.user')

@section('title', 'Booking & DP QRIS')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1 text-dark">Booking Pemeriksaan</h3>
    <p class="text-muted mb-0">Pilih hewan, dokter yang bertugas, jadwal kunjungan, serta unggah bukti DP QRIS.</p>
</div>

@if($errors->any())
    <div class="alert alert-danger rounded-3">
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $latestBooking = $bookings->first();
@endphp

<div class="row g-4 align-items-start">
    {{-- KIRI: Form Booking & DP QRIS --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3">Booking & DP QRIS</h5>

            @if($hewans->isEmpty())
                <div class="alert alert-warning rounded-3 small mb-0">
                    Anda belum memiliki data hewan. Silakan tambahkan hewan terlebih dahulu di menu
                    <a href="{{ route('user.hewan.index') }}" class="fw-bold text-decoration-underline">Hewan Saya</a>.
                </div>
            @elseif($dokters->isEmpty())
                <div class="alert alert-danger rounded-3 small mb-0">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    <strong>Dokter sedang tidak tersedia.</strong> Saat ini belum ada dokter yang bertugas. Silakan cek kembali pada jadwal berikutnya agar tidak perlu jauh-jauh ke klinik.
                </div>
            @else
                <form action="{{ route('user.booking.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Hewan</label>
                        <select name="hewan_id" class="form-select rounded-3" required>
                            <option value="" disabled selected>-- Pilih Hewan --</option>
                            @foreach($hewans as $hewan)
                                <option value="{{ $hewan->hewan_id }}" {{ old('hewan_id') == $hewan->hewan_id ? 'selected' : '' }}>
                                    {{ $hewan->nama_hewan }} ({{ $hewan->jenis_hewan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Dokter Tersedia</label>
                        <select name="dokter_id" class="form-select rounded-3" required>
                            <option value="" disabled selected>-- Pilih Dokter --</option>
                            @foreach($dokters as $dokter)
                                <option value="{{ $dokter->dokter_id }}" {{ old('dokter_id') == $dokter->dokter_id ? 'selected' : '' }}>
                                    {{ $dokter->nama_dokter }} — {{ $dokter->spesialis }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Tanggal Kunjungan</label>
                        <input type="date" name="tanggal_booking" class="form-control rounded-3" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_booking', date('Y-m-d')) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Keluhan / Gejala</label>
                        <textarea name="keluhan" rows="2" class="form-control rounded-3" placeholder="Contoh: Tidak nafsu makan sejak kemarin" required>{{ old('keluhan') }}</textarea>
                    </div>

                    {{-- Kotak QRIS DP Rp 20.000 --}}
                    <div class="border border-2 rounded-4 p-3 text-center mb-3" style="border-style: dashed !important; background-color: #f8fafc;">
                        <p class="fw-bold small mb-2 text-dark">DP QRIS: Rp 20.000</p>
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=KHP-VET-DP-20000" alt="QRIS KHP VET" class="img-fluid rounded-2 border bg-white p-1">
                        <p class="text-muted mb-0 mt-2" style="font-size: 11px;">Scan QRIS di atas untuk pembayaran DP komitmen jadwal</p>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Upload Bukti DP (JPG/PNG maks 2MB)</label>
                        <input type="file" name="bukti_transfer" class="form-control rounded-3" accept="image/png,image/jpeg,image/jpg" required>
                    </div>

                    <button type="submit" class="btn w-100 text-white fw-semibold py-2 rounded-3 shadow-sm" style="background-color: #10b981;">
                        Kirim DP & Buat Booking
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- KANAN: Tabel Jadwal Booking Anda --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Jadwal Booking Anda</h5>
                <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3 py-2">{{ $bookings->count() }} Booking</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-secondary">
                            <th>Antrean</th>
                            <th>Tanggal</th>
                            <th>Hewan</th>
                            <th>Dokter</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>
                                    <span class="badge bg-dark rounded-pill px-2">#{{ $booking->no_antrean }}</span>
                                </td>
                                <td class="small">{{ \Carbon\Carbon::parse($booking->tanggal_booking)->format('d/m/Y') }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $booking->nama_hewan }}</div>
                                    <div class="text-muted small">{{ $booking->jenis_hewan }}</div>
                                </td>
                                <td class="small">{{ $booking->dokter->nama_dokter ?? '-' }}</td>
                                <td>
                                    @php
                                        $badgeColor = match($booking->status_booking) {
                                            'Pending'   => 'bg-warning-subtle text-warning-emphasis',
                                            'Disetujui', 'Dikonfirmasi' => 'bg-success-subtle text-success-emphasis',
                                            'Selesai'   => 'bg-primary-subtle text-primary-emphasis',
                                            default     => 'bg-danger-subtle text-danger-emphasis',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeColor }} rounded-pill px-3 py-1">
                                        {{ $booking->status_booking }}
                                    </span>
                                    @if($booking->pembayaranDp)
                                        <div class="text-muted mt-1" style="font-size: 11px;">
                                            DP: {{ $booking->pembayaranDp->status_verifikasi }}
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-sm btn-dark rounded-3 px-2 py-1"
                                            style="font-size: 12px;"
                                            onclick="bukaModalStruk(
                                                '#{{ $booking->no_antrean }}',
                                                '{{ addslashes(Auth::user()->nama ?? Auth::user()->name ?? 'Pasien KHP VET') }}',
                                                '{{ addslashes($booking->nama_hewan) }}',
                                                '{{ addslashes($booking->jenis_hewan) }}',
                                                '{{ \Carbon\Carbon::parse($booking->tanggal_booking)->format('d-m-Y') }}',
                                                '{{ addslashes($booking->dokter->nama_dokter ?? '-') }}',
                                                '{{ $booking->status_booking }}'
                                            )">
                                        <i class="bi bi-receipt me-1"></i>Lihat Struk
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada jadwal booking. Silakan buat booking melalui form di samping.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- POPUP MODAL STRUK ANTREAN DIGITAL PASIEN (Sesuai Gambar 4.4.12) --}}
<div class="modal fade" id="modalStrukAntrean" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 370px;">
        <div class="modal-content bg-white rounded-4 border-0 shadow-lg p-4 text-center">

            {{-- Header Klinik --}}
            <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px; background-color: #005f73; color: #fff; font-size: 12px;">
                    <i class="bi bi-heart-pulse-fill"></i>
                </span>
                <h6 class="fw-bold mb-0 text-dark" style="letter-spacing: 0.5px;">KHP VET CLINIC</h6>
            </div>
            <p class="text-muted mb-3" style="font-size: 12px;">Struk Antrean Digital Pasien</p>

            <hr class="my-2" style="border-top: 2px dashed #cbd5e1; opacity: 1;">

            {{-- Kotak Highlight Nomor Antrean --}}
            <div class="rounded-3 py-3 px-2 my-3 border" style="background: linear-gradient(135deg, #e0f7f6 0%, #cffafe 100%); border-color: #0a9396 !important;">
                <p class="text-uppercase fw-bold mb-1" style="font-size: 11px; letter-spacing: 1px; color: #005f73;">
                    NOMOR ANTREAN
                </p>
                <div class="fw-bold" id="modalNomorAntrean" style="font-size: 3rem; line-height: 1.05; color: #005f73;">
                    #{{ $latestBooking->no_antrean ?? '1' }}
                </div>
            </div>

            {{-- Detail Informasi Pasien --}}
            <div class="border rounded-3 p-3 text-start bg-light mb-3" style="font-size: 13px;">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Pemilik:</span>
                    <span class="fw-bold text-dark" id="modalPemilik">{{ Auth::user()->nama ?? Auth::user()->name ?? 'Pasien' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Pasien:</span>
                    <span class="fw-bold text-dark" id="modalPasien">{{ $latestBooking->nama_hewan ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Jenis:</span>
                    <span class="fw-bold text-dark" id="modalJenis">{{ $latestBooking->jenis_hewan ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Tgl Periksa:</span>
                    <span class="fw-bold text-dark" id="modalTanggal">{{ $latestBooking ? \Carbon\Carbon::parse($latestBooking->tanggal_booking)->format('d-m-Y') : '-' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Dokter:</span>
                    <span class="fw-bold text-dark" id="modalDokter">{{ $latestBooking->dokter->nama_dokter ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Status:</span>
                    <span class="fw-bold text-warning-emphasis" id="modalStatus">{{ $latestBooking->status_booking ?? 'Pending' }}</span>
                </div>
            </div>

            {{-- Catatan Instruksi Klinik --}}
            <p class="text-danger fw-semibold mb-3" style="font-size: 11px; line-height: 1.4;">
                *Silakan Screenshot struk ini &amp; tunjukkan kepada petugas pendaftaran klinik.
            </p>

            {{-- Tombol Tutup Struk --}}
            <button type="button" class="btn btn-dark w-100 rounded-3 py-2 fw-semibold" data-bs-dismiss="modal">
                Tutup Struk
            </button>
        </div>
    </div>
</div>

<script>
    function bukaModalStruk(nomor, pemilik, pasien, jenis, tanggal, dokter, status) {
        document.getElementById('modalNomorAntrean').textContent = nomor;
        document.getElementById('modalPemilik').textContent      = pemilik;
        document.getElementById('modalPasien').textContent       = pasien;
        document.getElementById('modalJenis').textContent        = jenis;
        document.getElementById('modalTanggal').textContent      = tanggal;
        document.getElementById('modalDokter').textContent       = dokter;
        document.getElementById('modalStatus').textContent       = status;

        const modalEl = document.getElementById('modalStrukAntrean');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }

    // Otomatis tampilkan popup struk setelah user baru saja mengirim form booking
    @if(session('success') && $latestBooking)
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('modalStrukAntrean');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        });
    @endif
</script>
@endsection