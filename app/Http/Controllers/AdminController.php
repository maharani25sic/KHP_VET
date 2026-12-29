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
        $search = $request->query('search');
        $jenis = $request->query('jenis', 'semua');

        $query = Booking::with(['user', 'hewan', 'dokter', 'pembayaranDp'])
            ->orderByRaw("FIELD(status_booking, 'Pending', 'Disetujui', 'Selesai', 'Ditolak')")
            ->orderByDesc('tanggal_booking')
            ->orderBy('no_antrean');

        if ($filter === 'pending') {
            $query->where('status_booking', 'Pending');
        }

        if ($jenis !== 'semua') {
            $query->whereHas('hewan', function ($h) use ($jenis) {
                $h->where('jenis_hewan', $jenis);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('keluhan', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('no_hp', 'like', "%{$search}%");
                    })
                    ->orWhereHas('hewan', function ($h) use ($search) {
                        $h->where('nama_hewan', 'like', "%{$search}%");
                    })
                    ->orWhereHas('dokter', function ($d) use ($search) {
                        $d->where('nama_dokter', 'like', "%{$search}%");
                    });
            });
        }

        $bookings = $query->paginate(5)->withQueryString();
        $jumlahPending = Booking::where('status_booking', 'Pending')->count();
        $daftarJenis = Hewan::select('jenis_hewan')->distinct()->pluck('jenis_hewan');

        return view('admin.booking', compact('bookings', 'filter', 'search', 'jenis', 'daftarJenis', 'jumlahPending'));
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

    public function pasienIndex(Request $request)
    {
        $this->cekAdmin();

        $search = $request->query('search');
        $jenis = $request->query('jenis', 'semua');

        $query = Hewan::with(['user'])
            ->withCount('bookings')
            ->latest('hewan_id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_hewan', 'like', "%{$search}%")
                    ->orWhere('ras_hewan', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('no_hp', 'like', "%{$search}%");
                    });
            });
        }

        if ($jenis !== 'semua') {
            $query->where('jenis_hewan', $jenis);
        }

        $hewans = $query->paginate(5)->withQueryString();
        $daftarJenis = Hewan::select('jenis_hewan')->distinct()->pluck('jenis_hewan');

        return view('admin.pasien', compact('hewans', 'search', 'jenis', 'daftarJenis'));
    }

    public function dokterIndex()
    {
        $this->cekAdmin();

        $dokters = Dokter::withCount('bookings')->orderBy('dokter_id')->paginate(10);

        return view('admin.dokter', compact('dokters'));
    }

    public function dokterStore(Request $request)
    {
        $this->cekAdmin();

        $request->validate([
            'nama_dokter'   => 'required|string|max:255',
            'spesialis'     => 'required|string|max:255',
            'status_dokter' => 'required|in:Ada,Tidak Ada',
        ]);

        Dokter::create([
            'nama_dokter'   => $request->nama_dokter,
            'spesialis'     => $request->spesialis,
            'status_dokter' => $request->status_dokter,
        ]);

        return back()->with('success', 'Dokter baru berhasil ditambahkan!');
    }

    public function dokterUpdate(Request $request, $id)
    {
        $this->cekAdmin();

        $request->validate([
            'nama_dokter'   => 'required|string|max:255',
            'spesialis'     => 'required|string|max:255',
            'status_dokter' => 'required|in:Ada,Tidak Ada',
        ]);

        $dokter = Dokter::findOrFail($id);
        $dokter->update([
            'nama_dokter'   => $request->nama_dokter,
            'spesialis'     => $request->spesialis,
            'status_dokter' => $request->status_dokter,
        ]);

        return back()->with('success', 'Data dokter berhasil diperbarui!');
    }

    public function dokterToggleStatus($id)
    {
        $this->cekAdmin();

        $dokter = Dokter::findOrFail($id);
        $dokter->status_dokter = $dokter->status_dokter === 'Ada' ? 'Tidak Ada' : 'Ada';
        $dokter->save();

        return back()->with('success', "Status {$dokter->nama_dokter} diubah menjadi \"{$dokter->status_dokter}\".");
    }

    public function dokterDestroy($id)
    {
        $this->cekAdmin();

        $dokter = Dokter::withCount('bookings')->findOrFail($id);
        if ($dokter->bookings_count > 0) {
            return back()->with('error', 'Dokter tidak dapat dihapus karena sudah memiliki riwayat booking. Ubah status menjadi "Tidak Ada" saja.');
        }

        $dokter->delete();
        return back()->with('success', 'Data dokter berhasil dihapus.');
    }

    public function rekamMedisIndex(Request $request)
    {
        $this->cekAdmin();

        $search = $request->query('search');
        $jenis = $request->query('jenis', 'semua');
        $tab = $request->query('tab', 'antrean');

        // 1. Daftar pasien dengan booking 'Disetujui' yang siap diperiksa (paginate 5)
        $antreanQuery = Booking::with(['hewan.user', 'dokter'])
            ->where('status_booking', 'Disetujui')
            ->orderBy('tanggal_booking')
            ->orderBy('no_antrean');

        if ($jenis !== 'semua') {
            $antreanQuery->whereHas('hewan', function ($h) use ($jenis) {
                $h->where('jenis_hewan', $jenis);
            });
        }

        if ($search && $tab === 'antrean') {
            $antreanQuery->where(function ($q) use ($search) {
                $q->where('keluhan', 'like', "%{$search}%")
                    ->orWhereHas('hewan', function ($h) use ($search) {
                        $h->where('nama_hewan', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($u) use ($search) {
                                $u->where('nama_lengkap', 'like', "%{$search}%");
                            });
                    })
                    ->orWhereHas('dokter', function ($d) use ($search) {
                        $d->where('nama_dokter', 'like', "%{$search}%");
                    });
            });
        }

        $antreanPeriksa = $antreanQuery->paginate(5, ['*'], 'antrean_page')->withQueryString();

        // 2. Riwayat rekam medis yang sudah tersimpan (paginate 5)
        $query = RekamMedis::with(['hewan.user'])
            ->orderByDesc('tanggal_periksa')
            ->orderByDesc('rm_id');

        if ($jenis !== 'semua') {
            $query->whereHas('hewan', function ($h) use ($jenis) {
                $h->where('jenis_hewan', $jenis);
            });
        }

        if ($search && $tab === 'arsip') {
            $query->where(function ($q) use ($search) {
                $q->where('diagnosa', 'like', "%{$search}%")
                    ->orWhere('terapi_obat', 'like', "%{$search}%")
                    ->orWhereHas('hewan', function ($h) use ($search) {
                        $h->where('nama_hewan', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($u) use ($search) {
                                $u->where('nama_lengkap', 'like', "%{$search}%");
                            });
                    });
            });
        }

        $rekamMedisList = $query->paginate(5, ['*'], 'rm_page')->withQueryString();
        $semuaHewan = Hewan::with('user')->orderBy('nama_hewan')->get();
        $daftarJenis = Hewan::select('jenis_hewan')->distinct()->pluck('jenis_hewan');

        return view('admin.rekam-medis', compact(
            'antreanPeriksa',
            'rekamMedisList',
            'semuaHewan',
            'daftarJenis',
            'search',
            'jenis',
            'tab'
        ));
    }

    public function rekamMedisStore(Request $request)
    {
        $this->cekAdmin();

        $request->validate([
            'hewan_id'        => 'required|exists:hewan,hewan_id',
            'tanggal_periksa' => 'required|date',
            'diagnosa'        => 'required|string',
            'terapi_obat'     => 'required|string',
            'booking_id'      => 'nullable|exists:booking,booking_id',
        ]);

        RekamMedis::create([
            'hewan_id'        => $request->hewan_id,
            'tanggal_periksa' => $request->tanggal_periksa,
            'diagnosa'        => $request->diagnosa,
            'terapi_obat'     => $request->terapi_obat,
        ]);

        // Jika berasal dari antrean booking yang 'Disetujui', otomatis tandai 'Selesai'
        if ($request->filled('booking_id')) {
            $booking = Booking::find($request->booking_id);
            if ($booking) {
                $booking->status_booking = 'Selesai';
                $booking->save();
            }
        }

        return back()->with('success', 'Rekam medis berhasil disimpan!');
    }

    public function rekamMedisUpdate(Request $request, $id)
    {
        $this->cekAdmin();

        $request->validate([
            'tanggal_periksa' => 'required|date',
            'diagnosa'        => 'required|string',
            'terapi_obat'     => 'required|string',
        ]);

        $rm = RekamMedis::findOrFail($id);
        $rm->update([
            'tanggal_periksa' => $request->tanggal_periksa,
            'diagnosa'        => $request->diagnosa,
            'terapi_obat'     => $request->terapi_obat,
        ]);

        return back()->with('success', 'Catatan rekam medis berhasil diperbarui!');
    }

    public function rekamMedisDestroy($id)
    {
        $this->cekAdmin();

        $rm = RekamMedis::findOrFail($id);
        $rm->delete();

        return back()->with('success', 'Data rekam medis berhasil dihapus.');
    }
}
