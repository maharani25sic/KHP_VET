<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hewan;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user   = Auth::user();
        $userId = Auth::id();

        $totalHewan   = Hewan::where('user_id', $userId)->count();
        $totalBooking = Booking::where('user_id', $userId)->count();
        $antreanAktif = Booking::with('dokter')
            ->where('user_id', $userId)
            ->whereIn('status_booking', ['Pending', 'Disetujui'])
            ->orderBy('tanggal_booking', 'asc')
            ->get();

        return view('user.dashboard', compact('user', 'totalHewan', 'totalBooking', 'antreanAktif'));
    }
}
