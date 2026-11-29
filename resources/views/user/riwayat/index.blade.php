@extends('layouts.user')

@section('title', 'Riwayat Rekam Medis')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1 text-dark">Riwayat Periksa</h3>
    <p class="text-muted mb-0">Catatan hasil pemeriksaan medis, diagnosa, dan terapi obat hewan kesayangan Anda.</p>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Riwayat Rekam Medis Hewan Anda</h5>
        <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3 py-2">{{ $riwayats->count() }} Catatan</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background-color: #005f73; color: #ffffff;">
                <tr class="small">
                    <th class="py-3 ps-3 rounded-start-3">Tanggal Periksa</th>
                    <th class="py-3">Nama Hewan</th>
                    <th class="py-3">Diagnosa Penyakit</th>
                    <th class="py-3 pe-3 rounded-end-3">Terapi &amp; Obat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayats as $rm)
                    <tr>
                        <td class="ps-3 small fw-semibold">
                            {{ \Carbon\Carbon::parse($rm->tanggal_periksa)->format('d M Y') }}
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $rm->hewan->nama_hewan ?? '-' }}</div>
                            <div class="text-muted small">{{ $rm->hewan->jenis_hewan ?? '' }}</div>
                        </td>
                        <td class="small">{{ $rm->diagnosa }}</td>
                        <td class="pe-3 small">{{ $rm->terapi_obat }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-5">
                            Belum ada riwayat pemeriksaan medis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection