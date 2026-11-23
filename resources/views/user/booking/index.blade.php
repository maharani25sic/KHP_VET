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
    // Ambil booking terbaru untuk ditampilkan langsung sebagai Struk Antrean Digital
    $strukBooking = $bookings->first();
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

    {{-- KANAN: Struk Antrean Digital & Daftar Booking Saya --}}
    <div class="col-lg-7 d-flex flex-column gap-4">

        {{-- KARTU STRUK ANTREAN DIGITAL (Sesuai Mockup) --}}
        @if($strukBooking)
            @php
                $isValid = in_array($strukBooking->status_booking, ['Disetujui', 'Dikonfirmasi', 'Selesai']);
                $statusText = $isValid ? 'DISETUJUI (VALID)' : 'MENUNGGU VERIFIKASI (PENDING)';
                $statusBg   = $isValid ? '#d1fae5' : '#fef3c7';
                $statusTextCol = $isValid ? '#059669' : '#d97706';
            @endphp
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center bg-white" id="kartuStruk">
                <h6 class="fw-bold text-uppercase mb-0 text-dark" style="letter-spacing: 0.5px;">KHP VET CLINIC</h6>
                <p class="text-muted small mb-3">Struk Antrean Digital</p>

                <hr class="my-2" style="border-top: 2px dashed #cbd5e1; opacity: 1;">

                <p class="text-uppercase fw-semibold text-secondary mt-3 mb-1" style="font-size: 11px; letter-spacing: 1px;">
                    NOMOR ANTREAN
                </p>
                <div class="fw-bold my-1" id="strukNomor" style="font-size: 3.25rem; line-height: 1.1; color: #0284c7;">
                    #{{ $strukBooking->no_antrean }}
                </div>

                <p class="small text-dark mt-2 mb-1">
                    <strong>Pasien:</strong>
                    <span id="strukPasien">{{ $strukBooking->nama_hewan }} ({{ $strukBooking->jenis_hewan }})</span>
                </p>
                <p class="text-muted mb-3" style="font-size: 12px;" id="strukInfo">
                    {{ $strukBooking->dokter->nama_dokter ?? '-' }} &bull;
                    {{ \Carbon\Carbon::parse($strukBooking->tanggal_booking)->format('d/m/Y') }}
                </p>

                <div>
                    <span id="strukBadge" class="badge rounded-pill px-3 py-2 fw-bold"
                          style="background-color: {{ $statusBg }}; color: {{ $statusTextCol }}; font-size: 11px; letter-spacing: 0.4px;">
                        {{ $statusText }}
                    </span>
                </div>
            </div>
        @endif

        {{-- TABEL DAFTAR BOOKING ANDA --}}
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
                            <th class="text-center">Struk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            @php
                                $validRow = in_array($booking->status_booking, ['Disetujui', 'Dikonfirmasi', 'Selesai']);
                            @endphp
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
                                            class="btn btn-sm btn-outline-info rounded-3"
                                            title="Tampilkan Struk"
                                            onclick="tampilkanStruk(
                                                '#{{ $booking->no_antrean }}',
                                                '{{ addslashes($booking->nama_hewan) }} ({{ addslashes($booking->jenis_hewan) }})',
                                                '{{ addslashes($booking->dokter->nama_dokter ?? '-') }} • {{ \Carbon\Carbon::parse($booking->tanggal_booking)->format('d/m/Y') }}',
                                                {{ $validRow ? 'true' : 'false' }}
                                            )">
                                        <i class="bi bi-receipt"></i>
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

<script>
    function tampilkanStruk(nomor, pasien, info, isValid) {
        document.getElementById('strukNomor').textContent  = nomor;
        document.getElementById('strukPasien').textContent = pasien;
        document.getElementById('strukInfo').textContent   = info;

        const badge = document.getElementById('strukBadge');
        if (isValid) {
            badge.textContent = 'DISETUJUI (VALID)';
            badge.style.backgroundColor = '#d1fae5';
            badge.style.color = '#059669';
        } else {
            badge.textContent = 'MENUNGGU VERIFIKASI (PENDING)';
            badge.style.backgroundColor = '#fef3c7';
            badge.style.color = '#d97706';
        }

        document.getElementById('kartuStruk').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
</script>
@endsection