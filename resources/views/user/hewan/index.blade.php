@extends('layouts.user')

@section('title', 'Hewan Saya')

@section('content')
{{-- Header & Tombol Tambah Hewan di Pojok Kanan Atas --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1 text-dark">Hewan Saya</h3>
        <p class="text-muted mb-0">Kelola data hewan kesayangan Anda sebelum melakukan booking pemeriksaan.</p>
    </div>
    <div>
        <button type="button" class="btn text-white fw-semibold px-4 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2" style="background-color: #0a9396;" data-bs-toggle="modal" data-bs-target="#modalTambahHewan">
            <i class="bi bi-plus-lg"></i> Tambah Hewan
        </button>
    </div>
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

{{-- Tabel Daftar Hewan Anda (Satu Layar Penuh / Full Width) --}}
<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar Hewan Anda</h5>
        <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3 py-2">{{ $hewans->count() }} Ekor</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-secondary">
                    <th style="width: 60px;">No</th>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Ras</th>
                    <th>Umur</th>
                    <th class="text-center" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hewans as $index => $hewan)
                    <tr>
                        <td class="text-muted">{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $hewan->nama_hewan }}</td>
                        <td>{{ $hewan->jenis_hewan }}</td>
                        <td>{{ $hewan->ras_hewan }}</td>
                        <td>{{ $hewan->umur_hewan }}</td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-3" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $hewan->hewan_id }}" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('user.hewan.destroy', $hewan->hewan_id) }}" method="POST" onsubmit="return confirm('Hapus data {{ $hewan->nama_hewan }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            Belum ada data hewan. Klik tombol <strong>+ Tambah Hewan</strong> di pojok kanan atas untuk menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Pop-up Tambah Hewan Baru --}}
<div class="modal fade" id="modalTambahHewan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-white rounded-4 border-0 shadow">
            <form action="{{ route('user.hewan.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Tambah Hewan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Hewan</label>
                        <input type="text" name="nama_hewan" class="form-control rounded-3" placeholder="Contoh: Cimit" value="{{ old('nama_hewan') }}" maxlength="50" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Jenis Hewan</label>
                        <input type="text" name="jenis_hewan" class="form-control rounded-3" placeholder="Contoh: Kucing" value="{{ old('jenis_hewan') }}" maxlength="30" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Ras</label>
                        <input type="text" name="ras_hewan" class="form-control rounded-3" placeholder="Contoh: Anggora" value="{{ old('ras_hewan') }}" maxlength="50" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-secondary">Umur</label>
                        <input type="text" name="umur_hewan" class="form-control rounded-3" placeholder="Contoh: 1 Tahun" value="{{ old('umur_hewan') }}" maxlength="20" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white fw-semibold rounded-3 px-4" style="background-color: #0a9396;">Simpan Hewan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit Hewan --}}
@foreach($hewans as $hewan)
    <div class="modal fade" id="modalEdit{{ $hewan->hewan_id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-white rounded-4 border-0 shadow">
                <form action="{{ route('user.hewan.update', $hewan->hewan_id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Edit {{ $hewan->nama_hewan }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Nama Hewan</label>
                            <input type="text" name="nama_hewan" value="{{ $hewan->nama_hewan }}" class="form-control rounded-3" maxlength="50" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Jenis Hewan</label>
                            <input type="text" name="jenis_hewan" value="{{ $hewan->jenis_hewan }}" class="form-control rounded-3" maxlength="30" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Ras</label>
                            <input type="text" name="ras_hewan" value="{{ $hewan->ras_hewan }}" class="form-control rounded-3" maxlength="50" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold text-secondary">Umur</label>
                            <input type="text" name="umur_hewan" value="{{ $hewan->umur_hewan }}" class="form-control rounded-3" maxlength="20" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn text-white rounded-3 px-4" style="background-color: #0a9396;">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection