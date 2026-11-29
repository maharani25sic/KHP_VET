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

        // Antrean hari ini (atau semua yang aktif/pending terbaru)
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

    // Placeholder sementara agar link sidebar tidak error sebelum tahap 2 dibuat
    public function bookingIndex()
    {
        $this->cekAdmin();
        return back();
    }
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
