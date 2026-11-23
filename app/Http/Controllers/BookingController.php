<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Dokter;
use App\Models\Hewan;
use App\Models\PembayaranDp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $hewans   = Hewan::where('user_id', $userId)->get();
        $dokters  = Dokter::where('status_dokter', 'Ada')->get();
        $bookings = Booking::with(['dokter', 'pembayaranDp'])
            ->where('user_id', $userId)
            ->orderByDesc('tanggal_booking')
            ->orderByDesc('booking_id')
            ->get();

        return view('user.booking.index', compact('hewans', 'dokters', 'bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hewan_id'        => 'required|exists:hewan,hewan_id',
            'dokter_id'       => 'required|exists:dokter,dokter_id',
            'tanggal_booking' => 'required|date|after_or_equal:today',
            'keluhan'         => 'required|string|max:1000',
            'bukti_transfer'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'hewan_id.required'             => 'Silakan pilih hewan kesayangan Anda.',
            'dokter_id.required'            => 'Silakan pilih dokter yang tersedia.',
            'tanggal_booking.after_or_equal' => 'Tanggal booking minimal hari ini.',
            'bukti_transfer.required'       => 'Bukti pembayaran DP QRIS wajib diunggah.',
        ]);

        // Pastikan dokter masih berstatus 'Ada' saat submit
        $dokter = Dokter::where('dokter_id', $request->dokter_id)
            ->where('status_dokter', 'Ada')
            ->first();

        if (!$dokter) {
            return back()->withInput()->withErrors([
                'dokter_id' => 'Maaf, dokter yang dipilih sedang tidak tersedia. Silakan pilih dokter lain atau cek jadwal kembali.'
            ]);
        }

        // Ambil data hewan milik user yang sedang login
        $hewan = Hewan::where('user_id', Auth::id())
            ->where('hewan_id', $request->hewan_id)
            ->firstOrFail();

        // Hitung nomor antrean otomatis pada tanggal booking yang dipilih
        $antreanTerakhir = Booking::where('tanggal_booking', $request->tanggal_booking)->max('no_antrean');
        $noAntrean       = ($antreanTerakhir ?? 0) + 1;

        // Simpan file bukti transfer ke storage/app/public/bukti_dp
        $buktiPath = $request->file('bukti_transfer')->store('bukti_dp', 'public');

        DB::transaction(function () use ($request, $hewan, $noAntrean, $buktiPath) {
            $booking = Booking::create([
                'user_id'         => Auth::id(),
                'hewan_id'        => $hewan->hewan_id,
                'dokter_id'       => $request->dokter_id,
                'tanggal_booking' => $request->tanggal_booking,
                'keluhan'         => $request->keluhan,
                'no_antrean'      => $noAntrean,
                'status_booking'  => 'Pending',
                'nama_hewan'      => $hewan->nama_hewan,
                'jenis_hewan'     => $hewan->jenis_hewan,
            ]);

            PembayaranDp::create([
                'booking_id'         => $booking->booking_id,
                'jumlah_dp'          => 20000,
                'bukti_transfer'     => $buktiPath,
                'status_verifikasi'  => 'Menunggu Verifikasi',
                'tanggal_pembayaran' => now(),
            ]);
        });

        return redirect()->route('user.booking.index')
            ->with('success', 'Booking berhasil dikirim! Nomor antrean Anda: #' . $noAntrean . '. Silakan tunggu verifikasi DP dari admin.');
    }
}
