@extends('layouts.admin')

@section('title', 'Kelola Dokter')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="color: #005f73;">Kelola Dokter Hewan</h2>
            <p class="text-muted mb-0">Atur daftar dokter klinik dan ketersediaan jadwal praktik harian.</p>
        </div>

        <button type="button" class="btn text-white rounded-pill px-4 py-2 fw-semibold shadow-sm"
            style="background-color: #0a9396;" data-bs-toggle="modal" data-bs-target="#modalTambahDokter">
            <i class="bi bi-plus-circle me-1"></i> Tambah Dokter
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Dokter</th>
                        <th>Spesialis</th>
                        <th>Status Praktik (Klik untuk Ubah)</th>
                        <th class="text-center">Total Pasien</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dokters as $dokter)
                        <tr>
                            <td class="fw-bold text-muted">#{{ $dokter->dokter_id }}</td>
                            <td class="fw-bold" style="color: #005f73;">{{ $dokter->nama_dokter }}</td>
                            <td>{{ $dokter->spesialis }}</td>
                            <td>
                                <form action="{{ route('admin.dokter.toggle', $dokter->dokter_id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    @if($dokter->status_dokter === 'Ada')
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold"
                                            title="Klik untuk ubah menjadi Tidak Ada">
                                            <i class="bi bi-check-circle-fill me-1"></i> Ada
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-secondary rounded-pill px-3 fw-semibold"
                                            title="Klik untuk ubah menjadi Ada">
                                            <i class="bi bi-dash-circle-fill me-1"></i> Tidak Ada
                                        </button>
                                    @endif
                                </form>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border rounded-pill px-3">
                                    {{ $dokter->bookings_count }} Booking
                                </span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1"
                                    data-bs-toggle="modal" data-bs-target="#modalEditDokter{{ $dokter->dokter_id }}">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>

                                <form action="{{ route('admin.dokter.destroy', $dokter->dokter_id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus {{ $dokter->nama_dokter }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- Modal Edit Dokter --}}
                        <div class="modal fade" id="modalEditDokter{{ $dokter->dokter_id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <form action="{{ route('admin.dokter.update', $dokter->dokter_id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold" style="color: #005f73;">Edit Data Dokter</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold small">Nama Dokter (beserta gelar)</label>
                                                <input type="text" name="nama_dokter" class="form-control rounded-3"
                                                    value="{{ $dokter->nama_dokter }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold small">Spesialis</label>
                                                <input type="text" name="spesialis" class="form-control rounded-3"
                                                    value="{{ $dokter->spesialis }}" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label fw-semibold small">Status Praktik</label>
                                                <select name="status_dokter" class="form-select rounded-3">
                                                    <option value="Ada" {{ $dokter->status_dokter === 'Ada' ? 'selected' : '' }}>Ada</option>
                                                    <option value="Tidak Ada" {{ $dokter->status_dokter === 'Tidak Ada' ? 'selected' : '' }}>Tidak Ada</option>
                                                </select>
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
                            <td colspan="6" class="text-center text-muted py-5">Belum ada data dokter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $dokters->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- Modal Tambah Dokter --}}
    <div class="modal fade" id="modalTambahDokter" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="{{ route('admin.dokter.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold" style="color: #005f73;">Tambah Dokter Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nama Dokter (beserta gelar)</label>
                            <input type="text" name="nama_dokter" class="form-control rounded-3"
                                placeholder="Contoh: drh. Salsabila Putri" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Spesialis</label>
                            <input type="text" name="spesialis" class="form-control rounded-3"
                                placeholder="Contoh: Hewan Kecil & Eksotik" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold small">Status Praktik</label>
                            <select name="status_dokter" class="form-select rounded-3">
                                <option value="Ada" selected>Ada</option>
                                <option value="Tidak Ada">Tidak Ada</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn text-white rounded-pill px-4 fw-semibold" style="background-color: #0a9396;">
                            Simpan Dokter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection