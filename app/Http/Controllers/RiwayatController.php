<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\RekamMedis;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index()
    {
        $hewanIds = Hewan::where('user_id', Auth::id())->pluck('hewan_id');

        $riwayats = RekamMedis::with('hewan')
            ->whereIn('hewan_id', $hewanIds)
            ->orderByDesc('tanggal_periksa')
            ->orderByDesc('rm_id')
            ->get();

        return view('user.riwayat.index', compact('riwayats'));
    }
}
