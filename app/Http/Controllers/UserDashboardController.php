<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $totalHewan   = $user->hewans()->count();
        $totalBooking = $user->bookings()->count();
        $antreanAktif = $user->bookings()
            ->with('dokter')
            ->whereIn('status_booking', ['Pending', 'Disetujui'])
            ->orderBy('tanggal_booking', 'asc')
            ->get();

        return view('user.dashboard', compact('user', 'totalHewan', 'totalBooking', 'antreanAktif'));
    }
}