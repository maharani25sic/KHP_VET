@extends('layouts.user')

@section('title', 'Riwayat Rekam Medis')

@section('content')
{{-- Header & Badge Jumlah Catatan --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1 text-dark">Riwayat Periksa</h3>
        <p class="text-muted mb-0">Catatan hasil pemeriksaan medis, diagnosa, dan terapi obat hewan kesayangan Anda.</p>
    </div>
    <div>
        <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3 py-2">
            {{ $riwayats->count() }} Catatan Rekam Medis
        </span>
    </div>
</div>

{{-- List Card Riwayat Rekam Medis (POV Customer) --}}
<div class="d-flex flex-column gap-3">
    @forelse($riwayats as $rm)
        <div class="card border-0 shadow-sm rounded-4 p-4">
            {{-- Header Card: Nama Hewan, Badge Jenis & Tanggal Periksa --}}
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pb-3 mb-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 46px; height: 46px; background-color: #e6f4f4; color: #0a9396;">
                        <i class="bi bi-file-medical-fill fs-5"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h5 class="fw-bold mb-0 text-dark">{{ $rm->hewan->nama_hewan ?? '-' }}</h5>
                            @if(!empty($rm->hewan->jenis_hewan))
                                <span class="badge rounded-pill px-2 py-1 fw-semibold" style="background-color: #e6f4f4; color: #0a9396; font-size: 0.75rem;">
                                    {{ $rm->hewan->jenis_hewan }}
                                </span>
                            @endif
                        </div>
                        <small class="text-muted">Catatan Pemeriksaan Klinik KHP Vet</small>
                    </div>
                </div>

                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill bg-light text-secondary small fw-semibold">
                    <i class="bi bi-calendar-event" style="color: #0a9396;"></i>
                    {{ \Carbon\Carbon::parse($rm->tanggal_periksa)->format('d M Y') }}
                </div>
            </div>

            {{-- Isi Card: 2 Kolom (Diagnosa & Terapi/Obat) --}}
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <div class="bg-light rounded-3 p-3 h-100">
                        <div class="d-flex align-items-center gap-2 small fw-semibold text-secondary mb-1">
                            <i class="bi bi-clipboard2-pulse" style="color: #0a9396;"></i>
                            Diagnosa Penyakit
                        </div>
                        <div class="text-dark mb-0">{{ $rm->diagnosa }}</div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="bg-light rounded-3 p-3 h-100">
                        <div class="d-flex align-items-center gap-2 small fw-semibold text-secondary mb-1">
                            <i class="bi bi-capsule" style="color: #0a9396;"></i>
                            Terapi &amp; Obat
                        </div>
                        <div class="text-dark mb-0">{{ $rm->terapi_obat }}</div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 64px; height: 64px; background-color: #e6f4f4; color: #0a9396;">
                <i class="bi bi-journal-medical fs-3"></i>
            </div>
            <h5 class="fw-bold text-dark">Belum Ada Riwayat Pemeriksaan</h5>
            <p class="text-muted mb-0">Catatan medis, diagnosa, dan resep obat hewan Anda akan muncul di sini setelah selesai diperiksa oleh dokter.</p>
        </div>
    @endforelse
</div>
@endsection