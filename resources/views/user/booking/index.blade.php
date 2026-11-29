@extends('layouts.user')

@section('title', 'Booking Antrean')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">
        <div class="mb-4">
            <h3 class="fw-bold mb-1 text-dark">Booking Pemeriksaan</h3>
            <p class="text-muted mb-0">Isi data kunjungan di bawah ini untuk memesan jadwal pemeriksaan dokter.</p>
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

        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
            <h5 class="fw-bold mb-4 pb-2 border-bottom">Formulir Reservasi Antrean Online</h5>

            @if($hewans->isEmpty())
                <div class="alert alert-warning rounded-3 small mb-0">
                    Anda belum memiliki data hewan. Silakan tambahkan hewan terlebih dahulu di menu
                    <a href="{{ route('user.hewan.index') }}" class="fw-bold text-decoration-underline">Hewan Saya</a>.
                </div>
            @elseif($dokters->isEmpty())
                <div class="alert alert-danger rounded-3 small mb-0">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    <strong>Dokter sedang tidak tersedia.</strong> Saat ini belum ada dokter yang bertugas. Silakan cek kembali pada jadwal berikutnya.
                </div>
            @else
                <form id="formBooking" action="{{ route('user.booking.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Pilih Hewan Peliharaan</label>
                        <select name="hewan_id" id="inputHewan" class="form-select rounded-3 py-2" required>
                            <option value="" disabled selected>-- Pilih Hewan --</option>
                            @foreach($hewans as $hewan)
                                <option value="{{ $hewan->hewan_id }}" {{ old('hewan_id') == $hewan->hewan_id ? 'selected' : '' }}>
                                    {{ $hewan->nama_hewan }} ({{ $hewan->jenis_hewan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Pilih Dokter Tersedia</label>
                        <select name="dokter_id" id="inputDokter" class="form-select rounded-3 py-2" required>
                            <option value="" disabled selected>-- Pilih Dokter --</option>
                            @foreach($dokters as $dokter)
                                <option value="{{ $dokter->dokter_id }}" {{ old('dokter_id') == $dokter->dokter_id ? 'selected' : '' }}>
                                    {{ $dokter->nama_dokter }} — {{ $dokter->spesialis }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Tanggal Rencana Periksa</label>
                        <input type="date" name="tanggal_booking" id="inputTanggal" class="form-control rounded-3 py-2" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_booking', date('Y-m-d')) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">Keluhan / Catatan Tambahan</label>
                        <textarea name="keluhan" id="inputKeluhan" rows="3" class="form-control rounded-3" placeholder="Contoh: Kucing lemas, tidak mau makan sejak kemarin" required>{{ old('keluhan') }}</textarea>
                    </div>

                    <button type="button" onclick="bukaModalQris()" class="btn w-100 text-white fw-bold py-2 rounded-3 shadow-sm" style="background-color: #0a9396;">
                        Booking Sekarang &amp; Bayar DP
                    </button>

                    {{-- POPUP MODAL QRIS DP & UPLOAD BUKTI TRANSFER --}}
                    <div class="modal fade" id="modalQrisDp" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                            <div class="modal-content bg-white rounded-4 border-0 shadow-lg p-4 text-center">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold mb-0 text-dark">Pembayaran DP QRIS</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <p class="text-muted small mb-3">Selesaikan pembayaran DP komitmen jadwal sebesar <strong>Rp 20.000</strong></p>

                                <div class="border border-2 rounded-4 p-3 mb-3" style="border-style: dashed !important; background-color: #f8fafc;">
                                    <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3 py-1 mb-2 fw-bold">DP QRIS: Rp 20.000</span>
                                    <div>
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=KHP-VET-DP-20000" alt="QRIS KHP VET" class="img-fluid rounded-2 border bg-white p-2">
                                    </div>
                                    <p class="text-muted mb-0 mt-2" style="font-size: 11px;">Scan menggunakan Mobile Banking / E-Wallet Anda</p>
                                </div>

                                <div class="text-start mb-4">
                                    <label class="form-label small fw-bold text-secondary">Upload Bukti Transfer DP (JPG/PNG maks 2MB)</label>
                                    <input type="file" name="bukti_transfer" id="inputBukti" class="form-control rounded-3" accept="image/png,image/jpeg,image/jpg" required>
                                </div>

                                <button type="submit" class="btn w-100 text-white fw-bold py-2 rounded-3 shadow-sm" style="background-color: #10b981;">
                                    Kirim Bukti Booking
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>

<script>
    function bukaModalQris() {
        const hewan   = document.getElementById('inputHewan');
        const dokter  = document.getElementById('inputDokter');
        const tanggal = document.getElementById('inputTanggal');
        const keluhan = document.getElementById('inputKeluhan');

        // Validasi 4 input utama sebelum popup QRIS muncul
        if (!hewan.checkValidity())   { hewan.reportValidity(); return; }
        if (!dokter.checkValidity())  { dokter.reportValidity(); return; }
        if (!tanggal.checkValidity()) { tanggal.reportValidity(); return; }
        if (!keluhan.checkValidity()) { keluhan.reportValidity(); return; }

        const modalEl = document.getElementById('modalQrisDp');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }
</script>
@endsection