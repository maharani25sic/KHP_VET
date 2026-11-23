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
                    </tr>
                </thead>
                <tbody>
                    @forelse($antreanAktif as $item)
                        <tr>
                            <td class="fw-bold text-primary">#{{ $item->no_antrean }}</td>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada antrean aktif saat ini. Klik <strong>+ Booking Baru</strong> untuk membuat jadwal!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection