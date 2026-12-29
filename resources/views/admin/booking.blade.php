@extends('layouts.admin')

@section('title', 'Verifikasi & Booking')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="color: #005f73;">Verifikasi DP & Laporan Booking</h2>
            <p class="text-muted mb-0">Periksa bukti transfer QRIS Rp 20.000 dan validasi antrean pasien.</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            {{-- Filter Cepat Status --}}
            <div class="btn-group shadow-sm rounded-pill bg-white p-1">
                <a href="{{ route('admin.booking.index', ['status' => 'semua', 'jenis' => $jenis, 'search' => $search]) }}"
                    class="btn btn-sm rounded-pill px-3 fw-semibold {{ $filter === 'semua' ? 'text-white' : 'text-muted' }}"
                    style="{{ $filter === 'semua' ? 'background-color: #005f73;' : '' }}">
                    Semua Booking
                </a>
                <a href="{{ route('admin.booking.index', ['status' => 'pending', 'jenis' => $jenis, 'search' => $search]) }}"
                    class="btn btn-sm rounded-pill px-3 fw-semibold {{ $filter === 'pending' ? 'text-white' : 'text-muted' }}"
                    style="{{ $filter === 'pending' ? 'background-color: #ee9b00;' : '' }}">
                    Perlu Verifikasi
                    @if($jumlahPending > 0)
                        <span class="badge bg-danger rounded-pill ms-1">{{ $jumlahPending }}</span>
                    @endif
                </a>
            </div>

            {{-- Filter Jenis Hewan & Kolom Pencarian --}}
            <form action="{{ route('admin.booking.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                <input type="hidden" name="status" value="{{ $filter }}">

                <select name="jenis" onchange="this.form.submit()"
                    class="form-select form-select-sm shadow-sm rounded-pill border-0 px-3"
                    style="min-width: 170px; cursor: pointer;">
                    <option value="semua" {{ $jenis === 'semua' ? 'selected' : '' }}>Semua Jenis Hewan</option>
                    @foreach($daftarJenis as $j)
                        <option value="{{ $j }}" {{ $jenis === $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>

                <div class="input-group input-group-sm shadow-sm rounded-pill overflow-hidden bg-white" style="min-width: 220px;">
                    <input type="text" name="search" value="{{ $search }}" class="form-control border-0 ps-3"
                        placeholder="Cari pemilik / hewan / HP...">
                    <button class="btn text-white px-3" type="submit" style="background-color: #005f73;">
                        <i class="bi bi-search"></i>
                    </button>
                </div>

                @if($search || $jenis !== 'semua')
                    <a href="{{ route('admin.booking.index', ['status' => $filter]) }}"
                        class="btn btn-sm btn-outline-secondary rounded-pill px-2 d-flex align-items-center" title="Reset filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Antrean</th>
                        <th>Pemilik & No. HP</th>
                        <th>Hewan</th>
                        <th>Dokter & Tanggal</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $item)
                        <tr>
                            <td class="fw-bold" style="color: #005f73;">#{{ $item->no_antrean ?? '-' }}</td>
                            <td>
                                <div class="fw-semibold">{{ $item->user->nama_lengkap ?? $item->hewan->user->nama_lengkap ?? '-' }}</div>
                                <small class="text-muted">{{ $item->user->no_hp ?? $item->hewan->user->no_hp ?? '-' }}</small>
                            </td>
                            <td>
                                <span class="fw-semibold">{{ $item->hewan->nama_hewan ?? '-' }}</span>
                                <span class="badge bg-light text-dark border ms-1">{{ $item->hewan->jenis_hewan ?? '-' }}</span>
                            </td>
                            <td>
                                <div class="small fw-semibold">{{ $item->dokter->nama_dokter ?? '-' }}</div>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal_booking)->translatedFormat('d M Y') }}</small>
                            </td>
                            <td class="small text-muted" style="max-width: 200px;">{{ $item->keluhan }}</td>
                            <td>
                                @if($item->status_booking === 'Disetujui')
                                    <span class="badge bg-success rounded-pill px-3">Disetujui</span>
                                @elseif($item->status_booking === 'Ditolak')
                                    <span class="badge bg-danger rounded-pill px-3">Ditolak</span>
                                @elseif($item->status_booking === 'Selesai')
                                    <span class="badge bg-secondary rounded-pill px-3">Selesai</span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill px-3">Pending</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <button type="button"
                                    class="btn btn-sm rounded-pill px-3 fw-semibold {{ $item->status_booking === 'Pending' ? 'text-white shadow-sm' : 'btn-outline-secondary' }}"
                                    style="{{ $item->status_booking === 'Pending' ? 'background-color: #0a9396;' : '' }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalVerifikasi{{ $item->booking_id }}">
                                    <i class="bi bi-image me-1"></i>
                                    {{ $item->status_booking === 'Pending' ? 'Cek Bukti DP' : 'Detail Bukti' }}
                                </button>
                            </td>
                        </tr>

                        {{-- Modal Cek Bukti DP & Validasi --}}
                        <div class="modal fade" id="modalVerifikasi{{ $item->booking_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold" style="color: #005f73;">
                                            Validasi Bukti DP — Antrean #{{ $item->no_antrean }}
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="bg-light rounded-3 p-3 mb-3 small">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted">Pemilik:</span>
                                                <span class="fw-semibold">{{ $item->user->nama_lengkap ?? $item->hewan->user->nama_lengkap ?? '-' }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-muted">Pasien Hewan:</span>
                                                <span class="fw-semibold">{{ $item->hewan->nama_hewan ?? '-' }} ({{ $item->hewan->jenis_hewan ?? '-' }})</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted">Nominal DP:</span>
                                                <span class="fw-bold text-success">Rp {{ number_format($item->pembayaranDp->jumlah_dp ?? 20000, 0, ',', '.') }}</span>
                                            </div>
                                        </div>

                                        <p class="fw-semibold small mb-2">Screenshot Bukti Transfer QRIS:</p>
                                        <div class="text-center border rounded-3 p-2 bg-white">
                                            @if($item->pembayaranDp && $item->pembayaranDp->bukti_transfer)
                                                <img src="{{ asset('storage/' . $item->pembayaranDp->bukti_transfer) }}"
                                                    alt="Bukti Transfer DP"
                                                    class="img-fluid rounded-3"
                                                    style="max-height: 320px; object-fit: contain;">
                                            @else
                                                <div class="py-4 text-muted small">
                                                    <i class="bi bi-file-earmark-x fs-3 d-block mb-1"></i>
                                                    Tidak ada lampiran bukti transfer (Data Dummy / Manual).
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 pt-0 d-flex justify-content-between">
                                        <form action="{{ route('admin.booking.verifikasi', $item->booking_id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="aksi" value="Ditolak">
                                            <button type="submit" class="btn btn-outline-danger rounded-pill px-4 fw-semibold">
                                                <i class="bi bi-x-circle me-1"></i> Tolak (Tidak Valid)
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.booking.verifikasi', $item->booking_id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="aksi" value="Disetujui">
                                            <button type="submit" class="btn text-white rounded-pill px-4 fw-semibold"
                                                style="background-color: #2a9d8f;">
                                                <i class="bi bi-check-circle me-1"></i> Setujui (Valid)
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">Belum ada data booking yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $bookings->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection