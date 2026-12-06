@extends('layouts.admin')

@section('title', 'Rekam Medis Pasien')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="color: #005f73;">Rekam Medis Pasien</h2>
            <p class="text-muted mb-0">Input hasil pemeriksaan dokter dan kelola riwayat medis seluruh pasien hewan.</p>
        </div>

        <button type="button" class="btn text-white rounded-pill px-4 py-2 fw-semibold shadow-sm"
            style="background-color: #0a9396;" data-bs-toggle="modal" data-bs-target="#modalTambahManual">
            <i class="bi bi-file-earmark-plus me-1"></i> Input Rekam Medis Manual
        </button>
    </div>

    {{-- Bagian 1: Antrean Pasien Siap Diperiksa (Status Disetujui) --}}
    @if($antreanPeriksa->count() > 0)
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="border-left: 5px solid #0a9396 !important;">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold mb-0" style="color: #005f73;">
                    <i class="bi bi-clipboard2-pulse me-2"></i>Pasien Siap Diperiksa ({{ $antreanPeriksa->count() }} Antrean)
                </h6>
                <span class="badge rounded-pill px-3 py-1" style="background-color: #e0fbfc; color: #005f73;">
                    Status: Disetujui
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Antrean</th>
                            <th>Pasien Hewan</th>
                            <th>Pemilik</th>
                            <th>Dokter & Jadwal</th>
                            <th>Keluhan Awal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($antreanPeriksa as $b)
                            <tr>
                                <td class="fw-bold" style="color: #005f73;">#{{ $b->no_antrean ?? '-' }}</td>
                                <td>
                                    <span class="fw-bold">{{ $b->hewan->nama_hewan ?? '-' }}</span>
                                    <span class="badge bg-light text-dark border ms-1">{{ $b->hewan->jenis_hewan ?? '-' }}</span>
                                </td>
                                <td>{{ $b->hewan->user->nama_lengkap ?? '-' }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $b->dokter->nama_dokter ?? '-' }}</div>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($b->tanggal_booking)->translatedFormat('d M Y') }}</small>
                                </td>
                                <td class="text-muted small">{{ $b->keluhan }}</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm text-white rounded-pill px-3 fw-semibold"
                                        style="background-color: #005f73;" data-bs-toggle="modal"
                                        data-bs-target="#modalPeriksa{{ $b->booking_id }}">
                                        <i class="bi bi-stethoscope me-1"></i> Input Pemeriksaan
                                    </button>
                                </td>
                            </tr>

                            {{-- Modal Input Pemeriksaan dari Antrean --}}
                            <div class="modal fade" id="modalPeriksa{{ $b->booking_id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow rounded-4">
                                        <form action="{{ route('admin.rekam-medis.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="hewan_id" value="{{ $b->hewan_id }}">
                                            <input type="hidden" name="booking_id" value="{{ $b->booking_id }}">

                                            <div class="modal-header border-0 pb-0">
                                                <h5 class="modal-title fw-bold" style="color: #005f73;">
                                                    Catat Rekam Medis: {{ $b->hewan->nama_hewan ?? '-' }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-light border rounded-3 small mb-3">
                                                    <strong>Pemilik:</strong> {{ $b->hewan->user->nama_lengkap ?? '-' }} <br>
                                                    <strong>Keluhan:</strong> {{ $b->keluhan }}
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small">Tanggal Periksa</label>
                                                    <input type="date" name="tanggal_periksa" class="form-control rounded-3"
                                                        value="{{ $b->tanggal_booking }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold small">Diagnosa Dokter</label>
                                                    <textarea name="diagnosa" rows="3" class="form-control rounded-3"
                                                        placeholder="Tuliskan hasil pemeriksaan dan diagnosa penyakit..." required></textarea>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label fw-semibold small">Terapi & Resep Obat</label>
                                                    <textarea name="terapi_obat" rows="3" class="form-control rounded-3"
                                                        placeholder="Tuliskan tindakan medis, dosis obat, atau saran perawatan..." required></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 pt-0">
                                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn text-white rounded-pill px-4 fw-semibold" style="background-color: #0a9396;">
                                                    Simpan & Selesaikan Kunjungan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Bagian 2: Riwayat Rekam Medis Tersimpan --}}
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h6 class="fw-bold mb-0" style="color: #005f73;">
                <i class="bi bi-journal-medical me-2"></i>Arsip Riwayat Rekam Medis
            </h6>

            <form action="{{ route('admin.rekam-medis.index') }}" method="GET" class="d-flex gap-2">
                <div class="input-group input-group-sm rounded-pill overflow-hidden border" style="width: 260px;">
                    <input type="text" name="search" value="{{ $search }}" class="form-control border-0 ps-3"
                        placeholder="Cari hewan / pemilik / diagnosa...">
                    <button class="btn border-0 text-white px-3" type="submit" style="background-color: #005f73;">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                @if($search)
                    <a href="{{ route('admin.rekam-medis.index') }}" class="btn btn-sm btn-light rounded-pill px-3">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Tanggal Periksa</th>
                        <th>Pasien Hewan</th>
                        <th>Pemilik</th>
                        <th>Diagnosa</th>
                        <th>Terapi & Obat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekamMedisList as $rm)
                        <tr>
                            <td class="fw-bold text-muted">#{{ $rm->rm_id }}</td>
                            <td class="small fw-semibold">{{ \Carbon\Carbon::parse($rm->tanggal_periksa)->translatedFormat('d M Y') }}</td>
                            <td>
                                <span class="fw-bold" style="color: #005f73;">{{ $rm->hewan->nama_hewan ?? '-' }}</span>
                                <small class="text-muted d-block">{{ $rm->hewan->jenis_hewan ?? '-' }}</small>
                            </td>
                            <td>{{ $rm->hewan->user->nama_lengkap ?? '-' }}</td>
                            <td style="max-width: 230px;">{{ $rm->diagnosa }}</td>
                            <td style="max-width: 230px;" class="text-muted small">{{ $rm->terapi_obat }}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1"
                                    data-bs-toggle="modal" data-bs-target="#modalEditRm{{ $rm->rm_id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <form action="{{ route('admin.rekam-medis.destroy', $rm->rm_id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus catatan rekam medis ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- Modal Edit Rekam Medis --}}
                        <div class="modal fade" id="modalEditRm{{ $rm->rm_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <form action="{{ route('admin.rekam-medis.update', $rm->rm_id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold" style="color: #005f73;">
                                                Edit Rekam Medis: {{ $rm->hewan->nama_hewan ?? '-' }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold small">Tanggal Periksa</label>
                                                <input type="date" name="tanggal_periksa" class="form-control rounded-3"
                                                    value="{{ $rm->tanggal_periksa }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold small">Diagnosa</label>
                                                <textarea name="diagnosa" rows="3" class="form-control rounded-3" required>{{ $rm->diagnosa }}</textarea>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label fw-semibold small">Terapi & Obat</label>
                                                <textarea name="terapi_obat" rows="3" class="form-control rounded-3" required>{{ $rm->terapi_obat }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn text-white rounded-pill px-4 fw-semibold" style="background-color: #005f73;">
                                                Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">Belum ada arsip rekam medis yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $rekamMedisList->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- Modal Input Rekam Medis Manual --}}
    <div class="modal fade" id="modalTambahManual" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('admin.rekam-medis.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold" style="color: #005f73;">Input Rekam Medis Manual</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Pilih Pasien Hewan</label>
                            <select name="hewan_id" class="form-select rounded-3" required>
                                <option value="">-- Pilih Hewan & Pemilik --</option>
                                @foreach($semuaHewan as $h)
                                    <option value="{{ $h->hewan_id }}">
                                        {{ $h->nama_hewan }} ({{ $h->jenis_hewan }}) — Pemilik: {{ $h->user->nama_lengkap ?? '-' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Tanggal Periksa</label>
                            <input type="date" name="tanggal_periksa" class="form-control rounded-3"
                                value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Diagnosa Dokter</label>
                            <textarea name="diagnosa" rows="3" class="form-control rounded-3"
                                placeholder="Tuliskan diagnosa..." required></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold small">Terapi & Resep Obat</label>
                            <textarea name="terapi_obat" rows="3" class="form-control rounded-3"
                                placeholder="Tuliskan terapi & obat..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn text-white rounded-pill px-4 fw-semibold" style="background-color: #0a9396;">
                            Simpan Rekam Medis
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection