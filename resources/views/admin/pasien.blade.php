@extends('layouts.admin')

@section('title', 'Data Pasien Hewan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="color: #005f73;">Data Pasien Hewan</h2>
            <p class="text-muted mb-0">Direktori seluruh pasien hewan terdaftar beserta data pemiliknya.</p>
        </div>

        {{-- Filter Jenis Hewan & Kolom Pencarian --}}
        <form action="{{ route('admin.pasien.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
            <select name="jenis" onchange="this.form.submit()"
                class="form-select form-select-sm shadow-sm rounded-pill border-0 px-3"
                style="min-width: 170px; cursor: pointer;">
                <option value="semua" {{ $jenis === 'semua' ? 'selected' : '' }}>Semua Jenis Hewan</option>
                @foreach($daftarJenis as $j)
                    <option value="{{ $j }}" {{ $jenis === $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>

            <div class="input-group input-group-sm shadow-sm rounded-pill overflow-hidden bg-white" style="min-width: 240px;">
                <input type="text" name="search" value="{{ $search }}" class="form-control border-0 ps-3"
                    placeholder="Cari hewan / pemilik / HP...">
                <button class="btn text-white px-3" type="submit" style="background-color: #005f73;">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            @if($search || $jenis !== 'semua')
                <a href="{{ route('admin.pasien.index') }}"
                    class="btn btn-sm btn-outline-secondary rounded-pill px-2 d-flex align-items-center" title="Reset filter">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Hewan</th>
                        <th>Jenis & Ras</th>
                        <th>Umur</th>
                        <th>Pemilik</th>
                        <th>Kontak Pemilik</th>
                        <th class="text-center">Total Kunjungan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hewans as $hewan)
                        <tr>
                            <td class="fw-bold text-muted">#{{ $hewan->hewan_id }}</td>
                            <td class="fw-bold" style="color: #005f73;">{{ $hewan->nama_hewan }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1" style="background-color: #e0fbfc; color: #005f73;">
                                    {{ $hewan->jenis_hewan }}
                                </span>
                                <span class="text-muted small ms-1">{{ $hewan->ras_hewan }}</span>
                            </td>
                            <td>{{ $hewan->umur_hewan }}</td>
                            <td class="fw-semibold">{{ $hewan->user->nama_lengkap ?? '-' }}</td>
                            <td class="small text-muted">
                                <div><i class="bi bi-telephone me-1"></i>{{ $hewan->user->no_hp ?? '-' }}</div>
                                <div><i class="bi bi-envelope me-1"></i>{{ $hewan->user->email ?? '-' }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border rounded-pill px-3">
                                    {{ $hewan->bookings_count }}x Periksa
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">Data pasien hewan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $hewans->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection