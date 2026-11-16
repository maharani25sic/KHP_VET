<?php

namespace App\Http\Controllers;

use App\Models\Dokter;

class HomeController extends Controller
{
    public function index()
    {
        $dokters = Dokter::all();
        return view('home', compact('dokters'));
    }
}
