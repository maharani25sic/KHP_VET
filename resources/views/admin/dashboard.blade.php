@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #005f73;">Selamat Datang, {{ Auth::user()->nama_lengkap }}! 👋</h2>
            <p class="text-muted mb-0">Sistem pengelolaan informasi, verifikasi DP, dan antrean klinik KHP VET.</p>
        </div>
        <a href="{{ route('admin.booking.index') }}" class="btn text-white rounded-pill px-4 py-2 fw-semibold shadow-sm"
            style="background-color: #0a9396;">
            <i class="bi bi-patch-check me-1"></i> Cek Verifikasi DP
        </a>
    </div>

    {{-- 3 Kartu Statistik --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 card-stat-teal h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-bold text-uppercase">Antrean Hari Ini</small>
                        <h2 class="fw-bold mt-1 mb-0">{{ $totalAntreanHariIni }} Antrean</h2>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px; background-color: #e0fbfc; color: #005f73;">
                        <i class="bi bi-calendar2-check fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 card-stat-warning h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-bold text-uppercase">DP Perlu Verifikasi</small>
                        <h2 class="fw-bold mt-1 mb-0 text-warning">{{ $menungguVerifikasi }} Booking</h2>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px; background-color: #fff3cd; color: #ca6702;">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 card-stat-green h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-bold text-uppercase">Total Pasien Hewan</small>
                        <h2 class="fw-bold mt-1 mb-0">{{ $totalPasien }} Ekor</h2>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px; background-color: #d8f3dc; color: #2a9d8f;">
                        <i class="bi bi-heart-pulse fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris Grafik & Tabel Antrean Hari Ini --}}
    <div class="row g-4">
        {{-- Visualisasi Jenis Hewan --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h6 class="fw-bold mb-3" style="color: #005f73;">
                    <i class="bi bi-pie-chart-fill me-2"></i>Visualisasi Jenis Hewan Terbanyak
                </h6>
                <div class="d-flex justify-content-center align-items-center my-auto" style="height: 240px;">
                    @if($statistikHewan->isEmpty())
                        <p class="text-muted small">Belum ada data hewan terdaftar.</p>
                    @else
                        <canvas id="chartJenisHewan"></canvas>
                    @endif
                </div>
            </div>
        </div>

        {{-- Daftar Reservasi Hari Ini --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="color: #005f73;">
                        <i class="bi bi-list-ol me-2"></i>Reservasi Antrean Masuk Hari Ini
                    </h6>
                    <span class="badge rounded-pill px-3 py-2" style="background-color: #e0fbfc; color: #005f73;">
                        {{ now()->translatedFormat('d M Y') }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Antrean</th>
                                <th>Pemilik</th>
                                <th>Hewan</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($antreanHariIni as $item)
                                <tr>
                                    <td class="fw-bold" style="color: #005f73;">#{{ $item->no_antrean ?? '-' }}</td>
                                    <td>{{ $item->hewan->user->nama_lengkap ?? '-' }}</td>
                                    <td>{{ $item->hewan->nama_hewan ?? '-' }} <small class="text-muted">({{ $item->hewan->jenis_hewan ?? '-' }})</small></td>
                                    <td class="small text-muted">{{ \Illuminate\Support\Str::limit($item->keluhan, 30) }}</td>
                                    <td>
                                        @if($item->status_booking === 'Disetujui')
                                            <span class="badge bg-success rounded-pill">Disetujui</span>
                                        @elseif($item->status_booking === 'Ditolak')
                                            <span class="badge bg-danger rounded-pill">Ditolak</span>
                                        @else
                                            <span class="badge bg-warning text-dark rounded-pill">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada antrean kunjungan untuk hari ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartJenisHewan');
    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($statistikHewan->pluck('jenis_hewan')) !!},
                datasets: [{
                    data: {!! json_encode($statistikHewan->pluck('total')) !!},
                    backgroundColor: ['#005f73', '#0a9396', '#94d2bd', '#ee9b00', '#ca6702', '#ae2012'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
</script>
@endpush