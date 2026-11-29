<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Dokter;
use App\Models\Hewan;
use App\Models\PembayaranDp;
use App\Models\RekamMedis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    private function cekAdmin()
    {
        if (!Auth::check() || Auth::user()->level !== 'admin') {
            abort(403, 'Akses khusus Admin.');
        }
    }

    public function dashboard()
    {
        $this->cekAdmin();

        $totalAntreanHariIni = Booking::whereDate('tanggal_booking', today())->count();
        $menungguVerifikasi = PembayaranDp::where('status_verifikasi', 'Menunggu Verifikasi')->count();
        $totalPasien = Hewan::count();

        // Data grafik jenis hewan terbanyak
        $statistikHewan = Hewan::select('jenis_hewan', DB::raw('count(*) as total'))
            ->groupBy('jenis_hewan')
            ->orderByDesc('total')
            ->get();

        // Antrean hari ini
        $antreanHariIni = Booking::with(['hewan.user', 'dokter', 'pembayaranDp'])
            ->whereDate('tanggal_booking', today())
            ->orderBy('no_antrean')
            ->get();

        return view('admin.dashboard', compact(
            'totalAntreanHariIni',
            'menungguVerifikasi',
            'totalPasien',
            'statistikHewan',
            'antreanHariIni'
        ));
    }

    public function bookingIndex(Request $request)
    {
        $this->cekAdmin();

        $filter = $request->query('status', 'semua');

        $query = Booking::with(['user', 'hewan', 'dokter', 'pembayaranDp'])
            ->orderByRaw("FIELD(status_booking, 'Pending', 'Disetujui', 'Selesai', 'Ditolak')")
            ->orderByDesc('tanggal_booking')
            ->orderBy('no_antrean');

        if ($filter === 'pending') {
            $query->where('status_booking', 'Pending');
        }

        $bookings = $query->paginate(10)->withQueryString();
        $jumlahPending = Booking::where('status_booking', 'Pending')->count();

        return view('admin.booking', compact('bookings', 'filter', 'jumlahPending'));
    }

    public function verifikasiBooking(Request $request, $id)
    {
        $this->cekAdmin();

        $request->validate([
            'aksi' => 'required|in:Disetujui,Ditolak',
        ]);

        $booking = Booking::with('pembayaranDp')->findOrFail($id);
        $booking->status_booking = $request->aksi;
        $booking->save();

        if ($booking->pembayaranDp) {
            $booking->pembayaranDp->status_verifikasi = $request->aksi === 'Disetujui' ? 'Valid' : 'Tidak Valid';
            $booking->pembayaranDp->save();
        }

        $pesan = $request->aksi === 'Disetujui'
            ? "Booking #{$booking->no_antrean} disetujui! Struk antrean digital customer kini aktif."
            : "Booking #{$booking->no_antrean} telah ditolak.";

        return back()->with('success', $pesan);
    }

    // Placeholder sementara untuk tahap berikutnya
    public function pasienIndex()
    {
        $this->cekAdmin();
        return back();
    }
    public function dokterIndex()
    {
        $this->cekAdmin();
        return back();
    }
    public function rekamMedisIndex()
    {
        $this->cekAdmin();
        return back();
    }
}
