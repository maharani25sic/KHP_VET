@extends('layouts.user')

@section('title', 'Hewan Saya')

@section('content')
{{-- Header & Tombol Tambah Hewan di Pojok Kanan Atas --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1 text-dark">Hewan Saya</h3>
        <p class="text-muted mb-0">Kelola data hewan kesayangan Anda sebelum melakukan booking pemeriksaan.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3 py-2">
            {{ $hewans->count() }} Ekor Terdaftar
        </span>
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

{{-- Grid Card Daftar Hewan (POV Customer) --}}
<div class="row g-4">
    @forelse($hewans as $hewan)
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 d-flex flex-column justify-content-between">
                {{-- Header Card: Icon + Nama + Badge Jenis --}}
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background-color: #e6f4f4; color: #0a9396;">
                                <i class="bi bi-heart-pulse-fill fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark">{{ $hewan->nama_hewan }}</h5>
                                <small class="text-muted">Pasien KHP Vet</small>
                            </div>
                        </div>
                        <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #e6f4f4; color: #0a9396;">
                            {{ $hewan->jenis_hewan }}
                        </span>
                    </div>

                    {{-- Info Singkat: Ras & Umur --}}
                    <div class="bg-light rounded-3 p-3 mb-3">
                        <div class="row g-2 text-center">
                            <div class="col-6 border-end">
                                <div class="small text-muted">Ras</div>
                                <div class="fw-semibold text-dark">{{ $hewan->ras_hewan }}</div>
                            </div>
                            <div class="col-6">
                                <div class="small text-muted">Umur</div>
                                <div class="fw-semibold text-dark">{{ $hewan->umur_hewan }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer Card: Tombol Aksi Edit & Hapus --}}
                <div class="d-flex gap-2 mt-auto">
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-3 flex-grow-1 py-2 d-inline-flex align-items-center justify-content-center gap-1" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $hewan->hewan_id }}">
                        <i class="bi bi-pencil-square"></i> Edit Data
                    </button>
                    <form action="{{ route('user.hewan.destroy', $hewan->hewan_id) }}" method="POST" onsubmit="return confirm('Hapus data {{ $hewan->nama_hewan }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 py-2 px-3" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 64px; height: 64px; background-color: #e6f4f4; color: #0a9396;">
                    <i class="bi bi-plus-circle fs-3"></i>
                </div>
                <h5 class="fw-bold text-dark">Belum Ada Data Hewan</h5>
                <p class="text-muted mb-3">Tambahkan profil hewan kesayangan Anda untuk mulai melakukan booking pemeriksaan.</p>
                <div>
                    <button type="button" class="btn text-white fw-semibold px-4 py-2 rounded-3" style="background-color: #0a9396;" data-bs-toggle="modal" data-bs-target="#modalTambahHewan">
                        <i class="bi bi-plus-lg"></i> Tambah Hewan Sekarang
                    </button>
                </div>
            </div>
        </div>
    @endforelse

    {{-- Card Tambah Hewan (Garis Putus-putus) jika sudah ada data --}}
    @if($hewans->count() > 0)
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 rounded-4 p-4 d-flex flex-column align-items-center justify-content-center text-center bg-white"
                 style="border: 2px dashed #b2d8d8; cursor: pointer; min-height: 220px;"
                 data-bs-toggle="modal" data-bs-target="#modalTambahHewan">
                <div class="rounded-circle d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px; background-color: #e6f4f4; color: #0a9396;">
                    <i class="bi bi-plus-lg fs-5"></i>
                </div>
                <div class="fw-bold text-dark">Tambah Hewan Baru</div>
                <small class="text-muted">Klik untuk mendaftarkan hewan lain</small>
            </div>
        </div>
    @endif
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